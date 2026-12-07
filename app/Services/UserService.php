<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class UserService
{
    /**
     * Buat akun mahasiswa atau dosen beserta password sementara.
     * Panggil di dalam transaksi yang juga membuat data akademik.
     *
     * @return array{user: User, password: string}
     */
    public function createAccount(string $username, string $role): array
    {
        if (!in_array($role, ['mahasiswa', 'dosen'], true)) {
            throw new InvalidArgumentException('Role akun akademik tidak valid.');
        }

        $passwordSementara = Str::random(16);

        $user = User::create([
            'username' => $username,
            'password' => Hash::make($passwordSementara),
            'must_change_password' => true,
            'role_legacy' => $role,
        ]);

        $user->assignRole($role);

        return [
            'user' => $user,
            'password' => $passwordSementara,
        ];
    }

    /**
     * Reset password akun dan wajibkan perubahan password saat login.
     * Tidak mengubah role pengguna.
     */
    public function resetPassword(User $user): string
    {
        $passwordSementara = Str::random(16);

        $user->update([
            'password' => Hash::make($passwordSementara),
            'must_change_password' => true,
        ]);

        return $passwordSementara;
    }
}
