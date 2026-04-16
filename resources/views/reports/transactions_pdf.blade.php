<!DOCTYPE html>
<html>
<head>
    <title>Transactions Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; color: #d32f2f; }
        .header p { margin: 5px 0; color: #666; }
        .filter-info { margin-bottom: 20px; padding: 10px; background: #f5f5f5; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8f9fa; color: #333; font-weight: bold; border: 1px solid #dee2e6; padding: 8px; text-align: left; }
        td { border: 1px solid #dee2e6; padding: 8px; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        .text-success { color: #2e7d32; }
        .text-danger { color: #c62828; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; color: #999; }
        .status { font-weight: bold; text-transform: uppercase; }
        .status-success { color: #2e7d32; }
        .status-pending { color: #f9a825; }
        .status-cancelled { color: #c62828; }
    </style>
</head>
<body>
    <div class="header">
        <h2>YUVA ASTRO</h2>
        <h3>Unified Transactions Report</h3>
        <p>Generated on: {{ $generated_at }}</p>
    </div>

    <div class="filter-info">
        <strong>Filters Applied:</strong><br>
        Type: {{ $filters['type'] }} | Date Range: {{ $filters['range'] }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Type</th>
                <th>Party Name</th>
                <th>Contact</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>{{ $transaction->id }}</td>
                <td>{{ date('d-m-Y H:i', strtotime($transaction->created_at)) }}</td>
                <td>{{ $transaction->type }}</td>
                <td>{{ $transaction->party_name }}</td>
                <td>{{ $transaction->contact }}</td>
                <td class="{{ $transaction->type == 'User Deposit' ? 'text-success' : 'text-danger' }}">
                    {{ $transaction->type == 'User Deposit' ? '+' : '-' }} {{ $currencySymbol }}{{ number_format($transaction->amount, 2) }}
                </td>
                <td class="status {{ strtolower($transaction->status) == 'success' || strtolower($transaction->status) == 'released' ? 'status-success' : (strtolower($transaction->status) == 'pending' ? 'status-pending' : 'status-cancelled') }}">
                    {{ $transaction->status }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Page {PAGENO}
    </div>
</body>
</html>
