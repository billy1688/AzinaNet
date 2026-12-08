<div class="modal fade" id="core-confirm-delete" tabindex="-1" aria-labelledby="core-confirm-delete-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="core-confirm-delete-title">{{ __('Confirm deletion') }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Cancel') }}"></button>
            </div>
            <div class="modal-body">{{ __('Are you sure you want to delete this record?') }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-danger" data-core-confirm-submit>{{ __('Delete') }}</button>
            </div>
        </div>
    </div>
</div>
