<?php

namespace App\Models;

use App\Concerns\HasTranslations;
use Database\Factories\BrandFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property array<string, string|null> $name
 * @property string $short_name
 * @property string $slug
 * @property array<string, string|null>|null $tagline
 * @property array<string, string|null>|null $description
 * @property string|null $logo
 * @property string|null $icon
 * @property string|null $accent_color
 * @property string|null $url
 * @property int $sort_order
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'short_name', 'slug', 'tagline', 'description', 'logo', 'icon', 'accent_color', 'url', 'sort_order', 'is_active'])]
class Brand extends Model
{
    /** @use HasFactory<BrandFactory> */
    use HasFactory, HasTranslations;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'name' => 'array',
            'tagline' => 'array',
            'description' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Brand>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }
}
