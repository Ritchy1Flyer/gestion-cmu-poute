@if ($carnets->hasPages())
    <div class="card-footer">
        <div class="d-flex mt-4 align-items-center justify-content-between">
            <div class="text-secondary">
                Affichage de <strong>{{ $carnets->firstItem() ?? 0 }}</strong> à
                <strong>{{ $carnets->lastItem() ?? 0 }}</strong>
                sur <strong>{{ $carnets->total() }}</strong> carnets
            </div>
            <div class="d-flex align-items-center">
                {{ $carnets->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endif
