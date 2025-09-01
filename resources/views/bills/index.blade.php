@extends('bills.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">All Bills</h1>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Items</th>
                <th>Subtotal</th>
                <th>Tax</th>
                <th>Total</th>
                <th class="no-print">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bills as $bill)
            <tr>
                <td>#{{ $bill->id }}</td>
                <td>{{ $bill->customer_name }}</td>
                <td>{{ optional($bill->bill_date)->format('Y-m-d') }}</td>
                <td>{{ $bill->items_count }}</td>
                <td>{{ number_format($bill->subtotal, 2) }}</td>
                <td>{{ number_format($bill->tax_total, 2) }}</td>
                <td><strong>{{ number_format($bill->total, 2) }}</strong></td>
                <td class="no-print">
                    <a class="btn btn-sm btn-info" href="{{ route('bills.show', $bill) }}">View</a>
                    <a class="btn btn-sm btn-warning" href="{{ route('bills.edit', $bill) }}">Edit</a>
                    <form action="{{ route('bills.destroy', $bill) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete bill #{{ $bill->id }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">No bills yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $bills->links() }}
</div>
@endsection
