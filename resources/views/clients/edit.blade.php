@extends('layouts.app')

@section('title', 'Modifier Client — CHAD PRID')

@push('styles')
<style>.invalid-feedback { color: #ff6b6b; font-size: 0.8rem; }</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="--bs-breadcrumb-divider-color:rgba(255,215,0,0.4)">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}" style="color:var(--gold);text-decoration:none">Clients</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.5)">Modifier</li>
            </ol>
        </nav>
        <h1>Modifier <span>Client</span></h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-chad p-4">

                {{-- UPDATE FORM --}}
                <form action="{{ route('clients.update', $client) }}" method="POST" id="updateForm">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label-chad">Nom complet *</label>
                        <input type="text" name="name" value="{{ old('name', $client->name) }}"
                               class="form-control-chad w-100 @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $client->email) }}"
                               class="form-control-chad w-100 @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Téléphone *</label>
                        <input type="text" name="phone" value="{{ old('phone', $client->phone) }}"
                               class="form-control-chad w-100 @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-chad">Adresse *</label>
                        <textarea name="address" rows="3"
                                  class="form-control-chad w-100 @error('address') is-invalid @enderror">{{ old('address', $client->address) }}</textarea>
                        @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-3 justify-content-between align-items-center flex-wrap">
                        {{-- Delete button triggers separate hidden form --}}
                        <button type="button" class="btn-outline-danger-chad"
                                onclick="if(confirm('Supprimer {{ addslashes($client->name) }} ?')) document.getElementById('deleteForm').submit()">
                            <i class="bi bi-trash me-1"></i>Supprimer
                        </button>
                        <div class="d-flex gap-3">
                            <a href="{{ route('clients.index') }}" class="btn-outline-gold text-decoration-none">Annuler</a>
                            <button type="submit" class="btn-gold">
                                <i class="bi bi-check-lg me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>

                {{-- DELETE FORM (outside update form, hidden) --}}
                <form id="deleteForm" action="{{ route('clients.destroy', $client) }}" method="POST" style="display:none">
                    @csrf @method('DELETE')
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
