<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductCatalogController extends Controller
{
    public function index()
    {
        $produk = Product::where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('produk.index', compact('produk'));
    }
}