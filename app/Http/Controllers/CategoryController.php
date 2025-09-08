<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use App\Models\ProductTypes;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //ambil data di database
        $data = ProductType::latest()->select('id', 'name', 'created_at')->get();

        //mengembalikan data ke view
        return view('admin.manajementCategory.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {

        ProductType::create([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Category berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //ambil data dari tabel yang sesuai dengan id yang di kirim
        $data = ProductType::findOrFail($id);

        //hapus data
        $data->delete();

        //kembali ke halaman 
        return back()->with('success', 'Data berhasil dihapus!');

    }
}
