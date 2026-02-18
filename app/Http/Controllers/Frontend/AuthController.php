<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use App\Models\TempUser;
use Mail;
use App\Services\SmsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function register()
    {
        return view('frontend.auth.register');
    }
    
    
    public function signup(Request $request, SmsService $smsService)
    {
        // print_r($request->all()); exit();
        
        $checkUser = User::where('email', $request->email)
                  ->orWhere('phone', $request->phone)
                  ->first();
        date_default_timezone_set('Asia/Kolkata');
        $otp = rand(1000,9999);
        $prefix = 'WIB'; 
        
        $checktempuser = TempUser::where('email', $request->email)
              ->orWhere('phone', $request->phone)
              ->first();
        // dd($checktempuser);  
        if($checktempuser)
        {
            $checktempuser->delete();
        }
              
                    //  dd($request->name,$request->email,$request->phone,1);
        $user = TempUser::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
        ]);
        
        
        if($user->phone && $user->email)
            {
            // dd($user);
            $phone   = $user->phone;
            $message = $otp;
            $type = 'register_otp';
            // $response = $smsService->sendSms($phone, $message,$type);
             $mobile = $user->phone;
            if (!str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }

            $smsSent = $smsService->send(
                $mobile,
                'login_otp',
                ['otp' => $otp]
            );

            Log::info('OTP SMS STATUS', [
                'mobile' => $mobile,
                'status' => $smsSent
            ]);
            
            if ($smsSent === true) {
                $verifyuser = TempUser::where('id',$user->id)->first();
                $verifyuser->verification_code = $otp;
                $verifyuser->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
                $verifyuser->save();
                $data['verification_code'] = $otp;
            }
            // dd($verifyuser);
           
            
            $email   = $user->email;
            
            $userdata = [
                'name' => $user->name,
                'email' => $email,
                'otp' => $otp,
                
            ];
            
            
            // try {
            //     Mail::send('frontend.auth.email.otp', $userdata, function ($message) use ($userdata) {
            //         $message->from('ranjithweb90@gmail.com', 'OTP')
            //                 ->to($userdata['email'])
            //                 ->subject('Verification code');
            //     });
            // } catch (\Exception $e) {
            //     // Ignore the error and continue
            //     \Log::error('Mail send failed: ' . $e->getMessage()); 
            // }

            
            return view('frontend.auth.registerwithotp', compact('user'))->with('refresh', true);
            
        }
        
        
    }
    
    
    // public function otpvarification(Request $request)
    // {
    //     $otp = implode('', $request->otp);
    //     $user_id = $request->user_id;
    //     $verifyuser = TempUser::where('id',$user_id)->where('verification_code',$otp)->first();
    //     if($verifyuser)
    //     {
    //         date_default_timezone_set('Asia/Kolkata');
    //         $prefix = 'AIOT';
            
    //         $user = new User();
    //         $user->name     = $verifyuser->name;
    //         $user->email    = $verifyuser->email;
    //         $user->phone    = $verifyuser->phone;
    //         $user->password = $verifyuser->password;
    //         $user->email_verified_at = Carbon::now();
    //         $user->save();
            
    //         $user->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
    //         $user->save();
            
    //         $tempUser = TempUser::where('id',$user_id)->first();
    //         $tempUser->delete();
    //         return redirect()->route('user.login')->with('success', 'Registration successful! You can now proceed to login.');

    //     }
    //     else
    //     {
    //         $user = TempUser::where('id',$user_id)->first();
    //         return view('frontend.auth.registerwithotp',compact('user'))->with('danger', 'Invalid OTP');
    //     }

    // }
    public function otpvarification(Request $request)
    {
        $otp     = implode('', $request->otp);
        $user_id = $request->user_id;

        $verifyuser = TempUser::where('id', $user_id)
            ->where('verification_code', $otp)
            ->first();

        if (!$verifyuser) {
            $user = TempUser::find($user_id);
            return view('frontend.auth.registerwithotp', compact('user'))
                ->with('danger', 'Invalid OTP');
        }

        date_default_timezone_set('Asia/Kolkata');
        $prefix = 'AIOT';

        // ✅ CHECK IF USER ALREADY EXISTS
        $user = User::where('email', $verifyuser->email)->first();

        if (!$user) {
            $user = new User();
            $user->name     = $verifyuser->name;
            $user->email    = $verifyuser->email;
            $user->phone    = $verifyuser->phone;
            $user->password = $verifyuser->password;
            $user->email_verified_at = now();
            $user->save();

            // Generate unique ID
            $user->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
            $user->save();
        } else {
            // ✅ USER EXISTS → JUST VERIFY EMAIL
            $user->email_verified_at = now();
            $user->save();
        }

        // ✅ DELETE TEMP USER
        TempUser::where('id', $user_id)->delete();

        // return redirect()->route('user.login')->with('success', 'OTP verified successfully. You can now login.');
        return redirect()->route('user.dashboard')
    ->with('success', 'OTP verified successfully. You can now login.');

    }
    

    public function login()
    { 
        return view('frontend.auth.login');  
    }
    
    public function signin(Request $request, SmsService $smsService)
    {
        $user = User::where(function($query) use ($request) {
                $query->where('email', $request->phone_or_email)
                      ->orWhere('phone', $request->phone_or_email);
            })->where('user_type', 'user')->first();
                // dd($user);
        // print_r($user); exit();
            
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user_input = 'email';
            $val = $request->phone_or_email;
        }
        else
        {
            $user_input = 'phone';
            $val = $request->phone_or_email;
        }

        if (!$user)
        {
            return view('frontend.auth.register',compact('user_input','val'));
            
        }
        else
        {
            $otp = rand(1000,9999);
            // $phone   = $user->phone;
            $message = $otp;
            // $response = $smsService->sendSms($phone, $message,$type);
            $mobile = $user->phone;
            if (!str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }

            $smsSent = $smsService->send(
                $mobile,
                'login_otp',
                ['otp' => $otp]
            );

            if ($smsSent) {
                $user->verification_code = $otp;
            } else {
                $user->verification_code = null;
            }
            $user->save();

            
            $userdata = [
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $message,
                
            ];
            
            // try
            // {
            //     Mail::send('frontend.auth.email.forget_password', $userdata, function ($message) use ($userdata) {
            //         $message->from('blendeorders@gmail.com', 'OTP')
            //                 ->to($userdata['email'])
            //                 ->subject('Verification code');
            //     });
                
            // }
            // catch(Exception $e)
            // {
                
            // }
            
            return view('frontend.auth.get_otp_screen',compact('user'))->with('success', 'OTP send successfully');
        }
        
        // Auth::login($user);
        // return redirect()->route('user.dashboard')->with('success', 'Your logged in successfully!!');

    }
    
    public function verify_user(Request $request, SmsService $smsService)
    {
        // dd(2);
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->phone_or_email)->first();
        }
        else
        {
            $user = User::where('phone', $request->phone_or_email)->first();
        }

        if ($user)
        {
            $otp = rand(1000,9999);
            $phone   = $user->phone;
            $message = $otp;
            $type = 'forget_password';
            $mobile = $user->phone;
            if (!str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }
            $response = $smsService->send(
                $mobile,
                'website_otp',
                ['otp' => $otp]

            );
            
            if ($response === true) {
                $user->verification_code = $otp;
                $user->save();
            } else {
                $user->verification_code = null;
                $user->save();
            }
            
            $userdata = [
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $message,
                
            ];
            
            // try
            // {
            //     Mail::send('frontend.auth.email.forget_password', $userdata, function ($message) use ($userdata) {
            //         $message->from('preethabtechit252@gmail.com', 'OTP')
            //                 ->to($userdata['email'])
            //                 ->subject('Verification code');
            //     });
            // }
            // catch(Exception $e)
            // {
                
            // }
            return view('frontend.auth.get_otp_screen',compact('user'))->with('success', 'OTP send successfully');
        }
        else
        {
            return Redirect::back()->with('danger', 'User not found!');
        }

    }
    
    public function userresendOtp($userId, SmsService $smsService) {
        $user = user::where('id',$userId)->first();
        
        $otp = rand(1000,9999);
        $phone   = $user->phone;
        $message = $otp;
        $type = 'register_otp';
        // $response = $smsService->sendSms($phone, $message,$type);
        $mobile = $user->phone;
        if (!str_starts_with($mobile, '91')) {
            $mobile = '91' . $mobile;
        }
         $response = $smsService->send(
                $mobile,
                'login_otp',
                ['otp' => $otp]
            );
        if ($response === true) {
            $verifyuser = user::where('id',$user->id)->first();
            $verifyuser->verification_code = $otp;
            $verifyuser->save();
        }
          
        $email   = $user->email;
        
        $userdata = [
            'name' => $user->name,
            'email' => $email,
            'otp' => $otp,
            
        ];
        
        // try
        // {
        //     Mail::send('frontend.auth.email.otp', $userdata, function ($message) use ($userdata) {
        //         $message->from('preethabtechit252@gmail.com', 'OTP')
        //                 ->to($userdata['email'])
        //                 ->subject('Verification code');
        //     });
        // }
        // catch(Exception $e)
        // {
            
        // }
                
        return response()->json(['success' => 'OTP resent successfully', 'user' => $user]);
        

    }
    
    public function user_verify_otp(Request $request)
    {
        $verification_code = implode('', $request->otp);
        // print_r($request->user_id); exit();
        $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();
        if ($user)
        {
            $user->save();
            Auth::login($user);
            // return view('frontend.my_profile',compact('user'))->with('success', 'Your logged in successfully!!');
            return redirect()->route('user.dashboard')->with('success', 'Your logged in successfully!!');
        }
        else
        {
           
            return redirect()->route('login.otp')->with('danger', 'Verification code does not match!!');
        }

    }
    
    
    
    
    public function forgot_password_step2(Request $request, SmsService $smsService)
    {
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->phone_or_email)->first();
        }
        else
        {
            $user = User::where('phone', $request->phone_or_email)->first();
        }

        if ($user)
        {
            $otp = rand(1000,9999);
            $phone   = $user->phone;
            $message = $otp;
            $type = 'forget_password';
            // $response = $smsService->sendSms($phone, $message,$type);
            $mobile = $user->phone;
            if (!str_starts_with($mobile, '91')) {
                $mobile = '91' . $mobile;
            }
             $response = $smsService->send(
                $mobile,
                'forgot_password',
                ['otp' => $otp]
            );
            
            if ($response === true) {
                $user->verification_code = $otp;
                $user->save();
            } else {
                $user->verification_code = null;
                $user->save();
            }
            
            $userdata = [
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $message,
                
            ];
            
            // Mail::send('frontend.auth.email.forget_password', $userdata, function ($message) use ($userdata) {
            //     $message->from('preethabtechit252@gmail.com', 'OTP')
            //             ->to($userdata['email'])
            //             ->subject('Verification code');
            // });
            
            return view('frontend.auth.forgot_password_step2',compact('user'))->with('success', 'OTP send successfully');
        }
        else
        {
            return Redirect::back()->with('danger', 'User not found!');
        }

    }
    
    public function verification_code(Request $request)
    {
        // print_r($request->otp); exit();
        $verification_code = implode('', $request->otp);
        $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();

        if ($user)
        {
            $user->save();
            return view('frontend.auth.forgot_password',compact('user'))->with('success', 'Verify code matched!!');
        }
        else
        {
           
            return redirect()->route('forgot_password_step1')->with('danger', 'Verification code does not match!!');
        }

    }
    
    public function reset_password(Request $request)
    {
        $user_id = $request->user_id;
        $user = User::where('id',$user_id)->first();
        if ($user)
        {
            $user->password = Hash::make($request->password);
            $user->email_verified_at = Carbon::now();
            $user->save();
            // return redirect()->route('login')->with('success', 'Password has been updated, you can login now');
            return response()->json(['success' => 'Password has been updated, you can login now', 'redirect' => route('user.login')], 200);
        }
        else
        {
             return response()->json(['danger' => 'User not found'], 404);
        }

    }
    
    
    public function logout()
    {
        Auth::logout();
    
        return redirect()->route('user.login');
    }
   
    
    
}