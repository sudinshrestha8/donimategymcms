<?php

namespace App\Models;

use App\Concerns\HasTranslations;
use App\Enums\PublishStatus;
use Database\Factories\PostFactory;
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
 * @property string $category
 * @property array<string, string|null>|null $excerpt
 * @property array<string, string|null>|null $body
 * @property string|null $cover_image
 * @property bool $is_featured
 * @property PublishStatus $status
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'slug', 'category', 'excerpt', 'body', 'cover_image', 'is_featured', 'status', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasTranslations;

    /**
     * @var array<string, string>
     */
    public const array CATEGORIES = [
        'announcement' => 'Announcement',
        'training' => 'Training',
        'project' => 'Project',
        'admission' => 'Admission',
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
            'excerpt' => 'array',
            'body' => 'array',
            'is_featured' => 'boolean',
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }

    /**
     * Posts that are published and whose publish date has arrived.
     *
     * @param  Builder<Post>  $query
     */
    #[Scope]
    protected function live(Builder $query): void
    {
        $query->where('status', PublishStatus::Published)
            ->where('published_at', '<=', now())
            ->latest('published_at');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
