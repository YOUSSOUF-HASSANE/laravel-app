@extends('layouts.app')

@section('title', 'Nouveau Client — CHAD PRID')

@push('styles')
<style>
    .invalid-feedback { color: #ff6b6b; font-size: 0.8rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" style="color:var(--gold);text-decoration:none">Clients</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">Nouveau</li>
            </ol>
        </nav>
        <h1>Nouveau <span>Client</span></h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-chad p-4">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label-chad">Nom complet *</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control-chad w-100 @error('name') is-invalid @enderror"
                               placeholder="Ex: Boutique Style">
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control-chad w-100 @error('email') is-invalid @enderror"
                               placeholder="contact@exemple.ma">
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Téléphone *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control-chad w-100 @error('phone') is-invalid @enderror"
                               placeholder="0612345678">
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Adresse *</label>
                        <textarea name="address" rows="3"
                                  class="form-control-chad w-100 @error('address') is-invalid @enderror"
                                  placeholder="Adresse complète...">{{ old('address') }}</textarea>
                        @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('clients.index') }}" class="btn-outline-gold text-decoration-none">Annuler</a>
                        <button type="submit" class="btn-gold">
                            <i class="bi bi-check-lg me-2"></i>Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
