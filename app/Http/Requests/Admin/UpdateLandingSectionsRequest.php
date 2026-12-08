<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLandingSectionsRequest extends FormRequest
{
    /**
     * Plain text setting keys handled by this form.
     *
     * @var list<string>
     */
    public const TEXT_KEYS = [
        'hero_badge', 'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_url',
        'about_intro', 'about_image_caption', 'about_history', 'vision', 'motto', 'legal_summary',
    ];

    /**
     * Landing page sections that can be shown or hidden.
     *
     * @var array<string, string>
     */
    public const SECTIONS = [
        'about' => 'Tentang Kami',
        'stats' => 'Statistik / Dampak',
        'programs' => 'Program Kerja',
        'posts' => 'Berita & Artikel',
        'gallery' => 'Galeri Dokumentasi',
        'team' => 'Struktur Pengurus',
        'partners' => 'Mitra & Kolaborator',
        'contact' => 'Kontak',
        'visitor_counter' => 'Penghitung Pengunjung',
    ];

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hero_badge' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'hero_cta_text' => ['nullable', 'string', 'max:60'],
            'hero_cta_url' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_about_image' => ['nullable', 'boolean'],
            'about_history_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_about_history_image' => ['nullable', 'boolean'],
            'about_image_caption' => ['nullable', 'string', 'max:160'],
            'about_intro' => ['nullable', 'string', 'max:3000'],
            'about_history' => ['nullable', 'string', 'max:10000'],
            'vision' => ['nullable', 'string', 'max:2000'],
            'motto' => ['nullable', 'string', 'max:255'],
            'legal_summary' => ['nullable', 'string', 'max:2000'],
            'missions' => ['nullable', 'array', 'max:30'],
            'missions.*' => ['nullable', 'string', 'max:1000'],
            'values' => ['nullable', 'array', 'max:20'],
            'values.*.title' => ['nullable', 'string', 'max:100'],
            'values.*.description' => ['nullable', 'string', 'max:500'],
            'legal_items' => ['nullable', 'array', 'max:20'],
            'legal_items.*.label' => ['nullable', 'string', 'max:150'],
            'legal_items.*.value' => ['nullable', 'string', 'max:500'],
            'sections' => ['nullable', 'array'],
            'sections.*' => ['boolean'],
        ];
    }
}
