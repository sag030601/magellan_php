<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{

    public function __construct()
    {
        // Limit to max 5 requests per minute for OTP-related methods
        $this->middleware('throttle:5,1')->only(['forgetPassword', 'verifyOtp']);
    }

    private $adminEmail = 'sagarsingh030601@gmail.com';
    function home(Request $request)
    {
        return view('index');
    }

    function forgetPassword(Request $request)
    {
        return view('forget_password');
    }
    public function sendOtp(Request $request)
    {
        $otp = random_int(100000, 999999);

        // Store OTP in cache for 10 minutes
        Cache::put('admin_otp', $otp, now()->addMinutes(10));
        // dd(config('mail.from.address'), config('mail.from.name'));
        // dd([
        //     'mail_from_env' => env('MAIL_FROM_ADDRESS'),
        //     'mail_name_env' => env('MAIL_FROM_NAME'),
        //     'mail_from_config' => config('mail.from.address'),
        //     'mail_name_config' => config('mail.from.name'),
        // ]);

        // dd(
        //     config('mail.from.address'),
        //     config('mail.from.name')
        // );



        // dd(
        //     env('APP_NAME'),
        //     env('MAIL_FROM_ADDRESS'),
        //     config('mail.from.address'),
        //     config('mail.from.name')
        // );

        // dd(config('mail.username'), config('mail.password'));
        // dd(
        //     config('mail.mailers.smtp.username'),
        //     config('mail.mailers.smtp.password')
        // );





        // dd(getenv('MAIL_FROM_NAME'));

        // dd([
        //     'getenv' => getenv('MAIL_FROM_NAME'),
        //     '_ENV'   => $_ENV['MAIL_FROM_NAME'] ?? null,
        //     '_SERVER' => $_SERVER['MAIL_FROM_NAME'] ?? null,
        // ]);





        // dd([
        //     'env_file_exists' => file_exists(base_path('.env')),
        //     'env_file_contents' => file_get_contents(base_path('.env')),
        //     'env_test_address' => env('MAIL_FROM_ADDRESS'),
        //     'env_test_name' => env('MAIL_FROM_NAME'),
        // ]);


        // Send OTP email
        Mail::raw("Your admin OTP code is: $otp for user " . $request->email . " It expires in 5 minutes.", function ($message) {
            // $message->from(config('mail.from.address'), config('mail.from.name'));
            $message
                // ->to($this->adminEmail)
                ->to(config('mail.from.address'))
                ->subject('Admin OTP Code');
        });

        return response()->json(['status' => 'OTP sent to admin email.']);
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $otp = $request->input('otp');
        $cachedOtp = Cache::get('admin_otp');

        if ($cachedOtp && $otp == $cachedOtp) {
            Cache::forget('admin_otp'); // remove OTP after verification
            return response()->json(['status' => 'OTP verified successfully.']);
        }

        return response()->json(['error' => 'Invalid or expired OTP.'], 403);
    }

    function viewLogin(Request $request)
    {
        return view('login');
    }
    function login(Request $request)
    {
        $request->validate([
            'email' => 'required|min:1',
            'password' => 'required|min:3'
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        $remember = 0;

        if (Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            $user = Auth::user();

            return response()->json([
                'data' => [
                    'id' => $user->id,
                    'fname' => $user->fname,
                    'lname' => $user->lname
                ]
            ]);
        }
        return response()->json(['message' => 'Incorrect username and/or password'], 422);
    }
    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->intended('/');
    }
}
