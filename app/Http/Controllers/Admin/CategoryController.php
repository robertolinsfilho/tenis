<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Collection::query()
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where('title', 'like', $term)->orWhere('handle', 'like', $term);
            })
            ->orderBy('position')
            ->orderBy('title')
            ->paginate(40)
            ->withQueryString();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function show(Collection $category)
    {
        $category->load(['products' => fn ($q) => $q->with('images')->limit(40)]);

        return view('admin.categories.show', ['category' => $category]);
    }

    public function update(Request $request, Collection $category)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'position' => ['nullable', 'integer', 'min:0'],
            'is_home' => ['sometimes', 'boolean'],
        ]);

        $category->update([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'] ?? null,
            'position' => $data['position'] ?? $category->position,
            'is_home' => $request->boolean('is_home'),
        ]);

        return redirect()
            ->route('admin.categories.show', $category)
            ->with('success', 'Categoria salva.');
    }
}
