<?php

namespace App\Models;

use App\Concerns\HasTranslations;
use App\Enums\PublishStatus;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property array<string, string|null> $title
 * @property string $slug
 * @property list<array{id: string, type: string, enabled: bool, settings: array<string, mixed>, data: array<string, mixed>}> $blocks
 * @property array<string, mixed>|null $seo
 * @property PublishStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'slug', 'blocks', 'seo', 'status'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasTranslations;

    public const string HOME_SLUG = 'home';

    public const int MAX_BLOCKS = 40;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'blocks' => 'array',
            'seo' => 'array',
            'status' => PublishStatus::class,
        ];
    }

    /**
     * @param  Builder<Page>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', PublishStatus::Published);
    }

    public function isHome(): bool
    {
        return $this->slug === self::HOME_SLUG;
    }

    public function publicUrl(): string
    {
        return $this->isHome() ? url('/') : url($this->slug);
    }
}
