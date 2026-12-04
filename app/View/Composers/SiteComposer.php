<?php

namespace App\View\Composers;

use App\Models\GalleryItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteComposer
{
    /**
     * Supported social networks and their labels.
     *
     * @var array<string, string>
     */
    private const SOCIALS = [
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'x' => 'X (Twitter)',
    ];

    public function __construct(private Request $request) {}

    /**
     * Share site-wide data, resolved once per request and reused by the layout and page views.
     */
    public function compose(View $view): void
    {
        if (! $this->request->attributes->has('site')) {
            $this->request->attributes->set('site', $this->site());
        }

        $view->with('site', $this->request->attributes->get('site'));
    }

    /**
     * @return array<string, mixed>
     */
    private function site(): array
    {
        $whatsapp = Setting::valueOf('whatsapp');

        return [
            'name' => Setting::valueOf('site_name', config('app.name')),
            'short_name' => Setting::valueOf('site_short_name'),
            'tagline' => Setting::valueOf('tagline'),
            'logo_url' => Setting::imageUrl('logo'),
            'favicon_url' => Setting::imageUrl('favicon') ?? Setting::imageUrl('logo'),
            'meta_description' => Setting::valueOf('meta_description'),
            'meta_keywords' => Setting::valueOf('meta_keywords'),
            'footer_about' => Setting::valueOf('footer_about'),
            'address' => Setting::valueOf('address'),
            'email' => Setting::valueOf('email'),
            'phone' => Setting::valueOf('phone'),
            'whatsapp' => $whatsapp,
            'whatsapp_url' => $whatsapp ? 'https://wa.me/'.$this->internationalPhone($whatsapp) : null,
            'map_embed_url' => Setting::valueOf('map_embed_url'),
            'office_hours' => Setting::valueOf('office_hours'),
            'socials' => collect(self::SOCIALS)
                ->map(fn (string $label, string $key): array => ['key' => $key, 'label' => $label, 'url' => Setting::valueOf("social_{$key}")])
                ->filter(fn (array $social): bool => filled($social['url']))
                ->values()
                ->all(),
            'bank' => array_filter([
                'name' => Setting::valueOf('bank_name'),
                'number' => Setting::valueOf('bank_account_number'),
                'holder' => Setting::valueOf('bank_account_name'),
            ]),
            'navigation' => $this->navigation(),
        ];
    }

    /**
     * Landing page anchors for sections that are switched on and have content.
     *
     * @return list<array{label: string, anchor: string}>
     */
    private function navigation(): array
    {
        $hasAbout = collect(['about_intro', 'about_history', 'vision', 'missions', 'values', 'legal_items'])
            ->contains(fn (string $key): bool => filled(Setting::valueOf($key)));

        $sections = [
            ['key' => 'about', 'label' => 'Tentang', 'anchor' => 'tentang', 'filled' => $hasAbout],
            ['key' => 'programs', 'label' => 'Program', 'anchor' => 'program', 'filled' => fn () => Program::query()->where('is_active', true)->exists()],
            ['key' => 'posts', 'label' => 'Berita', 'anchor' => 'berita', 'filled' => fn () => Post::query()->published()->exists()],
            ['key' => 'gallery', 'label' => 'Galeri', 'anchor' => 'galeri', 'filled' => fn () => GalleryItem::query()->where('is_active', true)->exists()],
            ['key' => 'team', 'label' => 'Pengurus', 'anchor' => 'pengurus', 'filled' => fn () => TeamMember::query()->where('is_active', true)->exists()],
            ['key' => 'partners', 'label' => 'Mitra', 'anchor' => 'mitra', 'filled' => fn () => Partner::query()->where('is_active', true)->exists()],
            ['key' => 'contact', 'label' => 'Kontak', 'anchor' => 'kontak', 'filled' => true],
        ];

        return collect($sections)
            ->filter(fn (array $section): bool => Setting::isSectionVisible($section['key']) && value($section['filled']))
            ->map(fn (array $section): array => ['label' => $section['label'], 'anchor' => $section['anchor']])
            ->values()
            ->all();
    }

    private function internationalPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return Str::startsWith($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
