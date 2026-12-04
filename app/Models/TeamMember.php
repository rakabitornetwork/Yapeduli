<?php

namespace App\Models;

use App\Models\Concerns\HasPublicImage;
use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'position', 'group', 'bio', 'photo', 'sort_order', 'is_active'])]
class TeamMember extends Model
{
    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory, HasPublicImage;

    /**
     * Organ groups, in display order.
     *
     * @var array<string, string>
     */
    public const GROUPS = [
        'pembina' => 'Dewan Pembina',
        'pengawas' => 'Pengawas',
        'pengurus' => 'Pengurus Inti',
        'divisi' => 'Bidang / Divisi',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    #[Scope]
    protected function visible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->publicImageUrl($this->photo));
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $words = collect(explode(' ', Str::of($this->name)->replaceMatches('/^(H\.|Hj\.|Dr\.|Ir\.)\s*/i', '')->trim()->toString()))
                ->filter();

            return Str::upper($words->take(2)->map(fn (string $word): string => Str::substr($word, 0, 1))->implode(''));
        });
    }

    protected function groupLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::GROUPS[$this->group] ?? Str::headline($this->group));
    }
}
