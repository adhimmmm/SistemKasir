<x-app-layout>


    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-700">📦 Product Management</h2>
            <div class="flex space-x-2">
                <a href="{{ route('manajementProduct.create') }}"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow">
                    ➕ Add Product
                </a>
                <a href="{{ route('manajementCategory.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow">
                    ➕ Add Category
                </a>
            </div>
        </div>



        <!-- Filter & Search -->
        <form action="">
        <div class="bg-white rounded-lg shadow p-4 mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-2 w-full md:w-1/2">
                <input type="text" placeholder="🔍 Search product..."
                    class="w-full md:w-2/3 px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300" autocomplete="off">
                <select class="px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300">
                    <option value="">All Categories</option>
                    <option value="food">Food</option>
                    <option value="drink">Drink</option>
                    <option value="other">Other</option>
                </select>
                <button type="reset" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">Reset</button>
            </div>
        </div>
        </form>

        {{--  Tampilan untuk pesan Berhasil dan Gagal  --}}
        @if (session('success'))
            <div x-data="{ open: true }" x-show="open"
                class="flex justify-center items-center m-1 mb-4 font-medium py-1 px-2 rounded-md text-white bg-green-600 border border-green-600 ">
                <div slot="avatar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-check-circle w-5 h-5 mx-2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <div class="text-xl font-normal  max-w-full flex-initial">
                    <div class="py-2">Success
                        <div class="text-sm font-base">{{ session('success') }}<a href="/#"></a></div>
                    </div>
                </div>
                <div class="flex flex-auto flex-row-reverse">
                    <div @click="open = false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="feather feather-x cursor-pointer hover:text-green-400 rounded-full w-5 h-5 ml-2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </div>
                </div>
            </div>
        @endif



        <!-- Table -->
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-200 border-b text-gray-600">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3">Stock</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Image</th>
                        <th class="px-6 py-3">Created_at</th>
                        <th class="px-6 py-3">Updated_at</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($product as $data)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-700 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800 items-center">
                                {{ $data->name }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800 ">Rp
                                {{ number_format($data->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">{{ $data->stock }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $data->ProductType->name ?? 'Tidak ada kategori' }}
                            </td>
                            <td class="px-6 py-4">
                                {{--  //cek apakah ada data Imag  --}}
                                <img src="{{ isset($data->image) && $data->image ? asset('storage/' . $data->image) : asset('storage/noimage.png') }}"
                                    alt="{{ $data->name }}" class="h-12 w-12 rounded-lg object-cover shadow">
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $data->created_at }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $data->updated_at }}
                            </td>
                            <td class="px-6 py-4 text-center flex justify-center gap-2">
                                <a href="{{ route('manajementProduct.edit', $data->id) }}"
                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg shadow text-sm">
                                    Edit
                                </a>



                                <x-confirm-modal>
                                    <x-slot name="title">Konfirmasi Penghapusan</x-slot>
                                    <x-slot name="message">Apakah Anda yakin ingin menghapus data ini? Tindakan ini
                                        tidak dapat dibatalkan.</x-slot>
                                    <x-slot name="buttons">

                                        {{--  form untuk delete start  --}}
                                        <form action="{{ route('manajementProduct.destroy', $data->id) }}",
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                        {{--  form untuk delete start  --}}


                                        <button @click="open = false" type="button"
                                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm-text-sm">
                                            Batal
                                        </button>
                                    </x-slot>
                                    Delete
                                </x-confirm-modal>


                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
