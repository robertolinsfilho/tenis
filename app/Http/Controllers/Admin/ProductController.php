<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = $this->filtered($request)
            ->with(['images', 'variants'])
            ->latest()
            ->paginate((int) $request->input('limit', 20))
            ->withQueryString();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('admin.products.create', [
            'collections' => Collection::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeImageUploads($request);
        $request->merge([
            'handle' => Str::slug((string) ($request->input('handle') ?: $request->input('title'))),
            'price' => Money::parse($request->input('price')),
            'compare_at' => Money::parse($request->input('compare_at')),
        ]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'handle' => ['required', 'string', 'max:255', 'unique:products,handle'],
            'vendor' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at' => ['nullable', 'numeric', 'min:0'],
            'available' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string'],
            'sizes' => ['nullable', 'string', 'max:500'],
            'image_urls' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'max:8192'],
            'collections' => ['nullable', 'array'],
            'collections.*' => ['integer', Rule::exists('collections', 'id')],
        ]);

        $available = $request->boolean('available', true);
        $sizes = $this->parseList($data['sizes'] ?? 'Único');
        $urls = $this->parseUrls($data['image_urls'] ?? '');

        $product = DB::transaction(function () use ($data, $available, $sizes, $urls, $request) {
            $product = Product::query()->create([
                'title' => $data['title'],
                'handle' => $data['handle'],
                'vendor' => $data['vendor'] ?? null,
                'type' => $data['type'] ?? null,
                'price' => $data['price'],
                'compare_at' => $data['compare_at'] ?? null,
                'available' => $available,
                'description' => $data['description'] ?? null,
                'tags' => array_values(array_filter([$data['vendor'] ?? null, $data['type'] ?? null])),
            ]);

            foreach ($sizes as $size) {
                $product->variants()->create([
                    'title' => $size,
                    'price' => $product->price,
                    'compare_at' => $product->compare_at,
                    'available' => $available,
                    'option1' => $size,
                ]);
            }

            $this->attachIncomingImages($request, $product, $urls);

            if (! empty($data['collections'])) {
                $sync = [];
                foreach (array_values($data['collections']) as $index => $id) {
                    $sync[$id] = ['position' => $index];
                }
                $product->collections()->sync($sync);
            }

            return $product;
        });

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Produto criado.');
    }

    public function show(Product $product)
    {
        $product->load(['images', 'variants', 'collections']);

        return view('admin.products.show', ['product' => $product]);
    }

    public function update(Request $request, Product $product)
    {
        $request->merge([
            'handle' => Str::slug((string) $request->input('handle')),
            'price' => Money::parse($request->input('price')),
            'compare_at' => Money::parse($request->input('compare_at')),
        ]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'handle' => ['required', 'string', 'max:255', 'unique:products,handle,'.$product->id],
            'vendor' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_at' => ['nullable', 'numeric', 'min:0'],
            'available' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string'],
            'variants' => ['nullable', 'array'],
            'variants.*.available' => ['sometimes', 'boolean'],
        ]);

        $available = $request->boolean('available');

        $product->update([
            'title' => $data['title'],
            'handle' => $data['handle'],
            'vendor' => $data['vendor'] ?? null,
            'type' => $data['type'] ?? null,
            'price' => $data['price'],
            'compare_at' => $data['compare_at'] ?? null,
            'available' => $available,
            'description' => $data['description'] ?? null,
        ]);

        $product->variants()->update([
            'price' => $product->price,
            'compare_at' => $product->compare_at,
            'available' => $available,
        ]);

        foreach ($request->input('variants', []) as $variantId => $row) {
            $product->variants()->whereKey($variantId)->update([
                'available' => $available && ! empty($row['available']),
            ]);
        }

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Produto salvo.');
    }

    public function storeImages(Request $request, Product $product)
    {
        $this->normalizeImageUploads($request);

        $request->validate([
            'image_urls' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'max:8192'],
        ]);

        $urls = $this->parseUrls($request->input('image_urls'));

        if ($this->uploadedImages($request) === [] && $urls === []) {
            return back()->withErrors(['images' => 'Selecione ao menos uma foto ou informe uma URL.']);
        }

        $this->attachIncomingImages($request, $product, $urls);

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Fotos adicionadas.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);

        $this->deleteStoredFile($image->url);
        $image->delete();

        return redirect()
            ->route('admin.products.show', $product)
            ->with('success', 'Foto removida.');
    }

    public function mass(Request $request)
    {
        $request->merge([
            'price' => Money::parse($request->input('price')),
        ]);

        $data = $request->validate([
            'selected' => ['required_without:apply_to_search', 'array'],
            'selected.*' => ['integer', 'exists:products,id'],
            'mass_action' => ['required', 'in:enable,disable,change_price'],
            'price' => ['required_if:mass_action,change_price', 'nullable', 'numeric', 'min:0'],
            'apply_to_search' => ['sometimes', 'boolean'],
        ], [
            'selected.required_without' => 'Selecione ao menos um produto ou marque para aplicar em toda a busca.',
            'price.required_if' => 'Informe o novo preço.',
        ]);

        $ids = $request->boolean('apply_to_search')
            ? $this->filtered($request)->pluck('id')
            : collect($data['selected'] ?? []);

        if ($ids->isEmpty()) {
            return back()->withErrors(['selected' => 'Nenhum produto encontrado para atualizar.']);
        }

        if ($data['mass_action'] === 'change_price') {
            Product::query()->whereIn('id', $ids)->update([
                'price' => $data['price'],
            ]);
            ProductVariant::query()->whereIn('product_id', $ids)->update([
                'price' => $data['price'],
            ]);
        } else {
            Product::query()->whereIn('id', $ids)->update([
                'available' => $data['mass_action'] === 'enable',
            ]);
        }

        return back()->with('success', $ids->count().' produto(s) atualizado(s).');
    }

    private function filtered(Request $request): Builder
    {
        return Product::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('title', 'like', $term)
                        ->orWhere('handle', 'like', $term)
                        ->orWhere('vendor', 'like', $term);
                });
            })
            ->when($request->filled('id'), fn ($q) => $q->where('id', $request->integer('id')))
            ->when($request->filled('sku'), fn ($q) => $q->where('handle', 'like', '%'.$request->string('sku').'%'))
            ->when($request->filled('name'), fn ($q) => $q->where('title', 'like', '%'.$request->string('name').'%'))
            ->when($request->filled('status'), fn ($q) => $q->where('available', $request->input('status') === 'enabled'))
            ->when($request->filled('price_from'), fn ($q) => $q->where('price', '>=', $request->input('price_from')))
            ->when($request->filled('price_to'), fn ($q) => $q->where('price', '<=', $request->input('price_to')));
    }

    /**
     * @return list<string>
     */
    private function parseList(?string $value): array
    {
        $parts = preg_split('/[\s,;]+/u', (string) $value) ?: [];
        $items = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if ($part !== '' && ! in_array($part, $items, true)) {
                $items[] = $part;
            }
        }

        return $items !== [] ? $items : ['Único'];
    }

    /**
     * @return list<string>
     */
    private function parseUrls(?string $value): array
    {
        $urls = [];

        foreach (preg_split('/\R/u', (string) $value) ?: [] as $line) {
            $line = trim($line);
            if ($line !== '' && filter_var($line, FILTER_VALIDATE_URL)) {
                $urls[] = $line;
            }
        }

        return $urls;
    }

    /**
     * @param  list<string>  $urls
     */
    private function attachIncomingImages(Request $request, Product $product, array $urls = []): void
    {
        $position = (int) $product->images()->max('position');
        $position = $product->images()->exists() ? $position + 1 : 0;

        foreach ($this->storeUploadedImages($request, $product->handle) as $url) {
            $product->images()->create(['url' => $url, 'position' => $position++]);
        }

        foreach ($urls as $url) {
            $product->images()->create(['url' => $url, 'position' => $position++]);
        }
    }

    private function normalizeImageUploads(Request $request): void
    {
        if (! $request->files->has('images')) {
            return;
        }

        $files = $request->file('images');
        if ($files instanceof UploadedFile) {
            $request->files->set('images', [$files]);
        }
    }

    /**
     * @return list<UploadedFile>
     */
    private function uploadedImages(Request $request): array
    {
        $files = $request->file('images', []);

        if ($files instanceof UploadedFile) {
            $files = [$files];
        }

        if (! is_array($files)) {
            return [];
        }

        return array_values(array_filter(
            $files,
            fn ($file) => $file instanceof UploadedFile && $file->isValid()
        ));
    }

    /**
     * @return list<string>
     */
    private function storeUploadedImages(Request $request, string $handle): array
    {
        $urls = [];
        $dir = public_path('images/products');

        if (! is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        foreach ($this->uploadedImages($request) as $index => $file) {
            $name = $handle.'-'.($index + 1).'-'.Str::lower(Str::random(6)).'.'.$file->extension();
            $file->move($dir, $name);
            $urls[] = asset('images/products/'.$name);
        }

        return $urls;
    }

    private function deleteStoredFile(string $url): void
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || ! str_contains($path, '/images/products/')) {
            return;
        }

        $filename = basename($path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return;
        }

        $file = public_path('images/products/'.$filename);
        if (is_file($file)) {
            unlink($file);
        }
    }
}
