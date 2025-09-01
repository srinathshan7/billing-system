@extends('bills.layout')

@section('content')
<h1 class="h3 mb-3">Create Bill</h1>

<form action="{{ route('bills.store') }}" method="POST">
    @csrf

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label">Customer Name *</label>
            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
            @error('customer_name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}">
            @error('customer_email') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Bill Date</label>
            <input type="date" name="bill_date" class="form-control" value="{{ old('bill_date', now()->toDateString()) }}">
            @error('bill_date') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    </div>

    <h3 class="h5 mt-4">Products</h3>
    <div class="table-responsive">
        <table id="items-table" class="table table-bordered align-middle">
            <thead class="table-secondary">
                <tr>
                    <th style="width:32%;">Product Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Tax %</th>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Total</th>
                    <th class="no-print">Action</th>
                </tr>
            </thead>
            <tbody id="items-body">
                <!-- rows injected by JS -->
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="no-print">
                        <button type="button" class="btn btn-outline-primary" onclick="addRow()">+ Add Row</button>
                    </td>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">Subtotal:</th>
                    <td colspan="4"><span id="g-subtotal">0.00</span></td>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">Tax Total:</th>
                    <td colspan="4"><span id="g-taxtotal">0.00</span></td>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">Grand Total:</th>
                    <td colspan="4"><strong id="g-total">0.00</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-3 no-print">
        <button class="btn btn-success" type="submit">Save Bill</button>
    </div>
</form>
@endsection


@section('scripts')
<script>
let rowIndex = 0;

function number(v) {
    let n = parseFloat(v);
    return isNaN(n) ? 0 : n;
}

function addRow(prefill = {}) {
    const tbody = document.getElementById('items-body');
    const idx = rowIndex++;

    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <input name="items[${idx}][product_name]" value="${prefill.product_name ?? ''}" required
                   style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;">
        </td>
        <td>
            <input name="items[${idx}][price]" type="number" step="0.01" min="0" value="${prefill.price ?? '0'}"
                   oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;">
        </td>
        <td>
            <input name="items[${idx}][quantity]" type="number" step="1" min="1" value="${prefill.quantity ?? '1'}"
                   oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;">
        </td>
        <td>
            <input name="items[${idx}][tax_percent]" type="number" step="0.01" min="0" value="${prefill.tax_percent ?? '0'}"
                   oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;">
        </td>
        <td><span class="subtotal">0.00</span></td>
        <td><span class="tax">0.00</span></td>
        <td><span class="total">0.00</span></td>
        <td class="no-print">
            <button class="btn btn-danger" type="button" onclick="removeRow(this)">Remove</button>
        </td>
    `;
    tbody.appendChild(tr);
    recalcAll();
}

function recalcRow(el) {
    const tr = el.closest('tr');
    const price = number(tr.querySelector(`[name*='[price]']`).value);
    const qty = number(tr.querySelector(`[name*='[quantity]']`).value);
    const taxPct = number(tr.querySelector(`[name*='[tax_percent]']`).value);

    const lineSubtotal = +(price * qty).toFixed(2);
    const lineTax = +((lineSubtotal * taxPct) / 100).toFixed(2);
    const lineTotal = +(lineSubtotal + lineTax).toFixed(2);

    tr.querySelector('.subtotal').textContent = lineSubtotal.toFixed(2);
    tr.querySelector('.tax').textContent = lineTax.toFixed(2);
    tr.querySelector('.total').textContent = lineTotal.toFixed(2);

    recalcAll(); // update grand totals
}

function recalcAll() {
    let subtotal = 0, taxTotal = 0, total = 0;
    document.querySelectorAll('#items-body tr').forEach(tr => {
        subtotal += number(tr.querySelector('.subtotal')?.textContent);
        taxTotal += number(tr.querySelector('.tax')?.textContent);
        total    += number(tr.querySelector('.total')?.textContent);
    });
    document.getElementById('g-subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('g-taxtotal').textContent = taxTotal.toFixed(2);
    document.getElementById('g-total').textContent = total.toFixed(2);
}

function removeRow(btn) {
    btn.closest('tr').remove();
    recalcAll();
}

window.addEventListener('load', () => addRow());
</script>
@endsection
