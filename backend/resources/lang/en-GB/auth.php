<?php

return [

    'auth'                  => 'Authentication',
    'profile'               => 'Profile',
    'logout'                => 'Logout',
    'login'                 => 'Login',
    'forgot'                => 'Forgot',
    'login_to'              => 'Login to start your session',
    'remember_me'           => 'Remember Me',
    'forgot_password'       => 'Forgot password?',
    'reset_password'        => 'Reset Password',
    'verify_email'          => 'Verify your email',
    'verified_email'        => 'Email verified',
    'go_to_login'           => 'Go to login page',
    'change_password'       => 'Change Password',
    'enter_email'           => 'Enter Your Email Address',
    'current_email'         => 'Current Email',
    'reset'                 => 'Reset',
    'never'                 => 'never',
    'landing_page'          => 'Landing Page',
    'personal_information'  => 'Personal Information',
    'register_user'         => 'Register User',
    'register'              => 'Register',

    'verify_email_desc'     => 'We have sent you email please verify it',
    'verified_email_desc'   => 'You can now login to your account',
    'confirm_email'         => 'Confirm Your Email',


    'form_description' => [
        'personal'          => 'The invitation link will be sent to the new user, so ensure that the email address is correct. They will be able to enter their password.',
        'assign'            => 'The user will have access to the selected companies. You can restrict the permissions from the <a href=":url" class="border-b border-black">roles</a> page.',
        'preferences'       => 'Select the default language of the user. You can also set the landing page after the user logs in.',
        'forgot_your_pwd'   => 'Forgot your password?',
        'forgot_your_pwd_desc'   => 'No worries! we’ll send you reset instructions',
    ],

    'slides'        => [
        'title_1'            => "Customizable Dashboard",
        'desc_1'             => "Create your dashboard the way you like. Add insights to the dashboards like pie charts, line charts, or anything. There is no limit to what you can do.",
        'title_2'            => "Easy Invoices",
        'desc_2'             => "Create new invoices in less than a minute literally; we timed it. You can create and customize new invoices with ease.",
    ],

    'password' => [
        'pass'              => 'Password',
        'pass_confirm'      => 'Password Confirmation',
        'current'           => 'Current Password',
        'current_confirm'   => 'Current Password Confirmation',
        'new'               => 'New Password',
        'new_confirm'       => 'New Password Confirmation',
    ],

    'error' => [
        'self_delete'       => 'Error: Can not delete yourself!',
        'self_disable'      => 'Error: Can not disable yourself!',
        'no_company'        => 'Error: No company assigned to your account. Please, contact the system administrator.',
    ],

    'registration_redirect' => 'Registration done! You are being redirected...',
    'registration_faild'    => 'Something went wrong please try again!',
    'registration_company'  => 'Registration done! Your company is created successfully.',

    'login_redirect'        => 'Verification done! You are being redirected...',
    'failed'                => 'credentials do not match our records.',
    'throttle'              => 'Too many login attempts. Please try again in :seconds seconds.',
    'throttle_minutes'              => 'Too many login attempts. Please try again in :minutes minutes.',
    'disabled'              => 'This account is disabled. Please, contact the system administrator.',

    'notification' => [
        'message_1'         => 'You are receiving this email because we received a password reset request for your account.',
        'message_2'         => 'If you did not request a password reset, no further action is required.',
        'button'            => 'Reset Password',
    ],

    'invitation' => [
        'message_1'         => 'You are receiving this email because you are invited to join the Silky System.',
        'message_2'         => 'If you do not want to join, no further action is required.',
        'button'            => 'Get started',
    ],

    'information' => [
        'invoice'           => 'Create invoices easily',
        'reports'           => 'Get detailed reports',
        'expense'           => 'Track any expense',
        'customize'         => 'Customize your Accounting',
    ],

    'roles' => [
        'admin' => [
            'name'          => 'Admin',
            'description'   => 'They get full access to your Accounting including customers, invoices, reports, settings, and apps.',
        ],
        'manager' => [
            'name'          => 'Manager',
            'description'   => 'They get full access to your Accounting, but can\'t manage users and apps.',
        ],
        'customer' => [
            'name'          => 'Customer',
            'description'   => 'They can access the Client Portal and pay their invoices online through the payment methods you set up.',
        ],
        'accountant' => [
            'name'          => 'Accountant',
            'description'   => 'They can access invoices, transactions, reports, and create journal entries.',
        ],
        'employee' => [
            'name'          => 'Employee',
            'description'   => 'They can create expense claims and track time for assigned projects, but can only see their own information.',
        ],
    ],
    'submit'=>'submit',
    'sent_OTP_code'=>'We sent OTP code to email',
    'code_invalid'=>'The entered code is invalid',
    'code_valid'=>'Your OTP code is valid for 5 minutes',
    'OTP_expired'=>'OTP code has expired',

    'have_account'                     => 'Have an account? Sign in',
    'no_account'                       => "Don't have an account? Sign up",
    'remembered_my_password'           => "Remembered your password? Sign in",
    'create_account'                   => 'Create an account',
    'signin'                           => 'Sign In to your account',
    'remainig_attempts'                => 'Remaining attempts :count.',
];
