import './helpers/filters.js';
import './helpers/forms.js';
import {get_pie_chart} from "./helpers/charts.js";

const init_exp_charges_chart = () => {
    get_pie_chart('dashboard-exp-charges-chart');
};

const init_exp_loisirs_chart = () => {
    get_pie_chart('dashboard-exp-loisirs-chart');
};

const reload_dashboard = async () => {
    return await $.post(
        'goals/filter',
        {filters: {
            date_start: $('#transac-date-select').val(),
            active_tab: $('#goals-tabs .nav-link.active').prop('id'),
        }},
        response => {
            $('#goals-global-wrapper').html(response);

            if ($('#dashboard-exp-charges-chart').length > 0) {
                init_exp_charges_chart();
            }

            if ($('#dashboard-exp-loisirs-chart').length > 0) {
                init_exp_loisirs_chart();
            }
        }
    ).promise();
}

$(function () {
    if ($('#dashboard-exp-charges-chart').length > 0) {
        init_exp_charges_chart();
    }

    if ($('#dashboard-exp-loisirs-chart').length > 0) {
        init_exp_loisirs_chart();
    }

    // Change le mois visualisé
    $(document).on('change', '#transac-date-select', () => {
        reload_dashboard();
    });

    $(document).on('click', '#modal-transac-form *[type="submit"], #modal-transac-bulk-form *[type="submit"]', () => {
        const active_tab = $('#goals-tabs .nav-link.active').prop('id');
        reload_dashboard().then(() => {
            $(`#${active_tab}`).trigger('click');
        });
    });
});
