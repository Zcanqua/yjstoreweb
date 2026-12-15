<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function index(): View
    {
        $produk = Product::latest()->paginate(15);

        return view('admin.products.index', compact('produk'));
    }

    public function create(): View
    {
        $games = Game::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('games'));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['image'] = isset($data['image'])
            ? $data['image']->store('products', 'public')
            : null;
        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $games = Game::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'games'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validatedData($request);
        $request->validate([
            'remove_image' => ['sometimes', 'boolean'],
        ]);
        $uploadedImage = $data['image'] ?? null;
        $removeImage = $request->boolean('remove_image');

        if ($removeImage && $uploadedImage) {
            return back()->withErrors([
                'image' => 'Pilih unggah foto baru atau hapus foto yang ada, bukan keduanya.',
            ]);
        }

        unset($data['image']);
        $oldImage = $product->image;

        if ($uploadedImage) {
            $data['image'] = $uploadedImage->store('products', 'public');
        } elseif ($removeImage) {
            $data['image'] = null;
        }

        $product->update($data);

        if (($uploadedImage || $removeImage) && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', $removeImage
                ? 'Foto produk dihapus. Tampilan bawaan akan digunakan.'
                : 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $productTypes = $request->input('game_name') === 'Roblox'
            ? ['topup', 'limited']
            : ['topup'];

        return $request->validate([
            'game_name' => ['required', Rule::exists('games', 'name')->where('is_active', true)],
            'product_type' => ['required', Rule::in($productTypes)],
            'product_name' => ['required', 'string', 'max:150'],
            'product_detail' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', File::image()->max(4 * 1024)],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
