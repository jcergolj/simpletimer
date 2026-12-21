<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Enums\Currency;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\ValueObjects\Money;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(ReportController::class)]
#[CoversClass(ReportExportController::class)]
final class ReportControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('app.single_user_mode', true);
    }

    #[Test]
    public function client_reports_include_entries_associated_through_a_project(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->withoutHourlyRate()->create();
        $unrelatedClient = Client::factory()->withoutHourlyRate()->create();
        $project = Project::factory()->withoutHourlyRate()->create(['client_id' => $client->id]);

        $this->createEntry(['project_id' => $project->id, 'notes' => 'project-only target']);
        $this->createEntry(['client_id' => $client->id, 'notes' => 'direct target']);
        $this->createEntry(['client_id' => $unrelatedClient->id, 'notes' => 'unrelated entry']);

        $response = $this->actingAs($user)->get(route('reports.index', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertSeeInOrder([
                'Clear Filters',
                '</form>',
                'Report results',
                e(route('report-exports.show', ['client_id' => $client->id])),
                'Export CSV',
                'Total Hours',
                '2.0h',
                'Total Earnings',
                'Summary by project',
            ], false)
            ->assertSee('project-only target')
            ->assertSee('direct target')
            ->assertDontSee('unrelated entry');
    }

    #[Test]
    public function client_csv_exports_include_entries_associated_through_a_project(): void
    {
        $user = User::factory()->create();
        $client = Client::factory()->withoutHourlyRate()->create();
        $unrelatedClient = Client::factory()->withoutHourlyRate()->create();
        $project = Project::factory()->withoutHourlyRate()->create(['client_id' => $client->id]);

        $this->createEntry(['project_id' => $project->id, 'notes' => 'project-only csv target']);
        $this->createEntry(['client_id' => $unrelatedClient->id, 'notes' => 'unrelated csv entry']);

        $response = $this->actingAs($user)->get(route('report-exports.show', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertSee('project-only csv target')
            ->assertDontSee('unrelated csv entry');
    }

    #[Test]
    public function retainer_entries_are_reported_without_hourly_charges(): void
    {
        $user = User::factory()->create();
        $retainer = Client::factory()->create(['monthly_retainer_hours' => 1]);
        $project = Project::factory()->create(['client_id' => $retainer->id]);
        $retainerRate = Money::fromDecimal(123, Currency::USD);

        $this->createEntry(['client_id' => $retainer->id, 'project_id' => null, 'notes' => 'Direct retainer work', 'hourly_rate' => $retainerRate]);
        $this->createEntry(['client_id' => null, 'project_id' => $project->id, 'notes' => 'Project retainer work', 'hourly_rate' => $retainerRate]);
        $this->createEntry(['client_id' => null, 'project_id' => null, 'notes' => 'Hourly work', 'hourly_rate' => Money::fromDecimal(50, Currency::USD)]);

        $this->actingAs($user)->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Direct retainer work')
            ->assertSee('Project retainer work')
            ->assertSee('$50.00')
            ->assertDontSee('$123.00')
            ->assertDontSee('$296.00');

        $this->get(route('report-exports.show'))
            ->assertOk()
            ->assertSee('"Direct retainer work",,', false)
            ->assertSee('"Project retainer work",,', false)
            ->assertSee('3.00,,,,"TOTAL HOURS",', false)
            ->assertSee('"TOTAL (USD)",$50.00', false);
    }

    #[Test]
    public function enabled_overage_uses_the_full_client_allowance_before_billing_a_filtered_report(): void
    {
        $user = User::factory()->create(['retainer_timezone' => 'UTC']);
        $client = Client::factory()->create(['monthly_retainer_hours' => 1.5, 'bill_retainer_overage' => true]);
        $project = Project::factory()->create(['client_id' => $client->id]);
        $rate = Money::fromDecimal(100, Currency::USD);

        $this->createEntry(['client_id' => $client->id, 'project_id' => null, 'hourly_rate' => $rate]);
        $this->createEntry([
            'client_id' => null,
            'project_id' => $project->id,
            'notes' => 'Overage entry',
            'hourly_rate' => $rate,
            'start_time' => Carbon::parse('2026-09-05 09:00:00'),
            'end_time' => Carbon::parse('2026-09-05 10:00:00'),
        ]);
        $filters = ['project_id' => $project->id, 'date_from' => '2026-09-05'];

        $this->actingAs($user)->get(route('reports.index', $filters))
            ->assertOk()
            ->assertSee('Overage entry')
            ->assertSee('$50.00');

        $this->get(route('report-exports.show', $filters))
            ->assertOk()
            ->assertSee('"Overage entry",$100.00,$50.00', false)
            ->assertSee('"TOTAL (USD)",$50.00', false);
    }

    #[Test]
    public function overage_resets_at_the_client_allowance_timezone_month_boundary(): void
    {
        $user = User::factory()->create(['retainer_timezone' => 'America/Asuncion']);
        $client = Client::factory()->create(['monthly_retainer_hours' => 1, 'bill_retainer_overage' => true]);
        $rate = Money::fromDecimal(100, Currency::USD);

        $this->createEntry([
            'client_id' => $client->id,
            'project_id' => null,
            'hourly_rate' => $rate,
            'start_time' => Carbon::parse('2023-10-04 09:00:00 UTC'),
            'end_time' => Carbon::parse('2023-10-04 10:00:00 UTC'),
        ]);
        $this->createEntry([
            'client_id' => $client->id,
            'project_id' => null,
            'notes' => 'Entry spanning the reset',
            'hourly_rate' => $rate,
            'start_time' => Carbon::parse('2023-11-01 02:30:00 UTC'),
            'end_time' => Carbon::parse('2023-11-01 03:30:00 UTC'),
        ]);

        $this->actingAs($user)->get(route('report-exports.show'))
            ->assertOk()
            ->assertSee('"Entry spanning the reset",$100.00,$50.00', false)
            ->assertSee('"TOTAL (USD)",$50.00', false);
    }

    /** @param array<string, mixed> $attributes */
    private function createEntry(array $attributes): TimeEntry
    {
        return TimeEntry::factory()->withoutHourlyRate()->create([
            'start_time' => Carbon::parse('2026-09-04 09:00:00'),
            'end_time' => Carbon::parse('2026-09-04 10:00:00'),
            'duration' => 3600,
            ...$attributes,
        ]);
    }
}
