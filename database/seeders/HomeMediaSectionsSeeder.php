<?php

namespace Database\Seeders;

use App\Cms\BlockRegistry;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeMediaSectionsSeeder extends Seeder
{
    public function run(BlockRegistry $registry): void
    {
        DB::transaction(function () use ($registry): void {
            $home = Page::query()->where('slug', Page::HOME_SLUG)->lockForUpdate()->first();

            if ($home === null) {
                return;
            }

            $blocks = $home->blocks;
            $existingTypes = array_column($blocks, 'type');
            $sections = [];

            foreach (['gallery', 'staff', 'video'] as $type) {
                $block = $registry->find($type);

                if ($block === null || in_array($type, $existingTypes, true)) {
                    continue;
                }

                $definition = $block->toArray();
                $sections[] = [
                    'id' => (string) Str::uuid(),
                    'type' => $type,
                    'enabled' => true,
                    'settings' => $definition['settingsDefaults'],
                    'data' => [...$definition['defaults'], 'title' => ['en' => $block->label(), 'np' => '']],
                ];
            }

            if ($sections === [] || count($blocks) + count($sections) > Page::MAX_BLOCKS) {
                return;
            }

            $offset = count($blocks);

            if (($blocks[$offset - 1]['type'] ?? null) === 'cta_banner') {
                $offset--;
            }

            array_splice($blocks, $offset, 0, $sections);
            $home->update(['blocks' => $blocks]);
        });
    }
}
