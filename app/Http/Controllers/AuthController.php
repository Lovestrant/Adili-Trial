<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function resendVerification(Request $request) {
        // Validate email input (if unauthenticated)
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid email',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find the user
        $user = User::where('email', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified'
            ], 400);
        }

        // Send verification email
        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification email resent successfully'
        ], 200);
    }

    public function register(RegisterUserRequest $request) {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone_number' => $request->input('phone_number'),
            'password' => bcrypt($request->input('password')),
            'accepted_terms' => $request->input('accepted_terms'),
            'citizenship' => $request->input('citizenship'),
            'national_id' => $request->input('national_id'),
            'kra_pin' => $request->input('kra_pin'),
        ]);
        
        // THIS sends the verification email
        event(new Registered($user));

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user
        ], 201);
    }

    public function requestReset(Request $request) {
        // Validate request
        $request->validate([
            'email' => 'required|email',
            'phone_number' => 'required|string',
        ]);

        // Check if user exists with email + phone
        $user = User::where('email', $request->email)
                    ->where('phone_number', $request->phone_number)
                    ->first();

        if (!$user) {
            return response()->json([
                'message' => 'No user found with this email and phone number'
            ], 404);
        }

        // Generate reset token
        $token = Str::random(6); // 6 character reset code
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => Carbon::now(),
            ]
        );

        // Send email
        Mail::raw("Your password reset code is: $token", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Password Reset Code');
        });

        return response()->json([
            'message' => 'Reset code sent to your email',
            'ResetCode: ' => $token
        ], 200);
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|confirmed|min:8',
        ]);

        $record = DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->token)
                    ->first();

        if (!$record) {
            return response()->json([
                'message' => 'Invalid token or email'
            ], 400);
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'message' => 'Password has been reset successfully'
        ], 200);
    }

    public function login(Request $request) {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        // Check if email is verified
        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Please verify your email before logging in'
            ], 403);
        }

        // Login the user (starts session)
        Auth::login($user);

        // Optionally, you can store custom session data
        // session([
        //     'user_id' => $user->id,
        //     'name' => $user->name,
        //     'email' => $user->email,
        // ]);

        return response()->json([
            'message' => 'Login successful',
            'user' => $user
        ], 200);
    }
}