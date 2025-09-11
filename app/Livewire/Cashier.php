<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Cashier extends Component
{
    public $search = '';
    public $category = '';
    public $products = [];
    public $types = [];

    public $cart = [];
    public $total = 0;



    public $payment = 0;

    public function mount()
    {
        $this->types = ProductType::all();
        $this->loadProducts();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function updatedCategory()
    {
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $query = Product::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        } 

        if ($this->category) {
            $query->where('product_type_id', $this->category);
        }

        $this->products = $query->get();
    }

    public function addToCart($productId)
    {
        $product = Product::findOrFail($productId);

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }

        $this->updateTotal();
    }

    public function minusFormCart($productId)
    {
        if(isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']--;
        }
        
        if($this->cart[$productId]['quantity'] <= 0) {
            unset($this->cart[$productId]);
        }

        $this->updateTotal();
    }

    public function removeFromCart($productId)
    {
        if (isset($this->cart[$productId])) {
            unset($this->cart[$productId]);
        }
        $this->updateTotal();
    }

    public function updateTotal()
    {
        $this->total = collect($this->cart)->sum(function ( $item) {
            return $item['price'] * $item['quantity'];
        });
    }


    public function processTransaction()
    {
        //cek untuk total pembayaran
        if ($this->payment < $this->total) {
            session()->flash('error', 'Pembayaran kurang!');
            return;
        }

        //cek apakah ada barang yang di pilih
        if (empty($this->cart)) {
            session()->flash('error', 'Tidak ada product yang di pilih');
            return;
        }

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_date' => Carbon::now(),
                'total' => $this->total,
                'payment' => $this->payment,
                'change' => $this->payment - $this->total,
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // update stok
                $product = Product::find($item['id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();

            // reset keranjang
            $this->cart = [];
            $this->total = 0;
            $this->payment = 0;

            session()->flash('success', 'Transaksi berhasil! Kembalian: Rp ' . number_format($order->change, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.cashier', [
            'prod' => $this->products,
            'types' => $this->types,
            'cart' => $this->cart,
            'total' => $this->total,
            'payment' => $this->payment,
        ]);
    }
}
