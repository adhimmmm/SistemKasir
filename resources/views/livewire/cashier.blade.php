<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Produk -->
    <div class="lg:col-span-2 bg-white shadow rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <input type="text" wire:model.live="search" class="px-4 py-2 border rounded-lg w-full md:w-1/2"
                placeholder="Cari produk...">

            <select wire:model.live="category" class="px-4 py-2 border rounded-lg">
                <option value="">Semua Kategori</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach ($products as $product)
                <div class="bg-gray-200 rounded-xl shadow hover:shadow-lg transition overflow-hidden">
                    <img src="{{ isset($product->image) && $product->image ? asset('storage/' . $product->image) : asset('storage/products/noimage.png') }}"
                        alt="{{ $product->name }}" class="h-40 w-full object-cover">
                    <div class="p-4 text-center">
                        <h4 class="font-semibold text-gray-800">{{ $product->name }}</h4>
                        <p class="text-sm text-green-700 mb-2">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <button wire:click="addToCart({{ $product->id }})"
                            class="bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm w-full">
                            Tambah
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Keranjang -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-700">Keranjang Belanja</h3>

        @if (session('success'))
            <div class="mb-3 p-2 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-3 p-2 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
        @endif

        <ul class="space-y-2 mb-4">
            @forelse($cart as $item)
                <li class="flex justify-between items-center bg-gray-100 p-2 rounded">
                    <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                    <div class="flex items-center gap-2">
                        <button wire:click="minusFormCart({{ $item['id'] }})"
                            class="text-red-600 hover:text-red-800 font-semibold">➖</button>
                        <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        <button wire:click="removeFromCart({{ $item['id'] }})"
                            class="text-red-600 hover:text-red-800">✖</button>
                    </div>
                </li>
            @empty
                <li class="text-gray-500 text-sm">Keranjang kosong</li>
            @endforelse
        </ul>

        <div class="flex justify-between font-bold text-gray-700 border-t pt-2 mb-3">
            <span>Total:</span>
            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <div class="mb-3">
            <label class="block text-sm font-medium text-gray-600">Pembayaran</label>
            <input type="number" wire:model="payment"
                class="mt-1 w-full rounded border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </div>

        <button wire:click="processTransaction"
            class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded w-full">
            Proses Transaksi
        </button>
    </div>
</div>
