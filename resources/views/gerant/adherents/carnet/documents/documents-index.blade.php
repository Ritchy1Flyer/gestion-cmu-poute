@extends('layouts.default-dasbord')

@section('title', 'Gestion des Documents')

@section('contenu')
    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="page-pretitle">Gestion</div>
                        <h2 class="page-title">Documents à Imprimer</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
            <div class="container-xl">
                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Liste des Documents</h3>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Type Document</th>
                                            <th>Bénéficiaire</th>
                                            <th>Structure</th>
                                            <th>Date Émission</th>
                                            <th>Date Expiration</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($documents as $document)
                                            <tr>
                                                <td>{{ $document->id }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $document->typeDocument == 'ATTESTATION_DE_SOINS' ? 'blue' : ($document->typeDocument == 'BON_DE_PHARMACIE' ? 'green' : 'purple') }}">
                                                        {{ str_replace('_', ' ', $document->typeDocument) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <span class="avatar me-2">
                                                            {{ strtoupper(substr($document->beneficiare->user->prenom, 0, 1) . substr($document->beneficiare->user->nom, 0, 1)) }}
                                                        </span>
                                                        <div class="flex-fill">
                                                            <div class="font-weight-medium">
                                                                {{ $document->beneficiare->user->nom }}
                                                                {{ $document->beneficiare->user->prenom }}</div>
                                                            <div class="text-muted">
                                                                {{ $document->beneficiare->code_beneficiaire }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>{{ $document->structureSanitaire->nomStructure }}</div>
                                                    <div class="text-muted">
                                                        {{ $document->structureSanitaire->typeStructure }}</div>
                                                </td>
                                                <td>{{ $document->date_emission->format('d/m/Y') }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $document->date_expiration->isPast() ? 'red' : 'green' }}">
                                                        {{ $document->date_expiration->format('d/m/Y') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ route('documents.preview', $document->id) }}"
                                                            class="btn btn-white btn-sm" target="_blank">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                                <path
                                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                            </svg>
                                                            Prévisualiser
                                                        </a>
                                                        <a href="{{ route('documents.pdf', $document->id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon"
                                                                width="24" height="24" viewBox="0 0 24 24"
                                                                stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                <path
                                                                    d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                                <path d="M9 17h6" />
                                                                <path d="M9 13h6" />
                                                            </svg>
                                                            PDF
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <div class="empty">
                                                        <div class="empty-img">
                                                            <img src="/placeholder.svg?height=128&width=128" height="128"
                                                                alt="">
                                                        </div>
                                                        <p class="empty-title">Aucun document trouvé</p>
                                                        <p class="empty-subtitle text-muted">Les documents créés
                                                            apparaîtront ici</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($documents->hasPages())
                                <div class="card-footer">
                                    {{ $documents->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
