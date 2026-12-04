<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    public const CACHE_KEY = 'site-settings';

    /**
     * Keys whose values are stored as JSON lists.
     *
     * @var list<string>
     */
    public const LIST_KEYS = ['missions', 'values', 'legal_items'];

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    /**
     * All settings as a key => value map.
     *
     * @return array<string, string|null>
     */
    public static function allValues(): array
    {
        return Cache::memo()->rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->pluck('value', 'key')->all(),
        );
    }

    public static function valueOf(string $key, ?string $default = null): ?string
    {
        $value = static::allValues()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    /**
     * Decode a JSON list setting, dropping empty entries.
     *
     * @return array<int, mixed>
     */
    public static function listOf(string $key): array
    {
        $decoded = json_decode((string) static::valueOf($key), true);

        if (! is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, function (mixed $item): bool {
            if (is_array($item)) {
                return collect($item)->filter(fn ($value) => filled($value))->isNotEmpty();
            }

            return filled($item);
        }));
    }

    public static function imageUrl(string $key): ?string
    {
        $path = static::valueOf($key);

        return $path ? asset('storage/'.ltrim($path, '/')) : null;
    }

    public static function isSectionVisible(string $section): bool
    {
        return static::valueOf("section_{$section}_visible", '1') === '1';
    }

    /**
     * Persist many settings at once.
     *
     * @param  array<string, mixed>  $values
     */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $value = json_encode(array_values($value), JSON_UNESCAPED_UNICODE);
            }

            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        static::flushCache();
    }

    public static function flushCache(): void
    {
        Cache::memo()->forget(self::CACHE_KEY);
    }
}
