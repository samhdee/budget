import { spinner } from "./helpers.js";

/**
 * Récupère les valeurs des filtres et les applique
 * @param page
 * @param sort
 */
export const getFilteredList = (page = null, sort = {}) => {
    const wrapper = $('.filters-wrapper');
    const list_wrapper = $(wrapper).data('target');
    $(list_wrapper).html(spinner());
    const filters = {};

    $(wrapper).find('select, input').each(function () {
        if ($(this).prop('type') === 'radio' && !$(this).is(':checked')) {
            return;
        }

        filters[$(this).prop('name')] = $(this).val();
    });

    let url = $(wrapper).data('url');

    // Récupère la page active
    if (page) {
        url += `?page=${page}`;
    }

    // Récupère l'onglet actif
    let active_tab = null;

    if ($('.nav-tabs').length > 0) {
        active_tab = $('.nav-tabs .nav-link.active').prop('id');
    }

    $.post(
        url,
        {filters, sort, active_tab},
        response => {
            $(list_wrapper).html(response);
        }
    );
}

$(function () {
    // Déclenche le filtrage
    $(document).on('change keyup', '.filters-wrapper select, .filters-wrapper input', e => {
        const input = $(e.target);

        if (
            $(input).is('[type="text"]')
            && ($(input).val().length > 0 && $(input).val().length < 3)
        ) {
            return;
        }

        getFilteredList();
    });

    // Pagination
    $(document).on('click', '.pagination-wrapper a.page-link', e => {
        e.preventDefault();
        getFilteredList($(e.currentTarget).data('page'));
    });

    // Reset un filtre
    $(document).on('click', '.filter-reset', e => {
        $($(e.currentTarget).data('target')).val('').trigger('change');
    });

    // Cache un bouton reset de filtre
    $(document).on('change keyup', '.filter-wrapper.with-reset input', e => {
        const filter = $(e.currentTarget);

        if ($(filter).val().length > 0) {
            $(filter).siblings('.filter-reset').removeClass('d-none');
        } else {
            $(filter).siblings('.filter-reset').addClass('d-none');
        }
    });

    // Reset tous les filtres
    $(document).on('click', '.all-filter-reset', () => {
        $('.filters-wrapper select, .filters-wrapper input').each((i, el) => {
            const value = $(el).data('default_value') ?? '';
            $(el).val(value);

            if ($(el).hasClass('select2')) {
                $(el).trigger('change');
            }
        });
        $('.filters-wrapper select, .filters-wrapper input').first().trigger('change');
    });

    // Trie la liste
    $(document).on('click', 'a.sort-list', e => {
        e.preventDefault();
        getFilteredList(null, {
            column: $(e.currentTarget).data('sort_col'),
            direction: $(e.currentTarget).data('sort_dir')
        });
    })
});
