<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgotpassword.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'method' => 'required|in:email,whatsapp',
            'contact' => 'required'
        ]);

        $contact = $request->input('contact');
        $method = $request->input('method');

        if ($method === 'email') {
            // Check if user exists
            $user = DB::table('users')->where('email', $contact)->first();
            if (!$user) {
                return back()->withErrors(['contact' => 'We can\'t find a user with that e-mail address.']);
            }

            // Generate Token
            $token = Str::random(60);
            
            // Delete old tokens
            DB::table('password_reset_tokens')->where('email', $contact)->delete();

            // Insert new token
            DB::table('password_reset_tokens')->insert([
                'email' => $contact,
                'token' => $token,
                'created_at' => Carbon::now()
            ]);

            // Send Email
            // Using a simple raw mail for speed, assuming Mailtrap is configured
            try {
                Mail::send('auth.forgotpassword.password', ['token' => $token, 'email' => $contact], function ($message) use ($contact) {
                    $message->to($contact);
                    $message->subject('Reset Password Notification');
                });
            } catch (\Exception $e) {
                Log::error("Mail Error: " . $e->getMessage());
                return back()->withErrors(['contact' => 'Failed to send email. Please try again.']);
            }

            return back()->with('status', 'We have e-mailed your password reset link!');

        } else {
            // WhatsApp Flow
            // Check if user exists with this phone
            $user = DB::table('users')->where('phone', $contact)->first();
            if (!$user) {
                // If phone not found, maybe they entered email? Validate phone format if needed.
                return back()->withErrors(['contact' => 'We can\'t find a user with that phone number.']);
            }

            // Generate OTP
            $otp = rand(100000, 999999);

            // Delete old tokens for this phone
            DB::table('password_reset_tokens')->where('phone', $contact)->delete();

            // Insert new OTP
            DB::table('password_reset_tokens')->insert([
                'phone' => $contact,
                'otp' => $otp,
                'created_at' => Carbon::now()
            ]);

            // SEND WHATSAPP MESSAGE
            // Real implementation using Fonnte
            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://api.fonnte.com/send',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS => array(
                'target' => $contact,
                'message' => "Your password verification code is : $otp", 
                'countryCode' => '62', // Assuming Indonesia
              ),
              CURLOPT_HTTPHEADER => array(
                'Authorization: ' . env('FONNTE_TOKEN'),
              ),
            ));

            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                Log::error("Fonnte Error: " . $error_msg);
            }
            curl_close($curl);
            
            Log::info("WHATSAPP OTP response for $contact: " . $response);

            // Store phone in session for verification page
            session(['reset_phone' => $contact]);

            return redirect()->route('password.verify.otp')->with('status', 'We have sent an OTP to your WhatsApp number!'); // Redirect to OTP verify page
        }
    }

    public function showOtpForm()
    {
        if (!session('reset_phone')) {
            return redirect()->route('password.request');
        }
        return view('auth.forgotpassword.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric'
        ]);

        $phone = session('reset_phone');
        $otp = $request->input('otp');

        $record = DB::table('password_reset_tokens')
            ->where('phone', $phone)
            ->where('otp', $otp)
            ->first();

        if (!$record) {
             return back()->withErrors(['otp' => 'Invalid OTP.']);
        }

        // Check if expired (e.g. 15 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
             return back()->withErrors(['otp' => 'OTP has expired.']);
        }

        // Success: Allow reset
        session(['otp_verified_phone' => $phone]);
        return redirect()->route('password.reset.phone');
    }

    public function showResetForm($token = null)
    {
        // Email flow
        if ($token) {
            return view('auth.forgotpassword.reset-password', ['token' => $token, 'email' => request('email')]);
        }
        
        // Phone flow
        if (session('otp_verified_phone')) {
             return view('auth.forgotpassword.reset-password', ['phone' => session('otp_verified_phone')]);
        }

        return redirect()->route('password.request');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $password = $request->password;

        // Handle Email Reset
        if ($request->has('token')) {
            $request->validate(['email' => 'required|email']);
            
            $record = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->first();

            if (!$record) {
                 return back()->withErrors(['email' => 'Invalid token or email.']);
            }

            DB::table('users')->where('email', $request->email)->update(['password' => $password]);
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return redirect('/login')->with('status', 'Your password has been reset!');
        }

        // Handle Phone Reset
        if ($request->has('phone')) {
            $phone = $request->phone;
            // Verify session security again just in case (though hidden field is easily spoofed, session is safer)
            if (session('otp_verified_phone') !== $phone) {
                 return back()->withErrors(['phone' => 'Unauthorized reset attempt.']);
            }

            DB::table('users')->where('phone', $phone)->update(['password' => $password]);
            DB::table('password_reset_tokens')->where('phone', $phone)->delete();
            
            // Clear session
            session()->forget(['reset_phone', 'otp_verified_phone']);

            return redirect('/login')->with('status', 'Your password has been reset!');
        }

        return back()->withErrors(['error' => 'Invalid request.']);
    }
}
