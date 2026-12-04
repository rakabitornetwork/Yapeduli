<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartnerController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.partners.index', [
            'partners' => Partner::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.partners.form', [
            'partner' => new Partner([
                'is_active' => true,
                'sort_order' => (int) Partner::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        Partner::query()->create([
            ...$request->safe()->except(['logo', 'remove_logo']),
            'logo' => $this->syncImage($request, 'logo', 'partners'),
        ]);

        return redirect()->route('admin.partners.index')->with('status', 'Mitra berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', ['partner' => $partner]);
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $partner->update([
            ...$request->safe()->except(['logo', 'remove_logo']),
            'logo' => $this->syncImage($request, 'logo', 'partners', $partner->logo),
        ]);

        return redirect()->route('admin.partners.index')->with('status', 'Mitra berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $this->deleteImage($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', 'Mitra berhasil dihapus.');
    }
}
