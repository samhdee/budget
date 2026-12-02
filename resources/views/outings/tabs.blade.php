<ul id="goings-out-tabs" class="mt-4 nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            id="list-tab"
            class="nav-link {{ empty($active_tabs) || $active_tabs === 'list' ? 'active' : '' }}"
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
            class="nav-link {{ !empty($active_tabs) && $active_tabs === 'handle' ? 'active' : '' }}"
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

<div id="goings-out-tab-content" class="tab-content">
    <div
        id="list-tab-pane"
        class="tab-pane fade container {{ empty($active_tabs) || $active_tabs === 'list' ? 'show active' : '' }}"
        role="tabpanel"
        aria-labelledby="list-tab"
        tabindex="0"
    >
        <div id="goings-out-list-wrapper" class="mt-5 list-wrapper">
            @include('outings.list')
        </div>
    </div>

    <div
        id="handle-tab-pane"
        class="tab-pane fade container {{ !empty($active_tabs) && $active_tabs === 'handle' ? 'show active' : '' }}"
        role="tabpanel"
        aria-labelledby="handle-tab"
        tabindex="0"
    >
        <div id="goings-out-handle-wrapper" class="mt-5 list-wrapper">
            @include('outings.handle')
        </div>
    </div>
</div>
