<?php

namespace App\Models;

use Database\Factories\PostCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $slug
 * @property string $name
 */
#[Fillable(['slug', 'name'])]
class PostCategory extends Model
{
    /** @use HasFactory<PostCategoryFactory> */
    use HasFactory;

    /**
     * @return array<int|string, string>
     */
    public static function options(): array
    {
        return self::query()->orderBy('id')->pluck('name', 'slug')->all();
    }
}
