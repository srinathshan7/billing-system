@extends('bills.layout')

@section('content')
<div class="no-print mb-3 d-flex gap-2">
    <a class="btn btn-warning" href="{{ route('bills.edit', $bill) }}">Edit</a>
    <button class="btn btn-outline-secondary" onclick="window.print()">Print</button>
</div>

<h2 class="h4 mb-3">Bill #{{ $bill->id }}</h2>

<div class="mb-3">
    <p><strong>Customer:</strong> {{ $bill->customer_name }}</p>
    <p><strong>Email:</strong> {{ $bill->customer_email ?? '-' }}</p>
    <p><strong>Date:</strong> {{ optional($bill->bill_date)->format('Y-m-d') }}</p>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Tax %</th>
                <th>Subtotal</th>
                <th>Tax</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bill->items as $i => $item)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->tax_percent, 2) }}</td>
                <td>{{ number_format($item->line_subtotal, 2) }}</td>
                <td>{{ number_format($item->line_tax, 2) }}</td>
                <td><strong>{{ number_format($item->line_total, 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end">Subtotal:</th>
                <td colspan="3">{{ number_format($bill->subtotal, 2) }}</td>
            </tr>
            <tr>
                <th colspan="5" class="text-end">Tax Total:</th>
                <td colspan="3">{{ number_format($bill->tax_total, 2) }}</td>
            </tr>
            <tr>
                <th colspan="5" class="text-end">Grand Total:</th>
                <td colspan="3"><strong>{{ number_format($bill->total, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
