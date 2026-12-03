@php
    use App\Enums\TransactionType;
    use App\Models\Beneficiary;
    use App\Models\Category;
@endphp

<div
    id="modal-outings-bulk-delete-form"
    class="modal fade modal-bulk-form modal-bulk-delete"
    aria-labelledby="outings-bulk-delete-form-title"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="outings-bulk-delete-form-title" class="modal-title fs-4"></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form
                id="outings-bulk-delete-form"
                method="POST"
                action="{{ route('outings_bulk_delete') }}"
                data-list="#outings-handle-wrapper"
            >
                <div class="modal-body">
                    <div class="d-none alert alert-danger"></div>

                    <div>
                        Supprimer <span class="bulk-delete-nb"></span> sortie(s) ?
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button id="outings-bulk-delete-form-submit" type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
