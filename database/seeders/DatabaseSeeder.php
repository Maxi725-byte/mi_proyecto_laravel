<?php

namespace App\Http\Controllers;

use App\Models\Order; // ESTA LÍNEA ES VITAL
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Muestra el formulario de búsqueda en el Home.
     */
    public function searchForm()
    {
        // Solo retornamos la vista 'home' sin datos al inicio
        return view('home');
    }

    /**
     * Procesa la búsqueda por número de factura.
     */
    public function search(Request $request)
    {
        // Obtenemos el número de factura que viene del formulario
        $invoice = $request->input('invoice_number');

        // Buscamos en la base de datos la primera coincidencia
        $order = Order::where('invoice_number', $invoice)->first();

        // Regresamos a la vista 'home' pasando el resultado ($order)
        return view('home', compact('order'));
    }
}