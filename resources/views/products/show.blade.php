@extends('layouts.app')

@section('title', $product->name . ' — CHAD PRID')

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color:var(--gold);text-decoration:none">Produits</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">{{ Str::limit($product->name, 30) }}</li>
            </ol>
        </nav>
        <h1>Détail <span>Produit</span></h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                     style="width:100%;border-radius:4px;border:1px solid rgba(255,215,0,0.2);object-fit:cover;max-height:450px">
            @else
                <div style="width:100%;height:350px;background:linear-gradient(135deg,#111,#1a1a1a);border-radius:4px;border:1px solid rgba(255,215,0,0.1);display:flex;flex-direction:column;align-items:center;justify-content:center">
                    <i class="bi bi-bag" style="font-size:5rem;color:rgba(255,215,0,0.2)"></i>
                    <p style="color:rgba(255,215,0,0.4);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;margin-top:1rem">Pas de photo</p>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-chad p-4 h-100">
                <div style="font-size:0.7rem;letter-spacing:3px;text-transform:uppercase;color:rgba(255,215,0,0.6);margin-bottom:0.5rem">
                    CHAD PRID — Collection 2025
                </div>
                <h2 style="font-size:1.8rem;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:1rem">
                    {{ $product->name }}
                </h2>
                <div style="font-size:2.5rem;font-weight:900;color:var(--gold);margin-bottom:1.5rem">
                    {{ number_format($product->price, 2) }} MAD
                </div>
                <hr class="gold-line">
                <p style="color:rgba(255,255,255,0.7);line-height:1.8;font-size:0.95rem">
                    {{ $product->description ?? 'Pièce exclusive de la collection CHAD PRID.' }}
                </p>
                <hr class="gold-line">
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('products.edit', $product) }}" class="btn-gold text-decoration-none">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    <a href="{{ route('invoices.create') }}" class="btn-outline-gold text-decoration-none">
                        <i class="bi bi-receipt me-2"></i>Créer une facture
                    </a>
                    <a href="{{ route('products.index') }}" class="text-decoration-none" style="color:rgba(255,255,255,0.4);font-size:0.85rem;align-self:center">
                        ← Retour
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
