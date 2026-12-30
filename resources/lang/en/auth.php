<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',

    'eyebrow' => 'Your account',

    'login' => [
        'title' => 'Sign in',
        'heading' => 'Sign in',
        'subtitle' => 'Sign in to manage your orders and saved pieces.',
        'email_label' => 'Email address',
        'email_placeholder' => 'you@example.com',
        'password_label' => 'Password',
        'password_placeholder' => 'Your password',
        'show_password' => 'Show',
        'hide_password' => 'Hide',
        'remember_me' => 'Remember me',
        'forgot_password' => 'Forgot password?',
        'submit' => 'Sign in',
        'or_continue_with' => 'Or continue with',
        'no_account' => 'New to the store?',
        'create_account' => 'Create an account',
    ],

    'register' => [
        'title' => 'Create an account',
        'heading' => 'Create an account',
        'subtitle' => 'Save your favourite pieces and check out faster.',
        'name_label' => 'Full name',
        'name_placeholder' => 'Alex Tran',
        'email_label' => 'Email address',
        'email_placeholder' => 'you@example.com',
        'password_label' => 'Password',
        'password_hint' => 'At least 8 characters',
        'password_placeholder' => 'Your password',
        'show_password' => 'Show',
        'hide_password' => 'Hide',
        'confirm_password_label' => 'Confirm password',
        'confirm_password_placeholder' => 'Repeat your password',
        'submit' => 'Create account',
        'has_account' => 'Already have an account?',
        'sign_in' => 'Sign in',
    ],

    'forgot' => [
        'title' => 'Reset your password',
        'heading' => 'Reset your password',
        'subtitle' => "Enter the email linked to your account and we'll send you a recovery link.",
        'email_label' => 'Email address',
        'email_placeholder' => 'you@example.com',
        'submit' => 'Send reset link',
        'check_email' => 'Check your email',
        'check_email_body' => 'If an account exists for that email, a recovery link is on its way.',
        'send_another' => 'Send another link',
        'back_to_sign_in' => 'Back to sign in',
    ],

    'reset' => [
        'title' => 'Create a new password',
        'heading' => 'Create a new password',
        'invalid_title' => 'Invalid reset link',
        'invalid_heading' => 'Invalid reset link',
        'invalid_body' => 'This password reset link is invalid or has expired. Request a new one to continue.',
        'email_label' => 'Email address',
        'email_placeholder' => 'you@example.com',
        'password_label' => 'New password',
        'password_hint' => 'At least 8 characters',
        'password_placeholder' => 'Your new password',
        'show_password' => 'Show',
        'hide_password' => 'Hide',
        'confirm_password_label' => 'Confirm new password',
        'confirm_password_placeholder' => 'Repeat your new password',
        'submit' => 'Reset password',
        'request_new' => 'Request a new reset link',
        'back_to_sign_in' => 'Back to sign in',
    ],

    'verify' => [
        'title' => 'Verify your email',
        'heading' => 'Verify your email',
        'message' => 'We sent a verification link to :email. Check your inbox and spam folder to activate your account.',
        'continue' => 'Continue',
        'resend' => 'Resend verification email',
    ],

];
