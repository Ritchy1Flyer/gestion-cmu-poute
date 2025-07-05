@if ($carnets->hasPages())
    <div class="d-flex mt-4 align-items-center justify-content-between">
        <div class="text-secondary">
            Affichage de <strong>{{ $carnets->firstItem() ?? 0 }}</strong> à
            <strong>{{ $carnets->lastItem() ?? 0 }}</strong>
            sur <strong>{{ $carnets->total() }}</strong> carnets
        </div>

        <div class="d-flex align-items-center">
            <div class="me-3">
                <select class="form-select form-select-sm" wire:model.live="perPage">
                    <option value="12">12 par page</option>
                    <option value="24">24 par page</option>
                    <option value="48">48 par page</option>
                </select>
            </div>
            {{ $carnets->links() }}
        </div>
    </div>
@endif
