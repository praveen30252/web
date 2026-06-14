// products.js — handles Add to Cart and Wishlist on product listing pages

$(function() {
    // Add to cart (delegated, works on dynamic content too)
    $(document).on('click', '.btn-add-cart', function() {
        var pid = $(this).data('id');
        addToCart(pid, 1);
    });

    // Wishlist toggle
    $(document).on('click', '.btn-wish', function() {
        var btn = $(this);
        var pid = btn.data('id');

        $.ajax({
            type: 'POST',
            url: '../ajax/wishlist-handler.php',
            data: JSON.stringify({ action: 'toggle', product_id: pid }),
            contentType: 'application/json',
            dataType: 'json',
            success: function(r) {
                if (r.added) {
                    btn.addClass('active');
                    showToast('Added to wishlist.');
                } else {
                    btn.removeClass('active');
                    showToast('Removed from wishlist.');
                }
                if (r.count !== undefined) {
                    if ($('#wish-badge').length) {
                        $('#wish-badge').text(r.count);
                    }
                }
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    showToast('Please login to save to wishlist.', true);
                    setTimeout(function() { window.location.href = 'login.php'; }, 1500);
                }
            }
        });
    });
});
