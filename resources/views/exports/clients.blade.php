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
    <h2>Clients List</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Contact Info</th>
                <th>Tags</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->type }}</td>
                    <td>{{ $client->contact_info }}</td>
                    <td>{{ $client->tags }}</td>
                    <td>{{ $client->balance }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
