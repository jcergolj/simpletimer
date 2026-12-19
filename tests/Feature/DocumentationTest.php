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
            ->assertSee('screenshots/start-tracking-with-new-client.png')
            ->assertSee('screenshots/reports.png');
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
            ->assertSee('screenshots/retainers-client.webp')
            ->assertSee('screenshots/retainers-dashboard.webp');

        $this->get(route('home'))->assertSee('href="'.route('documentation').'"', false);
    }
}
