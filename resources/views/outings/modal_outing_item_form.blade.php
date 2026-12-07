@php
    use App\Models\Category;
    use App\Models\Label;
@endphp

<div
    id="modal-outing-item-form"
    class="modal fade modal-form"
    tabindex="-1"
    aria-labelledby="outing-form-label"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form
                id="outing-edit-form"
                class="mt-4"
                method="POST"
                action="{{ route('outings_store') }}"
                data-list="#outings-handle-wrapper"
            >
                <div class="modal-header">
                    <h3 class="modal-title fs-4" id="outing-form-label"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="d-none alert alert-danger"></div>

                    <input type="hidden" id="item-id" name="id"/>

                    <div class="form-floating form-field">
                        <input
                            id="item-name"
                            type="text"
                            name="name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                            required
                        />

                        <label for="item-name">Nom *</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <input id="item-occurred-at" type="date" name="occurred_at" class="form-control" required />
                        <label for="item-occurred-at">Date *</label>
                    </div>

                    <div class="mt-3 form-field">
                        <label for="item-outings-ids">Trajet(s)</label>

                        <select
                            id="item-outings-ids"
                            name="outings_ids"
                            class="select2 form-select"
                            style="width: 100%;"
                            multiple
                        >
                            <option value=""></option>
                        </select>
                    </div>

                    <div class="mt-3 form-field">
                        <label>Transaction(s)</label>

                        <div class="outing-item-transactions-ids-wrapper row align-items-center position-relative">
                            <input
                                name="transaction_ids[]"
                                class="item-transaction-id"
                                type="text"
                            />

                            <div class="col-10">
                                <input
                                    class="item-transaction-search form-control"
                                    type="text"
                                    data-url="{{ route('outings_item_transac_search') }}"
                                    disabled
                                />
                            </div>

                            <div class="col-2">
                                <button class="btn btn-sm btn-success add-item-transaction" disabled>
                                    <i class="fas fa-plus"></i>
                                </button>

                                <button class="d-none btn btn-sm btn-danger remove-item-transaction">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                            <div class="d-none position-absolute item-transactions-list">
                                <div class="d-none p-1 item-transaction-list-item template" role="button">
                                    <span class="item-transaction-date"></span>
                                    :
                                    <span class="item-transaction-amount"></span>
                                    –
                                    <span class="item-transaction-benef-name"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <textarea id="item-description" class="form-control" name="description" maxlength="255"></textarea>
                        <label for="item-description">Description</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button id="item-form-submit" type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
