<?php

namespace App\Cms\Blocks;

use App\Cms\Fields\Field;
use App\Cms\Fields\Schema;

/**
 * A reusable page section that editors can add, reorder and configure in the page builder.
 */
abstract class Block
{
    abstract public function type(): string;

    abstract public function label(): string;

    abstract public function description(): string;

    /**
     * Icon name shown in the admin block library.
     */
    abstract public function icon(): string;

    /**
     * @return list<Field>
     */
    abstract public function fields(): array;

    /**
     * Load collection data the block needs at render time (projects, posts, brands...).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function resolve(array $data): array
    {
        return [];
    }

    /**
     * Presentation settings shared by every block.
     *
     * @return list<Field>
     */
    public static function settingsFields(): array
    {
        return [
            Field::text('anchor')
                ->label('Anchor ID')
                ->max(60)
                ->help('Lets menu links jump to this section, e.g. "services" for /#services.')
                ->half(),
            Field::select('background', [
                'white' => 'White',
                'soft' => 'Soft tint',
                'primary' => 'Primary colour',
                'dark' => 'Dark',
            ])->default('white')->required()->half(),
            Field::select('spacing', [
                'none' => 'None',
                'sm' => 'Small',
                'md' => 'Medium',
                'lg' => 'Large',
            ])->default('md')->required()->half(),
            Field::toggle('hide_on_mobile')->label('Hide on mobile')->half(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type(),
            'label' => $this->label(),
            'description' => $this->description(),
            'icon' => $this->icon(),
            'fields' => Schema::toArray($this->fields()),
            'defaults' => Schema::defaults($this->fields()),
            'settingsDefaults' => Schema::defaults(static::settingsFields()),
        ];
    }

    /**
     * Eyebrow, title and subtitle fields used by most section blocks.
     *
     * @return list<Field>
     */
    protected function headingFields(bool $titleRequired = true): array
    {
        return [
            Field::text('eyebrow')->translatable()->help('Small label shown above the title.'),
            Field::text('title')->translatable()->required($titleRequired),
            Field::textarea('subtitle', 2)->translatable(),
        ];
    }

    /**
     * Label and link fields for a call-to-action button.
     *
     * @return list<Field>
     */
    protected function ctaFields(string $prefix, string $label): array
    {
        return [
            Field::text("{$prefix}_label")->label("{$label} label")->translatable()->half(),
            Field::url("{$prefix}_url")->label("{$label} link")->half(),
        ];
    }
}
