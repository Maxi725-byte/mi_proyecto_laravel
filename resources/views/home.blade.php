<!DOCTYPE html>
<html>
<head>
    <title>Consulta de Factura</title>
</head>
<body>
    <h1>Consultar Estado de Pedido</h1>
    
    <form action="{{ route('order.search') }}" method="GET">
        <input type="text" name="invoice_number" placeholder="Ingrese # de factura" required>
        <button type="submit">Buscar</button>
    </form>

    <hr>

    @if(isset($order))
        <h3>Resultado para la factura: {{ $order->invoice_number }}</h3>
        
        @if($order->status == 'entregado')
            <p><strong>Estado:</strong> Entregado</p>
            <p>Evidencia de entrega:</p>
            <img src="{{ asset('storage/' . $order->evidence_path) }}" width="300">
        @else
            <p><strong>Estado:</strong> En proceso ({{ $order->process_name }})</p>
            <p><strong>Fecha:</strong> {{ $order->updated_at->format('d/m/Y H:i') }}</p>
        @endif
    @elseif(request('invoice_number'))
        <p style="color: red;">No se encontró ninguna factura con ese número.</p>
    @endif
</body>
</html>