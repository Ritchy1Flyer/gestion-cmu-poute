@extends('layouts.app')

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            Demande de pharmacie
                        </div>
                        <h2 class="page-title">{{ $pharmacyRequest->request_number }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            <a href="{{ route('mes-demandes') }}" class="btn btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l6 6" />
                                    <path d="M5 12l6 -6" />
                                </svg>
                                Retour à mes demandes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <!-- Informations principales -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Détails de la demande</h3>
                                <div class="card-actions">
                                    {!! $pharmacyRequest->status_badge !!}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Numéro de demande</label>
                                            <div class="form-control-plaintext">{{ $pharmacyRequest->request_number }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Date de création</label>
                                            <div class="form-control-plaintext">
                                                {{ $pharmacyRequest->created_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Médicaments demandés</label>
                                    <div class="form-control-plaintext border rounded p-3 bg-light">
                                        {{ $pharmacyRequest->medications }}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Raison médicale</label>
                                    <div class="form-control-plaintext border rounded p-3 bg-light">
                                        {{ $pharmacyRequest->medical_reason }}
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Montant estimé</label>
                                            <div class="form-control-plaintext">
                                                @if ($pharmacyRequest->estimated_amount)
                                                    <span
                                                        class="text-success fw-bold">{{ number_format($pharmacyRequest->estimated_amount, 2) }}
                                                        €</span>
                                                @else
                                                    <span class="text-muted">Non spécifié</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Médecin prescripteur</label>
                                            <div class="form-control-plaintext">
                                                {{ $pharmacyRequest->doctor_name ?? 'Non spécifié' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($pharmacyRequest->prescription_file)
                                    <div class="mb-3">
                                        <label class="form-label">Ordonnance</label>
                                        <div class="form-control-plaintext">
                                            <a href="{{ Storage::url($pharmacyRequest->prescription_file) }}"
                                                target="_blank" class="btn btn-outline-primary btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24"
                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                    <path
                                                        d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                </svg>
                                                Voir l'ordonnance
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Statut et validation -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Statut de la demande</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Statut actuel</label>
                                    <div class="form-control-plaintext">
                                        {!! $pharmacyRequest->status_badge !!}
                                    </div>
                                </div>

                                @if ($pharmacyRequest->validated_at)
                                    <div class="mb-3">
                                        <label class="form-label">Date de validation</label>
                                        <div class="form-control-plaintext">
                                            {{ $pharmacyRequest->validated_at->format('d/m/Y à H:i') }}
                                        </div>
                                    </div>
                                @endif

                                @if ($pharmacyRequest->validator)
                                    <div class="mb-3">
                                        <label class="form-label">Validé par</label>
                                        <div class="form-control-plaintext">
                                            {{ $pharmacyRequest->validator->name }}
                                        </div>
                                    </div>
                                @endif

                                @if ($pharmacyRequest->admin_comment)
                                    <div class="mb-3">
                                        <label class="form-label">Commentaire administrateur</label>
                                        <div
                                            class="alert alert-{{ $pharmacyRequest->status === 'approved' ? 'success' : 'danger' }}">
                                            {{ $pharmacyRequest->admin_comment }}
                                        </div>
                                    </div>
                                @endif

                                @if ($pharmacyRequest->status === 'pending')
                                    <div class="alert alert-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <circle cx="12" cy="12" r="9" />
                                            <line x1="12" y1="8" x2="12.01" y2="8" />
                                            <polyline points="11,12 12,12 12,16 13,16" />
                                        </svg>
                                        Votre demande est en cours d'examen. Vous recevrez une notification par email dès
                                        qu'elle sera traitée.
                                    </div>
                                @elseif($pharmacyRequest->status === 'approved')
                                    <div class="alert alert-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                        Votre demande a été approuvée ! Vous pouvez vous rendre en pharmacie avec ce bon.
                                    </div>
                                @elseif($pharmacyRequest->status === 'rejected')
                                    <div class="alert alert-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24"
                                            height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 9v2m0 4v.01" />
                                            <path
                                                d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" />
                                        </svg>
                                        Votre demande a été rejetée. Vous pouvez soumettre une nouvelle demande si
                                        nécessaire.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
