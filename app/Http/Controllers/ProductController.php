<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Menampilkan semua data product
    public function index(): View
    {
        $product = Product::all();

        return view('product.index', [
            "title" => "Product",
            "data" => $product
        ]);
    }

    // Form tambah product
    public function create(): View
    {
        return view('product.create', [
            "title" => "Tambah Data Product",
            "data" => Category::all()
        ]);
    }

    // Simpan data product baru
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            "name" => "required",
            "description" => "nullable",
            "stock" => "required",
            "price" => "required",
            "category_id" => "required"
        ]);

        Product::create($request->all());

        return redirect()
            ->route('produk.index')
            ->with('success', 'Data Produk Berhasil Ditambahkan');
    }

    // Form edit product
    public function edit(Product $produk): View
    {
        return view('product.edit', compact('produk'))->with([
            "title" => "Ubah Data Produk",
            "data" => Category::all()
        ]);
    }

    // Update data product
    public function update(Product $produk, Request $request): RedirectResponse
    {
        $request->validate([
            "name" => "required",
            "description" => "nullable",
            "stock" => "required",
            "price" => "required",
            "category_id" => "required"
        ]);

        $produk->update($request->all());

        return redirect()
            ->route('produk.index')
            ->with('updated', 'Data Produk Berhasil Diubah');
    }

    // Tampilkan data product
    public function show(): View
    {
        $product = Product::all();

        return view('product.show')->with([
            "title" => "Tampil Data Produk",
            "data" => $product
        ]);
    }

    // Hapus data product
    public function destroy($id): RedirectResponse
    {
        Product::where('id', $id)->delete();

        return redirect()
            ->route('produk.index')
            ->with('deleted', 'Data Produk Berhasil Dihapus');
    }
}