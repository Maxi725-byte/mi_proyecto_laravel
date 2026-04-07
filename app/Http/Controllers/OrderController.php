<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::all();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request) {
        Order::create([
            'invoice_number' => $request->invoice_number,
            'status' => 'proceso',
            'user_id' => null // No pide usuario
        ]);
        return back();
    }

    public function updateStatus(Request $request, Order $order) {
        $order->status = $request->status;
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('public/evidencias');
            $order->evidence_path = str_replace('public/', '', $path);
        }
        $order->save();
        return back();
    }

    public function searchForm() { return view('home'); }

    public function search(Request $request) {
        $order = Order::where('invoice_number', $request->invoice_number)->first();
        return view('home', compact('order'));
    }
    public function destroy(Order $order) {
    $order->delete(); // Esto hace el borrado lógico (SoftDelete)
    return back();
}
}