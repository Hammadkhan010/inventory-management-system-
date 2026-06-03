<?php

namespace App\Services;

use App\Models\User;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class OTPService
{
    /**
     * Generate and send OTP
     */
    public function generateAndSendOTP(User $user)
    {
        $otp = rand(100000, 999999);

        $expiryMins = 5;

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes($expiryMins);
        $user->save();

        Mail::to($user->email)->send(new SendOtpMail($otp));

        return true;
    }

    /**
     * Verify OTP
     */
    public function verifyOTP(User $user, $enteredOtp)
    {
        if ($user->otp !== $enteredOtp) {
            return [
                'status' => false,
                'message' => 'Invalid OTP.'
            ];
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return [
                'status' => false,
                'message' => 'OTP has expired.'
            ];
        }

        $user->is_verified = true;
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        Auth::login($user);

        return [
            'status' => true,
            'message' => 'Email verified successfully!'
        ];
    }
}