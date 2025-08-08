<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use App\Mail\SendOtpMail;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\OtpVerifyRequest;
use App\Http\Requests\UserSignupRequest;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use ApiResponse;
    //user signup
    public function signup(UserSignupRequest $request)
    {
        try {
            // Generate a 4-digit random verification code
            $otp = rand(1000, 9999);

            $email = $request->validated(['email']);

            Cache::put("verification_code_{$email}", $otp, 600); // Store code for 10 minutes
            Cache::put("signup_data_{$email}", $request->validated(), 600);

            // send otp code this mail
            Mail::to($email)->send(new SendOtpMail($otp));

            // success response
            return $this->SuccessResponse([], 'A verification code has been sent to your email address.' . $otp, 200);
        } catch (Exception $exception) {
            return $this->ErrorResponse($exception->getMessage(), [], 500);
        }
    }

    /**
     * verify OTP and store data in database
     */
    public function verifyOtp(OtpVerifyRequest $request)
    {
        $validated_data = $request->validated();

        $otp = (int) $validated_data['otp'];
        $email = $validated_data['email'];

        $cached_code = Cache::get("verification_code_{$email}");
        $cached_data = Cache::get("signup_data_{$email}");


        if (!$cached_code || $otp !== $cached_code) {
            return $this->ErrorResponse("The OTP you entered is incorrect or has expired. Please try again.", [], 400);
        }

        if (!$cached_data) {
            return $this->ErrorResponse("Your registration session has expired. Please sign up again.", [], 400);
        }

        try {
            // store data in database
            $user = User::create([
                'first_name' => $cached_data['first_name'],
                'last_name'  => $cached_data['last_name'],
                'email'      => $cached_data['email'],
                'password'   => Hash::make($cached_data['password']),
                'role'       => 'user',
            ]);

            $token = auth('api')->login($user);

            // Clear cached data after successful registration
            Cache::forget("verification_code_{$email}");
            Cache::forget("signup_data_{$email}");

            // success response
            return $this->SuccessResponse(new UserResource($user), 'User registration successful.', 200, $token);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            return $this->ErrorResponse("An error occurred while creating your account. Please try again later.", [], 500);
        }
    }


    /**
     * login
     */
    public function singin(LoginRequest $request)
    {
        $validated_data = $request->validated();

        // Attempt to log the user in
        if (!$token = JWTAuth::attempt($validated_data)) {
            return $this->ErrorResponse('Invalid credentials. Please check your email and password.', [], 401);
        }

        $user = Auth::user();

        return $this->SuccessResponse(new UserResource($user), 'User logged in successfully.', 200, $token);
    }
}
