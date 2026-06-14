// main.js — shared utilities loaded on every page

$(function() {
    // Mobile menu toggle
    $('#mobileMenuBtn').on('click', function() {
        $('#nav-links').toggleClass('open');
    });

    // Close menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.navbar').length) {
            $('#nav-links').removeClass('open');
        }
    });

    // Update navbar badges from server
    function refreshBadges() {
        $.get('../ajax/get-counts.php', function(data) {
            if (data.cart > 0) {
                if ($('#cart-badge').length) {
                    $('#cart-badge').text(data.cart);
                } else {
                    $('.badge-link[href*="cart"]').first().append('<span class="badge" id="cart-badge">' + data.cart + '</span>');
                }
            } else {
                $('#cart-badge').remove();
            }

            if (data.wishlist > 0) {
                if ($('#wish-badge').length) {
                    $('#wish-badge').text(data.wishlist);
                } else {
                    $('.badge-link[href*="wishlist"]').first().append('<span class="badge wish-badge" id="wish-badge">' + data.wishlist + '</span>');
                }
            } else {
                $('#wish-badge').remove();
            }
        }, 'json').fail(function() {});
    }

    // Refresh on page load if user seems logged in
    if (document.cookie.indexOf('PHPSESSID') !== -1) {
        refreshBadges();
    }
});

// Toast notification
function showToast(message, type) {
    var t = document.getElementById('toast');
    if (!t) return;
    t.textContent = message;
    t.className = 'show';
    if (type === 'error') t.classList.add('error');
    else if (type === 'success') t.classList.add('success');
    clearTimeout(t._timer);
    t._timer = setTimeout(function() { t.className = ''; }, 3200);
}

// Add to cart (global, used on home and category pages)
function addToCart(productId, quantity) {
    quantity = quantity || 1;
    $.ajax({
        type: 'POST',
        url: '../actions/add_to_cart.php',
        data: JSON.stringify({ product_id: productId, quantity: quantity }),
        contentType: 'application/json',
        dataType: 'json',
        success: function(r) {
            showToast('Added to cart!');
            if (r.count !== undefined) {
                $('#cart-badge').text(r.count).show();
                if ($('#cart-badge').length === 0) {
                    $('.badge-link[href*="cart"]').first().append('<span class="badge" id="cart-badge">' + r.count + '</span>');
                }
            }
        },
        error: function(xhr) {
            if (xhr.status === 401) {
                showToast('Please login to add to cart.', true);
                setTimeout(function() { window.location.href = 'login.php'; }, 1500);
            } else {
                showToast('Failed to add to cart.', true);
            }
        }
    });
}

// Buy Now (global)
function buyNow(productId) {
    $.ajax({
        type: 'POST',
        url: '../actions/buy_now.php',
        data: JSON.stringify({ product_id: productId }),
        contentType: 'application/json',
        dataType: 'json',
        success: function(r) {
            if (r.redirect) window.location.href = r.redirect;
        },
        error: function(xhr) {
            if (xhr.status === 401) {
                showToast('Please login first.', true);
                setTimeout(function() { window.location.href = 'login.php'; }, 1500);
            } else {
                showToast('Something went wrong.', true);
            }
        }
    });
}
