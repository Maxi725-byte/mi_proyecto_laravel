<h1>Listado de Órdenes</h1>
<a href="{{ route('dashboard') }}">Volver</a>

<form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <input type="text" name="invoice_number" placeholder="Número de Factura" required>
    <button type="submit">Crear Orden</button>
</form>

<table border="1">
    <thead>
        <tr>
            <th>Factura #</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ strtoupper($order->status) }}</td>
            <td>
                <form action="{{ route('orders.updateStatus', $order) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <select name="status">
                        <option value="proceso">Proceso</option>
                        <option value="en ruta">En Ruta</option>
                        <option value="entregado">Entregado</option>
                    </select>
                    <input type="file" name="evidence">
                    <button type="submit">Actualizar</button>
                </form>

                <form action="{{ route('orders.destroy', $order) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit">Archivar (Eliminar Lógica)</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>