<?php

namespace App\Models;

use App\Concerns\HasTranslations;
use App\Enums\PublishStatus;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property array<string, string|null> $title
 * @property string $slug
 * @property int|null $client_id
 * @property string $category
 * @property int|null $year
 * @property string|null $period
 * @property array<string, string|null>|null $summary
 * @property array<string, string|null>|null $body
 * @property string|null $cover_image
 * @property string|null $amount
 * @property bool $show_amount
 * @property bool $is_featured
 * @property PublishStatus $status
 * @property int $sort_order
 * @property-read Client|null $client
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'slug', 'client_id', 'category', 'year', 'period', 'summary', 'body', 'cover_image', 'amount', 'show_amount', 'is_featured', 'status', 'sort_order'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasTranslations;

    /**
     * Categories used to filter the portfolio.
     *
     * @var array<string, string>
     */
    public const array CATEGORIES = [
        'web-portal' => 'Web Portal',
        'mis' => 'MIS',
        'mobile-app' => 'Mobile App',
        'website' => 'Website',
        'documentary' => 'Documentary',
        'research-planning' => 'Research / Planning',
        'dpr' => 'DPR',
        'training' => 'Training',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => 'array',
            'summary' => 'array',
            'body' => 'array',
            'amount' => 'decimal:2',
            'show_amount' => 'boolean',
            'is_featured' => 'boolean',
            'status' => PublishStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', PublishStatus::Published);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
