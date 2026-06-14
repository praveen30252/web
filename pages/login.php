<?php
require_once '../includes/auth.php';
if (is_logged_in()) { header('Location: home.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">🌿 AyurWellness</div>
            <h2>Welcome Back</h2>
            <p class="auth-subtitle">Login to your account</p>

            <form id="login-form" novalidate>
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder=" " required autocomplete="email">
                    <label for="email">Email Address</label>
                </div>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder=" " required autocomplete="current-password">
                    <label for="password">Password</label>
                    <button type="button" class="toggle-pass" tabindex="-1">👁</button>
                </div>
                <div id="login-error" class="form-error" hidden></div>
                <button type="submit" class="btn-primary btn-block" id="login-btn">Login</button>
            </form>

            <p class="auth-switch">Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>

    <div id="toast" role="alert" aria-live="polite"></div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(function(){
        // Toggle password visibility
        $('.toggle-pass').on('click', function(){
            var inp = $(this).siblings('input');
            inp.attr('type', inp.attr('type') === 'password' ? 'text' : 'password');
        });

        $('#login-form').on('submit', function(e){
            e.preventDefault();
            var btn = $('#login-btn');
            btn.prop('disabled', true).text('Logging in...');
            $('#login-error').attr('hidden', true);

            $.ajax({
                type: 'POST',
                url: '../actions/login_action.php',
                data: JSON.stringify({ email: $('#email').val(), password: $('#password').val() }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(r){
                    showToast('Login successful! Redirecting...');
                    var redirect = new URLSearchParams(window.location.search).get('redirect');
                    setTimeout(function(){ window.location.href = redirect || 'home.php'; }, 1000);
                },
                error: function(xhr){
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Login failed.';
                    $('#login-error').text(msg).removeAttr('hidden');
                    btn.prop('disabled', false).text('Login');
                }
            });
        });

        function showToast(msg, isErr){
            var t = $('#toast');
            t.text(msg).css('background', isErr ? '#e57373' : '#4caf50').addClass('show');
            setTimeout(function(){ t.removeClass('show'); }, 3000);
        }
    });
    </script>
</body>
</html>
