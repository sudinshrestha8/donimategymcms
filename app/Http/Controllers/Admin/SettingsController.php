<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Fields\Schema;
use App\Cms\Settings\SettingsGroup;
use App\Cms\SettingsRegistry;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function __construct(private SettingsRegistry $settings) {}

    public function edit(string $group): Response
    {
        $definition = $this->group($group);

        return Inertia::render('admin/settings/Edit', [
            'group' => $definition->toArray(),
            'values' => $this->settings->values($group),
            'groups' => collect($this->settings->all())->map(fn (SettingsGroup $item): array => [
                'key' => $item->key(),
                'label' => $item->label(),
            ])->values(),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $definition = $this->group($group);

        $validated = $request->validate(
            Schema::rules($definition->fields()),
            [],
            Schema::attributes($definition->fields()),
        );

        $this->settings->save($group, [...Schema::defaults($definition->fields()), ...$validated]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':group saved.', ['group' => $definition->label()])]);

        return to_route('admin.settings.edit', $group);
    }

    private function group(string $key): SettingsGroup
    {
        return $this->settings->find($key) ?? abort(404);
    }
}
