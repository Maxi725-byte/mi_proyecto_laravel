<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // 1. Lista de órdenes (de la más reciente a la más antigua)
    public function index() {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    // 2. Crear nueva orden
    public function store(Request $request) {
        $request->validate(['invoice_number' => 'required|unique:orders']);
        
        Order::create([
            'invoice_number' => $request->invoice_number,
            'status' => 'proceso',
            'process_name' => 'Recibido en sistema',
            'user_id' => auth()->id()
        ]);
        return back()->with('success', 'Orden creada');
    }

    // 3. Actualizar Estado y tomar FOTO de evidencia
    public function updateStatus(Request $request, Order $order) {
        $order->status = $request->status;

        // Si el estado es 'en ruta' o 'entregado' y suben foto
        if ($request->hasFile('evidence')) {
            $path = $request->file('evidence')->store('public/evidencias');
            $order->evidence_path = str_replace('public/', '', $path);
        }

        $order->save();
        return back()->with('success', 'Estado y foto actualizados');
    }

    // 4. Borrado Lógico (Archivar)
    public function destroy(Order $order) {
        $order->delete(); // Esto no lo borra de la DB, lo marca como deleted_at
        return back()->with('info', 'Orden enviada al archivo');
    }

    // 5. Ver Órdenes Archivadas
    public function archived() {
        $orders = Order::onlyTrashed()->get();
        return view('orders.archived', compact('orders'));
    }

    // 6. Recuperar Orden del archivo
    public function restore($id) {
        Order::withTrashed()->where('id', $id)->restore();
        return back()->with('success', 'Orden recuperada');
    }

    // --- MÉTODOS PARA EL BUSCADOR PÚBLICO ---
    public function searchForm() {
        return view('home');
    }

    public function search(Request $request) {
        $order = Order::where('invoice_number', $request->invoice_number)->first();
        return view('home', compact('order'));
    }
}