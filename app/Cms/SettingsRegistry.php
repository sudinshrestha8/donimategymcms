<?php

namespace App\Cms;

use App\Cms\Fields\Schema;
use App\Cms\Settings\FooterSettings;
use App\Cms\Settings\NavigationSettings;
use App\Cms\Settings\SettingsGroup;
use App\Cms\Settings\SiteSettings;
use App\Cms\Settings\ThemeSettings;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

final class SettingsRegistry
{
    /**
     * @var list<class-string<SettingsGroup>>
     */
    private const array GROUPS = [
        SiteSettings::class,
        ThemeSettings::class,
        NavigationSettings::class,
        FooterSettings::class,
    ];

    /** @var array<string, SettingsGroup> */
    private array $groups = [];

    public function __construct()
    {
        foreach (self::GROUPS as $class) {
            $group = new $class;
            $this->groups[$group->key()] = $group;
        }
    }

    public function find(string $key): ?SettingsGroup
    {
        return $this->groups[$key] ?? null;
    }

    /**
     * @return array<string, SettingsGroup>
     */
    public function all(): array
    {
        return $this->groups;
    }

    /**
     * Stored values merged over the schema defaults, cached until the group is saved again.
     *
     * @return array<string, mixed>
     */
    public function values(string $key): array
    {
        $group = $this->find($key);

        if ($group === null) {
            return [];
        }

        $stored = Cache::rememberForever(
            $this->cacheKey($key),
            fn (): array => Setting::query()->where('group', $key)->first()?->data ?? [],
        );

        return [...Schema::defaults($group->fields()), ...$stored];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function save(string $key, array $data): void
    {
        Setting::query()->updateOrCreate(['group' => $key], ['data' => $data]);

        Cache::forget($this->cacheKey($key));
    }

    private function cacheKey(string $key): string
    {
        return "cms.settings.{$key}";
    }
}
