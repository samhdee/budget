import Chart from "chart.js/auto";

export function get_bar_chart(element_id) {
    const canvas = document.getElementById(element_id);
    const dataset = JSON.parse(canvas.dataset.values);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: dataset.labels,
            datasets: [{
                axis: 'x',
                label: canvas.dataset.title,
                data: dataset.values,
                fill: false,
                backgroundColor: [
                    'rgb(255 99 99)',
                    'rgb(75 192 91)',
                ],
            }],
        },
        options: {
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return `${value}${canvas.dataset.unit}`;
                        }
                    },
                }
            }
        }
    });
}

/**
 * @param element_id
 * @param display_legend
 */
export function get_pie_chart(element_id, display_legend = true) {
    const canvas = document.getElementById(element_id);
    const canvas_dataset = JSON.parse(canvas.dataset.values);

    new Chart(canvas, {
        type: 'pie',
        options: {
            plugins: {
                legend: {
                    display: display_legend
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return ` ${context.formattedValue}${canvas.dataset.unit}`;
                        }
                    }
                }
            },
        },
        data: {
            labels: canvas_dataset.labels,
            datasets: [{
                label: canvas.dataset.title,
                data: canvas_dataset.values,
                backgroundColor: [
                    '#36a2eb',
                    '#ff61a3',
                    '#a14ba2',
                    '#ff9f40',
                    '#ffcd56',
                    '#4bc0c0',
                    '#159679',
                    '#9966ff',
                    '#c75768',
                    '#7bcc24',
                    '#406ac7',
                ],
            }],
        },
    });
}
