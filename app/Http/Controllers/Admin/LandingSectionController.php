<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLandingSectionsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LandingSectionController extends Controller
{
    use HandlesImageUploads;

    public function edit(): View
    {
        $sections = collect(UpdateLandingSectionsRequest::SECTIONS)
            ->map(fn (string $label, string $key): array => [
                'label' => $label,
                'visible' => Setting::isSectionVisible($key),
            ]);

        return view('admin.landing.edit', [
            'settings' => Setting::allValues(),
            'missions' => Setting::listOf('missions'),
            'values' => Setting::listOf('values'),
            'legalItems' => Setting::listOf('legal_items'),
            'sections' => $sections,
        ]);
    }

    public function update(UpdateLandingSectionsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $sectionVisibility = collect(UpdateLandingSectionsRequest::SECTIONS)
            ->mapWithKeys(fn (string $label, string $key): array => [
                "section_{$key}_visible" => ($validated['sections'][$key] ?? false) ? '1' : '0',
            ])
            ->all();

        Setting::putMany([
            ...$request->safe()->only(UpdateLandingSectionsRequest::TEXT_KEYS),
            'hero_image' => $this->syncImage($request, 'hero_image', 'hero', Setting::valueOf('hero_image')),
            'about_image' => $this->syncImage($request, 'about_image', 'about', Setting::valueOf('about_image')),
            'about_history_image' => $this->syncImage($request, 'about_history_image', 'about', Setting::valueOf('about_history_image')),
            'missions' => array_values(array_filter($validated['missions'] ?? [], fn (?string $mission): bool => filled($mission))),
            'values' => $this->filledRows($validated['values'] ?? [], 'title'),
            'legal_items' => $this->filledRows($validated['legal_items'] ?? [], 'label'),
            ...$sectionVisibility,
        ]);

        return redirect()->route('admin.landing.edit')->with('status', 'Konten landing page berhasil disimpan.');
    }

    /**
     * Keep only repeater rows whose primary field is filled.
     *
     * @param  array<int, array<string, string|null>>  $rows
     * @return list<array<string, string|null>>
     */
    private function filledRows(array $rows, string $primaryField): array
    {
        return array_values(array_filter($rows, fn (array $row): bool => filled($row[$primaryField] ?? null)));
    }
}
