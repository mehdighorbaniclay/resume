jQuery(document).ready(function($) {
    $('#stm-map-container svg path').on('click', function() {
        var province = $(this).attr('title');

        // Clear previous results
        $('#stm-results-container').html('');

        // AJAX request to get technicians
        $.ajax({
            url: stm_ajax.ajax_url,
            type: 'post',
            data: {
                action: 'stm_get_technicians',
                province: province
            },
            success: function(response) {
                $('#stm-results-container').html(response);
            }
        });
    });
});
