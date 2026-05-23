@extends('layouts.app')

@section('title', 'Produits — CHAD PRID')

@push('styles')
<style>
    .flip-card-container { perspective: 1200px; height: 420px; }
    .flip-card {
        width: 100%; height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
        cursor: pointer;
    }
    .flip-card-container:hover .flip-card { transform: rotateY(180deg); }
    .flip-card-front, .flip-card-back {
        position: absolute; inset: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 4px; overflow: hidden;
    }
    .flip-card-front {
        background: var(--dark2);
        border: 1px solid rgba(255,215,0,0.1);
    }
    .flip-card-back {
        background: linear-gradient(135deg, #1a1a1a, #0d0d0d);
        border: 1px solid rgba(255,215,0,0.3);
        transform: rotateY(180deg);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 2rem; text-align: center;
    }
    .flip-card-img { width: 100%; height: 260px; object-fit: cover; }
    .flip-card-placeholder {
        width: 100%; height: 260px;
        background: linear-gradient(135deg, #111, #1a1a1a);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        border-bottom: 1px solid rgba(255,215,0,0.1);
    }
    .flip-card-placeholder .ph-icon { font-size: 3rem; color: rgba(255,215,0,0.3); margin-bottom: 0.5rem; }
    .flip-card-placeholder .ph-name {
        font-size: 0.75rem; font-weight: 600; letter-spacing: 2px;
        text-transform: uppercase; color: rgba(255,215,0,0.5);
        text-align: center; padding: 0 1rem;
    }
    .flip-card-info { padding: 1.2rem; }
    .flip-card-name { font-size: 0.9rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--white); margin-bottom: 0.3rem; }
    .flip-card-price { font-size: 1.3rem; font-weight: 800; color: var(--gold); }
    .flip-back-title { font-size: 1rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); margin-bottom: 1rem; }
    .flip-back-desc { font-size: 0.82rem; color: rgba(255,255,255,0.7); line-height: 1.6; margin-bottom: 1.5rem; }
    .flip-back-price { font-size: 1.8rem; font-weight: 900; color: var(--gold); margin-bottom: 1.5rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Nos <span>Produits</span></h1>
            <p style="color:rgba(255,255,255,0.4);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;margin:0">
                Collection CHAD PRID 2025
            </p>
        </div>
        <a href="{{ route('products.create') }}" class="btn-gold text-decoration-none">
            <i class="bi bi-plus-lg me-2"></i>Ajouter un produit
        </a>
    </div>
</div>

<div class="container pb-5">
    @if($products->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size:4rem;color:rgba(255,215,0,0.2)"></i>
            <h3 class="mt-3" style="color:rgba(255,255,255,0.4);font-weight:300">Aucun produit</h3>
            <a href="{{ route('products.create') }}" class="btn-gold text-decoration-none mt-3 d-inline-block">
                Ajouter le premier produit
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="flip-card-container">
                    <div class="flip-card">
                        <div class="flip-card-front">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="flip-card-img">
                            @else
                                <div class="flip-card-placeholder">
                                    <div class="ph-icon"><i class="bi bi-bag"></i></div>
                                    <div class="ph-name">{{ $product->name }}</div>
                                </div>
                            @endif
                            <div class="flip-card-info">
                                <div class="flip-card-name">{{ Str::limit($product->name, 28) }}</div>
                                <div class="flip-card-price">{{ number_format($product->price, 2) }} MAD</div>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <div class="flip-back-title">{{ Str::limit($product->name, 22) }}</div>
                            <div class="flip-back-desc">{{ $product->description ?? 'Pièce exclusive CHAD PRID.' }}</div>
                            <div class="flip-back-price">{{ number_format($product->price, 2) }} MAD</div>
                            <div class="d-flex gap-2 flex-wrap justify-content-center">
                                <a href="{{ route('products.show', $product) }}" class="btn-outline-gold text-decoration-none" style="font-size:0.72rem;padding:0.45rem 0.9rem">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="btn-gold text-decoration-none" style="font-size:0.72rem;padding:0.45rem 0.9rem">
                                    <i class="bi bi-pencil me-1"></i>Modifier
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
