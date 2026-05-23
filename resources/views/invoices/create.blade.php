@extends('layouts.app')

@section('title', 'Nouvelle Facture — CHAD PRID')

@push('styles')
<style>
    .invalid-feedback { color: #ff6b6b; font-size: 0.8rem; }

    .product-line {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,215,0,0.1);
        border-radius: 4px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        transition: border-color 0.3s;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .product-line:hover { border-color: rgba(255,215,0,0.25); }

    .totals-box {
        background: linear-gradient(135deg, rgba(255,215,0,0.06), rgba(255,215,0,0.02));
        border: 1px solid rgba(255,215,0,0.2);
        border-radius: 4px;
        padding: 1.5rem;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        font-size: 0.9rem;
    }

    .total-row:last-child { border-bottom: none; }

    .total-row.ttc {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--gold);
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 2px solid rgba(255,215,0,0.3);
        border-bottom: none;
    }

    .total-label { color: rgba(255,255,255,0.5); }
    .total-value { font-weight: 600; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('invoices.index') }}" style="color:var(--gold);text-decoration:none">Factures</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">Nouvelle</li>
            </ol>
        </nav>
        <h1>Nouvelle <span>Facture</span></h1>
    </div>
</div>

<div class="container pb-5">
    <form action="{{ route('invoices.store') }}" method="POST" id="invoiceForm">
        @csrf

        @if($errors->any())
        <div class="alert alert-chad alert-chad-danger mb-4">
            <i class="bi bi-exclamation-circle me-2" style="color:#ff4444"></i>
            <strong>Erreurs de validation :</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li style="font-size:0.85rem">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">
            <!-- LEFT: Form -->
            <div class="col-lg-8">

                <!-- Client & Date -->
                <div class="card-chad p-4 mb-4">
                    <h5 style="font-size:0.8rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:1.5rem">
                        <i class="bi bi-person me-2"></i>Informations générales
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-chad">Client *</label>
                            <select name="client_id" class="form-select-chad w-100 @error('client_id') is-invalid @enderror">
                                <option value="">— Sélectionner un client —</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-chad">Date *</label>
                            <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                                   class="form-control-chad w-100 @error('date') is-invalid @enderror">
                            @error('date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-chad">TVA (%)</label>
                            <input type="number" name="tva_rate" id="tvaRate" value="{{ old('tva_rate', 20) }}"
                                   min="0" max="100" step="0.01"
                                   class="form-control-chad w-100 @error('tva_rate') is-invalid @enderror">
                            @error('tva_rate')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="card-chad p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 style="font-size:0.8rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin:0">
                            <i class="bi bi-bag me-2"></i>Produits
                        </h5>
                        <button type="button" class="btn-outline-gold" id="addLineBtn" style="font-size:0.75rem;padding:0.4rem 1rem">
                            <i class="bi bi-plus me-1"></i>Ajouter une ligne
                        </button>
                    </div>

                    <div id="productLines">
                        <!-- Lines injected by JS -->
                    </div>

                    <div id="noLinesMsg" style="text-align:center;padding:2rem;color:rgba(255,255,255,0.3);font-size:0.85rem">
                        <i class="bi bi-bag-plus" style="font-size:2rem;display:block;margin-bottom:0.5rem;color:rgba(255,215,0,0.2)"></i>
                        Cliquez sur "Ajouter une ligne" pour ajouter des produits
                    </div>
                </div>
            </div>

            <!-- RIGHT: Totals -->
            <div class="col-lg-4">
                <div style="position:sticky;top:100px">
                    <div class="totals-box mb-4">
                        <h5 style="font-size:0.8rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:1.5rem">
                            <i class="bi bi-calculator me-2"></i>Récapitulatif
                        </h5>
                        <div class="total-row">
                            <span class="total-label">Total HT</span>
                            <span class="total-value" id="displayHT">0.00 MAD</span>
                        </div>
                        <div class="total-row">
                            <span class="total-label">TVA (<span id="displayTvaRate">20</span>%)</span>
                            <span class="total-value" id="displayTVA">0.00 MAD</span>
                        </div>
                        <div class="total-row ttc">
                            <span>Total TTC</span>
                            <span id="displayTTC">0.00 MAD</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-gold w-100" style="padding:1rem;font-size:0.9rem">
                        <i class="bi bi-check-circle me-2"></i>Créer la facture
                    </button>
                    <a href="{{ route('invoices.index') }}" class="btn-outline-gold w-100 text-decoration-none text-center d-block mt-3" style="padding:0.8rem">
                        Annuler
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Products data from server
    const productsData = @json($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'price' => $p->price]));

    let lineCount = 0;

    function buildProductOptions(selectedId = '') {
        let opts = '<option value="">— Choisir un produit —</option>';
        productsData.forEach(p => {
            const sel = p.id == selectedId ? 'selected' : '';
            opts += `<option value="${p.id}" data-price="${p.price}" ${sel}>${p.name} — ${parseFloat(p.price).toFixed(2)} MAD</option>`;
        });
        return opts;
    }

    function addLine(productId = '', qty = 1, price = '') {
        const idx = lineCount++;
        const linesDiv = document.getElementById('productLines');
        document.getElementById('noLinesMsg').style.display = 'none';

        const div = document.createElement('div');
        div.className = 'product-line';
        div.id = `line_${idx}`;
        div.innerHTML = `
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label-chad" style="font-size:0.7rem">Produit</label>
                    <select name="products[${idx}][id]" class="form-select-chad w-100 product-select" data-idx="${idx}">
                        ${buildProductOptions(productId)}
                    </select>
                </div>
                <div class="col-5 col-md-3">
                    <label class="form-label-chad" style="font-size:0.7rem">Quantité</label>
                    <input type="number" name="products[${idx}][qty]" value="${qty}" min="1"
                           class="form-control-chad w-100 qty-input" data-idx="${idx}">
                </div>
                <div class="col-5 col-md-3">
                    <label class="form-label-chad" style="font-size:0.7rem">Prix unitaire (MAD)</label>
                    <input type="number" name="products[${idx}][price]" value="${price}" min="0" step="0.01"
                           class="form-control-chad w-100 price-input" data-idx="${idx}" placeholder="0.00">
                </div>
                <div class="col-2 col-md-1 text-end">
                    <button type="button" class="btn btn-sm remove-line" data-idx="${idx}"
                            style="background:rgba(255,68,68,0.1);color:#ff6b6b;border:1px solid rgba(255,68,68,0.2);border-radius:2px;padding:0.5rem 0.6rem;margin-top:1.5rem">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <div class="text-end mt-1" style="font-size:0.8rem;color:rgba(255,215,0,0.6)">
                Sous-total : <span class="line-subtotal" data-idx="${idx}">0.00 MAD</span>
            </div>
        `;
        linesDiv.appendChild(div);

        // Auto-fill price when product selected
        div.querySelector('.product-select').addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            const priceInput = document.querySelector(`.price-input[data-idx="${this.dataset.idx}"]`);
            if (opt.dataset.price) {
                priceInput.value = parseFloat(opt.dataset.price).toFixed(2);
            }
            recalculate();
        });

        div.querySelector('.qty-input').addEventListener('input', recalculate);
        div.querySelector('.price-input').addEventListener('input', recalculate);

        div.querySelector('.remove-line').addEventListener('click', function() {
            document.getElementById(`line_${this.dataset.idx}`).remove();
            if (document.querySelectorAll('.product-line').length === 0) {
                document.getElementById('noLinesMsg').style.display = 'block';
            }
            recalculate();
        });

        // If product pre-selected, fill price
        if (productId) {
            const sel = div.querySelector('.product-select');
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.dataset.price && !price) {
                div.querySelector('.price-input').value = parseFloat(opt.dataset.price).toFixed(2);
            }
        }

        recalculate();
    }

    function recalculate() {
        let totalHT = 0;
        document.querySelectorAll('.product-line').forEach(line => {
            const idx = line.id.replace('line_', '');
            const qty   = parseFloat(document.querySelector(`.qty-input[data-idx="${idx}"]`)?.value) || 0;
            const price = parseFloat(document.querySelector(`.price-input[data-idx="${idx}"]`)?.value) || 0;
            const sub   = qty * price;
            totalHT += sub;
            const subtotalEl = document.querySelector(`.line-subtotal[data-idx="${idx}"]`);
            if (subtotalEl) subtotalEl.textContent = sub.toFixed(2) + ' MAD';
        });

        const tvaRate = parseFloat(document.getElementById('tvaRate').value) || 0;
        const tva     = totalHT * tvaRate / 100;
        const ttc     = totalHT + tva;

        document.getElementById('displayHT').textContent  = totalHT.toFixed(2) + ' MAD';
        document.getElementById('displayTVA').textContent = tva.toFixed(2) + ' MAD';
        document.getElementById('displayTTC').textContent = ttc.toFixed(2) + ' MAD';
        document.getElementById('displayTvaRate').textContent = tvaRate;
    }

    document.getElementById('addLineBtn').addEventListener('click', () => addLine());
    document.getElementById('tvaRate').addEventListener('input', recalculate);

    // Add one line by default
    addLine();
</script>
@endpush
