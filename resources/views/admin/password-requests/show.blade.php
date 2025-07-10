@extends('layouts.default-dasbord')

@section('title', 'Validation Des Demandes')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Demande de réinitialisation de mot de passe
                        </div>
                        <h2 class="page-title">
                            Détails de la demande #{{ $passwordRequest->id }}
                        </h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('admin.password-requests.index') }}" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l6 6" />
                                    <path d="M5 12l6 -6" />
                                </svg>
                                Retour à la liste
                            </a>
                            @if ($passwordRequest->status === 'pending')
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <div class="dropdown-menu">
                                        <form action="{{ route('admin.password-requests.process', $passwordRequest) }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="process">
                                            <button type="submit" class="dropdown-item text-success">
                                                Générer un nouveau mot de passe
                                            </button>
                                        </form>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('admin.password-requests.process', $passwordRequest) }}"
                                            method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="dropdown-item text-danger">
                                                Rejeter la demande
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <!-- Informations utilisateur -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations utilisateur</h3>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <span class="avatar bg-primary text-white">
                                        {{ strtoupper(substr($passwordRequest->user->prenom, 0, 1) . substr($passwordRequest->user->nom, 0, 1)) }}
                                    </span>
                                    <div class="ms-3">
                                        <div class="fw-bold">{{ $passwordRequest->user->nom }}
                                            {{ $passwordRequest->user->nom }}</div>
                                        <div class="text-muted">{{ $passwordRequest->user->email }}</div>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <strong>Membre depuis :</strong>
                                    {{ $passwordRequest->user->created_at->format('d/m/Y') }}
                                </div>
                                <div class="mb-2">
                                    <strong>Rôle :</strong>
                                    <span
                                        class="badge bg-{{ $passwordRequest->user->profil === 'admin' ? 'red' : 'blue' }}">
                                        {{ ucfirst($passwordRequest->user->profil->value) }}
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <strong>Email vérifié :</strong>
                                    @if ($passwordRequest->user->email_verified_at)
                                        <span class="badge bg-success">Oui</span>
                                    @else
                                        <span class="badge bg-warning">Non</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Détails de la demande -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Détails de la demande</h3>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <strong>Statut :</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        {!! $passwordRequest->status_badge !!}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <strong>Date de demande :</strong>
                                    </div>
                                    <div class="col-sm-9">
                                        {{ $passwordRequest->requested_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                                @if ($passwordRequest->processed_at)
                                    <div class="row mb-3">
                                        <div class="col-sm-3">
                                            <strong>Traité le :</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $passwordRequest->processed_at->format('d/m/Y à H:i') }}
                                        </div>
                                    </div>
                                @endif
                                @if ($passwordRequest->admin)
                                    <div class="row mb-3">
                                        <div class="col-sm-3">
                                            <strong>Traité par :</strong>
                                        </div>
                                        <div class="col-sm-9">
                                            {{ $passwordRequest->admin->prenom }} {{ $passwordRequest->admin->nom }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.composants.footer')
    </div>
@endsection
