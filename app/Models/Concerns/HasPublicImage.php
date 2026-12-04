<?php

namespace App\Models\Concerns;

trait HasPublicImage
{
    /**
     * Resolve a path stored on the public disk into a URL on the current host (via the storage symlink).
     */
    protected function publicImageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
