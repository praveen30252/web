$(document).ready(function() {
    // Login form submission
    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            email: $('#email').val(),
            password: $('#password').val()
        };

        $.ajax({
            type: 'POST',
            url: '../actions/login_action.php',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function(response) {
                showToast('Login successful! Redirecting...');
                setTimeout(() => {
                    window.location.href = 'home.html';
                }, 1500);
            },
            error: function(xhr) {
                const error = JSON.parse(xhr.responseText).error;
                showToast(error, true);
            }
        });
    });

    // Signup form submission
    $('#signup-form').on('submit', function(e) {
        e.preventDefault();

        const formData = {
            username: $('#username').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            confirm_password: $('#confirm_password').val()
        };

        if (formData.password !== formData.confirm_password) {
            showToast('Passwords do not match.', true);
            return;
        }

        $.ajax({
            type: 'POST',
            url: '../actions/signup_action.php',
            data: JSON.stringify(formData),
            contentType: 'application/json',
            success: function(response) {
                showToast('Signup successful! Please login.');
                setTimeout(() => {
                    window.location.href = 'login.html';
                }, 1500);
            },
            error: function(xhr) {
                const error = JSON.parse(xhr.responseText).error;
                showToast(error, true);
            }
        });
    });
});
