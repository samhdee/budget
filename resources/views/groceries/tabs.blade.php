<ul id="groceries-tabs" class="mt-4 nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            id="graphs-tab"
            class="nav-link active"
            data-bs-toggle="tab"
            data-bs-target="#graphs-tab-pane"
            type="button"
            role="tab"
            aria-controls="graphs-tab-pane"
            aria-selected="true"
        >
            Graphiques
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button
            id="list-tab"
            class="nav-link"
            data-bs-toggle="tab"
            data-bs-target="#list-tab-pane"
            type="button"
            role="tab"
            aria-controls="list-tab-pane"
            aria-selected="false"
        >
            Liste
        </button>
    </li>
</ul>

<div id="recurrences-tab-content" class="tab-content">
    <div
        id="graphs-tab-pane"
        class="tab-pane fade container show active"
        role="tabpanel"
        aria-labelledby="graphs-tab"
        tabindex="0"
    >
        <div id="general-wrapper" class="mt-5 list-wrapper">
            @include('groceries.graphs')
        </div>
    </div>

    <div
        id="list-tab-pane"
        class="tab-pane fade container"
        role="tabpanel"
        aria-labelledby="list-tab"
        tabindex="0"
    >
        @include('groceries.filters')

        <div id="groceries-list-wrapper" class="mt-5 list-wrapper">
            @include('groceries.list')
        </div>
    </div>
</div>
