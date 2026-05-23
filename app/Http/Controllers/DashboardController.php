<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'clients'  => Client::count(),
            'products' => Product::count(),
            'invoices' => Invoice::count(),
            'revenue'  => Invoice::with('products')->get()->sum(fn($i) => $i->total_ttc),
        ];

        $recentInvoices = Invoice::with('client')->latest()->take(5)->get();
        $recentClients  = Client::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentInvoices', 'recentClients'));
    }
}
