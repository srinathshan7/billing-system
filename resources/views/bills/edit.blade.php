@extends('bills.layout')

@section('content')
<h1 class="h3 mb-3">Edit Bill #{{ $bill->id }}</h1>

<form action="{{ route('bills.update', $bill) }}" method="POST">
    @csrf @method('PUT')

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label">Customer Name *</label>
            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $bill->customer_name) }}" required>
            @error('customer_name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', $bill->customer_email) }}">
            @error('customer_email') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Bill Date</label>
            <input type="date" name="bill_date" class="form-control" value="{{ old('bill_date', optional($bill->bill_date)->format('Y-m-d')) }}">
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
            @foreach($bill->items as $i => $it)
                <tr>
                    <td>
                        <input type="hidden" name="items[{{ $i }}][id]" value="{{ $it->id }}">
                        <input name="items[{{ $i }}][product_name]" value="{{ $it->product_name }}" required class="form-control">
                    </td>
                    <td><input name="items[{{ $i }}][price]" type="number" step="0.01" min="0" value="{{ $it->price }}" oninput="recalcRow(this)" class="form-control"></td>
                    <td><input name="items[{{ $i }}][quantity]" type="number" step="1" min="1" value="{{ $it->quantity }}" oninput="recalcRow(this)" class="form-control"></td>
                    <td><input name="items[{{ $i }}][tax_percent]" type="number" step="0.01" min="0" value="{{ $it->tax_percent }}" oninput="recalcRow(this)" class="form-control"></td>
                    <td><span class="subtotal">{{ number_format($it->line_subtotal,2) }}</span></td>
                    <td><span class="tax">{{ number_format($it->line_tax,2) }}</span></td>
                    <td><span class="total">{{ number_format($it->line_total,2) }}</span></td>
                    <td class="no-print"><button class="btn btn-sm btn-danger" type="button" onclick="removeRow(this)">Remove</button></td>
                </tr>
            @endforeach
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
        <button class="btn btn-warning" type="submit">Update Bill</button>
    </div>
</form>
@endsection


@section('scripts')
<script>
let rowIndex = {{ $bill->items->count() }};

function number(v){ const n=parseFloat(v); return isNaN(n)?0:n; }

function addRow() {
    const tbody = document.getElementById('items-body');
    const idx = rowIndex++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td>
            <input name="items[${idx}][product_name]" required
                   style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;">
        </td>
        <td><input name="items[${idx}][price]" type="number" step="0.01" min="0" value="0" oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;"></td>
        <td><input name="items[${idx}][quantity]" type="number" step="1" min="1" value="1" oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;"></td>
        <td><input name="items[${idx}][tax_percent]" type="number" step="0.01" min="0" value="0" oninput="recalcRow(this)" style="width:100%; padding:6px; border:1px solid #e5e7eb; border-radius:6px;"></td>
        <td><span class="subtotal">0.00</span></td>
        <td><span class="tax">0.00</span></td>
        <td><span class="total">0.00</span></td>
        <td class="no-print"><button class="btn btn-danger" type="button" onclick="removeRow(this)">Remove</button></td>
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
    const lineTax = +((lineSubtotal * taxPct)/100).toFixed(2);
    const lineTotal = +(lineSubtotal + lineTax).toFixed(2);

    tr.querySelector('.subtotal').textContent = lineSubtotal.toFixed(2);
    tr.querySelector('.tax').textContent = lineTax.toFixed(2);
    tr.querySelector('.total').textContent = lineTotal.toFixed(2);
    recalcAll();
}

function recalcAll(){
    let s=0,t=0,g=0;
    document.querySelectorAll('#items-body tr').forEach(tr=>{
        s += number(tr.querySelector('.subtotal')?.textContent);
        t += number(tr.querySelector('.tax')?.textContent);
        g += number(tr.querySelector('.total')?.textContent);
    });
    document.getElementById('g-subtotal').textContent = s.toFixed(2);
    document.getElementById('g-taxtotal').textContent = t.toFixed(2);
    document.getElementById('g-total').textContent = g.toFixed(2);
}

function removeRow(btn){ btn.closest('tr').remove(); recalcAll(); }

// initial totals calc on load
window.addEventListener('load', recalcAll);
</script>
@endsection
