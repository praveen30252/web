// checkout.js

$(function() {
    loadSummary();

    function loadSummary() {
        $.ajax({
            type: 'GET',
            url: '../actions/get_cart.php',
            dataType: 'json',
            success: function(items) {
                var $wrap = $('#summary-items');
                $wrap.empty();
                var total = 0;

                if (!items.length) {
                    $wrap.html('<p style="color:#888;font-size:.9rem;">Your cart is empty.</p>');
                    $('[type=submit]').prop('disabled', true);
                } else {
                    items.forEach(function(item) {
                        var sub = item.price * item.quantity;
                        total += sub;
                        $wrap.append(
                            '<div class="summary-item">' +
                            '<span class="item-name">' + escHtml(item.name) + ' × ' + item.quantity + '</span>' +
                            '<span>₹' + fmt(sub) + '</span>' +
                            '</div>'
                        );
                    });
                }
                $('#summary-total-price').text('₹' + fmt(total));
            },
            error: function(xhr) {
                if (xhr.status === 401) window.location.href = 'login.php';
            }
        });
    }

    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();
        var $btn = $('#place-order-btn');
        $btn.prop('disabled', true).text('Placing order...');
        $('#checkout-error').attr('hidden', true);

        var payload = {
            fullname:       $('#fullname').val(),
            address:        $('#address').val(),
            city:           $('#city').val(),
            state:          $('#state').val(),
            pincode:        $('#pincode').val(),
            mobile:         $('#mobile').val(),
            email:          $('#email').val(),
            payment_method: $('input[name="payment_method"]:checked').val(),
        };

        $.ajax({
            type: 'POST',
            url: '../actions/place_order.php',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            dataType: 'json',
            success: function(r) {
                if (r.redirect) {
                    window.location.href = r.redirect;
                } else {
                    window.location.href = 'orders.php';
                }
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Order failed. Please try again.';
                $('#checkout-error').text(msg).removeAttr('hidden');
                $btn.prop('disabled', false).text('Place Order');
            }
        });
    });

    function fmt(n) { return parseFloat(n).toFixed(2); }
    function escHtml(s) { return $('<div>').text(s).html(); }
});
