<ul id="goals-tabs" class="mt-4 nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button
            id="charges-tab"
            class="nav-link active"
            data-bs-toggle="tab"
            data-bs-target="#charges-tab-pane"
            type="button"
            role="tab"
            aria-controls="charges-tab-pane"
            aria-selected="true"
        >
            Charges
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button
            id="leasures-tab"
            class="nav-link"
            data-bs-toggle="tab"
            data-bs-target="#leasures-tab-pane"
            type="button"
            role="tab"
            aria-controls="leasures-tab-pane"
            aria-selected="false"
        >
            Loisirs
        </button>
    </li>
</ul>

<div id="recurrences-tab-content" class="tab-content">
    <div
        id="charges-tab-pane"
        class="tab-pane fade container show active"
        role="tabpanel"
        aria-labelledby="charges-tab"
        tabindex="0"
    >
        <div id="general-wrapper" class="mt-5 list-wrapper">
            @include('goals.charges')
        </div>
    </div>

    <div
        id="leasures-tab-pane"
        class="tab-pane fade container"
        role="tabpanel"
        aria-labelledby="leasures-tab"
        tabindex="0"
    >
        <div class="mt-4">
            @include('goals.leasures')
        </div>
    </div>
</div>
