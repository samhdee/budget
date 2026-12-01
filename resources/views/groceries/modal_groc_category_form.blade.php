@php
    use App\Models\Category;
    use App\Models\Label;
@endphp

<div
    id="modal-groc-categ-form"
    class="modal fade modal-form"
    tabindex="-1"
    aria-labelledby="categ-form-label"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="categ-edit-form" class="mt-4" method="POST" action="{{ route('groceries_category_store') }}">
                <div class="modal-header">
                    <h3 class="modal-title fs-4" id="categ-form-label"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="d-none alert alert-danger"></div>

                    <input type="hidden" id="categ-id" name="id"/>

                    <div class="form-floating form-field">
                        <input
                            id="categ-raw-name"
                            type="text"
                            name="name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                            required
                            readonly
                        />

                        <label for="categ-raw-name">Nom moche</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <input
                            id="categ-pretty_name"
                            type="text"
                            name="pretty_name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                        />

                        <label for="categ-pretty_name">Nom joli</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <textarea id="categ-description" class="form-control" name="description" maxlength="255"></textarea>
                        <label for="categ-description">Description</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button id="categ-form-submit" type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
