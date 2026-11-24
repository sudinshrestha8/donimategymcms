<?php

namespace App\Cms;

use App\Cms\Blocks\Block;
use App\Cms\Blocks\BrandCardsBlock;
use App\Cms\Blocks\ClientLogosBlock;
use App\Cms\Blocks\CtaBannerBlock;
use App\Cms\Blocks\FeatureCardsBlock;
use App\Cms\Blocks\FeatureGridBlock;
use App\Cms\Blocks\GalleryBlock;
use App\Cms\Blocks\HeroBlock;
use App\Cms\Blocks\ImageTextBlock;
use App\Cms\Blocks\NewsFeedBlock;
use App\Cms\Blocks\PageHeaderBlock;
use App\Cms\Blocks\ProjectShowcaseBlock;
use App\Cms\Blocks\RichTextBlock;
use App\Cms\Blocks\StaffBlock;
use App\Cms\Blocks\StatsBlock;
use App\Cms\Blocks\VideoBlock;
use App\Cms\Fields\Schema;

final class BlockRegistry
{
    /**
     * @var list<class-string<Block>>
     */
    private const array BLOCKS = [
        HeroBlock::class,
        PageHeaderBlock::class,
        FeatureCardsBlock::class,
        ImageTextBlock::class,
        BrandCardsBlock::class,
        StatsBlock::class,
        ProjectShowcaseBlock::class,
        FeatureGridBlock::class,
        ClientLogosBlock::class,
        NewsFeedBlock::class,
        GalleryBlock::class,
        StaffBlock::class,
        VideoBlock::class,
        CtaBannerBlock::class,
        RichTextBlock::class,
    ];

    /** @var array<string, Block> */
    private array $blocks = [];

    public function __construct()
    {
        foreach (self::BLOCKS as $class) {
            $block = new $class;
            $this->blocks[$block->type()] = $block;
        }
    }

    public function find(string $type): ?Block
    {
        return $this->blocks[$type] ?? null;
    }

    /**
     * @return list<string>
     */
    public function types(): array
    {
        return array_keys($this->blocks);
    }

    /**
     * Block definitions for the admin page builder.
     *
     * @return list<array<string, mixed>>
     */
    public function definitions(): array
    {
        return array_values(array_map(fn (Block $block): array => $block->toArray(), $this->blocks));
    }

    /**
     * Prepare stored blocks for the public site: drop disabled or unknown blocks,
     * fill in defaults for newly added fields and load the collection data each block needs.
     *
     * @param  list<array<string, mixed>>  $blocks
     * @return list<array<string, mixed>>
     */
    public function render(array $blocks): array
    {
        $settingsDefaults = Schema::defaults(Block::settingsFields());
        $rendered = [];

        foreach ($blocks as $stored) {
            $block = $this->find((string) ($stored['type'] ?? ''));

            if ($block === null || ! ($stored['enabled'] ?? true)) {
                continue;
            }

            $data = [...Schema::defaults($block->fields()), ...($stored['data'] ?? [])];

            $rendered[] = [
                'id' => $stored['id'] ?? null,
                'type' => $block->type(),
                'settings' => [...$settingsDefaults, ...($stored['settings'] ?? [])],
                'data' => $data,
                'resolved' => $block->resolve($data),
            ];
        }

        return $rendered;
    }

    /**
     * Validation rules for a submitted list of blocks, using each block's own schema.
     *
     * @param  array<int, mixed>  $blocks
     * @return array<string, list<mixed>>
     */
    public function rules(array $blocks, string $prefix = 'blocks'): array
    {
        $rules = [];

        foreach ($blocks as $index => $submitted) {
            $block = is_array($submitted) ? $this->find((string) ($submitted['type'] ?? '')) : null;

            if ($block === null) {
                continue;
            }

            $rules = [
                ...$rules,
                ...Schema::rules($block->fields(), "{$prefix}.{$index}.data"),
                ...Schema::rules(Block::settingsFields(), "{$prefix}.{$index}.settings"),
            ];
        }

        return $rules;
    }

    /**
     * @param  array<int, mixed>  $blocks
     * @return array<string, string>
     */
    public function attributes(array $blocks, string $prefix = 'blocks'): array
    {
        $attributes = [];

        foreach ($blocks as $index => $submitted) {
            $block = is_array($submitted) ? $this->find((string) ($submitted['type'] ?? '')) : null;

            if ($block === null) {
                continue;
            }

            $attributes = [
                ...$attributes,
                ...Schema::attributes($block->fields(), "{$prefix}.{$index}.data"),
                ...Schema::attributes(Block::settingsFields(), "{$prefix}.{$index}.settings"),
            ];
        }

        return $attributes;
    }
}
