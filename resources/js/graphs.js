import './helpers/filters.js';
import './helpers/forms.js';
import {get_bar_chart, get_pie_chart} from "./helpers/charts.js";

const init_rev_exp_chart = () => {
    get_bar_chart('graphs-rev-exp-chart');
};

const init_projection_chart = () => {
    get_bar_chart('graphs-projection-chart');
};

const init_exp_by_categ_chart = () => {
    get_pie_chart('graphs-exp-by-categ-chart');
};

const init_exp_by_label_chart = () => {
    get_pie_chart('graphs-exp-by-label-chart');
};

const reload_graphs = async () => {
    return await $.post(
        'graphs/filter',
        {
            filters: {
                date_start: $('#transac-date-select').val(),
            }
        },
        response => {
            $('#graphs-global-wrapper').html(response);

            if ($('#graphs-rev-exp-chart').length > 0) {
                init_rev_exp_chart();
            }

            if ($('#graphs-projection-chart').length > 0) {
                init_projection_chart();
            }

            if ($('#graphs-exp-by-categ-chart').length > 0) {
                init_exp_by_categ_chart();
            }

            if ($('#graphs-exp-by-label-chart').length > 0) {
                init_exp_by_label_chart();
            }
        }
    ).promise();
}

$(function () {
    if ($('#graphs-rev-exp-chart').length > 0) {
        init_rev_exp_chart();
    }

    if ($('#graphs-projection-chart').length > 0) {
        init_projection_chart();
    }

    if ($('#graphs-exp-by-categ-chart').length > 0) {
        init_exp_by_categ_chart();
    }

    if ($('#graphs-exp-by-label-chart').length > 0) {
        init_exp_by_label_chart();
    }

    // Change le mois visualisé
    $(document).on('change', '#transac-date-select', () => {
        reload_graphs();
    });
});
