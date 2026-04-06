<h1>Órdenes Archivadas (Borradas Lógicamente)</h1>
<a href="{{ route('orders.index') }}">Volver a Órdenes</a>

<table border="1">
    <thead>
        <tr>
            <th>Factura #</th>
            <th>Fecha de Eliminación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ $order->deleted_at }}</td>
            <td>
                <form action="{{ route('orders.restore', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit">Recuperar / Restaurar</button>
                </form>
            </td>
        </tr>
        @empty
            <tr><td colspan="3">No hay órdenes en el archivo.</td></tr>
        @endforelse
    </tbody>
</table>