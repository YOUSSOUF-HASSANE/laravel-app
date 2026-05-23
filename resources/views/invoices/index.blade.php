@extends('layouts.app')

@section('title', 'Factures — CHAD PRID')

@section('content')
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Nos <span>Factures</span></h1>
            <p style="color:rgba(255,255,255,0.4);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;margin:0">
                {{ $invoices->count() }} facture(s) au total
            </p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn-gold text-decoration-none">
            <i class="bi bi-plus-lg me-2"></i>Nouvelle facture
        </a>
    </div>
</div>

<div class="container pb-5">
    @if($invoices->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-receipt" style="font-size:4rem;color:rgba(255,215,0,0.2)"></i>
            <h3 class="mt-3" style="color:rgba(255,255,255,0.4);font-weight:300">Aucune facture</h3>
            <a href="{{ route('invoices.create') }}" class="btn-gold text-decoration-none mt-3 d-inline-block">
                Créer la première facture
            </a>
        </div>
    @else
        <div class="card-chad overflow-hidden">
            <div class="table-responsive">
                <table class="table table-chad mb-0">
                    <thead>
                        <tr>
                            <th>N° Facture</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Produits</th>
                            <th>Total HT</th>
                            <th>TVA</th>
                            <th>Total TTC</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                        <tr>
                            <td>
                                <span style="font-weight:700;color:var(--gold);letter-spacing:1px;font-size:0.85rem">
                                    {{ $invoice->invoice_number }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:600">{{ $invoice->client->name }}</div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.4)">{{ $invoice->client->phone }}</div>
                            </td>
                            <td style="color:rgba(255,255,255,0.6);font-size:0.85rem">
                                {{ $invoice->date->format('d/m/Y') }}
                            </td>
                            <td>
                                <span class="badge-gold">{{ $invoice->products->count() }}</span>
                            </td>
                            <td style="font-size:0.9rem">{{ number_format($invoice->total_ht, 2) }} MAD</td>
                            <td style="font-size:0.85rem;color:rgba(255,255,255,0.5)">
                                {{ $invoice->tva_rate }}%
                            </td>
                            <td>
                                <span style="font-weight:700;font-size:1rem;color:var(--gold)">
                                    {{ number_format($invoice->total_ttc, 2) }} MAD
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="btn btn-sm" style="background:rgba(255,215,0,0.1);color:var(--gold);border:1px solid rgba(255,215,0,0.2);border-radius:2px">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
