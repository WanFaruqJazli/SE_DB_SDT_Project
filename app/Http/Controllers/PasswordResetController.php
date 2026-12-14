<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PasswordResetController extends Controller
{
    // Display forgot password form
    public function showRequestForm()
    {
        return view('auth.forgot-password');
    }

    // Generate token and send reset link
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('u_email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email address.'
            ]);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->u_email],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetLink = url('/reset-password/' . $token)
            . '?email=' . urlencode($user->u_email);

        Mail::raw(
            "Click this link to reset your password:\n\n" . $resetLink .
            "\n\nThis link expires in 60 minutes.",
            function ($message) use ($user) {
                $message->to($user->u_email)
                    ->subject('Password Reset Request');
            }
        );

        return back()->with(
            'status',
            'Password reset link has been sent to your email.'
        );
    }

    // Display reset password form
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Update password
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        if (
            !$resetRecord ||
            !Hash::check($validated['token'], $resetRecord->token) ||
            now()->diffInMinutes($resetRecord->created_at) > 60
        ) {
            return back()->withErrors([
                'email' => 'Invalid or expired password reset link.'
            ]);
        }

        User::where('u_email', $validated['email'])
            ->update([
                'u_password' => Hash::make($validated['password']),
            ]);

        DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->delete();

        return redirect()->route('login')
            ->with('status', 'Password has been reset successfully.');
    }
}
