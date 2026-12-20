<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Enums\Currency;
use App\Http\Controllers\ClientController;
use App\Models\Client;
use App\Models\User;
use App\ValueObjects\Money;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(ClientController::class)]
final class ClientControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.single_user_mode', true);
    }

    #[Test]
    public function a_client_can_be_created_with_a_monthly_retainer(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('clients.create'))->assertOk()
            ->assertSee('<html', false)
            ->assertSeeInOrder(['Retainer settings', 'Monthly allowance (hours)', 'Bill overage at the hourly rate'])
            ->assertSee('Leave blank if this client doesn’t have a monthly retainer.');

        $this->withHeaders(['Accept' => 'text/vnd.turbo-stream.html', 'Turbo-Frame' => 'client-create-form']);

        $this->post(route('clients.store'), [
            'name' => 'Acme Studio',
            'monthly_retainer_hours' => '10.555',
        ])->assertUnprocessable()
            ->assertSee('<turbo-frame id="client-create-form">', false)
            ->assertSee('Enter the monthly allowance with at most two decimal places.')
            ->assertSee('value="Acme Studio"', false);

        $this->post(route('clients.store'), [
            'name' => 'Acme Studio',
            'monthly_retainer_hours' => '10.50',
        ])->assertOk()->assertSee('<turbo-stream action="refresh">', false);

        $client = Client::query()->where('name', 'Acme Studio')->sole();

        $this->assertSame('10.50', $client->monthly_retainer_hours);
        $this->assertFalse($client->bill_retainer_overage);

        $this->flushHeaders();

        $this->get(route('retainers.index'))->assertSee('0h of 10h 30m used');
    }

    #[Test]
    public function overage_billing_requires_a_positive_monthly_allowance(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([[], ['monthly_retainer_hours' => null], ['monthly_retainer_hours' => 0]] as $allowance) {
            $this->postJson(route('clients.store'), [
                'name' => 'Acme Studio',
                'bill_retainer_overage' => '1',
                ...$allowance,
            ])->assertUnprocessable()
                ->assertJsonValidationErrors('monthly_retainer_hours');
        }
    }

    #[Test]
    public function a_framed_client_edit_redisplays_an_invalid_allowance_and_can_then_save_it(): void
    {
        $client = Client::factory()->withoutHourlyRate()->create(['monthly_retainer_hours' => '8']);

        $this->actingAs(User::factory()->create());

        $frame = 'client-'.$client->id;

        $this->withHeaders(['Accept' => 'text/vnd.turbo-stream.html', 'Turbo-Frame' => $frame]);

        $this->put(route('clients.update', $client), [
            'name' => $client->name,
            'monthly_retainer_hours' => '-1',
        ])->assertUnprocessable()
            ->assertSee('<turbo-frame id="'.$frame.'">', false)
            ->assertSee('value="-1"', false);

        $this->assertSame('8.00', $client->fresh()->monthly_retainer_hours);

        $this->put(route('clients.update', $client), [
            'name' => $client->name,
            'monthly_retainer_hours' => '12',
            'bill_retainer_overage' => '1',
        ])->assertOk()->assertSee('<turbo-stream action="refresh">', false);

        $this->assertSame('12.00', $client->fresh()->monthly_retainer_hours);
        $this->assertTrue($client->fresh()->bill_retainer_overage);
    }

    #[Test]
    public function the_edit_form_displays_the_clients_existing_rate(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->withoutHourlyRate()->create();
        $client->update(['hourly_rate' => Money::fromDecimal(125.5, Currency::EUR)]);

        $response = $this->actingAs($user)->get(route('clients.edit', $client));

        $response->assertOk()
            ->assertSee('value="125.50"', false)
            ->assertSee('<option value="EUR" selected>', false);
    }

    #[Test]
    public function editing_a_client_without_a_rate_change_preserves_its_rate(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->withoutHourlyRate()->create();
        $client->update(['hourly_rate' => Money::fromDecimal(125.5, Currency::EUR)]);

        $response = $this->actingAs($user)->put(route('clients.update', $client), [
            'name' => 'Renamed client',
            'hourly_rate' => [
                'amount' => $client->hourlyRate->toDecimal(),
                'currency' => $client->hourlyRate->currency->value,
            ],
        ]);

        $response->assertValid();
        $this->assertEquals(Money::fromDecimal(125.5, Currency::EUR), $client->fresh()->hourlyRate);
    }
}
