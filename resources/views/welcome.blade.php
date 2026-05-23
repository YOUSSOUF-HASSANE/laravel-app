@extends('layouts.app')

@section('title', 'CHAD PRID — Luxe Streetwear')

@push('styles')
<style>
    body { overflow-x: hidden; }

    /* ===== HERO ===== */
    .hero-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        background: radial-gradient(ellipse at center, #1a1a1a 0%, #000 70%);
    }

    .hero-bg-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,215,0,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,215,0,0.04) 1px, transparent 1px);
        background-size: 60px 60px;
        animation: gridMove 20s linear infinite;
    }

    @keyframes gridMove {
        0% { transform: translateY(0); }
        100% { transform: translateY(60px); }
    }

    .hero-glow {
        position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(255,215,0,0.08) 0%, transparent 70%);
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        animation: glowPulse 4s ease-in-out infinite;
    }

    @keyframes glowPulse {
        0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
        50% { opacity: 1; transform: translate(-50%, -50%) scale(1.1); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        perspective: 1000px;
    }

    .hero-brand {
        font-size: clamp(4rem, 12vw, 10rem);
        font-weight: 900;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        background: linear-gradient(135deg, #fff 0%, var(--gold) 40%, #fff 60%, var(--gold) 100%);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 3s ease-in-out infinite, heroFloat 6s ease-in-out infinite;
        transform-style: preserve-3d;
        display: block;
    }

    @keyframes shimmer {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes heroFloat {
        0%, 100% { transform: rotateX(0deg) translateY(0px); }
        25% { transform: rotateX(3deg) translateY(-10px); }
        75% { transform: rotateX(-3deg) translateY(5px); }
    }

    .hero-subtitle {
        font-size: clamp(0.9rem, 2vw, 1.2rem);
        font-weight: 300;
        letter-spacing: 0.4em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.6);
        margin: 1rem 0 2.5rem;
        animation: fadeInUp 1s ease 0.5s both;
    }

    .hero-tagline {
        font-size: clamp(1.2rem, 3vw, 1.8rem);
        font-weight: 600;
        color: var(--gold);
        letter-spacing: 0.1em;
        margin-bottom: 0.5rem;
        animation: fadeInUp 1s ease 0.3s both;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-cta {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease 0.8s both;
    }

    .btn-hero-primary {
        background: linear-gradient(135deg, var(--gold), var(--gold-dark));
        color: #000;
        font-weight: 800;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 2px;
        text-decoration: none;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-hero-primary::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s ease;
    }

    .btn-hero-primary:hover::before { left: 100%; }
    .btn-hero-primary:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 15px 40px rgba(255,215,0,0.5);
        color: #000;
    }

    .btn-hero-secondary {
        background: transparent;
        color: var(--white);
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        border: 1px solid rgba(255,255,255,0.4);
        padding: 1rem 2.5rem;
        border-radius: 2px;
        text-decoration: none;
        transition: all 0.4s ease;
    }

    .btn-hero-secondary:hover {
        border-color: var(--gold);
        color: var(--gold);
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(255,215,0,0.2);
    }

    .hero-scroll {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        animation: bounce 2s ease-in-out infinite;
        color: rgba(255,215,0,0.6);
        font-size: 1.5rem;
    }

    @keyframes bounce {
        0%, 100% { transform: translateX(-50%) translateY(0); }
        50% { transform: translateX(-50%) translateY(10px); }
    }
</style>
@endpush

<style>
    /* ===== PRODUCTS SECTION ===== */
    .section-title {
        font-size: clamp(1.5rem, 4vw, 2.5rem);
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .section-title span { color: var(--gold); }

    .section-subtitle {
        text-align: center;
        color: rgba(255,255,255,0.5);
        font-size: 0.85rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 3rem;
    }

    /* ===== FLIP CARDS ===== */
    .flip-card-container {
        perspective: 1200px;
        height: 420px;
    }

    .flip-card {
        width: 100%;
        height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
        cursor: pointer;
    }

    .flip-card-container:hover .flip-card {
        transform: rotateY(180deg);
    }

    .flip-card-front,
    .flip-card-back {
        position: absolute;
        inset: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 4px;
        overflow: hidden;
    }

    .flip-card-front {
        background: var(--dark2);
        border: 1px solid rgba(255,215,0,0.1);
    }

    .flip-card-back {
        background: linear-gradient(135deg, #1a1a1a, #0d0d0d);
        border: 1px solid rgba(255,215,0,0.3);
        transform: rotateY(180deg);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        text-align: center;
    }

    .flip-card-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }

    .flip-card-placeholder {
        width: 100%;
        height: 260px;
        background: linear-gradient(135deg, #111, #1a1a1a);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid rgba(255,215,0,0.1);
    }

    .flip-card-placeholder .placeholder-icon {
        font-size: 3rem;
        color: rgba(255,215,0,0.3);
        margin-bottom: 0.5rem;
    }

    .flip-card-placeholder .placeholder-name {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,215,0,0.5);
        text-align: center;
        padding: 0 1rem;
    }

    .flip-card-info {
        padding: 1.2rem;
    }

    .flip-card-name {
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--white);
        margin-bottom: 0.3rem;
    }

    .flip-card-price {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--gold);
    }

    .flip-card-back-title {
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .flip-card-back-desc {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.7);
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .flip-card-back-price {
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--gold);
        margin-bottom: 1.5rem;
    }

    /* ===== CONTACT SECTION ===== */
    .contact-section {
        background: linear-gradient(135deg, var(--dark2), var(--dark3));
        border-top: 1px solid rgba(255,215,0,0.15);
        border-bottom: 1px solid rgba(255,215,0,0.15);
        padding: 5rem 0;
    }

    .contact-card {
        background: rgba(255,215,0,0.04);
        border: 1px solid rgba(255,215,0,0.15);
        border-radius: 4px;
        padding: 2rem;
        text-align: center;
        transition: all 0.4s ease;
    }

    .contact-card:hover {
        background: rgba(255,215,0,0.08);
        border-color: rgba(255,215,0,0.4);
        transform: translateY(-8px) rotateX(5deg);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    }

    .contact-icon {
        font-size: 2.5rem;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .contact-label {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.4);
        margin-bottom: 0.5rem;
    }

    .contact-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--white);
    }

    /* ===== STATS ===== */
    .stats-section {
        padding: 4rem 0;
        background: var(--black);
    }

    .stat-item {
        text-align: center;
        padding: 1.5rem;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 900;
        color: var(--gold);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.4);
        margin-top: 0.5rem;
    }
</style>

@section('content')

<!-- HERO -->
<section class="hero-section">
    <div class="hero-bg-grid"></div>
    <div class="hero-glow"></div>

    <div class="hero-content container">
        @if(file_exists(public_path('images/logo.png')))
            <div style="margin-bottom:1.5rem;animation: fadeInUp 1s ease 0.1s both">
                <img src="{{ asset('images/logo.png') }}"
                     alt="CHAD PRID"
                     style="height:clamp(80px,15vw,180px);width:auto;object-fit:contain;filter:drop-shadow(0 0 40px rgba(255,215,0,0.5)) brightness(1.1)">
            </div>
        @else
            <span class="hero-brand">CHAD PRID</span>
        @endif
        <p class="hero-tagline">Votre marque de vêtements haut de gamme</p>
        <p class="hero-subtitle">Luxe · Streetwear · Élégance</p>
        <div class="hero-cta">
            <a href="{{ route('products.index') }}" class="btn-hero-primary">
                <i class="bi bi-bag me-2"></i>Voir nos produits
            </a>
            <a href="{{ route('invoices.create') }}" class="btn-hero-secondary">
                <i class="bi bi-receipt me-2"></i>Créer une facture
            </a>
        </div>
    </div>

    <div class="hero-scroll">
        <i class="bi bi-chevron-double-down"></i>
    </div>
</section>

<!-- STATS -->
<section class="stats-section">
    <div class="container">
        <div class="row g-0">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Premium</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">{{ $featuredProducts->count() }}+</div>
                    <div class="stat-label">Produits</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">2025</div>
                    <div class="stat-label">Collection</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Style</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="py-5" style="background: var(--dark);">
    <div class="container">
        <h2 class="section-title">Nos <span>Créations</span></h2>
        <p class="section-subtitle">Collection exclusive CHAD PRID 2025</p>

        @if($featuredProducts->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-bag-x" style="font-size:3rem;color:rgba(255,215,0,0.3)"></i>
                <p class="mt-3" style="color:rgba(255,255,255,0.4)">Aucun produit pour le moment.</p>
                <a href="{{ route('products.create') }}" class="btn-gold mt-3 d-inline-block text-decoration-none">
                    Ajouter un produit
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($featuredProducts as $product)
                <div class="col-6 col-md-4">
                    <div class="flip-card-container">
                        <div class="flip-card">
                            <!-- FRONT -->
                            <div class="flip-card-front">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="flip-card-img">
                                @else
                                    <div class="flip-card-placeholder">
                                        <div class="placeholder-icon"><i class="bi bi-bag"></i></div>
                                        <div class="placeholder-name">{{ $product->name }}</div>
                                    </div>
                                @endif
                                <div class="flip-card-info">
                                    <div class="flip-card-name">{{ Str::limit($product->name, 30) }}</div>
                                    <div class="flip-card-price">{{ number_format($product->price, 2) }} MAD</div>
                                </div>
                            </div>
                            <!-- BACK -->
                            <div class="flip-card-back">
                                <div class="flip-card-back-title">{{ Str::limit($product->name, 25) }}</div>
                                <div class="flip-card-back-desc">
                                    {{ $product->description ?? 'Pièce exclusive de la collection CHAD PRID.' }}
                                </div>
                                <div class="flip-card-back-price">{{ number_format($product->price, 2) }} MAD</div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn-outline-gold text-decoration-none" style="font-size:0.75rem;padding:0.5rem 1rem">
                                        <i class="bi bi-eye me-1"></i>Voir
                                    </a>
                                    <a href="{{ route('invoices.create') }}" class="btn-gold text-decoration-none" style="font-size:0.75rem;padding:0.5rem 1rem">
                                        <i class="bi bi-plus me-1"></i>Facture
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('products.index') }}" class="btn-outline-gold text-decoration-none">
                    <i class="bi bi-grid me-2"></i>Voir tous les produits
                </a>
            </div>
        @endif
    </div>
</section>

<!-- CONTACT -->
<section class="contact-section">
    <div class="container">
        <h2 class="section-title mb-2">Nous <span>Contacter</span></h2>
        <p class="section-subtitle">Rejoignez la communauté CHAD PRID</p>

        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="contact-card">
                    <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
                    <div class="contact-label">Téléphone</div>
                    <div class="contact-value">0655258389</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="contact-card">
                    <div class="contact-icon"><i class="bi bi-tiktok"></i></div>
                    <div class="contact-label">TikTok</div>
                    <div class="contact-value">chad prid</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="contact-card">
                    <div class="contact-icon"><i class="bi bi-instagram"></i></div>
                    <div class="contact-label">Instagram</div>
                    <div class="contact-value">chad prid</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="contact-card">
                    <div class="contact-icon"><i class="bi bi-envelope-fill"></i></div>
                    <div class="contact-label">Email</div>
                    <div class="contact-value" style="font-size:0.9rem">chadprid@gmail.com</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Parallax effect on hero
    window.addEventListener('scroll', () => {
        const scrollY = window.scrollY;
        const heroBg = document.querySelector('.hero-bg-grid');
        if (heroBg) {
            heroBg.style.transform = `translateY(${scrollY * 0.3}px)`;
        }
    });
</script>
@endpush
