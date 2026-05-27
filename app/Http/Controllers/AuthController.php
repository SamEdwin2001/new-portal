<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;


use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Helpers\SMSHelper;


class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|digits:10|unique:clients,phone', // You can adjust phone number validation
            'password' => 'required|string|min:8', // Add confirmation logic
        ]);
    
        $client = new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->password = bcrypt($request->password);  // Encrypt password
        $client->save();
    
        // Redirect or handle after registration
        return redirect()->route('login')->with('success', 'Registration successful!');
    }
    
    /*
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|digits:10|unique:clients,phone', // Phone validation
            'password' => 'required|string|min:8', // Password confirmation
        ]);
    
        // Create the client instance
        $client = new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->password = bcrypt($request->password);  // Encrypt password
    
        // Generate OTP
        $otp = rand(100000, 999999);
        $expiryTime = now()->addMinutes(5); // OTP expiry in 5 minutes
    
        // Save the OTP and expiration time
        $client->otp_code = $otp;
        $client->otp_expires_at = $expiryTime;
        $client->save();
    
        // Send OTP (email or SMS)
        if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            // Send OTP to email
            Mail::send('emails.login-otp', ['otp' => $otp, 'name' => $client->name], function ($message) use ($client) {
                $message->to($client->email)->subject('🔐 Your Register OTP');
            });
        } else {
            // Send OTP to phone number
            $phone = '+91' . $client->phone;
            SMSHelper::send($phone, "Your OTP is: $otp");
        }
    
        // Store the user in session
        session([
            'otp_user_id' => $client->id,
            'otp_guard' => 'client',
            'otp_type' => filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone',
            'otp_expires_at' => $expiryTime->timestamp, // Store expiry timestamp for JS countdown
        ]);
    
        // Redirect to OTP verification page
        return redirect()->route('otp.verify.form');
    }
    */
    


    
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
    
        if (Auth::guard('employee')->check()) {
            return redirect()->route('employee.dashboard');
        }
    
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }
    
        return view('auth.login');
    }
 
    
    public function login(Request $request)
    {
        
        $credentials = $request->only('email', 'password');
        
        /*
        // Check if login is for client
        $client = Client::where('email', $credentials['email'])
            ->orWhere('phone', $credentials['email']) // allow login via phone or email
            ->first();
    
        if ($client && \Hash::check($credentials['password'], $client->password)) {
            // Generate and store OTP
            $otp = rand(100000, 999999);
            
            // $client->update([
            //     'otp_code' => $otp,
            //     'otp_expires_at' => now()->addMinutes(5),
            // ]);
            
            $expiryTime = now()->addMinutes(5);
            $client->update([
                'otp_code' => $otp,
                'otp_expires_at' => $expiryTime,
            ]);
            
            

    
            // Send OTP (email or SMS)
            if (filter_var($credentials['email'], FILTER_VALIDATE_EMAIL)) {
                Mail::send('emails.login-otp', ['otp' => $otp, 'name' => $client->name], function ($message) use ($client) {
                    $message->to($client->email)->subject('🔐 Your Login OTP');
                });
            } else {
                $phone = '+91' . $client->phone;
                SMSHelper::send($phone, "Your OTP is: $otp");
            }
    
            // session([
            //     'otp_user_id' => $client->id,
            //     'otp_guard' => 'client',
            //     'otp_type' => filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone',
            // ]);
            
            // Store expiry timestamp in session
            session([
                'otp_user_id' => $client->id,
                'otp_guard' => 'client',
                'otp_type' => filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone',
                'otp_expires_at' => $expiryTime->timestamp, // Store timestamp for JS
            ]);
    
            return redirect()->route('otp.verify.form');
        }
        */
        
        if (Auth::guard('client')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/client-dashboard');
        }
        
        // Fallback to employee login
        if (Auth::guard('employee')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/employee/dashboard');
        }
    
        // Fallback to admin login
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }
    
        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }
    
    /*
    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }
    */
    
    public function showOtpForm()
    {
        $guard = session('otp_guard');
        $userId = session('otp_user_id');
    
        if (!$guard || !$userId) {
            return redirect()->route('login')->withErrors(['otp' => 'Session expired. Please login again.']);
        }
    
        $model = match ($guard) {
            'client' => \App\Models\Client::class,
            default => null,
        };
    
        $user = $model::find($userId);
    
        // Refresh OTP expiry timestamp from DB
        if ($user && $user->otp_expires_at) {
            session(['otp_expires_at' => \Carbon\Carbon::parse($user->otp_expires_at)->timestamp]);
        }
    
        return view('auth.verify-otp');
    }

    
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required']);
    
        $guard = session('otp_guard');
        $userId = session('otp_user_id');
    
        if (!$guard || !$userId) {
            return redirect()->route('login')->withErrors(['otp' => 'Session expired. Please login again.']);
        }
    
        $model = match ($guard) {
            'client' => Client::class,
            default => null,
        };
    
        $user = $model::find($userId);
    
        if ($user && $user->otp_code == $request->otp && now()->lt($user->otp_expires_at)) {
            Auth::guard($guard)->login($user);
            session()->forget(['otp_user_id', 'otp_guard', 'otp_type']);
    
            return redirect()->intended('/client-dashboard');
        }
    
        return back()->withErrors(['otp' => 'Invalid or expired OTP']);
    }



    public function dashboard()
    {
        return view('dashboard'); // create dashboard.blade.php
    }

    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        Auth::guard('employee')->logout();
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

}

?>