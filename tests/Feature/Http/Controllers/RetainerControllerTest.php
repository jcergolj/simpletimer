<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class RetainerControllerTest extends TestCase
{
    #[DataProvider('repeatedHourTimers')]
    public function test_a_timer_uses_its_exact_elapsed_time_at_month_end(
        string $start,
        string $stop,
        ?string $retainerTimezone,
        int $ordinaryDuration,
        string $retainerUsage,
        bool $legacy = false,
        ?array $completedEdit = null,
    ): void {
        $originalTimezone = date_default_timezone_get();
        $dateFactory = Date::getFacadeRoot();
        config(['app.timezone' => 'America/New_York']);
        date_default_timezone_set('America/New_York');

        try {
            $startedAt = CarbonImmutable::parse($start)->setTimezone('America/New_York');

            $client = Client::factory()->create(['monthly_retainer_hours' => '10']);

            $this->actingAs(User::factory()->create(['retainer_timezone' => $retainerTimezone]));

            $this->travelTo($startedAt);
            // Carbon's test clock can reparse the repeated wall time as its first occurrence.
            Date::partialMock()->shouldReceive('now')->andReturn($startedAt->toMutable());

            $this->post('/running-timer-session', ['client_id' => $client->id])->assertRedirect();

            $entry = TimeEntry::query()->sole();

            $stoppedAt = CarbonImmutable::parse($stop)->setTimezone('America/New_York');

            $this->travelTo($stoppedAt);
            Date::swap($dateFactory);
            Date::partialMock()->shouldReceive('now')->andReturn($stoppedAt->toMutable());

            $this->put('/running-timer-session', [
                'time_entry_id' => $entry->id,
                'client_id' => $client->id,
                'start_time' => $startedAt->format('Y-m-d\TH:i'),
            ])->assertRedirectToRoute('dashboard')->assertSessionHasNoErrors();

            $this->post('/running-timer-session/completion', ['time_entry_id' => $entry->id])->assertRedirect();

            Date::swap($dateFactory);

            $this->assertSame($ordinaryDuration, $entry->refresh()->duration);

            if ($legacy) {
                TimeEntry::query()->whereKey($entry->id)->update([
                    'retainer_start_timestamp' => null,
                    'retainer_end_timestamp' => null,
                ]);
            }

            $this->get('/retainers')->assertSee($retainerUsage);

            $this->get('/dashboard')->assertSee($retainerUsage);

            if ($completedEdit !== null) {
                [$end, $ordinaryAfterEdit, $usageAfterEdit] = $completedEdit;

                $this->travelTo($stoppedAt->addDay());

                $this->put("/time-entries/{$entry->id}", [
                    'is_recent' => true,
                    'client_id' => $client->id,
                    'start_time' => $startedAt->format('Y-m-d\TH:i'),
                    'end_time' => $end,
                    'notes' => 'Edited notes',
                ])->assertRedirectToRoute('dashboard')->assertSessionHasNoErrors();

                $this->assertSame($ordinaryAfterEdit, $entry->refresh()->duration);

                $this->get('/retainers')->assertSee($usageAfterEdit);

                $this->get('/dashboard')->assertSee($usageAfterEdit);
            }
        } finally {
            Date::swap($dateFactory);
            date_default_timezone_set($originalTimezone);
        }
    }

    public static function repeatedHourTimers(): \Iterator
    {
        yield 'ends in the repeated hour' => ['2026-10-31T23:45:00-04:00', '2026-11-01T01:15:00-05:00', null, 9000, '2h 15m of 10h used'];
        yield 'starts in the repeated hour and is edited' => ['2026-11-01T01:55:30-05:00', '2026-11-01T01:56:30-05:00', 'America/Guatemala', 3690, '1m of 10h used'];
        yield 'legacy end recoverable from recorded duration' => ['2026-10-31T23:45:00-04:00', '2026-11-01T01:15:00-05:00', null, 9000, '2h 15m of 10h used', true];
        yield 'legacy repeated start where duration cannot resolve the end' => ['2026-11-01T01:55:00-05:00', '2026-11-01T01:56:00-05:00', 'America/Guatemala', 3660, '0h of 10h used', true];
        yield 'legacy evidence survives a notes-only edit' => [
            '2026-10-31T23:45:00-04:00', '2026-11-01T01:15:00-05:00', null, 9000, '2h 15m of 10h used', true,
            ['2026-11-01T01:15', 5400, '2h 15m of 10h used'],
        ];
        yield 'shortening the end keeps it after the known start' => [
            '2026-11-01T01:05:30-05:00', '2026-11-01T02:15:00-05:00', null, 7800, '1h 9m 30s of 10h used', false,
            ['2026-11-01T01:55', 3000, '49m 30s of 10h used'],
        ];
    }

    public function test_a_completed_edit_cannot_save_an_end_before_the_retained_start(): void
    {
        $originalTimezone = date_default_timezone_get();
        config(['app.timezone' => 'America/New_York']);
        date_default_timezone_set('America/New_York');

        try {
            $this->travelTo(CarbonImmutable::parse('2026-11-02T12:00:00-05:00'));

            $client = Client::factory()->create(['monthly_retainer_hours' => '10']);

            $entry = TimeEntry::factory()->withoutHourlyRate()->create([
                'client_id' => $client->id,
                'project_id' => null,
                'start_time' => CarbonImmutable::parse('2026-11-01T01:05:30-05:00'),
                'end_time' => CarbonImmutable::parse('2026-11-01T02:15:00-05:00'),
                'duration' => 4170,
            ]);

            $this->actingAs(User::factory()->create());

            $this->putJson("/time-entries/{$entry->id}", [
                'client_id' => $client->id,
                'start_time' => '2026-11-01T01:05',
                'end_time' => '2026-11-01T01:55:00-04:00',
            ])->assertUnprocessable()->assertJsonValidationErrors('end_time');

            $this->get('/retainers')->assertSee('1h 9m 30s of 10h used');

            $this->get('/dashboard')->assertSee('1h 9m 30s of 10h used');
        } finally {
            date_default_timezone_set($originalTimezone);
        }
    }

    public function test_a_completed_edit_cannot_resolve_to_a_future_end(): void
    {
        $originalTimezone = date_default_timezone_get();
        $dateFactory = Date::getFacadeRoot();
        config(['app.timezone' => 'America/New_York']);
        date_default_timezone_set('America/New_York');

        try {
            $now = CarbonImmutable::parse('2026-11-01T01:20:00-05:00')->setTimezone('America/New_York');

            $end = CarbonImmutable::parse('2026-11-01T01:15:00-05:00');

            $this->travelTo($now);

            $client = Client::factory()->create(['monthly_retainer_hours' => '10']);

            $entry = TimeEntry::factory()->withoutHourlyRate()->create([
                'client_id' => $client->id,
                'project_id' => null,
                'start_time' => CarbonImmutable::parse('2026-11-01T01:05:30-05:00'),
                'end_time' => $end,
                'duration' => 570,
            ]);

            $this->actingAs(User::factory()->create());

            $clock = Date::partialMock();
            $clock->shouldReceive('parse')->with('now')->andReturn($now->toMutable());
            $clock->shouldReceive('now')->andReturn($now->toMutable());

            $this->putJson("/time-entries/{$entry->id}", [
                'is_recent' => true,
                'client_id' => $client->id,
                'start_time' => '2026-11-01T01:05',
                'end_time' => '2026-11-01T01:55',
            ])->assertUnprocessable()->assertJsonValidationErrors('end_time');

            Date::swap($dateFactory);

            $savedEntry = TimeEntry::query()->findOrFail($entry->id);

            $this->assertSame(570, $savedEntry->duration);
            $this->assertSame($end->getTimestamp(), $savedEntry->retainer_end_timestamp);

            $this->get('/retainers')->assertSee('9m 30s of 10h used');

            $this->get('/dashboard')->assertSee('9m 30s of 10h used');
        } finally {
            Date::swap($dateFactory);
            date_default_timezone_set($originalTimezone);
        }
    }

    public function test_retainer_balances_split_completed_work_at_the_accounts_month_boundary(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 12:00:00 UTC'));

        $usedClient = Client::factory()->create(['name' => 'Zed', 'monthly_retainer_hours' => '1']);

        $unusedClient = Client::factory()->create(['name' => 'Acme', 'monthly_retainer_hours' => '2']);

        $firstProject = Project::factory()->for($usedClient)->create();

        $secondProject = Project::factory()->for($usedClient)->create();

        TimeEntry::factory()->withoutHourlyRate()->for($firstProject)->create([
            'client_id' => $unusedClient->id,
            'start_time' => '2026-12-01 04:30:00',
            'end_time' => '2026-12-01 05:30:00',
            'duration' => 3600,
        ]);

        $legacyEntry = TimeEntry::factory()->withoutHourlyRate()->for($secondProject)->create([
            'client_id' => null,
            'start_time' => '2026-12-01 06:00:00',
            'end_time' => '2026-12-01 07:00:00',
            'duration' => 3600,
        ]);

        TimeEntry::query()->whereKey($legacyEntry->id)->update([
            'retainer_start_timestamp' => null,
            'retainer_end_timestamp' => null,
        ]);

        TimeEntry::factory()->ongoing()->for($secondProject)->create(['client_id' => null]);

        $this->actingAs(User::factory()->create());

        $this->get('/retainers')->assertSee('2h of 1h used');

        $this->put(route('settings.preferences.update'), [
            'date_format' => 'us',
            'time_format' => '12',
            'retainer_timezone' => 'America/New_York',
        ])->assertRedirectToRoute('settings.preferences.edit');

        $this->get('/retainers')
            ->assertSee('Resets use America/New_York')
            ->assertSee(route('settings.preferences.edit').'#retainer-timezone', false)
            ->assertDontSee('name="retainer_timezone"', false);

        foreach (['/retainers', '/dashboard'] as $page) {
            $this->get($page)->assertOk()->assertSeeInOrder([
                '1h 30m of 1h used',
                '0h of 2h used',
                '2h left',
            ])->assertSee('30m over allowance')->assertSee('resets Jan 1');
        }

        $this->get(route('clients.edit', $usedClient))->assertOk()
            ->assertSee('1h 30m of 1h used')
            ->assertSee('30m over allowance')
            ->assertSee('resets Jan 1')
            ->assertDontSee('0h of 2h used');

        $this->get(route('clients.index'))->assertOk()
            ->assertSeeInOrder(['Monthly hours', '2h', 'Hours left', '2h left'])
            ->assertSeeInOrder(['Monthly hours', '1h', 'Hours left', '30m over allowance'])
            ->assertDontSee(route('retainers.index'), false);

        $this->get('/dashboard')
            ->assertSeeInOrder(['Stop Timer', 'This week', 'Recent time entries', 'Retainers'])
            ->assertSee(route('clients.edit', $usedClient), false)
            ->assertSee('lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]', false);

        $this->travelTo(CarbonImmutable::parse('2027-01-01 04:59:59 UTC'));

        $this->get('/retainers')->assertSee('1h 30m of 1h used');

        $this->travelTo(CarbonImmutable::parse('2027-01-01 05:00:00 UTC'));

        $this->get('/retainers')->assertSee('0h of 1h used')->assertSee('resets Feb 1');

        $this->put(route('settings.preferences.update'), [
            'date_format' => 'us',
            'time_format' => '12',
            'retainer_timezone' => '',
        ])->assertRedirectToRoute('settings.preferences.edit');

        $this->get('/retainers')->assertSee('Resets use '.config('app.timezone'));
    }

    public function test_the_dashboard_shows_only_the_three_lowest_retainers_with_status_dots(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-02 12:00:00 UTC'));

        $start = now()->subDay()->startOfDay();

        foreach (['Exhausted Co' => 36000, 'Low Co' => 27000, 'Available Co' => 21600] as $name => $duration) {
            $client = Client::factory()->create(['name' => $name, 'monthly_retainer_hours' => '10']);

            TimeEntry::factory()->withoutHourlyRate()->for($client)->create([
                'project_id' => null,
                'start_time' => $start,
                'end_time' => $start->copy()->addSeconds($duration),
                'duration' => $duration,
            ]);
        }

        Client::factory()->create(['name' => 'Fourth Retainer Co', 'monthly_retainer_hours' => '8']);
        Client::factory()->create(['name' => 'Fifth Retainer Co', 'monthly_retainer_hours' => '9']);

        $this->actingAs(User::factory()->create());

        $this->get('/dashboard')->assertSeeInOrder([
            'Exhausted Co', '0h left', 'Retainer exhausted or over allowance.',
            'Low Co', '2h 30m left', 'Retainer running low.',
            'Available Co', '4h left', 'Retainer hours available.',
        ])->assertDontSee('Fourth Retainer Co')->assertDontSee('Fifth Retainer Co');

        $this->get('/retainers')->assertSee('Fourth Retainer Co')->assertSee('Fifth Retainer Co');
    }

    public function test_an_allowance_can_be_saved_retried_and_removed(): void
    {
        $client = Client::factory()->create(['name' => 'Acme']);

        $this->actingAs(User::factory()->create());

        $this->get('/dashboard')->assertDontSee('retainer-overview')
            ->assertDontSee('lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]', false);

        $this->get(route('clients.edit', $client))->assertOk()->assertSee('Monthly allowance (hours)');

        $allowance = ['name' => $client->name, 'monthly_retainer_hours' => '10.50'];

        $this->put(route('clients.update', $client), $allowance)->assertRedirectToRoute('clients.index');

        $this->put(route('clients.update', $client), $allowance)->assertRedirectToRoute('clients.index');

        $this->put(route('clients.update', $client), ['name' => 'Renamed client'])
            ->assertRedirectToRoute('clients.index');

        $this->get('/retainers')->assertSee('0h of 10h 30m used')
            ->assertSee(route('clients.edit', $client), false)
            ->assertSee('aria-label="Edit client Renamed client"', false);

        $this->get('/dashboard')->assertSee('0h of 10h 30m used');

        $entry = TimeEntry::factory()->withoutHourlyRate()->create([
            'client_id' => $client->id,
            'project_id' => null,
        ]);

        $this->put(route('clients.update', $client), [
            'name' => 'Renamed client',
            'monthly_retainer_hours' => '',
        ])->assertRedirectToRoute('clients.index');

        $this->get('/dashboard')->assertDontSee('retainer-overview');

        $this->get('/retainers')->assertSee('No retainers set up yet.');

        $this->get(route('clients.edit', $client))->assertDontSee('client-retainer-balance-', false);

        $this->get(route('settings.preferences.edit'))->assertSee('Retainer reset timezone');

        $this->assertNotNull($entry->fresh());
    }

    public function test_invalid_settings_preserve_the_saved_values(): void
    {
        $client = Client::factory()->create(['monthly_retainer_hours' => '8']);

        $user = User::factory()->create(['retainer_timezone' => 'Europe/Paris']);

        $this->actingAs($user);

        $this->putJson(route('clients.update', $client), ['name' => $client->name, 'monthly_retainer_hours' => '-1'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('monthly_retainer_hours');

        $this->putJson(route('settings.preferences.update'), [
            'date_format' => 'us',
            'time_format' => '12',
            'retainer_timezone' => 'Not/A_Timezone',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('retainer_timezone');

        $this->assertSame('8.00', $client->fresh()->monthly_retainer_hours);

        $this->assertSame('Europe/Paris', $user->refresh()->retainer_timezone);
    }

    public function test_a_failed_allowance_write_leaves_the_previous_balance(): void
    {
        $client = Client::factory()->create(['monthly_retainer_hours' => '8']);

        $this->actingAs(User::factory()->create());

        DB::statement("CREATE TEMP TRIGGER reject_allowance_update BEFORE UPDATE OF monthly_retainer_hours ON clients
            BEGIN SELECT RAISE(ABORT, 'Retainer write failed'); END");

        $this->withoutExceptionHandling();

        try {
            $this->put(route('clients.update', $client), ['name' => $client->name, 'monthly_retainer_hours' => '12']);
            $this->fail('The failed write should not return a success redirect.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('Retainer write failed', $exception->getMessage());
        } finally {
            DB::statement('DROP TRIGGER reject_allowance_update');
        }

        $this->get('/retainers')->assertSee('0h of 8h used');

        $this->put(route('clients.update', $client), ['name' => $client->name, 'monthly_retainer_hours' => '12'])
            ->assertRedirectToRoute('clients.index');

        $this->get('/retainers')->assertSee('0h of 12h used');
    }

    public function test_guests_cannot_view_or_change_retainers(): void
    {
        $client = Client::factory()->create(['monthly_retainer_hours' => '8']);

        $this->get('/retainers')->assertRedirectToRoute('login');

        $this->get(route('clients.edit', $client))->assertRedirectToRoute('login');

        $this->put(route('clients.update', $client), ['name' => $client->name, 'monthly_retainer_hours' => '12'])
            ->assertRedirectToRoute('login');

        $this->put(route('settings.preferences.update'), ['retainer_timezone' => 'America/New_York'])
            ->assertRedirectToRoute('login');

        $this->assertSame('8.00', $client->fresh()->monthly_retainer_hours);
    }
}
