<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Support\VisitorIp;
use App\Support\VisitorStatistics;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(VisitorStatistics $statistics): View
    {
        $about = [
            'intro' => Setting::valueOf('about_intro'),
            'image' => Setting::imageUrl('about_image'),
            'image_caption' => Setting::valueOf('about_image_caption'),
            'history' => Setting::valueOf('about_history'),
            'history_image' => Setting::imageUrl('about_history_image'),
            'vision' => Setting::valueOf('vision'),
            'missions' => Setting::listOf('missions'),
            'values' => Setting::listOf('values'),
            'motto' => Setting::valueOf('motto'),
            'legal_summary' => Setting::valueOf('legal_summary'),
            'legal_items' => Setting::listOf('legal_items'),
        ];

        $hasAbout = collect($about)->contains(fn (mixed $value): bool => filled($value));

        $galleryItems = $this->whenVisible('gallery', fn () => GalleryItem::query()->visible()->limit(24)->get());

        return view('public.home', [
            'hero' => [
                'image' => Setting::imageUrl('hero_image'),
                'badge' => Setting::valueOf('hero_badge'),
                'title' => Setting::valueOf('hero_title', Setting::valueOf('site_name')),
                'subtitle' => Setting::valueOf('hero_subtitle'),
                'cta_text' => Setting::valueOf('hero_cta_text'),
                'cta_url' => Setting::valueOf('hero_cta_url'),
            ],
            'about' => $hasAbout && Setting::isSectionVisible('about') ? $about : null,
            'statistics' => $this->whenVisible('stats', fn () => Statistic::query()->visible()->get()),
            'programs' => $this->whenVisible('programs', fn () => Program::query()->visible()->get()),
            'posts' => $this->whenVisible('posts', fn () => Post::query()->published()->with('category')->limit(6)->get()),
            'galleryItems' => $galleryItems,
            'galleryCategories' => $galleryItems->pluck('category')->filter()->unique()->values(),
            'teamMembers' => $this->whenVisible('team', fn () => TeamMember::query()->visible()->get()->groupBy('group')),
            'partners' => $this->whenVisible('partners', fn () => Partner::query()->visible()->get()),
            'showContact' => Setting::isSectionVisible('contact'),
            'visitorCounter' => Setting::isSectionVisible('visitor_counter') ? [
                'today' => $statistics->daily(1)->first()['visitors'],
                'ip' => VisitorIp::from(request()),
            ] : null,
        ]);
    }

    /**
     * Load a section's records only when the section is switched on.
     *
     * @param  callable(): Collection<array-key, mixed>  $loader
     * @return Collection<array-key, mixed>
     */
    private function whenVisible(string $section, callable $loader): Collection
    {
        return Setting::isSectionVisible($section) ? $loader() : collect();
    }
}
