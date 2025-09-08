<x-app-layout>
    {{--  Tampilan untuk pesan Gagal start  --}}
    <div class="max-w-7xl mx-auto bg-white p-8 shadow-lg rounded-xl mt-10">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-700">➕ Edit Produk</h2>
            <a href="{{ route('manajementCategory.create') }}"  
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow">
                    Add Category
                </a>
        </div>
    {{--  Tampilan untuk pesan Gagal end  --}}

        {{--  Untuk menampilkan pesan error menambahkan data start  --}}
        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show"
                class="flex justify-center items-center m-1 font-medium py-1 px-2 rounded-md text-red-700 bg-red-100 border border-red-300 ">
                <div class="text-xl font-normal  max-w-full flex-initial">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
                <div @click="show = false" class="flex flex-auto flex-row-reverse">
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="feather feather-x cursor-pointer hover:text-red-400 rounded-full w-5 h-5 ml-2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </div>
                </div>
            </div>
        @endif
        {{--  Untuk menampilkan pesan error menambahkan data end  --}}

        {{--  form untuk mengisi data product start  --}}
        <form action="{{ route('manajementProduct.update', $data->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

                
            <!-- Nama Produk -->
            <div>
                <label class="block text-gray-700 font-medium">Nama Produk</label>
                <input type="text" name="name" placeholder="Masukkan nama produk" required
                    value="{{ $data->name }}" autocomplete="off"
                    class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
            </div>

            <!-- Harga & Stok -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-medium">Harga</label>
                    <input type="number" name="price" placeholder="Rp" required value="{{ $data->price }}"
                        class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium">Stok</label>
                    <input type="number" name="stock" placeholder="Jumlah stok" required
                        value="{{ $data->stock }}"
                        class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
                </div>
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-gray-700 font-medium">Kategori</label>
                <select name="product_type_id" required
                    class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
                    @foreach ($category as $type)
                    <option value="{{$type->id }}"   {{ $type->id == $data->product_types_id ? 'selected' : ''}}>
                        {{ $type->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-gray-700 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" placeholder="Tuliskan deskripsi produk jika tidak menulis apa-apa maka description tidak akan berubah"
                    value="{{ $data->description }}"
                    class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"></textarea>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-gray-700 font-medium">Upload Gambar</label>
                <input type="file" name="image"
                    class="w-full mt-2 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-3">
                <button type="reset" onclick="history.back()"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 rounded-lg shadow">
                    Batal
                </button>
                <button type="submit"
                    class="flex items-center bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg shadow">
                    Edit Produk
                </button>
            </div>
        </form>
        {{--  form untuk mengisi data product end  --}}
    </div>
</x-app-layout>
