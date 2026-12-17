<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('password.edit');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $needsEmail = $user->must_change_password
            && blank($user->email);

        $rules = [
            'current_password' => [
                'required',
                'current_password:web',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ];

        if ($needsEmail) {
            $rules['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id_user, 'id_user'),
            ];
        }

        $validated = $request->validate($rules);

        if (Hash::check(
            $validated['password'],
            $user->password
        )) {
            return back()->withErrors([
                'password' =>
                    'Password baru harus berbeda dari password lama.',
            ]);
        }

        $user->password = $validated['password'];
        $user->must_change_password = false;

        if ($needsEmail) {
            $user->email = $validated['email'];
            $user->email_verified_at = null;
        }

        $user->save();

        $request->session()->regenerate();

        $message = 'Password berhasil diubah.';

        if ($needsEmail) {
            $message .= $this->sendVerification($user)
                ? ' Email verifikasi telah dikirim melalui mailer.'
                : ' Email tersimpan, tetapi pengiriman verifikasi gagal. Silakan kirim ulang.';
        }

        return redirect()
            ->route('password.edit')
            ->with('success', $message);
    }

    public function updateEmail(Request $request)
    {
        $user = $request->user();

        abort_if($user->must_change_password, 403);

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password:web',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id_user, 'id_user'),
            ],
        ]);

        if ($user->email !== $validated['email']) {
            $user->email = $validated['email'];
            $user->email_verified_at = null;
            $user->save();
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with(
                'success',
                'Email sudah terverifikasi.'
            );
        }

        $sent = $this->sendVerification($user);

        return back()->with(
            'success',
            $sent
                ? 'Email tersimpan. Silakan lakukan verifikasi.'
                : 'Email tersimpan, tetapi pengiriman verifikasi gagal. Silakan kirim ulang.'
        );
    }

    public function resendVerification(Request $request)
    {
        $user = $request->user();

        abort_if($user->must_change_password, 403);

        if (blank($user->email)) {
            return back()->withErrors([
                'email' => 'Lengkapi email terlebih dahulu.',
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            return back()->with(
                'success',
                'Email sudah terverifikasi.'
            );
        }

        $sent = $this->sendVerification($user);

        return back()->with(
            'success',
            $sent
                ? 'Email verifikasi telah dikirim melalui mailer.'
                : 'Pengiriman email gagal. Silakan coba kembali.'
        );
    }

    public function verifyEmail(
        EmailVerificationRequest $request
    ) {
        abort_if(blank($request->user()->email), 403);

        $request->fulfill();

        return redirect()
            ->route('password.edit')
            ->with(
                'success',
                'Email berhasil diverifikasi.'
            );
    }

    private function sendVerification($user): bool
    {
        try {
            $user->sendEmailVerificationNotification();

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
