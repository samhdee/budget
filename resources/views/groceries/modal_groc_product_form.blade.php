@php
    use App\Models\Category;
    use App\Models\Label;
@endphp

<div
    id="modal-groc-product-form"
    class="modal fade modal-form"
    tabindex="-1"
    aria-labelledby="groc-form-label"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="groc-edit-form" class="mt-4" method="POST" action="{{ route('groceries_store') }}">
                <div class="modal-header">
                    <h3 class="modal-title fs-4" id="groc-form-label"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="d-none alert alert-danger"></div>

                    <input type="hidden" id="groc-id" name="id"/>

                    <div class="form-floating form-field">
                        <input
                            id="groc-product-name"
                            type="text"
                            name="name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                            required
                            readonly
                        />

                        <label for="groc-product-name">Nom moche</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <input
                            id="groc-pretty_name"
                            type="text"
                            name="pretty_name"
                            class="form-control"
                            maxlength="255"
                            autocomplete="off"
                        />

                        <label for="groc-pretty_name">Nom joli</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <select id="groc-category-id" name="grocery_category_id" class="form-select" required>
                            <option value=""></option>

                            @php /** @var Category[] $category */ @endphp
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <label for="groc-category-id">Catégorie</label>
                    </div>

                    <div class="mt-3 form-floating form-field">
                        <textarea id="groc-description" class="form-control" name="description" maxlength="255"></textarea>
                        <label for="groc-description">Description</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button id="groc-form-submit" type="submit" class="btn btn-success">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>
