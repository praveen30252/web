<?php
require_once '../includes/auth.php';
if (is_logged_in()) { header('Location: home.php'); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">🌿 AyurWellness</div>
            <h2>Create Account</h2>
            <p class="auth-subtitle">Join thousands of wellness seekers</p>

            <form id="signup-form" novalidate>
                <div class="input-group">
                    <input type="text" id="username" name="username" placeholder=" " required autocomplete="username">
                    <label for="username">Username</label>
                </div>
                <div class="input-group">
                    <input type="text" id="full_name" name="full_name" placeholder=" " required autocomplete="name">
                    <label for="full_name">Full Name</label>
                </div>
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder=" " required autocomplete="email">
                    <label for="email">Email Address</label>
                </div>
                <div class="input-group">
                    <input type="text" id="phone" name="phone" placeholder=" " autocomplete="tel">
                    <label for="phone">Phone (optional)</label>
                </div>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder=" " required autocomplete="new-password">
                    <label for="password">Password</label>
                    <button type="button" class="toggle-pass" tabindex="-1">👁</button>
                </div>
                <div class="password-strength" id="pwd-strength" hidden>
                    <div class="strength-bar"><div id="strength-fill"></div></div>
                    <span id="strength-label"></span>
                </div>
                <div class="input-group">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder=" " required autocomplete="new-password">
                    <label for="confirm_password">Confirm Password</label>
                </div>
                <div id="signup-error" class="form-error" hidden></div>
                <button type="submit" class="btn-primary btn-block" id="signup-btn">Create Account</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>

    <div id="toast" role="alert" aria-live="polite"></div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(function(){
        $('.toggle-pass').on('click', function(){
            var inp = $(this).siblings('input');
            inp.attr('type', inp.attr('type') === 'password' ? 'text' : 'password');
        });

        $('#password').on('input', function(){
            var v = $(this).val(), score = 0;
            if (v.length >= 8) score++;
            if (/[A-Z]/.test(v)) score++;
            if (/[a-z]/.test(v)) score++;
            if (/[0-9]/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            var labels = ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
            var colors = ['', '#e57373','#ff9800','#ffc107','#66bb6a','#4caf50'];
            $('#pwd-strength').removeAttr('hidden');
            $('#strength-fill').css({width: (score*20)+'%', background: colors[score]});
            $('#strength-label').text(labels[score]);
        });

        $('#signup-form').on('submit', function(e){
            e.preventDefault();
            if ($('#password').val() !== $('#confirm_password').val()) {
                $('#signup-error').text('Passwords do not match.').removeAttr('hidden');
                return;
            }
            var btn = $('#signup-btn');
            btn.prop('disabled', true).text('Creating account...');
            $('#signup-error').attr('hidden', true);

            $.ajax({
                type: 'POST',
                url: '../actions/signup_action.php',
                data: JSON.stringify({
                    username: $('#username').val(),
                    full_name: $('#full_name').val(),
                    email: $('#email').val(),
                    phone: $('#phone').val(),
                    password: $('#password').val(),
                    confirm_password: $('#confirm_password').val()
                }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(){
                    showToast('Account created! Please login.');
                    setTimeout(function(){ window.location.href = 'login.php'; }, 1500);
                },
                error: function(xhr){
                    var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Signup failed.';
                    $('#signup-error').text(msg).removeAttr('hidden');
                    btn.prop('disabled', false).text('Create Account');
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
