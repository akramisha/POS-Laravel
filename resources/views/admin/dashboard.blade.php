@extends('base')

@section('content')
<div class="container mt-5">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>
    <p class="text-gray-600 mb-8">Summary of your Point-of-Sale performance.</p>

    {{-- Stats Cards --}}
    <div class=" grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Total Revenue Card --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500">
            <div class="card-header">
            <p class="text-sm text-gray-500 " style="font-size: 20px">Total Revenue</p>
            </div>
            <div class="card-body">
                <p style="font-size: 30px; color:red" class="text-3xl font-extrabold text-green-600 mt-1">
                ${{ number_format($totalRevenue, 2) }}
            </p>
            <p class="text-xs text-gray-400 mt-2">All sales recorded.</p>
            </div>
        </div>
        <br>
        {{-- Total Sales Count Card --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500">
            <div class="card-header">
            <p class="text-sm font-medium text-gray-500"  style="font-size: 20px">Total Sales Count</p>

            </div>
            <div class="card-body">
                <p  style="font-size: 30px; color:red" class="text-3xl font-extrabold text-blue-600 mt-1">
                {{ number_format($totalSalesCount) }}
            </p>
            <p class="text-xs text-gray-400 mt-2">Total transactions processed.</p>
            </div>
            
        </div>
<br>

        {{-- Average Sale Value Card --}}
        <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500">
            <div class="card-header">
            <p class="text-sm font-medium text-gray-500" style="font-size: 20px">Avg. Sale Value</p>

            </div>
            <div class="card-body">
                <p  style="font-size: 30px; color:red" class="text-3xl font-extrabold text-yellow-600 mt-1">
                ${{ number_format($averageSaleValue, 2) }}
            </p>
            <p class="text-xs text-gray-400 mt-2">Average order value.</p>
            </div>

            
        </div>

        <br>
    </div>

    {{-- Recent Sales Overview --}}
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <div class="card-header">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Sales Overview (Last 7 Days)</h3>

        </div>
        <div class="card-body">
@if($recentSales->isEmpty())
            <p class="text-gray-500 italic">No sales recorded in the last 7 days.</p>
        @else
            <table class="table table-striped">
                <thead >
                    <tr>
                        <th>Date</th>
                        <th >Revenue</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentSales as $sale)
                    <tr>
                        <td >{{ \Carbon\Carbon::parse($sale->sale_date)->format('D, M jS') }}</td>
                        <td >${{ number_format($sale->daily_revenue, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        </div>
        

    </div>
    <br>
</div>
@endsection