@extends('layouts.app')

@section('title', $client->name . ' — CHAD PRID')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" style="color:var(--gold);text-decoration:none">Clients</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">{{ $client->name }}</li>
            </ol>
        </nav>
        <h1>Fiche <span>Client</span></h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Client Info -->
        <div class="col-md-4">
            <div class="card-chad p-4">
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:2rem;font-weight:900;color:#000">
                        {{ strtoupper(substr($client->name, 0, 1)) }}
                    </div>
                    <h3 style="font-size:1.2rem;font-weight:700;letter-spacing:1px">{{ $client->name }}</h3>
                </div>
                <hr class="gold-line">
                <div class="d-flex flex-column gap-3">
                    <div>
                        <div style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,215,0,0.6)">Email</div>
                        <div style="font-size:0.9rem;color:rgba(255,255,255,0.8)">{{ $client->email }}</div>
                    </div>
                    <div>
                        <div style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,215,0,0.6)">Téléphone</div>
                        <div style="font-size:0.9rem;color:rgba(255,255,255,0.8)">{{ $client->phone }}</div>
                    </div>
                    <div>
                        <div style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,215,0,0.6)">Adresse</div>
                        <div style="font-size:0.9rem;color:rgba(255,255,255,0.8)">{{ $client->address }}</div>
                    </div>
                    <div>
                        <div style="font-size:0.7rem;letter-spacing:2px;text-transform:uppercase;color:rgba(255,215,0,0.6)">Client depuis</div>
                        <div style="font-size:0.9rem;color:rgba(255,255,255,0.8)">{{ $client->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
                <hr class="gold-line">
                <div class="d-flex gap-2">
                    <a href="{{ route('clients.edit', $client) }}" class="btn-gold text-decoration-none flex-fill text-center">
                        <i class="bi bi-pencil me-1"></i>Modifier
                    </a>
                </div>
            </div>
        </div>

        <!-- Invoices -->
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 style="font-weight:700;letter-spacing:1px;text-transform:uppercase;font-size:1rem">
                    Factures <span style="color:var(--gold)">({{ $client->invoices->count() }})</span>
                </h4>
                <a href="{{ route('invoices.create') }}" class="btn-outline-gold text-decoration-none" style="font-size:0.75rem">
                    <i class="bi bi-plus me-1"></i>Nouvelle facture
                </a>
            </div>

            @if($client->invoices->isEmpty())
                <div class="card-chad p-4 text-center">
                    <i class="bi bi-receipt" style="font-size:3rem;color:rgba(255,215,0,0.2)"></i>
                    <p class="mt-2" style="color:rgba(255,255,255,0.4)">Aucune facture pour ce client.</p>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($client->invoices as $invoice)
                    <div class="card-chad p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div style="font-weight:700;color:var(--gold);letter-spacing:1px">{{ $invoice->invoice_number }}</div>
                            <div style="font-size:0.8rem;color:rgba(255,255,255,0.5)">{{ $invoice->date->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-end">
                            <div style="font-size:1.1rem;font-weight:700">{{ number_format($invoice->total_ttc, 2) }} MAD</div>
                            <div style="font-size:0.75rem;color:rgba(255,255,255,0.4)">TTC</div>
                        </div>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn-outline-gold text-decoration-none" style="font-size:0.75rem;padding:0.4rem 0.9rem">
                            <i class="bi bi-eye me-1"></i>Voir
                        </a>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
