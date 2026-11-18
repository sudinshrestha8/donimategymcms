<?php

namespace App\Cms\Settings;

use App\Cms\Fields\Field;
use App\Cms\Fields\Schema;

/**
 * A named group of global values that editors manage on one settings screen.
 */
abstract class SettingsGroup
{
    abstract public function key(): string;

    abstract public function label(): string;

    abstract public function description(): string;

    /**
     * @return list<Field>
     */
    abstract public function fields(): array;

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key(),
            'label' => $this->label(),
            'description' => $this->description(),
            'fields' => Schema::toArray($this->fields()),
        ];
    }
}
