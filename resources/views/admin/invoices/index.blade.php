@extends('base')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Invoices / Receipts</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Receipt #</th>
                <th>Cashier</th>
                <th>Total Amount</th>
                <th>Date</th>
                <th>View Receipt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
            <tr>
                <td>{{ $sale->transaction_id }}</td>
                <td>{{ $sale->cashier->name ?? 'Unknown' }}</td>
                <td>${{ number_format($sale->total_amount, 2) }}</td>
                <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.invoices.show', ['transaction_id' => $sale->transaction_id]) }}" class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No receipts found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection