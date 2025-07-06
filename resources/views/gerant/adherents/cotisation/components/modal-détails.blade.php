 {{-- Modal détails adhérent --}}
 @if ($showModal && $selectedAdherent)
     <div class="modal modal-blur fade show" style="display: block;" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-xl" role="document">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title">
                         Cotisations de {{ $selectedAdherent->user->nom }} {{ $selectedAdherent->user->prenom }}
                     </h5>
                     <button type="button" class="btn-close" wire:click="closeModal"></button>
                 </div>
                 <div class="modal-body">
                     @if ($selectedAdherent->cotisations->count() > 0)
                         <div class="table-responsive">
                             <table class="table table-striped">
                                 <thead>
                                     <tr>
                                         <th>Périodicité</th>
                                         <th>Montant</th>
                                         <th>Date paiement</th>
                                         <th>Date expiration</th>
                                         <th>Type</th>
                                         <th>Statut</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     @foreach ($selectedAdherent->cotisations as $cotisation)
                                         <tr>
                                             <td>{{ $cotisation->periodicite }}</td>
                                             <td><strong>{{ number_format($cotisation->montant, 0, ',', ' ') }}
                                                     F</strong></td>
                                             <td>{{ $cotisation->date_paiement->format('d/m/Y') }}</td>
                                             <td>
                                                 @if ($cotisation->date_expirationt)
                                                     {{ \Carbon\Carbon::parse($cotisation->date_expirationt)->format('d/m/Y') }}
                                                 @else
                                                     N/A
                                                 @endif
                                             </td>
                                             <td>{{ $cotisation->typePaiement }}</td>
                                             <td>
                                                 @if ($cotisation->statut === 'payé')
                                                     <span class="badge bg-success">Payé</span>
                                                 @else
                                                     <span class="badge bg-danger">Expiré</span>
                                                 @endif
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                             </table>
                         </div>
                     @else
                         <div class="empty">
                             <p class="empty-title">Aucune cotisation</p>
                             <p class="empty-subtitle text-muted">Cet adhérent n'a encore effectué aucune cotisation.
                             </p>
                         </div>
                     @endif
                 </div>
             </div>
         </div>
     </div>
     <div class="modal-backdrop fade show"></div>
 @endif
