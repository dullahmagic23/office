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
    <h2>Services List</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Base Price</th>
                <th>Description</th>
                <th>Materials</th>
                <th>Employees</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category ? $service->category->name : '' }}</td>
                    <td>{{ $service->base_price }}</td>
                    <td>{{ $service->description }}</td>
                    <td>{{ $service->materials ? $service->materials->pluck('name')->implode(', ') : '' }}</td>
                    <td>{{ $service->employees ? $service->employees->pluck('name')->implode(', ') : '' }}</td>
                    <td>{{ $service->created_at ? $service->created_at->format('Y-m-d H:i:s') : '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
