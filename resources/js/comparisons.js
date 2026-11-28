import './helpers/filters.js';
import './helpers/forms.js';
import {get_bar_chart, get_pie_chart} from "./helpers/charts.js";

const reload_dashboard = async () => {
    return await $.post(
        'comparisons/filter',
        {filters: {
            date_compare: $('#transac-date-select').val(),
        }},
        response => {
            $('#comparisons-global-wrapper').html(response);

            $('.dashboard-exp-by-label').each(function (i, el) {
                get_bar_chart($(el).attr('id'));
            });
        }
    ).promise();
}

$(function () {
    $('.dashboard-exp-by-label').each(function (i, el) {
        get_bar_chart($(el).attr('id'));
    });

    // Change le mois visualisé
    $(document).on('change', '#transac-date-select', () => {
        reload_dashboard();
    });
});
