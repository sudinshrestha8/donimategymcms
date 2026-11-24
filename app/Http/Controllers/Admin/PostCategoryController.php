<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PostCategoryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate(['name' => ['required', 'string', 'max:80']]);

        $name = $request->string('name')->squish()->toString();
        $slug = Str::slug($name);

        if ($slug === '' || $slug === 'all') {
            throw ValidationException::withMessages(['name' => __('Choose a category name other than “All” that can form a URL-friendly label.')]);
        }

        $category = PostCategory::query()->createOrFirst(['slug' => $slug], ['name' => $name]);

        if (! $category->wasRecentlyCreated) {
            throw ValidationException::withMessages(['name' => __('A category with a similar name already exists.')]);
        }

        return response()->json(['value' => $category->slug, 'label' => $category->name], 201);
    }
}
