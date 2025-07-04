<div class="row row-cards" id="carnetsGrid">
    @forelse ($carnets as $carnet)
        @include('gerant.adherents.carnet.components.carnet-card', ['carnet' => $carnet])
    @empty
        @include('gerant.adherents.carnet.components.empty-state')
    @endforelse
</div>

<!-- Loading state -->
<div id="loadingState" class="row row-cards" style="display: none;">
    @for ($i = 0; $i < 6; $i++)
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <div class="placeholder-glow">
                        <div class="placeholder col-7"></div>
                        <div class="placeholder col-4"></div>
                        <div class="placeholder col-4"></div>
                        <div class="placeholder col-6"></div>
                        <div class="placeholder col-8"></div>
                    </div>
                </div>
            </div>
        </div>
    @endfor
</div>
