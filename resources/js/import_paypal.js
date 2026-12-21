$(function() {
    $(document).on('click', '#transactions-submit', e => {
        e.preventDefault();
        const data = {};

        $('#transactions-table tbody tr').each((i, el) => {
            if ($(el).find('select option:selected').length && $(el).find('select option:selected').val().length) {
                data[$(el).data('id')] = {
                    paypal_id: $(el).data('id'),
                    lcl_id: $(el).find('select option:selected').val(),
                }
            }
        });

        $.post(
            $('#transactions-form').prop('action'),
            data,
            response => {
                if (response.status.length && response.status === 'ok') {
                    window.location = '/transactions';
                }
            }
        ).catch(response => {
            for (let i in response.errors) {
                $(`#transactions-table tbody tr[data-id="${response.errors[i]}"]`).addClass('text-danger');
            }
        });
    });
});
