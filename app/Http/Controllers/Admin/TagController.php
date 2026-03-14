<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function index(): Response
    {
        $tags = Tag::query()
            ->withCount('posts')
            ->orderBy('name')
            ->paginate(12);

        return Inertia::render('admin/tags/index', [
            'tags' => $tags,
        ]);
    }

    public function create(): Response
    {
        return $this->index();
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $name = $request->validated()['name'];

        Tag::query()->create([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Etiqueta creada correctamente.');
    }

    public function edit(Tag $tag): Response
    {
        return $this->index();
    }

    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $name = $request->validated()['name'];

        $tag->update([
            'name' => $name,
            'slug' => Str::slug($name),
        ]);

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Etiqueta actualizada correctamente.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Etiqueta eliminada correctamente.');
    }
}
