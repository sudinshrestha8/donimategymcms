<?php

namespace App\Models;

use App\Enums\ClientType;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string|null $short_name
 * @property string|null $logo
 * @property ClientType $type
 * @property string|null $website
 * @property bool $is_visible
 * @property bool $permission_confirmed
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'short_name', 'logo', 'type', 'website', 'is_visible', 'permission_confirmed', 'sort_order'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ClientType::class,
            'is_visible' => 'boolean',
            'permission_confirmed' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Clients the company may publicly display: visible and with confirmed permission.
     *
     * @param  Builder<Client>  $query
     */
    #[Scope]
    protected function showcased(Builder $query): void
    {
        $query->where('is_visible', true)
            ->where('permission_confirmed', true)
            ->orderBy('sort_order');
    }
}
