<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        .section { margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        .totals { text-align: right; }
        .btn { display: inline-block; padding: 8px 16px; background: #2563eb; color: #fff; border-radius: 4px; text-decoration: none; margin-right: 8px; }
        .btn-print { background: #16a34a; }
        .no-print { display: block; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div style="font-size: 1.5rem; font-weight: bold;">{{ $company->name ?? '[Your Company Name]' }}</div>
            <div>{{ $company->address ?? '[Company Address]' }}</div>
            <div>{{ $company->website ?? '' }}</div>
            <div>Phone: {{ $company->phone ?? '[Company Phone]' }}</div>
            <div>Email: {{ $company->email ?? '[company@email.com]' }}</div>
            <div>Tax ID: {{ $company->tax_id ?? '' }}</div>
        </div>
        <div style="text-align: right;">
            @if($company && $company->logo)
                <img src="/storage/{{ $company->logo }}" alt="Logo" style="width: 100px; height: 100px; object-fit: contain; border-radius: 8px; background: #eee;" />
            @else
                <div style="width: 100px; height: 100px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; color: #888; border-radius: 8px;">Logo</div>
            @endif
        </div>
    </div>
    <div class="no-print" style="margin: 1rem 0 2rem 0; text-align: right;">
        <a href="?pdf=1" class="btn">Download PDF</a>
        <button onclick="window.print()" class="btn btn-print">Print</button>
    </div>
    <hr style="margin: 2rem 0;">
    <div class="section">
        <h2>Client Details</h2>
        <div><strong>Name:</strong> {{ $client->name }}</div>
        <div><strong>Phone:</strong> {{ $client->phone }}</div>
        <div><strong>Email:</strong> {{ $client->email }}</div>
        <div><strong>Address:</strong> {{ $client->address }}</div>
    </div>
    <div class="section">
        <h2>Invoice Details</h2>
        <div><strong>Issued Date:</strong> {{ $invoice->issued_date }}</div>
        <div><strong>Due Date:</strong> {{ $invoice->due_date }}</div>
        <div><strong>Status:</strong> {{ ucfirst($invoice->status) }}</div>
        <div><strong>Notes:</strong> {{ $invoice->notes }}</div>
    </div>
    <div class="section">
        <h2>Services Provided</h2>
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ ucfirst($service->pivot->status) }}</td>
                        <td>{{ number_format($service->pivot->price, 2) }}</td>
                        <td>{{ $service->pivot->quantity ?? 1 }}</td>
                        <td>{{ number_format(($service->pivot->price ?? 0) * ($service->pivot->quantity ?? 1), 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="section">
        <h2>Payments</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->paymentMethod->name ?? 'N/A' }}</td>
                        <td>{{ $payment->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No payments recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="section totals">
        <div><strong>Total Amount:</strong> {{ number_format($invoice->amount, 2) }}</div>
        <div><strong>Amount Paid:</strong> {{ number_format($amountPaid, 2) }}</div>
        <div><strong>Amount Due:</strong> {{ number_format($amountDue, 2) }}</div>
    </div>
</body>
</html>
