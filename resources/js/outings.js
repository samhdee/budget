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
        } else {
            $('#modal-outing-item-form .item-transaction-search, #modal-outing-item-form .add-item-transaction')
                .prop('disabled', true);
        }
    });

    $(document).on('focus keyup', '#modal-outing-item-form .item-transaction-search', e => {
        const transaction_input = $(e.currentTarget);
        const url = $(transaction_input).data('url');

        $.post(
            url,
            {
                occurred_at: $('#modal-outing-item-form #item-occurred-at').val(),
            },
            response => {
                if (typeof response.results !== 'undefined') {
                    $('#modal-outing-item-form .item-transactions-list .item-transaction-list-item:not(.template)').remove();

                    for (let i in response.results) {
                        const template = $('#modal-outing-item-form .item-transactions-list .template').clone();
                        $(template).data('id', response.results[i].id);
                        $(template).find('.item-transaction-date').text(response.results[i].occurred_at);
                        $(template).find('.item-transaction-amount').text(response.results[i].amount);
                        $(template).find('.item-transaction-benef-name').text(response.results[i].benef_name);
                        $(template).removeClass('template');
                        $(template).removeClass('d-none');
                        $('#modal-outing-item-form .item-transactions-list').append(template);
                    }
                }
            }
        ).then(() => {
            $('#modal-outing-item-form .item-transactions-list').removeClass('d-none');
        })
    });

    $(document).on('click', '#modal-outing-item-form .item-transaction-list-item', e => {
        const selected_item = $(e.currentTarget);

        $('#modal-outing-item-form .item-transaction-search:last-child').val(
            $(selected_item).find('.item-transaction-date').text() + ' : ' +
            $(selected_item).find('.item-transaction-amount').text() + ' – ' +
            $(selected_item).find('.item-transaction-benef-name').text()
        );

        $('#modal-outing-item-form .item-transaction-id:last-child').val($(selected_item).data('id'));
        $('#modal-outing-item-form .item-transactions-list').addClass('d-none');
        $('#modal-outing-item-form .item-transactions-list .item-transaction-list-item:not(.template)').remove();
    });

    $(document).on('click', '#modal-outing-item-form', e => {
        console.log(e.target.className);

        if ($(e.target).closest('.item-transaction-list, .item-transaction-search').length) {
            return;
        }

        $('#modal-outing-item-form .item-transactions-list').addClass('d-none');
        $('#modal-outing-item-form .item-transactions-list .item-transaction-list-item:not(.template)').remove();
    });

    $(document).on('click', '#modal-outing-item-form .add-item-transaction:not(disabled)', e => {
        e.preventDefault();

        const clone = $(e.currentTarget)
            .parents('.outing-item-transactions-ids-wrapper')
            .first()
            .clone();
        $(clone).addClass('mt-1');
        $(clone).find('input.item-transaction-id').val('');
        $(clone).find('input.item-transaction-search').val('');
        $(clone).find('button.remove-item-transaction').removeClass('d-none');
        $(e.currentTarget).parents('.form-field').append(clone);
    });
});
