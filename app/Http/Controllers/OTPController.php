<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;
use App\Models\Setting;
use App\Services\OTPService;

class OTPController extends Controller
{
    protected $otpService;

    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }
    
    public function showVerifyForm()
    {
        if (!session()->has('email')) {
            return redirect()->route('login');
        }
        return view('auth.verify-otp');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|string'
        ]);

        $email = session('email');

        if (!$email) {
            return redirect()->route('login')
                ->with('error', 'Session expired.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'User not found.');
        }

        $result = $this->otpService->verifyOTP($user, $request->otp);

        if (!$result['status']) {
            return back()->with('error', $result['message']);
        }

        session()->forget('email');

        return redirect()->route('dashboard')
            ->with('success', $result['message']);
    }

    public function resend()
    {
        $email = session('email');

        if (!$email) {
            return redirect()->route('login')
                ->with('error', 'Please login first.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'User not found.');
        }

        $this->otpService->generateAndSendOTP($user);

        return back()->with('success', 'New OTP sent successfully.');
    }
}
