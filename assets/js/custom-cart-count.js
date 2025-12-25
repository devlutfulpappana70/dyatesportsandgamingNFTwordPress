
//cart-count
jQuery(document).ready(function($) {
    $(document.body).on('added_to_cart', function() {
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'get_cart_count'
            },
            success: function(count) {
                $('.cart-count').text(count);
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', error);
            }
        });
    });
});