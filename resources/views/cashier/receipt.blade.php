<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Receipt - {{ $saleDetails['transaction_id'] }}</title>
    
    {{-- Tailwind CSS CDN for styling --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Styles specific for the receipt and printing */
        @page {
            size: 80mm 100%; /* Common receipt width */
            margin: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
        }
        .receipt-container {
            width: 80mm; /* Fixed width for receipt look */
            background: white;
            padding: 1.5rem 1rem;
            margin: 1rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 10pt;
        }
        .receipt-header, .receipt-footer {
            text-align: center;
            border-bottom: 1px dashed #333;
            padding-bottom: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .receipt-footer {
            border-top: 1px dashed #333;
            border-bottom: none;
            padding-top: 0.5rem;
            margin-top: 1rem;
        }
        .item-list div {
            display: flex;
            justify-content: space-between;
            line-height: 1.5;
        }
        .item-name {
            flex-grow: 1;
        }
        .item-qty {
            width: 15%;
            text-align: center;
        }
        .item-price {
            width: 25%;
            text-align: right;
        }
        .summary-line {
            display: flex;
            justify-content: space-between;
            padding: 0.2rem 0;
        }
        .total-line {
            font-size: 12pt;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 0.5rem;
            margin-top: 0.5rem;
        }

        /* Hide buttons when printing */
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="receipt-header">
        <h1 class="text-lg font-extrabold">Store Name</h1>
        <p class="text-xs">123 Main St, Anytown, CA 90210</p>
        <p class="text-xs">Tel: (555) 123-4567</p>
    </div>

    <div class="mb-2 text-xs">
        <div class="summary-line">
            <span>Transaction ID:</span>
            <span>{{ $saleDetails['transaction_id'] }}</span>
        </div>
        <div class="summary-line">
            <span>Date/Time:</span>
            <span>{{ $saleDetails['date'] }}</span>
        </div>
        <div class="summary-line">
            <span>Cashier:</span>
            {{-- FIX: Using session('user_name') since we are not using Laravel's default Auth --}}
            <span>{{ $saleDetails['cashier_name'] ?? 'N/A' }}</span>
        </div>
    </div>

    <div class="receipt-body">
        <div class="item-list">
            <div class="font-bold border-b border-dashed pb-1">
                <span class="item-name">Description</span>
                <span class="item-qty">Qty</span>
                <span class="item-price">Total</span>
            </div>
            
            {{-- Loop through Cart Items --}}
            @foreach($saleDetails['items'] as $item) 
    <div>
        <span class="item-name">{{ $item['name'] }} @ ${{ number_format($item['price'], 2) }}</span>
        <span class="item-qty">{{ $item['quantity'] }}</span>
        <span class="item-price">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
    </div>
@endforeach
            
        </div>
    </div>

    <div class="mt-4">
        <div class="summary-line">
            <span>Subtotal:</span>
            <span>${{ number_format($saleDetails['subtotal'], 2) }}</span>
        </div>
        <div class="summary-line">
            <span>Tax (8.0%):</span>
            <span>${{ number_format($saleDetails['tax_amount'], 2) }}</span>
        </div>
        <div class="summary-line">
            <span>Discount:</span>
            <span>-${{ number_format(0.00, 2) }}</span>
        </div>
        
        <div class="summary-line total-line">
            <span>GRAND TOTAL:</span>
            <span>${{ number_format($saleDetails['grand_total'], 2) }}</span>
        </div>
    </div>

    <div class="receipt-footer">
        <p class="text-xs italic">Thank you for your business!</p>
        <p class="text-xs">No refunds after 7 days.</p>
    </div>

    {{-- Print/Back Buttons (Hidden from print preview) --}}
    <div class="no-print mt-4 flex flex-col gap-2">
        <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
            Print / Save as PDF
        </button>
        @if(session('user_role') == 'admin')
            {{-- Admin: Back to Invoices List --}}
            <a href="{{ route('admin.invoices.index') }}" class="text-center text-indigo-600 border border-indigo-600 hover:bg-indigo-50 py-2 px-4 rounded">
                Back to Invoices List
            </a>
        @else
            {{-- Cashier/Staff: Start New Sale --}}
            <a href="{{ route('cashier.pos') }}" class="text-center text-indigo-600 border border-indigo-600 hover:bg-indigo-50 py-2 px-4 rounded">
                Start New Sale
            </a>
        @endif
    </div>
</div>

{{-- JavaScript to automatically trigger print when the page loads --}}
<script>
    window.onload = function() {
        // Automatically trigger print, which allows the user to save as PDF
        window.print();
    };
</script>

</body>
</html>