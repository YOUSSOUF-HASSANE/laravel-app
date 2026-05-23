@extends('layouts.app')

@section('title', $invoice->invoice_number . ' — CHAD PRID')

@push('styles')
<style>
    .invoice-doc {
        background: #fff;
        color: #111;
        border-radius: 4px;
        padding: 3rem;
        max-width: 860px;
        margin: 0 auto;
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        font-family: 'Poppins', sans-serif;
    }

    .invoice-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 3px solid #FFD700;
    }

    .invoice-brand-name {
        font-size: 2.5rem;
        font-weight: 900;
        letter-spacing: 6px;
        text-transform: uppercase;
        color: #111;
        line-height: 1;
    }

    .invoice-brand-tagline {
        font-size: 0.7rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #888;
        margin-top: 0.3rem;
    }

    .invoice-brand-contacts {
        font-size: 0.75rem;
        color: #555;
        margin-top: 0.8rem;
        line-height: 1.8;
    }

    .invoice-brand-contacts i { color: #B8960C; margin-right: 0.3rem; }

    .invoice-number-box {
        text-align: right;
    }

    .invoice-number-label {
        font-size: 0.65rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #aaa;
    }

    .invoice-number-value {
        font-size: 1.6rem;
        font-weight: 900;
        letter-spacing: 2px;
        color: #111;
    }

    .invoice-number-date {
        font-size: 0.8rem;
        color: #888;
        margin-top: 0.3rem;
    }

    .invoice-gold-badge {
        display: inline-block;
        background: #FFD700;
        color: #000;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 0.3rem 0.8rem;
        border-radius: 2px;
        margin-top: 0.5rem;
    }

    .invoice-section-title {
        font-size: 0.65rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #aaa;
        margin-bottom: 0.5rem;
    }

    .invoice-client-box {
        background: #f8f8f8;
        border-left: 4px solid #FFD700;
        padding: 1rem 1.5rem;
        border-radius: 0 4px 4px 0;
    }

    .invoice-client-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111;
    }

    .invoice-client-info {
        font-size: 0.82rem;
        color: #555;
        line-height: 1.8;
        margin-top: 0.3rem;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 2rem;
    }

    .invoice-table thead th {
        background: #111;
        color: #FFD700;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 0.9rem 1rem;
        text-align: left;
    }

    .invoice-table thead th:last-child { text-align: right; }

    .invoice-table tbody td {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #eee;
        font-size: 0.88rem;
        color: #333;
        vertical-align: middle;
    }

    .invoice-table tbody td:last-child { text-align: right; font-weight: 600; }

    .invoice-table tbody tr:last-child td { border-bottom: none; }

    .invoice-table tbody tr:hover { background: #fafafa; }

    .invoice-totals {
        margin-top: 1.5rem;
        display: flex;
        justify-content: flex-end;
    }

    .invoice-totals-box {
        min-width: 280px;
    }

    .invoice-total-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #eee;
        font-size: 0.88rem;
        color: #555;
    }

    .invoice-total-row:last-child { border-bottom: none; }

    .invoice-total-row.ttc {
        font-size: 1.3rem;
        font-weight: 900;
        color: #111;
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 3px solid #FFD700;
    }

    .invoice-footer-doc {
        margin-top: 3rem;
        padding-top: 1.5rem;
        border-top: 1px solid #eee;
        text-align: center;
        font-size: 0.75rem;
        color: #aaa;
        letter-spacing: 1px;
    }

    /* Print styles */
    @media print {
        body { background: white !important; }
        .navbar-chad, .footer-chad, .no-print, .main-content > .container-fluid { display: none !important; }
        .main-content { padding-top: 0 !important; }
        .invoice-doc { box-shadow: none !important; padding: 1.5rem !important; }
        .page-header { display: none !important; }
    }
</style>
@endpush

@section('content')
<div class="page-header no-print">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                    <li class="breadcrumb-item"><a href="{{ route('invoices.index') }}" style="color:var(--gold);text-decoration:none">Factures</a></li>
                    <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">{{ $invoice->invoice_number }}</li>
                </ol>
            </nav>
            <h1>Facture <span>{{ $invoice->invoice_number }}</span></h1>
        </div>
        <div class="d-flex gap-3">
            <button onclick="window.print()" class="btn-gold">
                <i class="bi bi-printer me-2"></i>Imprimer
            </button>
            <a href="{{ route('invoices.index') }}" class="btn-outline-gold text-decoration-none">
                ← Retour
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="invoice-doc">

        <!-- HEADER -->
        <div class="invoice-header">
            <div>
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="CHAD PRID"
                         style="height:65px;width:auto;object-fit:contain;margin-bottom:0.5rem;display:block">
                @else
                    <div class="invoice-brand-name">CHAD PRID</div>
                @endif
                <div class="invoice-brand-tagline">Luxe Streetwear — Collection 2025</div>
                <div class="invoice-brand-contacts">
                    <div><i class="bi bi-telephone-fill"></i>0655258389</div>
                    <div><i class="bi bi-tiktok"></i>chad prid</div>
                    <div><i class="bi bi-instagram"></i>chad prid</div>
                    <div><i class="bi bi-envelope-fill"></i>chadprid@gmail.com</div>
                </div>
            </div>
            <div class="invoice-number-box">
                <div class="invoice-number-label">Facture N°</div>
                <div class="invoice-number-value">{{ $invoice->invoice_number }}</div>
                <div class="invoice-number-date">
                    <i class="bi bi-calendar3" style="color:#B8960C"></i>
                    {{ $invoice->date->format('d/m/Y') }}
                </div>
                <div><span class="invoice-gold-badge">TVA {{ $invoice->tva_rate }}%</span></div>
            </div>
        </div>

        <!-- CLIENT -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="invoice-section-title">Facturé à</div>
                <div class="invoice-client-box">
                    <div class="invoice-client-name">{{ $invoice->client->name }}</div>
                    <div class="invoice-client-info">
                        <div><i class="bi bi-envelope" style="color:#B8960C"></i> {{ $invoice->client->email }}</div>
                        <div><i class="bi bi-telephone" style="color:#B8960C"></i> {{ $invoice->client->phone }}</div>
                        <div><i class="bi bi-geo-alt" style="color:#B8960C"></i> {{ $invoice->client->address }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRODUCTS TABLE -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Qté</th>
                    <th>Prix unitaire</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->products as $i => $product)
                <tr>
                    <td style="color:#aaa;font-size:0.8rem">{{ $i + 1 }}</td>
                    <td>
                        <div style="font-weight:600;color:#111">{{ $product->name }}</div>
                        @if($product->description)
                            <div style="font-size:0.75rem;color:#888">{{ Str::limit($product->description, 60) }}</div>
                        @endif
                    </td>
                    <td style="font-weight:600">{{ $product->pivot->quantity }}</td>
                    <td>{{ number_format($product->pivot->unit_price, 2) }} MAD</td>
                    <td>{{ number_format($product->pivot->quantity * $product->pivot->unit_price, 2) }} MAD</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- TOTALS -->
        <div class="invoice-totals">
            <div class="invoice-totals-box">
                <div class="invoice-total-row">
                    <span>Total HT</span>
                    <span>{{ number_format($invoice->total_ht, 2) }} MAD</span>
                </div>
                <div class="invoice-total-row">
                    <span>TVA ({{ $invoice->tva_rate }}%)</span>
                    <span>{{ number_format($invoice->tva_amount, 2) }} MAD</span>
                </div>
                <div class="invoice-total-row ttc">
                    <span>Total TTC</span>
                    <span>{{ number_format($invoice->total_ttc, 2) }} MAD</span>
                </div>
            </div>
        </div>

        <!-- FOOTER DOC -->
        <div class="invoice-footer-doc">
            <strong>CHAD PRID</strong> — Luxe Streetwear<br>
            Tél: 0655258389 | TikTok: chad prid | Instagram: chad prid | chadprid@gmail.com<br>
            <span style="color:#FFD700">Merci pour votre confiance.</span>
        </div>
    </div>
</div>
@endsection
