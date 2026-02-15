@extends('base')

@section('content')
<div class="container mt-5">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Sales History</h1>
    <p class="text-gray-600 mb-8">Detailed log of all finalized sales transactions.</p>

    <div class="bg-white p-4 rounded-xl shadow-lg overflow-x-auto">
        @if($sales->isEmpty())
            <p class="text-center text-gray-500 italic">No sales records found.</p>
        @else
            <table class="table table-striped">
                <thead >
                    <tr>
                        <th >Transaction ID</th>
                        <th >Date</th>
                        <th >Cashier</th>
                        <th >Total</th>
                        <th >Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sales as $sale)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-indigo-600">{{ $sale->transaction_id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $sale->cashier->name ?? 'User Deleted' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-right text-green-700">${{ number_format($sale->total_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.sales.receipt', $sale->id) }}" target="_blank" class="tasks-manages">View Receipt</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
        {{-- Pagination links --}}
        <div class="mt-4">
            {{ $sales->links() }}
        </div>
    </div>
</div>
@endsection