<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductTypes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ambil data dari tabel products
        $product = Product::latest()->with('ProductType')->get();
        return view('admin.manajementProduct.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //mengambil data dari tabel product_type nama dan id nya saja
        $product_type = ProductType::select('id', 'name')->get();
        //mengembalikan view halaman create
        return view('admin.manajementProduct.create', compact('product_type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } else {
            $imagePath = null;
        }

        Product::create([
            'product_type_id' => $request->product_type_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath ?? 'noimage.png',
            'description' => $request->description,
        ]);

        return redirect()->route('manajementProduct.index')->with([
            'success' => 'Produk' .  $request->name . 'berhasil ditambahkan!',
            'error' => 'Produk gagal ditambahkan!',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //untuk menampilkan detail data 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //ambil data yang sama berdasarkan id yang dikirm
        $data = Product::with('ProductType')->find($id);

        //ambil data dari tabel products_types untuk edit category product
        $category = ProductType::select('id', 'name')->get();

        //menampilkan halaman edit berdasarkan data yang sesuai dengan id
        return view('admin.manajementProduct.edit', compact('data', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, string $id)
    {
        //ambil data berdasarkan id
        $product = Product::with('ProductType')->findOrFail($id);

        //default image (ambil dari database)
        $imagePath = $product->image;

        //cek apakah ada file foto yang di upload
        if ($request->hasFile('image')) {
            //hapus gambar yang ada dalam database
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            //simpan gambar baru 
            $imagePath = $request->file('image')->store('products', 'public');
        }

        //update data yang baru
        $product->update([
            'product_type_id' => $request->product_type_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('manajementProduct.index')->with('success', 'Data ' . $product->name . ' Berhasil diperbarui' );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        //cocokan data yang di kirim dengan data yang ada di database
        $data = Product::findOrFail($id);

        //hapus data foto yang ada di dalam storage 
        if($data->image && Storage::disk('public')->exists($data->image)) {
            Storage::disk('public')->delete($data->image);
        }

        //hapus semua data 
        $data->delete();

        return back()->with('success', 'Data berhasil di hapus');
    }
}
