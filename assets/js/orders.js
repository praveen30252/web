// orders.js

$(function() {
    loadOrders();

    function loadOrders() {
        $.ajax({
            type: 'GET',
            url: '../actions/get_orders.php',
            dataType: 'json',
            success: renderOrders,
            error: function(xhr) {
                if (xhr.status === 401) {
                    $('#orders-container').html('<div class="empty-state"><p>Please <a href="login.php">login</a> to view orders.</p></div>');
                }
            }
        });
    }

    function renderOrders(orders) {
        var $c = $('#orders-container');
        $c.empty();

        if (!orders.length) {
            $c.html('<div class="empty-state"><p>No orders yet. <a href="category.php">Start shopping</a></p></div>');
            return;
        }

        orders.forEach(function(o) {
            var itemsHtml = '';
            (o.items || []).forEach(function(item) {
                var img = item.image
                    ? '<img src="../assets/images/' + escHtml(item.image) + '" alt=""' +
                      ' onerror="if(!this.dataset.eh){this.dataset.eh=1;this.parentNode.innerHTML=\'<div class=\\\"img-placeholder\\\">📦</div>\'}">'
                    : '<div class="img-placeholder">📦</div>';
                itemsHtml +=
                    '<div class="order-item">' +
                    '<div class="order-item-image">' + img + '</div>' +
                    '<div class="order-item-details">' +
                        '<h4>' + escHtml(item.name) + '</h4>' +
                        '<p>Qty: ' + item.quantity + ' &nbsp;·&nbsp; ₹' + fmt(item.price) + '</p>' +
                    '</div>' +
                    '</div>';
            });

            var canCancel = (o.status === 'pending' || o.status === 'processing');
            var date = new Date(o.created_at).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });

            $c.append(
                '<div class="order-card">' +
                  '<div class="order-header">' +
                    '<div>' +
                      '<h3>' + escHtml(o.order_number) + '</h3>' +
                      '<span class="order-meta">' + date + ' · ' + escHtml(o.city) + '</span>' +
                    '</div>' +
                    '<span class="order-status status-' + o.status + '">' + cap(o.status) + '</span>' +
                  '</div>' +
                  '<div class="order-body">' + itemsHtml + '</div>' +
                  '<div class="order-footer">' +
                    '<span class="order-total">₹' + fmt(o.total_amount) + '</span>' +
                    '<div class="order-actions">' +
                      (canCancel ? '<button class="btn-secondary cancel-order" data-id="' + o.order_id + '">Cancel</button>' : '') +
                      '<button class="btn-primary reorder" data-id="' + o.order_id + '">Reorder</button>' +
                    '</div>' +
                  '</div>' +
                '</div>'
            );
        });
    }

    // Cancel
    $('#orders-container').on('click', '.cancel-order', function() {
        var id = $(this).data('id');
        if (!confirm('Cancel this order?')) return;
        $.ajax({
            type: 'POST',
            url: '../actions/cancel_order.php',
            data: JSON.stringify({ order_id: id }),
            contentType: 'application/json',
            dataType: 'json',
            success: function() { showToast('Order cancelled.'); loadOrders(); },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.error) || 'Failed.';
                showToast(msg, true);
            }
        });
    });

    // Reorder
    $('#orders-container').on('click', '.reorder', function() {
        var id = $(this).data('id');
        $.ajax({
            type: 'POST',
            url: '../actions/reorder.php',
            data: JSON.stringify({ order_id: id }),
            contentType: 'application/json',
            dataType: 'json',
            success: function() {
                showToast('Items added to cart.');
                setTimeout(function() { window.location.href = 'cart.php'; }, 1500);
            },
            error: function() { showToast('Failed to reorder.', true); }
        });
    });

    function fmt(n)  { return parseFloat(n).toFixed(2); }
    function cap(s)  { return s.charAt(0).toUpperCase() + s.slice(1); }
    function escHtml(s) { return $('<div>').text(String(s)).html(); }
});
