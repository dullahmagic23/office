<html>
<head>
    <title>Purchases Report</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px; font-size: 12px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Purchases Report</h2>
    <table>
        <thead>
            <tr>
                <th>Purchase #</th>
                <th>Type</th>
                <th>Name</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->purchase_number }}</td>
                    <td>{{ class_basename($purchase->purchasable_type) }}</td>
                    <td>{{ $purchase->purchasable ? $purchase->purchasable->name : '-' }}</td>
                    <td>{{ $purchase->purchase_date }}</td>
                    <td>{{ $purchase->total_amount }}</td>
                    <td>{{ $purchase->status }}</td>
                    <td>{{ $purchase->notes }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
