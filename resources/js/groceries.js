import './helpers/filters.js';
import './helpers/forms.js';

import {get_pie_chart} from "./helpers/charts.js";

const init_groceries_provider_charts = () => {
    $('.groceries-provider-chart').each((i, el) => {
        get_pie_chart($(el).prop('id'), false);
    });
};

$(function () {
    init_groceries_provider_charts();

    const observer = new window.MutationObserver((mutationsList) => {
        for (const mutation of mutationsList) {
            mutation.addedNodes.forEach((value, key) => {
                if ($(value).prop('id') === 'groceries-tab-content') {
                    init_groceries_provider_charts();
                }
            });
            // Perform actions based on the mutation
        }
    });

    // Start observing the target node for configured mutations
    const targetNode = document.getElementById('groceries-tabs-wrapper');
    observer.observe(targetNode, {
        childList: true, // Observe children additions/removals
        attributes: true, // Observe attribute changes
        characterData: true, // Observe text content changes
        subtree: true // Observe all descendants
    });
});
