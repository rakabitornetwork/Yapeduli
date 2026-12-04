<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesImageUploads
{
    /**
     * Store a newly uploaded image (replacing the current one) or remove it on request.
     *
     * Returns the path that should be persisted for the field.
     */
    protected function syncImage(Request $request, string $field, string $directory, ?string $currentPath = null): ?string
    {
        if ($request->hasFile($field)) {
            $this->deleteImage($currentPath);

            return $request->file($field)->store($directory, 'public');
        }

        if ($request->boolean("remove_{$field}")) {
            $this->deleteImage($currentPath);

            return null;
        }

        return $currentPath;
    }

    protected function deleteImage(?string $path): void
    {
        if (filled($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
