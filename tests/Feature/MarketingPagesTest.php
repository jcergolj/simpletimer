<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Mail\ContactFormSubmitted;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class MarketingPagesTest extends TestCase
{
    #[Test]
    #[DataProvider('contactRecipients')]
    public function a_visitor_can_send_a_message_from_the_welcome_page(?string $contactAddress, string $recipient): void
    {
        config([
            'mail.contact_address' => $contactAddress,
            'mail.from.address' => 'hello@example.com',
        ]);
        Mail::fake();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="#contact"', false)
            ->assertSee('action="'.url('/contact').'"', false);

        $this->post('/contact', [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'subject' => 'CSV exports',
            'message' => 'Can I export one project at a time?',
            'honeypot' => '',
        ])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_status', 'Thanks. Your message was sent.');

        Mail::assertSent(ContactFormSubmitted::class, function (ContactFormSubmitted $mail) use ($recipient): bool {
            $mail->assertHasTo($recipient);
            $mail->assertHasReplyTo('alex@example.com');
            $mail->assertSeeInText('CSV exports');
            $mail->assertSeeInText('Can I export one project at a time?');

            return true;
        });
    }

    /** @return \Iterator<string, array{string|null, string}> */
    public static function contactRecipients(): \Iterator
    {
        yield 'configured contact address' => ['support@example.com', 'support@example.com'];
        yield 'missing contact address' => [null, 'hello@example.com'];
        yield 'empty contact address' => ['', 'hello@example.com'];
    }

    #[Test]
    public function a_filled_honeypot_prevents_the_contact_email_from_being_sent(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'subject' => 'CSV exports',
            'message' => 'Can I export one project at a time?',
            'honeypot' => 'filled',
        ])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors('honeypot');

        Mail::assertNothingSent();
    }

    #[Test]
    public function the_welcome_page_links_to_sign_in_and_the_demo(): void
    {
        config(['app.single_user_mode' => true]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="#demo"', false)
            ->assertSee('id="demo"', false)
            ->assertSee('href="https://www.youtube.com/watch?v=iAdK0C3ZuuM"', false)
            ->assertDontSee('<iframe', false)
            ->assertDontSee('/hotwired-laravel-hotreload/hotreload.js', false);
    }

    /** @return array<string, array{string, string, string}> */
    public static function marketingPages(): array
    {
        return [
            'freelancers' => [
                'marketing.time-tracker-for-freelancers',
                'Time Tracker for Freelancers, Consultants and Client Work | SimpleTimer',
                'From focused work to a clear client report',
            ],
            'small business' => [
                'marketing.time-tracker-for-small-business',
                'Simple Time Tracker for Small Business Project Work | SimpleTimer',
                'Keep project time clear without enterprise complexity',
            ],
            'project time tracking' => [
                'marketing.project-time-tracking',
                'Project Time Tracking with Clients, Rates and Reports | SimpleTimer',
                'See the time and value behind each project',
            ],
            'virtual assistants' => [
                'marketing.time-tracker-for-virtual-assistants',
                'Retainer Hours Tracker for Virtual Assistants | SimpleTimer',
                'See how many hours each client has left this month',
            ],
        ];
    }

    #[Test]
    #[DataProvider('marketingPages')]
    public function marketing_pages_have_expected_seo_metadata_and_one_h1(
        string $routeName,
        string $title,
        string $heading,
    ): void {
        $response = $this->get(route($routeName));

        $response->assertOk()
            ->assertSee("<title>{$title}</title>", false)
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical" href="'.route($routeName).'"', false)
            ->assertSee($heading);

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    /** @return array<string, array{string}> */
    public static function marketingPageRoutes(): array
    {
        return array_map(fn (array $page): array => [$page[0]], self::marketingPages());
    }

    #[Test]
    #[DataProvider('marketingPageRoutes')]
    public function marketing_pages_include_product_visuals(string $routeName): void
    {
        $response = $this->get(route($routeName));

        $response->assertOk();

        if (in_array($routeName, ['marketing.time-tracker-for-freelancers', 'marketing.time-tracker-for-virtual-assistants'], true)) {
            $response->assertSee('demos/type-client-project-and-track-time.mp4', false)
                ->assertSee('demos/check-retainer-balances.mp4', false);
        } else {
            $response->assertSee('screenshots/running-timer.png', false)
                ->assertSee('screenshots/workspace-retainers.webp', false);
        }

        $response->assertSee($routeName === 'marketing.time-tracker-for-virtual-assistants'
            ? 'demos/filter-and-export-report.mp4'
            : 'screenshots/reports.png', false);
    }

    #[Test]
    public function the_virtual_assistant_page_shows_balances_before_the_timer(): void
    {
        $this->get(route('marketing.time-tracker-for-virtual-assistants'))
            ->assertOk()
            ->assertSee('Your client bought 10 hours, used 8, and just sent another request.')
            ->assertSeeInOrder([
                'demos/check-retainer-balances.mp4',
                'demos/type-client-project-and-track-time.mp4',
            ], false);
    }

    #[Test]
    public function homepage_clearly_identifies_the_product_as_a_time_tracking_app(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('<title>Time Tracking App for Freelancers | SimpleTimer</title>', false)
            ->assertSee('rel="canonical" href="'.route('home').'"', false)
            ->assertSee('For freelancers who bill hourly or track prepaid client hours')
            ->assertSee('Dead simple time tracking.')
            ->assertSeeInOrder(['<span>Start</span>', '<span>Stop</span>', '<span>Export to CSV</span>'], false)
            ->assertDontSee('<span>Bill</span>', false)
            ->assertSee('Start the timer in one click with your last client and project already selected.')
            ->assertSee('See what to bill and how many prepaid hours are left.')
            ->assertSee('demos/type-client-project-and-track-time.webp')
            ->assertSee('demos/type-client-project-and-track-time.mp4')
            ->assertSee('demos/start-and-stop-timer.mp4', false)
            ->assertSee('demos/filter-and-export-report.mp4', false)
            ->assertSee('screenshots/start-tracking-with-new-client.png?v=2', false)
            ->assertSee('An app that tracks time, not you.')
            ->assertDontSee('developers');

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    #[Test]
    public function homepage_prioritises_hosted_pricing_without_lifetime_free_promotions(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee(config('app.yearly_price'))
            ->assertSee('60-day free trial, then €59/year.')
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('href="#demo"', false)
            ->assertSeeInOrder(['Hosted for you', 'Prefer to self-host?'])
            ->assertDontSee('Early Adopter Offer')
            ->assertDontSee('lifetime free spots')
            ->assertDontSee('money-back guarantee');
    }

    #[Test]
    public function llms_file_matches_the_homepage_audience_and_offer(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertOk()
            ->assertSee('freelance developers and consultants who bill by the hour')
            ->assertSee('Hosted for you: €59/year with a 60-day free trial.')
            ->assertSee('SimpleTimer produces reports, not invoices.')
            ->assertSee('Self-hosting is optional and free.')
            ->assertDontSee('Pay nothing. Forever.')
            ->assertDontSee('money-back guarantee');
    }

    #[Test]
    public function virtual_assistant_page_qualifies_visitors_and_exposes_measurement_ctas(): void
    {
        $response = $this->get(route('marketing.time-tracker-for-virtual-assistants'));

        $response->assertOk()
            ->assertSee('For solo virtual assistants with monthly hour packages')
            ->assertSee('demos/restart-timer-from-recent-entries.mp4', false)
            ->assertSee('demos/restart-timer-from-recent-entries.gif', false)
            ->assertSee('Switch recent clients quickly')
            ->assertSee('Track short tasks accurately')
            ->assertSee('client-ready CSV or PDF reports')
            ->assertSee(route('blog.show', 'what-to-say-when-prepaid-hours-run-low'), false)
            ->assertSee('Watch the 30-second demo')
            ->assertSee('€59')
            ->assertSee('60-day trial')
            ->assertSee('data-landing-event="va-trial-start"', false)
            ->assertSee('utm_campaign=va_landing', false)
            ->assertSee('does not manage invoices, client relationships, payments, or approvals');
    }

    #[Test]
    public function visitors_can_find_and_read_blog_articles(): void
    {
        $blog = url('/blog');
        $article = url('/blog/track-prepaid-client-hours');

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['<nav', 'href="'.$blog.'"', '</nav>'], false);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('<title>Blog | SimpleTimer</title>', false)
            ->assertSee('rel="canonical" href="'.$blog.'"', false)
            ->assertSee('href="'.$article.'"', false);

        $this->get('/blog/track-prepaid-client-hours')
            ->assertOk()
            ->assertSee('<title>How to track prepaid client hours | SimpleTimer</title>', false)
            ->assertSee('rel="canonical" href="'.$article.'"', false)
            ->assertSee('name="description" content="Track prepaid client hours, calculate the remaining retainer balance', false)
            ->assertSee('property="og:image" content="'.asset('screenshots/retainers-dashboard.webp').'"', false)
            ->assertSee('type="application/ld+json"', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('demos/check-retainer-balances.mp4', false)
            ->assertSeeInOrder(['demos/check-retainer-balances.gif', 'Check the balance before taking on the next task'], false)
            ->assertSee('Switch an existing client to a monthly retainer')
            ->assertSee('demos/convert-client-to-retainer.gif', false)
            ->assertSee('You’ve used 8 hours, so they have 2 left.')
            ->assertSee('href="'.route('marketing.time-tracker-for-virtual-assistants').'"', false)
            ->assertSee('See where your client hours went.')
            ->assertSee('Tell us how you track prepaid hours.')
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('Start your free trial');

        $this->get('/blog/prepare-a-freelance-invoice')
            ->assertOk()
            ->assertSee('demos/filter-and-export-report.mp4', false)
            ->assertSeeInOrder(['demos/filter-and-export-report.gif', 'Group work by project and rate'], false);

        $this->get('/blog/unknown-article')->assertNotFound();

        $this->get('/blog/stop-losing-track-of-client-hours')
            ->assertOk()
            ->assertSee('<title>How to stop losing track of client hours | SimpleTimer</title>', false)
            ->assertSeeInOrder(['<strong>Switch the timer when you switch clients.</strong>', 'demos/restart-timer-from-recent-entries.gif', 'Log quick tasks while they’re fresh'], false)
            ->assertSee('Start your free trial');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.$blog.'</loc>', false)
            ->assertSee('<loc>'.url('/blog/stop-losing-track-of-client-hours').'</loc>', false)
            ->assertSee('<loc>'.$article.'</loc>', false)
            ->assertSee('<loc>'.url('/blog/prepare-a-freelance-invoice').'</loc>', false);
    }

    #[Test]
    public function readers_can_find_the_new_retainer_guides(): void
    {
        $guides = [
            'what-to-say-when-prepaid-hours-run-low' => ['check-retainer-balances', 'Copy this email'],
            'track-prepaid-hours-across-projects' => ['filter-and-export-report', 'Use a spreadsheet when only some projects count'],
            'should-unused-retainer-hours-roll-over' => ['check-retainer-balances', 'Capped rollover:'],
        ];

        $index = $this->get(route('blog.index'))->assertOk();

        $sitemap = $this->get(route('sitemap'))->assertOk();

        foreach ($guides as $slug => [$demo, $section]) {
            $url = route('blog.show', $slug);

            $index->assertSee($url, false);
            $sitemap->assertSee('<loc>'.$url.'</loc>', false);

            $this->get($url)->assertOk()
                ->assertSee('rel="canonical" href="'.$url.'"', false)
                ->assertSeeInOrder(['demos/'.$demo.'.gif', $section], false);
        }
    }

    #[Test]
    public function the_removed_simple_time_tracker_page_redirects_home(): void
    {
        $this->get('/simple-time-tracker')
            ->assertFound()
            ->assertRedirect(route('home'));

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('<loc>'.url('/simple-time-tracker').'</loc>', false);
    }

    #[Test]
    public function the_old_privacy_page_is_gone_and_the_homepage_explains_privacy(): void
    {
        $this->get('/privacy-friendly-time-tracking')->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertSee('id="privacy"', false)
            ->assertSee('No screen capture or activity monitoring');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('<loc>'.url('/privacy-friendly-time-tracking').'</loc>', false);
    }

    #[Test]
    public function sitemap_contains_every_public_marketing_page(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml');

        foreach (array_keys(self::marketingPages()) as $key) {
            $routeName = self::marketingPages()[$key][0];
            $response->assertSee('<loc>'.route($routeName).'</loc>', false);
        }
    }

    #[Test]
    public function robots_allows_crawling_and_advertises_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertIsString($robots);
        $this->assertStringContainsString("User-agent: *\nDisallow:", $robots);
        $this->assertStringContainsString('Sitemap: https://simpletimerapp.com/sitemap.xml', $robots);
        $this->assertStringNotContainsString('Disallow: /', $robots);
    }
}
