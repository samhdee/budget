<nav class="navbar navbar-expand-md">
    <div class="container justify-content-start">
        <a class="text-light navbar-brand" href="{{ route('transac_index') }}">
            <i class="fas fa-home"></i>
        </a>

        <ul class="navbar-nav">
            <li>
                <a
                    class="nav-link {{ str_starts_with (Route::currentRouteName(), 'goals_') ? 'active' : '' }}"
                    href="{{ route('goals_index') }}"
                >
                    Goals
                </a>
            </li>

            <li class="ms-1">
                <a
                    class="nav-link {{ str_starts_with (Route::currentRouteName(), 'graphs_') ? 'active' : '' }}"
                    href="{{ route('graphs_index') }}"
                >
                    Graphs
                </a>
            </li>

            <li class="ms-1">
                <a
                    class="nav-link {{ str_starts_with (Route::currentRouteName(), 'comparisons_') ? 'active' : '' }}"
                    href="{{ route('comparisons_index') }}"
                >
                    Comparaisons
                </a>
            </li>

            <li class="ms-1">
                <a
                    class="nav-link {{
                        str_starts_with(Route::currentRouteName(), 'transac_')
                        || str_starts_with(Route::currentRouteName(), 'transactions')
                            ? 'active' : ''
                    }}"
                    href="{{ route('transac_index') }}"
                >
                    Transactions
                </a>
            </li>

            <li class="ms-1">
                <a
                    class="nav-link {{
                        str_starts_with(Route::currentRouteName(), 'groceries_')
                        || str_starts_with(Route::currentRouteName(), 'groceries')
                            ? 'active' : ''
                    }}"
                    href="{{ route('groceries_index') }}"
                >
                    Courses
                </a>
            </li>

            <li class="ms-1">
                <a
                    class="nav-link {{
                        str_starts_with(Route::currentRouteName(), 'outings_')
                        || str_starts_with(Route::currentRouteName(), 'outings')
                            ? 'active' : ''
                    }}"
                    href="{{ route('outings_index') }}"
                >
                    Sorties
                </a>
            </li>

            <li class="ms-1 nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                   aria-expanded="false">
                    Gérer
                </a>

                <ul class="dropdown-menu">
                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'recurrences_') ? 'active' : '' }}"
                            href="{{ route('recurrences_index') }}"
                        >
                            Récurrences
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'benef_') ? 'active' : '' }}"
                            href="{{ route('benef_index') }}"
                        >
                            Bénéficiaires
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'categ_') ? 'active' : '' }}"
                            href="{{ route('categ_index') }}"
                        >
                            Catégories
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'labels_') ? 'active' : '' }}"
                            href="{{ route('labels_index') }}"
                        >
                            Labels
                        </a>
                    </li>
                </ul>
            </li>

            <li class="ms-1 nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                   aria-expanded="false">
                    Imports
                </a>

                <ul class="dropdown-menu">
                    <li>
                        <a
                            class="dropdown-item {{ Route::currentRouteName() === 'import_index' ? 'active' : '' }}"
                            href="{{ route('import_index') }}"
                        >
                            Import LCL
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'import_paypal_') ? 'active' : '' }}"
                            href="{{ route('import_paypal_index') }}"
                        >
                            Import Paypal
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'import_carrefour_') ? 'active' : '' }}"
                            href="{{ route('import_carrefour_index') }}"
                        >
                            Import Carrefour
                        </a>
                    </li>

                    <li>
                        <a
                            class="dropdown-item {{ str_starts_with (Route::currentRouteName(), 'import_picard_') ? 'active' : '' }}"
                            href="{{ route('import_picard_index') }}"
                        >
                            Import Picard
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
