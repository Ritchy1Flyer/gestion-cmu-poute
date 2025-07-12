 {{-- Modal nouvelle cotisation --}}
 <div class="modal modal-blur fade" id="modal-cotisation" tabindex="-1" role="dialog" aria-hidden="true">
     <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">Nouvelle Cotisation</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>
             <form action="{{ route('gerant.cotisation.store') }}" method="POST">
                 @csrf
                 <div class="modal-body">
                     <div class="row">
                         <div class="col-12">
                             <div class="mb-3">
                                 <label class="form-label">Bénéficiaire</label>
                                 <select name="user_id" class="form-select" required>
                                     <option value="">--Choisir un Bénéficiaire--</option>
                                     @foreach (\App\Models\Adherent::with('user')->get() as $adherent)
                                         <option value="{{ $adherent->user_id }}">
                                             {{ $adherent->user->nom }} {{ $adherent->user->prenom }} -
                                             {{ $adherent->code_beneficiaire }}
                                         </option>
                                     @endforeach
                                 </select>
                                 @error('user_id')
                                     <div class="text-danger small mt-1">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>
                     </div>

                     <div class="row">
                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Périodicité</label>
                                 <select name="periodicite" class="form-select" required>
                                     <option value="">--Choisir la périodicité--</option>
                                     @foreach (\App\Enums\Cotisations\PeriodiciteCotisation::cases() as $periodicite)
                                         <option value="{{ $periodicite->value }}">{{ $periodicite->name }}</option>
                                     @endforeach
                                 </select>
                                 @error('periodicite')
                                     <div class="text-danger small mt-1">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>

                         <div class="col-md-6">
                             <div class="mb-3">
                                 <label class="form-label">Montant (F)</label>
                                 <input type="number" name="montant" class="form-control" placeholder="1750"
                                     min="0" required>
                                 @error('montant')
                                     <div class="text-danger small mt-1">{{ $message }}</div>
                                 @enderror
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                     <button type="submit" class="btn btn-primary">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" class="icon me-1">
                             <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                             <polyline points="17,21 17,13 7,13 7,21"></polyline>
                             <polyline points="7,3 7,8 15,8"></polyline>
                         </svg>
                         Enregistrer
                     </button>
                 </div>
             </form>
         </div>
     </div>
 </div>
