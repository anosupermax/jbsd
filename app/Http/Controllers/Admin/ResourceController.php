<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminResources;
use App\Support\MediaUploader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function __construct(private readonly MediaUploader $media) {}

    public function index(Request $request, string $resource): View
    {
        $definition = $this->definition($resource);
        $modelClass = $definition['model'];

        $query = $modelClass::query();

        $term = trim($request->string('q')->toString());

        if ($term !== '') {
            $query->where(function ($query) use ($term, $definition) {
                foreach ($definition['search'] as $column) {
                    $query->orWhere($column, 'like', '%'.$term.'%');
                }
            });
        }

        $items = $query
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.resources.index', [
            'resource' => $resource,
            'definition' => $definition,
            'items' => $items,
            'term' => $term,
        ]);
    }

    public function create(string $resource): View
    {
        $definition = $this->definition($resource);

        return view('admin.resources.edit', [
            'resource' => $resource,
            'definition' => $definition,
            'item' => new $definition['model'],
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $definition = $this->definition($resource);
        $model = new $definition['model'];

        return $this->persist($request, $resource, $definition, $model, true);
    }

    public function edit(string $resource, int $id): View
    {
        $definition = $this->definition($resource);
        $item = $definition['model']::findOrFail($id);

        return view('admin.resources.edit', [
            'resource' => $resource,
            'definition' => $definition,
            'item' => $item,
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $definition = $this->definition($resource);
        $model = $definition['model']::findOrFail($id);

        return $this->persist($request, $resource, $definition, $model, false);
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $definition = $this->definition($resource);
        $model = $definition['model']::findOrFail($id);

        foreach ($definition['fields'] as $field) {
            if (in_array($field['type'], ['image', 'video'], true)) {
                $this->media->remove($model->{$field['key']});
            } elseif ($field['type'] === 'pdf') {
                $this->media->removePrivate($model->{$field['key']});
            }
        }

        $model->delete();

        return redirect()
            ->route('admin.resources.index', $resource)
            ->with('status', $definition['singular'].' deleted.');
    }

    /**
     * @param  array<string, mixed>  $definition
     */
    private function persist(
        Request $request,
        string $resource,
        array $definition,
        Model $model,
        bool $creating,
    ): RedirectResponse {
        $rules = [];

        foreach ($definition['fields'] as $field) {
            if ($field['type'] === 'checkbox') {
                continue;
            }

            $rules[$field['key']] = AdminResources::fieldRules($field, $creating);
        }

        $request->validate($rules);

        $titleField = AdminResources::titleField($definition);

        foreach ($definition['fields'] as $field) {
            $key = $field['key'];
            $type = $field['type'];

            if ($type === 'checkbox') {
                $model->{$key} = $request->boolean($key);
                continue;
            }

            if ($type === 'pdf') {
                if ($request->hasFile($key)) {
                    $path = $this->media->storePrivate($request->file($key));
                    $this->media->removePrivate($model->{$key});
                    $model->{$key} = $path;
                } elseif ($request->boolean('remove_'.$key)) {
                    $this->media->removePrivate($model->{$key});
                    $model->{$key} = null;
                }

                continue;
            }

            if ($type === 'image' || $type === 'video') {
                if ($request->hasFile($key)) {
                    $path = $this->media->store($request->file($key));
                    $this->media->remove($model->{$key});
                    $model->{$key} = $path;
                } elseif ($request->boolean('remove_'.$key)) {
                    $this->media->remove($model->{$key});
                    $model->{$key} = null;
                }

                continue;
            }

            if ($type === 'lines') {
                $raw = (string) $request->input($key, '');
                $model->{$key} = array_values(array_filter(array_map(
                    'trim',
                    preg_split('/\r\n|\r|\n/', $raw) ?: [],
                )));

                continue;
            }

            if ($type === 'number') {
                $model->{$key} = (int) $request->input($key, 0);

                continue;
            }

            if ($type === 'slug') {
                continue;
            }

            $value = $request->input($key);
            $model->{$key} = is_string($value) && trim($value) === '' ? null : $value;
        }

        $hasSlug = collect($definition['fields'])->contains('key', 'slug');

        if ($hasSlug) {
            $base = AdminResources::slugify(
                (string) ($request->input('slug') ?: $model->{$titleField}) ?: $resource,
            );

            $slug = $base;
            $suffix = 2;

            while ($model->newQuery()
                ->where('slug', $slug)
                ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                ->exists()
            ) {
                $slug = $base.'-'.$suffix++;
            }

            $model->slug = $slug;
        }

        $model->save();

        return redirect()
            ->route('admin.resources.index', $resource)
            ->with('status', $creating ? $definition['singular'].' created.' : $definition['singular'].' updated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function definition(string $resource): array
    {
        $definition = AdminResources::get($resource);

        abort_unless($definition, 404);

        return $definition;
    }
}
