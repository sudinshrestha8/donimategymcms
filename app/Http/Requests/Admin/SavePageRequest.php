<?php

namespace App\Http\Requests\Admin;

use App\Cms\BlockRegistry;
use App\Enums\PublishStatus;
use App\Models\Page;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePageRequest extends FormRequest
{
    /**
     * Paths owned by the application that a CMS page may not take over.
     *
     * @var list<string>
     */
    public const array RESERVED_SLUGS = [
        'admin', 'api', 'dashboard', 'login', 'logout', 'register', 'settings', 'storage',
        'np', 'up', 'user', 'forgot-password', 'reset-password', 'two-factor-challenge', 'email',
    ];

    public function authorize(): bool
    {
        return $this->user()?->can('manage-content') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $registry = app(BlockRegistry::class);
        $blocks = $this->input('blocks');
        $page = $this->route('page');

        return [
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.np' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:120',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::notIn(self::RESERVED_SLUGS),
                Rule::unique('pages', 'slug')->ignore($page instanceof Page ? $page->id : null),
            ],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'array'],
            'seo.title.en' => ['nullable', 'string', 'max:70'],
            'seo.title.np' => ['nullable', 'string', 'max:70'],
            'seo.description' => ['nullable', 'array'],
            'seo.description.en' => ['nullable', 'string', 'max:300'],
            'seo.description.np' => ['nullable', 'string', 'max:300'],
            'blocks' => ['present', 'array', 'max:'.Page::MAX_BLOCKS],
            'blocks.*' => ['array'],
            'blocks.*.id' => ['required', 'string', 'max:64'],
            'blocks.*.type' => ['required', 'string', Rule::in($registry->types())],
            'blocks.*.enabled' => ['required', 'boolean'],
            'blocks.*.settings' => ['present', 'array'],
            'blocks.*.data' => ['present', 'array'],
            ...(is_array($blocks) ? $registry->rules($blocks) : []),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $blocks = $this->input('blocks');

        return [
            'title.en' => 'title',
            'seo.title.en' => 'SEO title',
            'seo.description.en' => 'SEO description',
            ...(is_array($blocks) ? app(BlockRegistry::class)->attributes($blocks) : []),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers and single dashes.',
            'slug.not_in' => 'This slug is reserved by the website. Please choose another.',
        ];
    }
}
