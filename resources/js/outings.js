import './helpers/filters.js';
import './helpers/forms.js';

$(function() {
    $(document).on('shown.bs.modal', '#modal-outing-item-form', () => {
        $('#modal-outing-item-form .item-transactions-list').addClass('d-none');
        $('#modal-outing-item-form .item-transactions-list .item-transaction-list-item:not(.template)').remove();

        $.get(
            'outings/get-all',
            {},
            response => {
                if (typeof response.results !== 'undefined') {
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
        });
    });

    // Surveille le changement de la date pour disable ou pas la liste des transactions
    $(document).on('change', '#modal-outing-item-form #item-occurred-at', () => {
        const date_input = $('#modal-outing-item-form #item-occurred-at');

        if ($(date_input).val().length > 0) {
            $('#modal-outing-item-form .item-transaction-search, #modal-outing-item-form .add-item-transaction')
                .prop('disabled', false);
            $.post(
                 'outings/search-transac',
                {
                    occurred_at: $('#modal-outing-item-form #item-occurred-at').val(),
                },
                response => {
                    if (typeof response.results !== 'undefined') {
                        $('#modal-outing-item-form .item-transaction-search option').remove();
                        $('#modal-outing-item-form .item-transaction-search').append('<option value=""></option>');

                        for (let i in response.results) {
                            $('#modal-outing-item-form .item-transaction-search').append(
                                $(`<option value="${response.results[i].id}">
                                    ${response.results[i].occurred_at} : ${response.results[i].amount} (${response.results[i].benef_name})
                                </option>`)
                            );
                        }
                    }
                }
            );
        } else {
            $('#modal-outing-item-form .item-transaction-search, #modal-outing-item-form .add-item-transaction')
                .prop('disabled', true);
        }
    });

    // Ajoute un select de transaction
    $(document).on('click', '#modal-outing-item-form .add-item-transaction:not(disabled)', e => {
        e.preventDefault();

        const clone = $(e.currentTarget)
            .parents('.outing-item-transactions-ids-wrapper')
            .first()
            .clone();
        $(clone).addClass('mt-1');
        $(clone).find('input.item-transaction-search').val('');
        $(clone).find('button.remove-item-transaction').removeClass('d-none');
        $(e.currentTarget).parents('.form-field').append(clone);
        $('#modal-outing-item-form .remove-item-transaction.d-none').removeClass('d-none');
    });

    $(document).on('click', '#modal-outing-item-form .remove-item-transaction:not(.d-none)', e => {
        e.preventDefault();
        $(e.currentTarget).parents('.outing-item-transactions-ids-wrapper').remove();

        if ($('#modal-outing-item-form .remove-item-transaction:not(.d-none)').length === 1) {
            $('#modal-outing-item-form .remove-item-transaction:not(.d-none)').addClass('d-none');
        }
    });
});
