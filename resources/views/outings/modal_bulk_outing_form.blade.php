@php
    use App\Models\Label;
@endphp

<div
    id="modal-outing-bulk-form"
    class="modal fade modal-bulk-form"
    aria-labelledby="outing-bulk-form-title"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="outing-bulk-form-title" class="modal-title fs-4"></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="outing-bulk-edit-form" method="POST" action="{{ route('outings_bulk_store') }}">
                    <div class="d-none alert alert-danger"></div>

                    <div class="mt-3 form-floating form-field">
                        <input
                            id="outing-amount"
                            type="number"
                            name="amount"
                            class="form-control"
                            step=".01"
                        />
                        <label for="outing-amount">Montant</label>
                    </div>

                    <div class="mt-3 form-field">
                        <label for="outing-labels-ids">Label(s)</label>

                        <select
                            id="outing-labels-ids"
                            name="labels"
                            class="select2 form-select"
                            style="width: 100%;"
                            multiple
                        >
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
                        <textarea id="outing-description" class="form-control" name="description"
                                  maxlength="255"></textarea>
                        <label for="outing-description">Description</label>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button id="outing-bulk-form-submit" type="submit" class="btn btn-success">Envoyer</button>
            </div>
        </div>
    </div>
</div>
