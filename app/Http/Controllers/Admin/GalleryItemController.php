<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGalleryItemsRequest;
use App\Http\Requests\Admin\UpdateGalleryItemRequest;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryItemController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        return view('admin.gallery.index', [
            'items' => GalleryItem::query()
                ->when($category !== '', fn ($query) => $query->where('category', $category))
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(24)
                ->withQueryString(),
            'categories' => $this->categories(),
            'activeCategory' => $category,
        ]);
    }

    public function store(StoreGalleryItemsRequest $request): RedirectResponse
    {
        $details = $request->safe()->only(['title', 'caption', 'category']);

        foreach ($request->file('images') as $image) {
            GalleryItem::query()->create([
                ...$details,
                'image' => $image->store('gallery', 'public'),
            ]);
        }

        return redirect()->route('admin.gallery.index')
            ->with('status', count($request->file('images')).' foto berhasil diunggah.');
    }

    public function edit(GalleryItem $galleryItem): View
    {
        return view('admin.gallery.edit', [
            'item' => $galleryItem,
            'categories' => $this->categories(),
        ]);
    }

    public function update(UpdateGalleryItemRequest $request, GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->update([
            ...$request->safe()->except(['image']),
            'image' => $this->syncImage($request, 'image', 'gallery', $galleryItem->image),
        ]);

        return redirect()->route('admin.gallery.index')->with('status', 'Foto berhasil diperbarui.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $this->deleteImage($galleryItem->image);
        $galleryItem->delete();

        return back()->with('status', 'Foto berhasil dihapus.');
    }

    /**
     * @return list<string>
     */
    private function categories(): array
    {
        return GalleryItem::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category')->all();
    }
}
