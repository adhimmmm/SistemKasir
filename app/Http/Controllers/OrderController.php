<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        //ambil semua data yang ada di tabel orders dan order_items
        $orders = Order::latest()->get();


        return view('admin.manajementOrder.index', compact('orders'));
    }

    public function show(string $id) {

        $order = Order::with('order_items.product')->findOrFail($id);


        return view('admin.manajementOrder.detail', compact('order'));
    }
}
