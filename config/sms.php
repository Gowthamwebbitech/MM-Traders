<?php

return [

    'url'      => env('SMS_API_URL'),
    'username' => env('SMS_USERNAME'),
    'apikey'   => env('SMS_API_KEY'),
    'sender'   => env('SMS_SENDER'),
    'route'    => env('SMS_ROUTE'),

    /*
    |--------------------------------------------------------------------------
    | SMS Templates
    |--------------------------------------------------------------------------
    | Add all SMS messages here
    */

    'templates' => [

        'login_otp' => [
            'message' => 'Hi, Your One Time Password (OTP) for login is {#var#}. Thank you, BLENDE',
            'template_id' => 'tmpl_100907'
        ],

        'order_sms' => [
            'message' => 'Thank you for shopping with us! Your order number is {#var#}. For more amazing products, please visit www.myblende.com BLENDE',
            'template_id' => 'tmpl_100938',
        ],

        'website_otp' => [
            'message' => 'Your BLENDE website verification OTP is {#var#}. Valid for 10 minutes. Enter the code on www.myblende.com . For any queries, contact {#var#}',
            'template_id' => 'tmpl_100953',
        ],
        'forgot_password' => [
            'message' => 'Hi, your forgot password request has been processed. Your temporary password is {#var#}. Please visit www.myblende.com to log in and update your password. BLENDE',
            'template_id' => 'tmpl_100924',
        ],


    ],

];
