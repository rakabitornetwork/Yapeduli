<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class VisitorStatisticsTest extends TestCase
{
    use RefreshDatabase;

    private const ANDROID_CHROME = 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Mobile Safari/537.36';

    #[DataProvider('browserProvider')]
    public function test_landing_page_visit_records_device_os_and_browser(string $userAgent, string $device, string $os, string $browser): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
            ->withHeaders(['User-Agent' => $userAgent, 'Referer' => 'https://www.google.com/search', 'Accept-Language' => 'id-ID,id;q=0.9'])
            ->get('/')
            ->assertOk();

        $this->assertDatabaseHas('visits', [
            'ip_address' => '203.0.113.7',
            'device' => $device,
            'os' => $os,
            'browser' => $browser,
            'referrer_host' => 'www.google.com',
            'language' => 'id-ID',
        ]);
    }

    /**
     * @return array<string, array{string, string, string, string}>
     */
    public static function browserProvider(): array
    {
        return [
            'Android Chrome' => [self::ANDROID_CHROME, 'Ponsel', 'Android', 'Chrome'],
            'iPhone Safari' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', 'Ponsel', 'iOS 18', 'Safari'],
            'Ubuntu Firefox' => ['Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:145.0) Gecko/20100101 Firefox/145.0', 'Komputer', 'Ubuntu', 'Firefox'],
            'Fedora Firefox' => ['Mozilla/5.0 (X11; Fedora; Linux x86_64; rv:145.0) Gecko/20100101 Firefox/145.0', 'Komputer', 'Fedora', 'Firefox'],
            'Linux Chrome without a distribution' => ['Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'Komputer', 'Linux', 'Chrome'],
            'Windows Edge' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36 Edg/140.0.0.0', 'Komputer', 'Windows 10/11', 'Edge'],
        ];
    }

    public function test_bots_prefetches_and_admins_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')->get('/');
        $this->withHeaders(['User-Agent' => self::ANDROID_CHROME, 'Sec-Purpose' => 'prefetch'])->get('/');
        $this->flushHeaders()->actingAs(User::factory()->create())->withHeader('User-Agent', self::ANDROID_CHROME)->get('/');

        $this->assertDatabaseCount('visits', 0);
    }

    public function test_visit_statistics_page_counts_repeat_views_as_one_visitor(): void
    {
        Visit::factory()->count(2)->create(['visitor_hash' => 'same-visitor', 'ip_address' => '203.0.113.7']);

        $response = $this->actingAs(User::factory()->create())->get(route('admin.visits.index'));

        $response->assertOk()->assertSee('203.0.113.7');
        $this->assertSame(['label' => 'Hari Ini', 'views' => 2, 'visitors' => 1], $response->viewData('summary')['today']);
    }

    public function test_landing_page_counter_shows_only_the_current_visitors_own_ip(): void
    {
        Visit::factory()->create(['ip_address' => '198.51.100.9']);

        $response = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])
            ->withHeader('User-Agent', self::ANDROID_CHROME)
            ->get('/');

        $response->assertOk()->assertSee('203.0.113.7')->assertDontSee('198.51.100.9')->assertDontSee('12 bulan terakhir');
        $this->assertSame(2, $response->viewData('visitorCounter')['today']);
    }

    #[DataProvider('cloudflareHeaderProvider')]
    public function test_visitor_ip_comes_from_cloudflare_when_the_header_is_a_valid_address(string $header, string $expectedIp): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.22.1'])
            ->withHeaders(['User-Agent' => self::ANDROID_CHROME, 'CF-Connecting-IP' => $header])
            ->get('/')
            ->assertSee($expectedIp);

        $this->assertDatabaseHas('visits', ['ip_address' => $expectedIp]);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function cloudflareHeaderProvider(): array
    {
        return [
            'IPv4' => ['203.0.113.7', '203.0.113.7'],
            'IPv6' => ['2001:db8::7', '2001:db8::7'],
            'invalid value' => ['<script>', '192.168.22.1'],
        ];
    }

    public function test_landing_page_counter_is_shown_before_any_visit_is_counted(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertSee('Pengunjung hari ini');
    }

    public function test_landing_page_hides_the_counter_when_switched_off(): void
    {
        Setting::putMany(['section_visitor_counter_visible' => '0']);

        $this->get('/')->assertDontSee('Pengunjung hari ini');
    }

    public function test_visit_statistics_page_shows_matching_icons(): void
    {
        Visit::factory()->create(['os' => 'Windows 10/11', 'browser' => 'Edge', 'referrer_host' => 'www.google.co.id']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.visits.index'))
            ->assertSee(['images/brands/windows.svg', 'images/brands/edge.svg', 'images/brands/google.svg']);

        foreach (['windows.svg', 'edge.svg', 'google.svg'] as $logo) {
            $this->assertFileExists(public_path('images/brands/'.$logo));
        }
    }

    public function test_guests_cannot_see_visitor_details(): void
    {
        $this->get(route('admin.visits.index'))->assertRedirect(route('admin.login'));
    }
}
