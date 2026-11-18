<?php

namespace App\Http\Controllers\Admin;

use App\Cms\Fields\Schema;
use App\Cms\ResourceRegistry;
use App\Cms\Resources\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Generic list/create/edit/delete screens for every collection registered in the ResourceRegistry.
 */
class ResourceController extends Controller
{
    public function __construct(private ResourceRegistry $resources) {}

    public function index(Request $request, string $collection): Response
    {
        $resource = $this->resource($collection);
        $search = trim($request->string('search')->toString());

        $records = $resource->query()
            ->when($search !== '', fn ($query) => $resource->search($query, $search))
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Model $record): array => $resource->row($record));

        return Inertia::render('admin/resources/Index', [
            'resource' => $resource->toArray(),
            'columns' => $resource->columns(),
            'records' => $records,
            'filters' => ['search' => $search],
        ]);
    }

    public function create(string $collection): Response
    {
        $resource = $this->resource($collection);

        return $this->form($resource, null);
    }

    public function store(Request $request, string $collection): RedirectResponse
    {
        $resource = $this->resource($collection);
        $record = new ($resource->model());

        $resource->fill($record, $request->validate($resource->rules(), [], $resource->attributes()));
        $record->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':item created.', ['item' => $resource->singularLabel()])]);

        return to_route('admin.collections.edit', [$collection, $record->getKey()]);
    }

    public function edit(string $collection, int $record): Response
    {
        $resource = $this->resource($collection);

        return $this->form($resource, $resource->model()::query()->findOrFail($record));
    }

    public function update(Request $request, string $collection, int $record): RedirectResponse
    {
        $resource = $this->resource($collection);
        $model = $resource->model()::query()->findOrFail($record);

        $resource->fill($model, $request->validate($resource->rules($model), [], $resource->attributes()));
        $model->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':item saved.', ['item' => $resource->singularLabel()])]);

        return to_route('admin.collections.edit', [$collection, $model->getKey()]);
    }

    public function destroy(string $collection, int $record): RedirectResponse
    {
        $resource = $this->resource($collection);

        $resource->model()::query()->findOrFail($record)->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __(':item deleted.', ['item' => $resource->singularLabel()])]);

        return to_route('admin.collections.index', $collection);
    }

    /**
     * @param  resource<Model>  $resource
     */
    private function form(Resource $resource, ?Model $record): Response
    {
        return Inertia::render('admin/resources/Form', [
            'resource' => $resource->toArray(),
            'fields' => Schema::toArray($resource->fields()),
            'record' => $record === null ? null : [
                'id' => $record->getKey(),
                'public_url' => $resource->publicUrl($record),
            ],
            'values' => $resource->formData($record),
        ]);
    }

    /**
     * @return resource<Model>
     */
    private function resource(string $key): Resource
    {
        return $this->resources->find($key) ?? abort(404);
    }
}
