<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🧾 Detail Pesanan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-gray-800">Ringkasan Pesanan</h3>
                            <p class="text-sm text-gray-900 mt-1">Tanggal Pesanan: {{ $order->order_date }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-800 font-medium">Total Pembayaran</p>
                            <p class="text-3xl font-bold text-green-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-b border-gray-200">
                    <h4 class="text-xl font-bold text-gray-800 mb-4">Daftar Produk</h4>                               
                    <div class="overflow-x-auto">
                        <table class="min-w-full leading-normal">
                            <thead>
                                <tr>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Produk
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Harga
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Jumlah
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->order_items as $data )                                  
                                <tr class="bg-white hover:bg-gray-50 transition-colors">
                                    <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">{{ $data->product->name }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">Rp {{ number_format($data->price) }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">{{ $data->quantity }}</p>
                                    </td>
                                    <td class="px-5 py-5 border-b border-gray-200 text-sm">
                                        <p class="text-gray-900 whitespace-no-wrap">Rp {{ number_format($data->subtotal, 0, ',', '.' ) }}</p>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-6">
                    <h4 class="text-xl font-bold text-gray-800 mb-4">Detail Pembayaran</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Belanja:</span>
                            <span class="font-medium text-gray-800">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Jumlah Pembayaran:</span>
                            <span class="font-medium text-gray-800">Rp {{ number_format($order->payment, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg border-t pt-2">
                            <span class="text-gray-800">Kembalian:</span>
                            <span class="text-green-600">Rp {{ number_format($order->change, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="mt-8 text-center">
                <a onclick="history.back()" class="cursor-pointer bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg shadow-md transition-colors">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>