<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    // public function sendSms($phone, $otp, $type)
    // {
    // // if ($type == 'register_otp') {

    // //     $temp = $otp.' '.'is the OTP . Thanks for Your Registration with Us. OTP is valid for 10 mins. Please do not share with anyone. WEBBITECH';

    // //     $message = urlencode($temp); 



    // //     $url = 'http://139.99.131.165/api/v2/SendSMS?SenderId=WEBBIT&Message=' . $message . '&MobileNumbers=' . $phone . '&PrincipleEntityId=1701164388774187736&TemplateId=1707164421095374379&ApiKey=4qpY8lMuqgDGKAe2oXQnmZe10j1duYp3VLoFdbg7p1k%3D&ClientId=044e840c-af00-4398-9862-1b145494532b';

    // //     $headers = array("Content-Type: application/json");

    // //     $rest = curl_init();
    // //     curl_setopt($rest, CURLOPT_URL, $url);
    // //     curl_setopt($rest, CURLOPT_HTTPHEADER, $headers);
    // //     curl_setopt($rest, CURLOPT_RETURNTRANSFER, true);

    // //     $response = curl_exec($rest);
    // //     $jsonResponse = json_decode($response, true);

    // //     // Check if the response contains the expected success message
    // //     if (isset($jsonResponse['Data'][0]['MessageErrorDescription']) && $jsonResponse['Data'][0]['MessageErrorDescription'] === 'Success') {
    // //         return true;
    // //     } else {
    // //         return false;
    // //     }

    // // }

    // // else if($type == 'forget_password')
    // // {

    // //     $temp = $otp.' '.'is the OTP . Thanks for Your Registration with Us. OTP is valid for 10 mins. Please do not share with anyone. WEBBITECH';

    // //     $message = urlencode($temp); 



    // //     $url = 'http://139.99.131.165/api/v2/SendSMS?SenderId=WEBBIT&Message=' . $message . '&MobileNumbers=' . $phone . '&PrincipleEntityId=1701164388774187736&TemplateId=1707164421095374379&ApiKey=4qpY8lMuqgDGKAe2oXQnmZe10j1duYp3VLoFdbg7p1k%3D&ClientId=044e840c-af00-4398-9862-1b145494532b';

    // //     $headers = array("Content-Type: application/json");

    // //     $rest = curl_init();
    // //     curl_setopt($rest, CURLOPT_URL, $url);
    // //     curl_setopt($rest, CURLOPT_HTTPHEADER, $headers);
    // //     curl_setopt($rest, CURLOPT_RETURNTRANSFER, true);

    // //     $response = curl_exec($rest);
    // //     $jsonResponse = json_decode($response, true);

    // //     // Check if the response contains the expected success message
    // //     if (isset($jsonResponse['Data'][0]['MessageErrorDescription']) && $jsonResponse['Data'][0]['MessageErrorDescription'] === 'Success') {
    // //         return true;
    // //     } else {
    // //         return false;
    // //     }

    // // }

    //     return true;




    // }

//   public function send($mobile, $type, array $data = [])
// {
//     $templates = config('sms.templates');

//     if (!isset($templates[$type])) {
//         Log::error('SMS template missing', ['type' => $type]);
//         return false;
//     }

//     $message = $templates[$type]['message'];

//     // Replace {#var#} sequentially
//     foreach ($data as $value) {
//         $message = str_replace('{#var#}', $value, $message);
//     }

//     Log::info('SMS PAYLOAD', [
//         'mobile'      => $mobile,
//         'sender'      => config('sms.sender'),
//         'route'       => config('sms.route'),
//         'template_id' => $templates[$type]['template_id'],
//         'message'     => $message,
//     ]);

//     try {
//         $response = Http::get(config('sms.url'), [
//             'apikey'     => config('sms.apikey'),
//             'route'      => config('sms.route'),
//             'sender'     => config('sms.sender'),
//             'mobileno'   => $mobile,
//             'text'       => $message,
//             'templateid' => $templates[$type]['template_id'],
//         ]);

//         Log::info('SMS RESPONSE', ['body' => $response->body()]);

//         return str_contains(strtolower($response->body()), 'success');

//     } catch (\Exception $e) {
//         Log::error('SMS EXCEPTION', ['error' => $e->getMessage()]);
//         return false;
//     }
// }

public function send($mobile, $type, array $data = [])
{
    $templates = config('sms.templates');

    if (!isset($templates[$type])) {
        Log::error('SMS template missing', ['type' => $type]);
        return false;
    }

    $message = $templates[$type]['message'];

    // Replace {#var#} sequentially
    foreach ($data as $value) {
        $message = preg_replace('/\{\#var\#\}/', $value, $message, 1);
    }

    Log::info('SMS PAYLOAD', [
        'mobile'      => $mobile,
        'sender'      => config('sms.sender'),
        'route'       => config('sms.route'),
        'template_id' => $templates[$type]['template_id'],
        'message'     => $message,
    ]);

    try {
        $response = Http::get(config('sms.url'), [
            'apikey'     => config('sms.apikey'),
            'sender'     => config('sms.sender'),
            'mobileno'   => $mobile,    
            'text'       => $message,
            'templateid' => $templates[$type]['template_id'],
        ]);
        Log::info('SMS RESPONSE', ['body' => $response->body()]);

        return str_contains(strtolower($response->body()), 'success');

    } catch (\Exception $e) {
        Log::error('SMS EXCEPTION', ['error' => $e->getMessage()]);
        return false;
    }
}


}
