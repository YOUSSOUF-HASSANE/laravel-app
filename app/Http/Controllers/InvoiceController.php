<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['client', 'products'])->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients  = Client::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        return view('invoices.create', compact('clients', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'          => 'required|exists:clients,id',
            'date'               => 'required|date',
            'tva_rate'           => 'required|numeric|min:0|max:100',
            'products'           => 'required|array|min:1',
            'products.*.id'      => 'required|exists:products,id',
            'products.*.qty'     => 'required|integer|min:1',
            'products.*.price'   => 'required|numeric|min:0',
        ]);

        // Generate invoice number: CHAD-{YEAR}-{SEQ} — collision-safe
        $year = date('Y', strtotime($validated['date']));
        do {
            $count = Invoice::whereYear('date', $year)->count() + 1;
            $invoiceNumber = 'CHAD-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        } while (Invoice::where('invoice_number', $invoiceNumber)->exists());

        $invoice = Invoice::create([
            'client_id'      => $validated['client_id'],
            'invoice_number' => $invoiceNumber,
            'date'           => $validated['date'],
            'tva_rate'       => $validated['tva_rate'],
        ]);

        // Attach products with pivot data
        foreach ($validated['products'] as $item) {
            $invoice->products()->attach($item['id'], [
                'quantity'   => $item['qty'],
                'unit_price' => $item['price'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Facture ' . $invoiceNumber . ' créée avec succès.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'products']);
        return view('invoices.show', compact('invoice'));
    }
}
