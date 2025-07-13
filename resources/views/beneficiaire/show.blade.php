@extends('layouts.default-dasbord')

@section('title', 'Détail de la demande - ' . $pharmacyRequest->request_number)

@section('contenu')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">
                            <a href="{{ route('pharmacy-requests-users.index') }}">Mes demandes</a>
                        </div>
                        <h2 class="page-title">{{ $pharmacyRequest->request_number }}</h2>
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        <div class="btn-list">
                            @if ($pharmacyRequest->prescription_file_path)
                                <a href="{{ Storage::disk('public')->url($pharmacyRequest->prescription_file_path) }}"
                                    target="_blank" class="btn btn-outline-secondary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    </svg>
                                    Voir l'ordonnance
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <!-- Informations de la demande -->
                    <div class="col-lg-4">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">Informations de la demande</h3>
                            </div>
                            <div class="card-body">
                                <div class="datagrid">
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Numéro</div>
                                        <div class="datagrid-content">{{ $pharmacyRequest->request_number }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Statut</div>
                                        <div class="datagrid-content">{!! $pharmacyRequest->status_badge !!}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Date de création</div>
                                        <div class="datagrid-content">
                                            {{ $pharmacyRequest->created_at->format('d/m/Y à H:i') }}</div>
                                    </div>
                                    <div class="datagrid-item">
                                        <div class="datagrid-title">Montant estimé</div>
                                        <div class="datagrid-content">
                                            <strong>{{ number_format($pharmacyRequest->estimated_amount, 0, ',', ' ') }}
                                                FCFA</strong>
                                        </div>
                                    </div>
                                    @if ($pharmacyRequest->processed_at)
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">Traité le</div>
                                            <div class="datagrid-content">
                                                {{ $pharmacyRequest->processed_at->format('d/m/Y à H:i') }}</div>
                                        </div>
                                    @endif
                                    @if ($pharmacyRequest->processedBy)
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">Traité par</div>
                                            <div class="datagrid-content">{{ $pharmacyRequest->processedBy->nom_complet }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Informations médicales</h3>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Raison médicale</label>
                                    <div class="form-control-plaintext">{{ $pharmacyRequest->medical_reason }}</div>
                                </div>
                                @if ($pharmacyRequest->doctor_name)
                                    <div class="mb-3">
                                        <label class="form-label">Médecin</label>
                                        <div class="form-control-plaintext">{{ $pharmacyRequest->doctor_name }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Liste des médicaments -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Médicaments demandés</h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <thead>
                                            <tr>
                                                <th>Médicament</th>
                                                <th>Qté Demandée</th>
                                                <th>Qté Approuvée</th>
                                                <th>Prix Unitaire</th>
                                                <th>Sous-total</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pharmacyRequest->lignesDemandes as $ligne)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $ligne->medicament->nom_commercial }}</strong>
                                                            @if ($ligne->medicament->dci_principe_actif)
                                                                <br><small
                                                                    class="text-muted">{{ $ligne->medicament->dci_principe_actif }}</small>
                                                            @endif
                                                            <br><small class="text-muted">{{ $ligne->medicament->dosage }}
                                                                - {{ $ligne->medicament->forme_galenique }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-azure">{{ $ligne->quantite_demandee }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-info">{{ $ligne->quantite_approuvee ?? 0 }}</span>
                                                    </td>
                                                    <td>{{ number_format($ligne->prix_unitaire_au_moment_demande, 0, ',', ' ') }}
                                                        FCFA</td>
                                                    <td>
                                                        <strong>{{ number_format($ligne->approved_subtotal, 0, ',', ' ') }}
                                                            FCFA</strong>
                                                    </td>
                                                    <td>
                                                        @switch($ligne->status->value)
                                                            @case('pending')
                                                                <span class="badge bg-warning">En attente</span>
                                                            @break

                                                            @case('approved')
                                                                <span class="badge bg-success">Approuvé</span>
                                                            @break

                                                            @case('rejected')
                                                                <span class="badge bg-danger">Rejeté</span>
                                                            @break
                                                        @endswitch
                                                        @if ($ligne->admin_notes)
                                                            <br><small class="text-muted">{{ $ligne->admin_notes }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="4">Total approuvé</th>
                                                <th>{{ number_format($pharmacyRequest->total_approved_amount, 0, ',', ' ') }}
                                                    FCFA</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
