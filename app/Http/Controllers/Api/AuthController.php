<?php

namespace App\Http\Controllers\Api;

use App\Helpers\SMSHelper;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:clients,email',
            'phone'    => 'required|digits:10|unique:clients,phone',
            'password' => 'required|string|min:8',
        ]);

        $client = Client::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => bcrypt($data['password']),
        ]);

        return $this->respondWithToken($client, 'client');
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $data  = $request->validate(['login' => 'required|string']);
        $login = $data['login'];

        $client = Client::where('email', $login)->orWhere('phone', $login)->first();
        if (!$client) {
            return response()->json(['message' => 'No account found with that email or phone.'], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $client->otp_code = $otp;
        $client->otp_expires_at = now()->addMinutes(10);
        $client->save();

        $isEmail = (bool) filter_var($login, FILTER_VALIDATE_EMAIL);

        try {
            if ($isEmail) {
                Mail::send('emails.login-otp', ['otp' => $otp, 'name' => $client->name], function ($message) use ($client) {
                    $message->to($client->email)->subject('Your Password Reset OTP');
                });
            } else {
                SMSHelper::send('+91' . $client->phone, "Your password reset OTP is: $otp");
            }
        } catch (\Throwable $e) {
            Log::error('Password reset OTP send failed: ' . $e->getMessage());
        }

        Log::info("Password reset OTP for {$client->email}: {$otp}");

        return response()->json([
            'message' => $isEmail
                ? 'An OTP has been sent to your email.'
                : 'An OTP has been sent to your phone.',
            'channel' => $isEmail ? 'email' : 'phone',
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'login'    => 'required|string',
            'otp'      => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        $client = Client::where('email', $data['login'])->orWhere('phone', $data['login'])->first();

        if (!$client || !$client->otp_code || !hash_equals((string) $client->otp_code, (string) $data['otp'])) {
            return response()->json(['message' => 'Invalid OTP.'], 422);
        }

        if (!$client->otp_expires_at || now()->greaterThan(Carbon::parse($client->otp_expires_at))) {
            return response()->json(['message' => 'OTP has expired. Please request a new one.'], 422);
        }

        $client->password = bcrypt($data['password']);
        $client->otp_code = null;
        $client->otp_expires_at = null;
        $client->save();

        return response()->json(['message' => 'Password reset successful. You can now log in.']);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login    = $data['email'];
        $password = $data['password'];

        $client = Client::where('email', $login)
            ->orWhere('phone', $login)
            ->first();

        if ($client && Hash::check($password, $client->password)) {
            return $this->respondWithToken($client, 'client');
        }

        if (Auth::guard('employee')->attempt(['email' => $login, 'password' => $password])) {
            $user = Auth::guard('employee')->user();
            return $this->respondWithToken($user, 'employee');
        }

        if (Auth::guard('admin')->attempt(['email' => $login, 'password' => $password])) {
            $user = Auth::guard('admin')->user();
            return $this->respondWithToken($user, 'admin');
        }

        throw ValidationException::withMessages([
            'email' => ['Invalid credentials.'],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id'    => $user->id,
            'name'  => $user->name ?? null,
            'email' => $user->email ?? null,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    private function respondWithToken($user, string $role): JsonResponse
    {
        $token = $user->createToken('mobile-' . $role)->plainTextToken;

        return response()->json([
            'token' => $token,
            'role'  => $role,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name ?? null,
                'email' => $user->email ?? null,
            ],
        ]);
    }
}
