@extends('layouts.app')

@section('title', 'Dashboard — CHAD PRID')

@push('styles')
<style>
    .stat-card {
        background: var(--dark2);
        border: 1px solid rgba(255,215,0,0.1);
        border-radius: 4px;
        padding: 1.8rem;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
        transform-style: preserve-3d;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 80px;
        background: radial-gradient(circle, rgba(255,215,0,0.08), transparent);
        border-radius: 50%;
        transform: translate(20px, -20px);
    }

    .stat-card:hover {
        border-color: rgba(255,215,0,0.35);
        transform: translateY(-6px) rotateX(3deg);
        box-shadow: 0 20px 50px rgba(0,0,0,0.4);
    }

    .stat-icon {
        font-size: 2rem;
        color: rgba(255,215,0,0.4);
        margin-bottom: 1rem;
    }

    .stat-number {
        font-size: 2.8rem;
        font-weight: 900;
        color: var(--gold);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.4);
        margin-top: 0.4rem;
    }

    .stat-link {
        font-size: 0.75rem;
        color: rgba(255,215,0,0.6);
        text-decoration: none;
        margin-top: 1rem;
        display: inline-block;
        transition: color 0.3s;
    }

    .stat-link:hover { color: var(--gold); }

    .recent-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.8rem 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        transition: all 0.3s;
    }

    .recent-item:last-child { border-bottom: none; }
    .recent-item:hover { padding-left: 0.5rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <h1><span>Dashboard</span></h1>
        <p style="color:rgba(255,255,255,0.4);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;margin:0">
            Vue d'ensemble — CHAD PRID
        </p>
    </div>
</div>

<div class="container pb-5">

    <!-- STATS -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number">{{ $stats['clients'] }}</div>
                <div class="stat-label">Clients</div>
                <a href="{{ route('clients.index') }}" class="stat-link">Voir tous →</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-bag-fill"></i></div>
                <div class="stat-number">{{ $stats['products'] }}</div>
                <div class="stat-label">Produits</div>
                <a href="{{ route('products.index') }}" class="stat-link">Voir tous →</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-receipt-cutoff"></i></div>
                <div class="stat-number">{{ $stats['invoices'] }}</div>
                <div class="stat-label">Factures</div>
                <a href="{{ route('invoices.index') }}" class="stat-link">Voir toutes →</a>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-currency-exchange"></i></div>
                <div class="stat-number" style="font-size:1.8rem">{{ number_format($stats['revenue'], 0) }}</div>
                <div class="stat-label">Chiffre d'affaires (MAD)</div>
                <span class="stat-link">TTC total</span>
            </div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="row g-3 mb-5">
        <div class="col-12">
            <h5 style="font-size:0.75rem;letter-spacing:3px;text-transform:uppercase;color:rgba(255,215,0,0.6);margin-bottom:1rem">
                Actions rapides
            </h5>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('clients.create') }}" class="btn-outline-gold text-decoration-none d-block text-center" style="padding:1rem">
                <i class="bi bi-person-plus d-block mb-1" style="font-size:1.5rem"></i>
                Nouveau client
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('products.create') }}" class="btn-outline-gold text-decoration-none d-block text-center" style="padding:1rem">
                <i class="bi bi-bag-plus d-block mb-1" style="font-size:1.5rem"></i>
                Nouveau produit
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('invoices.create') }}" class="btn-gold text-decoration-none d-block text-center" style="padding:1rem">
                <i class="bi bi-receipt d-block mb-1" style="font-size:1.5rem"></i>
                Nouvelle facture
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('home') }}" class="btn-outline-gold text-decoration-none d-block text-center" style="padding:1rem">
                <i class="bi bi-shop d-block mb-1" style="font-size:1.5rem"></i>
                Voir la vitrine
            </a>
        </div>
    </div>

    <!-- RECENT -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card-chad p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin:0">
                        <i class="bi bi-receipt me-2"></i>Dernières factures
                    </h5>
                    <a href="{{ route('invoices.index') }}" style="font-size:0.75rem;color:rgba(255,215,0,0.5);text-decoration:none">Tout voir</a>
                </div>
                @forelse($recentInvoices as $invoice)
                <div class="recent-item">
                    <div>
                        <div style="font-weight:700;font-size:0.85rem;color:var(--gold)">{{ $invoice->invoice_number }}</div>
                        <div style="font-size:0.75rem;color:rgba(255,255,255,0.4)">{{ $invoice->client->name }}</div>
                    </div>
                    <div class="text-end">
                        <div style="font-weight:600;font-size:0.9rem">{{ number_format($invoice->total_ttc, 2) }} MAD</div>
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.3)">{{ $invoice->date->format('d/m/Y') }}</div>
                    </div>
                </div>
                @empty
                <p style="color:rgba(255,255,255,0.3);font-size:0.85rem;text-align:center;padding:1rem">Aucune facture</p>
                @endforelse
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-chad p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin:0">
                        <i class="bi bi-people me-2"></i>Derniers clients
                    </h5>
                    <a href="{{ route('clients.index') }}" style="font-size:0.75rem;color:rgba(255,215,0,0.5);text-decoration:none">Tout voir</a>
                </div>
                @forelse($recentClients as $client)
                <div class="recent-item">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:900;color:#000;font-size:0.9rem;flex-shrink:0">
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.85rem">{{ $client->name }}</div>
                            <div style="font-size:0.72rem;color:rgba(255,255,255,0.4)">{{ $client->phone }}</div>
                        </div>
                    </div>
                    <a href="{{ route('clients.show', $client) }}" style="color:rgba(255,215,0,0.5);font-size:0.75rem;text-decoration:none">
                        Voir →
                    </a>
                </div>
                @empty
                <p style="color:rgba(255,255,255,0.3);font-size:0.85rem;text-align:center;padding:1rem">Aucun client</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
