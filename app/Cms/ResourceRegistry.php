<?php

namespace App\Cms;

use App\Cms\Resources\BrandResource;
use App\Cms\Resources\ClientResource;
use App\Cms\Resources\PostResource;
use App\Cms\Resources\ProjectResource;
use App\Cms\Resources\Resource;
use Illuminate\Database\Eloquent\Model;

final class ResourceRegistry
{
    /**
     * @var list<class-string<resource<Model>>>
     */
    private const array RESOURCES = [
        ProjectResource::class,
        PostResource::class,
        BrandResource::class,
        ClientResource::class,
    ];

    /** @var array<string, resource<Model>> */
    private array $resources = [];

    public function __construct()
    {
        foreach (self::RESOURCES as $class) {
            $resource = new $class;
            $this->resources[$resource->key()] = $resource;
        }
    }

    /**
     * @return resource<Model>|null
     */
    public function find(string $key): ?Resource
    {
        return $this->resources[$key] ?? null;
    }

    /**
     * @return array<string, resource<Model>>
     */
    public function all(): array
    {
        return $this->resources;
    }
}
