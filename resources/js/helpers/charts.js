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

export function get_pie_chart(element_id) {
    const canvas_exp_by_label = document.getElementById(element_id);
    const exp_by_label_dataset = JSON.parse(canvas_exp_by_label.dataset.values);

    new Chart(canvas_exp_by_label, {
        type: 'pie',
        data: {
            labels: exp_by_label_dataset.labels,
            datasets: [{
                label: canvas_exp_by_label.dataset.title,
                data: exp_by_label_dataset.values,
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
