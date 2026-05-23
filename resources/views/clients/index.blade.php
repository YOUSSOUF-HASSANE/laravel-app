@extends('layouts.app')

@section('title', 'Clients — CHAD PRID')

@section('content')
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1>Nos <span>Clients</span></h1>
            <p style="color:rgba(255,255,255,0.4);font-size:0.8rem;letter-spacing:2px;text-transform:uppercase;margin:0">
                {{ $clients->count() }} client(s) enregistré(s)
            </p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn-gold text-decoration-none">
            <i class="bi bi-person-plus me-2"></i>Nouveau client
        </a>
    </div>
</div>

<div class="container pb-5">
    @if($clients->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-people" style="font-size:4rem;color:rgba(255,215,0,0.2)"></i>
            <h3 class="mt-3" style="color:rgba(255,255,255,0.4);font-weight:300">Aucun client</h3>
            <a href="{{ route('clients.create') }}" class="btn-gold text-decoration-none mt-3 d-inline-block">
                Ajouter le premier client
            </a>
        </div>
    @else
        <div class="card-chad overflow-hidden">
            <div class="table-responsive">
                <table class="table table-chad mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Adresse</th>
                            <th>Factures</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td style="color:rgba(255,215,0,0.5);font-size:0.8rem">{{ $client->id }}</td>
                            <td>
                                <div style="font-weight:600">{{ $client->name }}</div>
                            </td>
                            <td style="color:rgba(255,255,255,0.6);font-size:0.85rem">{{ $client->email }}</td>
                            <td style="color:rgba(255,255,255,0.6);font-size:0.85rem">{{ $client->phone }}</td>
                            <td style="color:rgba(255,255,255,0.6);font-size:0.85rem;max-width:150px">
                                {{ Str::limit($client->address, 30) }}
                            </td>
                            <td>
                                <span class="badge-gold">{{ $client->invoices_count }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('clients.show', $client) }}"
                                       class="btn btn-sm" style="background:rgba(255,215,0,0.1);color:var(--gold);border:1px solid rgba(255,215,0,0.2);border-radius:2px"
                                       title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}"
                                       class="btn btn-sm" style="background:rgba(255,255,255,0.05);color:rgba(255,255,255,0.7);border:1px solid rgba(255,255,255,0.1);border-radius:2px"
                                       title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST"
                                          onsubmit="return confirm('Supprimer {{ addslashes($client->name) }} ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm"
                                                style="background:rgba(255,68,68,0.1);color:#ff6b6b;border:1px solid rgba(255,68,68,0.2);border-radius:2px"
                                                title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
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
