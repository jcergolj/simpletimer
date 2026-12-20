<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class DocumentationTest extends TestCase
{
    #[Test]
    public function the_dashboard_links_to_the_illustrated_guide_after_settings(): void
    {
        config(['app.single_user_mode' => true]);

        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'href="'.route('settings').'"',
                'href="'.route('documentation').'"',
            ], false);

        $this->get(route('documentation'))
            ->assertOk()
            ->assertSeeInOrder([
                'href="#first-timer"',
                'href="#recent-entries"',
                'href="#running-timer"',
                'href="#clients"',
                'href="#retainers"',
                'href="#projects"',
                'href="#time-entries"',
                'href="#reports"',
                'href="#preferences"',
            ], false)
            ->assertSeeInOrder([
                'id="first-timer"',
                'id="recent-entries"',
                'id="running-timer"',
                'id="clients"',
                'id="retainers"',
                'id="projects"',
                'id="time-entries"',
                'id="reports"',
                'id="preferences"',
            ], false)
            ->assertSee('<strong>Click Start Timer.</strong>', false)
            ->assertSee('Hourly rate and date format')
            ->assertSee('Monthly allowance (hours)')
            ->assertSee('Settings → Preferences')
            ->assertSee('Green means above 25% left')
            ->assertSee('<video controls playsinline preload="none"', false)
            ->assertSee('demos/start-and-stop-timer.mp4')
            ->assertSee('demos/add-client-project-and-start-timer.gif')
            ->assertSee('demos/start-and-stop-timer.gif')
            ->assertSee('demos/restart-timer-from-recent-entries.gif')
            ->assertSee('demos/check-retainer-balances.gif')
            ->assertSee('demos/filter-and-export-report.gif');
    }

    #[Test]
    public function guests_can_read_the_guide_including_monthly_retainers(): void
    {
        config(['app.single_user_mode' => true]);

        $this->get(route('documentation'))
            ->assertOk()
            ->assertSee('id="retainers"', false)
            ->assertSee('Monthly allowance (hours)')
            ->assertSee('Settings → Preferences')
            ->assertSee('Retainer settings')
            ->assertSee('Bill overage at the hourly rate')
            ->assertSee('demos/add-client-retainer.gif')
            ->assertSee('demos/convert-client-to-retainer.gif')
            ->assertSee('screenshots/retainers-dashboard.webp');

        $this->get(route('home'))
            ->assertSee('href="'.route('documentation').'"', false)
            ->assertSee('href="'.route('documentation').'#first-timer"', false);
    }
}
