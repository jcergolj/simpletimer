<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Http\Controllers\RunningTimerSessionController;
use App\Models\TimeEntry;
use App\Models\User;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[CoversClass(RunningTimerSessionController::class)]
final class RunningTimerSessionControllerTest extends TestCase
{
    #[Test]
    public function the_dashboard_shows_starting_a_timer_before_the_weekly_summary(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Start Timer', 'This week', 'Recent time entries'])
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-keyboard-shortcuts-target="startButton"', false);
    }

    #[Test]
    public function the_dashboard_shows_the_running_timer_before_the_weekly_summary(): void
    {
        $user = User::factory()->create();

        TimeEntry::factory()->ongoing()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Session in progress', 'Stop Timer', 'This week', 'Recent time entries'])
            ->assertSee('data-keyboard-shortcuts-target="stopButton"', false);
    }

    #[Test]
    public function the_timer_editor_displays_labeled_fields_and_keeps_discard_in_the_timer_frame(): void
    {
        $user = User::factory()->create();

        TimeEntry::factory()->ongoing()->create();

        $this->actingAs($user)
            ->withHeader('Turbo-Frame', 'timer-widget')
            ->get(route('running-timer-session.edit'))
            ->assertOk()
            ->assertSee('<turbo-frame id="timer-widget"', false)
            ->assertSee('for="edit-timer-session-client-name"', false)
            ->assertSee('for="edit-timer-session-project-name"', false)
            ->assertSee('for="start_time"', false)
            ->assertSee('href="'.route('dashboard').'" data-turbo-frame="timer-widget"', false)
            ->assertSeeInOrder(['Edit running timer', 'Discard changes', 'Save changes']);
    }

    #[Test]
    public function a_stale_edit_cannot_change_the_current_timer(): void
    {
        $user = User::factory()->create();
        $staleTimer = TimeEntry::factory()->ongoing()->create();
        $staleTimer->update(['end_time' => now(), 'duration' => 60]);
        $runningTimer = TimeEntry::factory()->ongoing()->create();
        $originalStartTime = $runningTimer->start_time;

        $response = $this->actingAs($user)->put(route('running-timer-session.update'), [
            'time_entry_id' => $staleTimer->id,
            'start_time' => now()->subHour()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertTrue($runningTimer->fresh()->start_time->equalTo($originalStartTime));
    }

    #[Test]
    public function a_stale_cancel_cannot_delete_the_current_timer(): void
    {
        $user = User::factory()->create();
        $staleTimer = TimeEntry::factory()->ongoing()->create();
        $staleTimer->update(['end_time' => now(), 'duration' => 60]);
        $runningTimer = TimeEntry::factory()->ongoing()->create();

        $response = $this->actingAs($user)->delete(route('running-timer-session.destroy', [
            'time_entry_id' => $staleTimer->id,
        ]));

        $response->assertRedirect(route('dashboard'));
        $this->assertNotNull($runningTimer->fresh());
        $this->assertNull($runningTimer->fresh()->end_time);
    }

    #[Test]
    public function a_stale_stop_cannot_complete_the_current_timer(): void
    {
        $user = User::factory()->create();
        $staleTimer = TimeEntry::factory()->ongoing()->create();
        $staleTimer->update(['end_time' => now(), 'duration' => 60]);
        $runningTimer = TimeEntry::factory()->ongoing()->create();

        $response = $this->actingAs($user)->post(route('running-timer-session.completion', [
            'time_entry_id' => $staleTimer->id,
        ]));

        $response->assertRedirect(route('dashboard'));
        $this->assertNull($runningTimer->fresh()->end_time);
    }
}
