import './helpers/filters.js';
import './helpers/forms.js';

$(function() {
    $(document).on('show.bs.modal', '#modal-outing-item-form', () => {
        $('#modal-outing-item-form #item-transactions').empty();
    });

    $(document).on('shown.bs.modal', '#modal-outing-item-form', () => {
        $('#modal-outing-item-form .item-transactions-list').addClass('d-none');
        $('#modal-outing-item-form .item-transactions-list .item-transaction-list-item:not(.template)').remove();

        $.get(
            'outings/get-all',
            {},
            response => {
                if (typeof response.results !== 'undefined') {
                    $('#item-outings-ids').empty();
                    $('#item-outings-ids').append($('<option value=""></option>'));

                    for (let i in response.results) {
                        $('#item-outings-ids').append($(
                            `<option value="${response.results[i].id}">
                                ${response.results[i].name}
                            </option>`
                        ));
                    }
                }
            },
            'json'
        ).then(() => {
            $('#item-outings-ids').select2({dropdownParent: '#modal-outing-item-form'});

            $('#item-outings-ids').trigger('options:loaded');
        });
    });

    // Surveille le changement de la date pour disable ou pas la liste des transactions
    $(document).on('change', '#modal-outing-item-form #item-occurred-at', () => {
        const date_input = $('#modal-outing-item-form #item-occurred-at');

        if ($(date_input).val().length > 0) {
            $('#modal-outing-item-form .item-transaction-search')
                .prop('disabled', false);

            // Récupère la liste des transactions autour de la date sélectionnée
            $.post(
                 'outings/search-transac',
                {
                    occurred_at: $('#modal-outing-item-form #item-occurred-at').val(),
                },
                response => {
                    if (typeof response.results !== 'undefined') {
                        $('#modal-outing-item-form #item-transactions').append('<option value=""></option>');

                        for (let i in response.results) {
                            $('#modal-outing-item-form .item-transaction-search').append(
                                $(`<option value="${response.results[i].id}">
                                    ${response.results[i].occurred_at} : ${response.results[i].amount} (${response.results[i].benef_name})
                                </option>`)
                            );
                        }
                    }
                }
            ).then(() => {
                $('#modal-outing-item-form #item-transactions')
                    .select2({dropdownParent: '#modal-outing-item-form'});
                $('#item-transactions').trigger('options:loaded');
            });
        } else {
            $('#modal-outing-item-form .item-transaction-search')
                .prop('disabled', true);
        }
    });
});
