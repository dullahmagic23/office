<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f3f3f3; }
    </style>
</head>
<body>
    <h2>Orders List</h2>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Client</th>
                <th>Service</th>
                <th>Status</th>
                <th>Employee</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->client ? $order->client->name : '' }}</td>
                    <td>{{ $order->service ? $order->service->name : '' }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->employee ? $order->employee->name : '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
