<ul id="outings-tabs" class="mt-4 nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            id="list-tab"
            class="nav-link {{ empty($active_tab) || $active_tab === 'list-tab' ? 'active' : '' }}"
            data-bs-toggle="tab"
            data-bs-target="#list-tab-pane"
            type="button"
            role="tab"
            aria-controls="list-tab-pane"
            aria-selected="true"
        >
            Liste
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button
            id="handle-tab"
            class="nav-link {{ !empty($active_tab) && $active_tab === 'handle-tab' ? 'active' : '' }}"
            data-bs-toggle="tab"
            data-bs-target="#handle-tab-pane"
            type="button"
            role="tab"
            aria-controls="handle-tab-pane"
            aria-selected="false"
        >
            Gérer
        </button>
    </li>
</ul>

<div id="outings-tab-content" class="tab-content">
    <div
        id="list-tab-pane"
        class="tab-pane fade container {{ empty($active_tab) || $active_tab === 'list-tab' ? 'show active' : '' }}"
        role="tabpanel"
        aria-labelledby="list-tab"
        tabindex="0"
    >
        <div class="mt-3">
            @include('outings.filters')
        </div>

        <div id="outings-list-wrapper" class="mt-4 list-wrapper">
            @include('outings.list')
        </div>
    </div>

    <div
        id="handle-tab-pane"
        class="tab-pane fade container {{ !empty($active_tab) && $active_tab === 'handle-tab' ? 'show active' : '' }}"
        role="tabpanel"
        aria-labelledby="handle-tab"
        tabindex="0"
    >
        <div id="outings-handle-wrapper" class="mt-4 list-wrapper">
            @include('outings.handle')
        </div>
    </div>
</div>
