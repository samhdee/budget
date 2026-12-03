@php
    use App\Models\Category;
    use App\Models\Label;
@endphp

<div
    id="modal-outing-form"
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

                    <input type="hidden" id="outing-id" name="id"/>

                    <div class="form-floating form-field">
                        <input
                            id="outing-name"
                            type="text"
                            name="name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                            required
                        />

                        <label for="outing-name">Nom *</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <input
                            id="outing-amount"
                            type="number"
                            name="amount"
                            class="form-control"
                            step=".01"
                           required
                        />
                        <label for="outing-amount">Montant *</label>
                    </div>

                    <div class="mt-3 form-field">
                        <label for="outing-labels-ids">Label(s)</label>

                        <select id="outing-labels-ids" name="labels" class="select2 form-select" style="width: 100%;" multiple>
                            <option value=""></option>

                            @php /** @var Label[] $label */ @endphp
                            @foreach ($labels as $label)
                                <option value="{{ $label->id }}">
                                    {{ $label->appellation }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <textarea id="outing-description" class="form-control" name="description" maxlength="255"></textarea>
                        <label for="outing-description">Description</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button id="outing-form-submit" type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
