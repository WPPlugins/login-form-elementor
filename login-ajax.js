jQuery(document).ready(function ($) {
    var loginForm = $('.wptech-login-form');
    var lostPasswordForm = $('.wptech-lostpassword-form');
    var message = $('#wptech-login-message');

    function showMessage(type, text) {
        message.html('<div class="wptech-login-' + type + '">' + text + '</div>');
    }

    $('.wptech-forgot-password-link').on('click', function (e) {
        e.preventDefault();
        loginForm.hide();
        lostPasswordForm.show();
        message.empty();
    });

    $('.wptech-login-form-link').on('click', function (e) {
        e.preventDefault();
        lostPasswordForm.hide();
        loginForm.show();
        message.empty();
    });

    loginForm.on('submit', function (e) {
        e.preventDefault();
        var form = $(this);

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: wptech_login_ajax.ajax_url,
            data: {
                'action': 'wptech_ajax_login',
                'username': form.find('input[name="log"]').val(),
                'password': form.find('input[name="pwd"]').val(),
                'remember': form.find('input[name="rememberme"]').is(':checked'),
                'security': wptech_login_ajax.nonce
            },
            success: function (response) {
                if (response.loggedin === true) {
                    showMessage('success', response.message);
                    window.location.href = wptech_login_ajax.redirect_url;
                } else {
                    showMessage('error', response.message);
                }
            }
        });
    });

    lostPasswordForm.on('submit', function (e) {
        e.preventDefault();
        var form = $(this);
        var userLogin = form.find('input[name="user_login"]').val();

        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: wptech_login_ajax.ajax_url,
            data: {
                'action': 'wptech_ajax_lostpassword',
                'user_login': userLogin,
                'security': wptech_login_ajax.lost_password_nonce
            },
            success: function (response) {
                if (response.success === true) {
                    showMessage('success', response.data.message);
                    form[0].reset();
                } else {
                    showMessage('error', response.data.message);
                }
            }
        });
    });
});