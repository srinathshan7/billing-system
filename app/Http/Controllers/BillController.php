<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index()
    {
        $bills = Bill::withCount('items')->latest()->paginate(10);
        return view('bills.index', compact('bills'));
    }

    public function create()
    {
        return view('bills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'           => ['required','string','max:255'],
            'customer_email'          => ['nullable','email'],
            'bill_date'               => ['nullable','date'],
            'items'                   => ['required','array','min:1'],
            'items.*.product_name'    => ['required','string','max:255'],
            'items.*.price'           => ['required','numeric','min:0'],
            'items.*.quantity'        => ['required','integer','min:1'],
            'items.*.tax_percent'     => ['required','numeric','min:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $taxTotal = 0;
            $total    = 0;

            $bill = Bill::create([
                'customer_name' => $validated['customer_name'],
                'customer_email'=> $validated['customer_email'] ?? null,
                'bill_date'     => $validated['bill_date'] ?? now()->toDateString(),
                'subtotal'      => 0,
                'tax_total'     => 0,
                'total'         => 0,
            ]);

            foreach ($validated['items'] as $item) {
                $price   = (float) $item['price'];
                $qty     = (int) $item['quantity'];
                $taxPct  = (float) $item['tax_percent'];

                $lineSubtotal = round($price * $qty, 2);
                $lineTax      = round($lineSubtotal * ($taxPct / 100), 2);
                $lineTotal    = round($lineSubtotal + $lineTax, 2);

                $subtotal += $lineSubtotal;
                $taxTotal += $lineTax;
                $total    += $lineTotal;

                BillItem::create([
                    'bill_id'       => $bill->id,
                    'product_name'  => $item['product_name'],
                    'price'         => $price,
                    'quantity'      => $qty,
                    'tax_percent'   => $taxPct,
                    'line_subtotal' => $lineSubtotal,
                    'line_tax'      => $lineTax,
                    'line_total'    => $lineTotal,
                ]);
            }

            $bill->update([
                'subtotal'  => round($subtotal, 2),
                'tax_total' => round($taxTotal, 2),
                'total'     => round($total, 2),
            ]);
        });

        return redirect()->route('bills.index')->with('success', 'Bill created.');
    }

    public function show(Bill $bill)
    {
        $bill->load('items');
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $bill->load('items');
        return view('bills.edit', compact('bill'));
    }

    public function update(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'customer_name'           => ['required','string','max:255'],
            'customer_email'          => ['nullable','email'],
            'bill_date'               => ['nullable','date'],
            'items'                   => ['required','array','min:1'],
            'items.*.id'              => ['nullable','integer','exists:bill_items,id'],
            'items.*.product_name'    => ['required','string','max:255'],
            'items.*.price'           => ['required','numeric','min:0'],
            'items.*.quantity'        => ['required','integer','min:1'],
            'items.*.tax_percent'     => ['required','numeric','min:0'],
        ]);

        DB::transaction(function () use ($validated, $bill) {
            $bill->update([
                'customer_name' => $validated['customer_name'],
                'customer_email'=> $validated['customer_email'] ?? null,
                'bill_date'     => $validated['bill_date'] ?? $bill->bill_date,
            ]);

            // Sync items: collect IDs kept/updated
            $keptIds = [];

            $subtotal = 0; $taxTotal = 0; $total = 0;

            foreach ($validated['items'] as $item) {
                $price   = (float) $item['price'];
                $qty     = (int) $item['quantity'];
                $taxPct  = (float) $item['tax_percent'];

                $lineSubtotal = round($price * $qty, 2);
                $lineTax      = round($lineSubtotal * ($taxPct / 100), 2);
                $lineTotal    = round($lineSubtotal + $lineTax, 2);

                $subtotal += $lineSubtotal;
                $taxTotal += $lineTax;
                $total    += $lineTotal;

                if (!empty($item['id'])) {
                    $billItem = BillItem::where('bill_id', $bill->id)->findOrFail($item['id']);
                    $billItem->update([
                        'product_name'  => $item['product_name'],
                        'price'         => $price,
                        'quantity'      => $qty,
                        'tax_percent'   => $taxPct,
                        'line_subtotal' => $lineSubtotal,
                        'line_tax'      => $lineTax,
                        'line_total'    => $lineTotal,
                    ]);
                    $keptIds[] = $billItem->id;
                } else {
                    $new = BillItem::create([
                        'bill_id'       => $bill->id,
                        'product_name'  => $item['product_name'],
                        'price'         => $price,
                        'quantity'      => $qty,
                        'tax_percent'   => $taxPct,
                        'line_subtotal' => $lineSubtotal,
                        'line_tax'      => $lineTax,
                        'line_total'    => $lineTotal,
                    ]);
                    $keptIds[] = $new->id;
                }
            }

            // delete removed items
            BillItem::where('bill_id', $bill->id)
                ->whereNotIn('id', $keptIds)
                ->delete();

            $bill->update([
                'subtotal'  => round($subtotal, 2),
                'tax_total' => round($taxTotal, 2),
                'total'     => round($total, 2),
            ]);
        });

        return redirect()->route('bills.show', $bill)->with('success', 'Bill updated.');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted.');
    }
}
