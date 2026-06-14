// cart.js — cart page logic

$(function() {
    loadCart();

    function loadCart() {
        $.ajax({
            type: 'GET',
            url: '../actions/get_cart.php',
            dataType: 'json',
            success: renderCart,
            error: function(xhr) {
                if (xhr.status === 401) {
                    $('#cart-items').html('<p class="empty-state">Please <a href="login.php">login</a> to view your cart.</p>');
                    $('#checkout-btn').addClass('btn-secondary').attr('href', 'login.php').text('Login to Checkout');
                }
            }
        });
    }

    function renderCart(items) {
        var $wrap = $('#cart-items');
        $wrap.empty();

        if (!items.length) {
            $wrap.html('<div class="empty-state"><p>Your cart is empty.</p><a href="category.php" class="btn-primary" style="margin-top:1rem;display:inline-block;">Shop Now</a></div>');
            updateTotals(0);
            $('#checkout-btn').prop('disabled', true).addClass('btn-secondary').removeClass('btn-primary');
            return;
        }

        var subtotal = 0;
        items.forEach(function(item) {
            var itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            var imgSrc = item.image ? '../assets/images/' + item.image : '../assets/images/product-placeholder.svg';
            $wrap.append(
                '<div class="cart-item" data-id="' + item.cart_id + '">' +
                  '<div class="cart-item-image">' +
                    '<img src="' + imgSrc + '" alt="' + escHtml(item.name) + '"' +
                    ' onerror="if(!this.dataset.eh){this.dataset.eh=1;this.src=\'../assets/images/product-placeholder.svg\'}">' +
                  '</div>' +
                  '<div class="cart-item-details">' +
                    '<h3>' + escHtml(item.name) + '</h3>' +
                    '<p class="cart-item-price">₹' + fmt(item.price) + '</p>' +
                  '</div>' +
                  '<div class="cart-item-actions">' +
                    '<div class="quantity-control">' +
                      '<button class="qty-minus" data-id="' + item.cart_id + '">–</button>' +
                      '<input type="number" class="quantity-input" value="' + item.quantity + '" min="1" max="' + item.stock + '" data-id="' + item.cart_id + '">' +
                      '<button class="qty-plus" data-id="' + item.cart_id + '">+</button>' +
                    '</div>' +
                    '<button class="remove-item-btn" data-id="' + item.cart_id + '">Remove</button>' +
                  '</div>' +
                '</div>'
            );
        });

        updateTotals(subtotal);
    }

    function updateTotals(subtotal) {
        $('#subtotal-price').text('₹' + fmt(subtotal));
        $('#total-price').text('₹' + fmt(subtotal));
    }

    function fmt(n) { return parseFloat(n).toFixed(2); }
    function escHtml(s) { return $('<div>').text(s).html(); }

    // Quantity plus
    $('#cart-items').on('click', '.qty-plus', function() {
        var id   = $(this).data('id');
        var $inp = $('.quantity-input[data-id="' + id + '"]');
        var val  = parseInt($inp.val()) + 1;
        var max  = parseInt($inp.attr('max'));
        if (val <= max) { $inp.val(val); updateItem(id, val); }
    });

    // Quantity minus
    $('#cart-items').on('click', '.qty-minus', function() {
        var id   = $(this).data('id');
        var $inp = $('.quantity-input[data-id="' + id + '"]');
        var val  = parseInt($inp.val()) - 1;
        if (val >= 1) { $inp.val(val); updateItem(id, val); }
    });

    // Input change
    $('#cart-items').on('change', '.quantity-input', function() {
        var id  = $(this).data('id');
        var val = parseInt($(this).val());
        if (val >= 1) { updateItem(id, val); } else { $(this).val(1); }
    });

    // Remove
    $('#cart-items').on('click', '.remove-item-btn', function() {
        var id = $(this).data('id');
        $.ajax({
            type: 'POST',
            url: '../actions/remove_cart_item.php',
            data: JSON.stringify({ cart_id: id }),
            contentType: 'application/json',
            success: function() { showToast('Item removed.'); loadCart(); },
            error: function() { showToast('Failed to remove item.', true); }
        });
    });

    function updateItem(cartId, quantity) {
        $.ajax({
            type: 'POST',
            url: '../actions/update_cart.php',
            data: JSON.stringify({ cart_id: cartId, quantity: quantity }),
            contentType: 'application/json',
            success: function() { loadCart(); },
            error: function() { showToast('Update failed.', true); }
        });
    }
});
