<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // REGISTER MAHASISWA BERDASARKAN NIM
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'nim'      => 'required|string|max:50|unique:users,nim',
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $dummyEmail = $data['name'].'@student.local';

        $user = User::create([
            'name'     => $data['name'],        // sementara pakai NIM sebagai name
            'email'    => $dummyEmail,
            'password' => Hash::make($data['password']),
            'role'     => 'mahasiswa',
            'nim'      => $data['nim'],
            'kontak'   => null,
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user'    => [
                'id'   => $user->id,
                'nim'  => $user->nim,
                'role' => $user->role,
            ],
            'token'   => $token,
        ], 201);
    }

        // ===== ACTIVITY LOG HELPER (TAMBAHAN) =====
    private function logActivity(Request $request, ?int $userId, string $action, ?string $description = null): void
    {
        ActivityLog::create([
            'user_id'    => $userId,
            'action'     => $action,
            'description'=> $description,
            'ip_address' => $request->ip(),
        ]);
    }

    // LOGIN MENGGUNAKAN NIM + PASSWORD
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim'      => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('nim', $credentials['nim'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $this->logActivity(
                $request,
                null,
                'login_failed',
                'Login gagal untuk NIM: ' . ($credentials['nim'] ?? '-')
            );

            return response()->json([
                'message' => 'NIM atau password salah',
            ], 401);
        }

        // ✅ INI YANG KURANG: buat session login (cookie)
        Auth::login($user);
        $request->session()->regenerate();

        // token tetap boleh kamu pakai untuk fetch API
        $user->tokens()->delete();
        $token = $user->createToken('api-token')->plainTextToken;

        $this->logActivity(
            $request,
            $user->id,
            'login_success',
            'Login berhasil'
        );

        return response()->json([
            'message' => 'Login berhasil',
            'user'    => [
                'id'    => $user->id,
                'nim'   => $user->nim,
                'role'  => $user->role,
                'name'  => $user->name,
                'email' => $user->email,
            ],
            'token'   => $token,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|max:150',
            'kontak' => 'nullable|string|max:20',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|confirmed|min:6',
        ]);

        // Update biodata
        $user->name   = $validated['name'];
        $user->email  = $validated['email'];
        $user->kontak = $validated['kontak'] ?? $user->kontak;

        // Update password jika diisi
        if ($validated['new_password']) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return response()->json([
                    'message' => 'Password lama tidak sesuai'
                ], 422);
            }

            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $user
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function logout(Request $request)
    {
        $this->logActivity(
            $request,
            $request->user()?->id,
            'logout',
            'Logout berhasil'
        );

        // hapus token (API)
        $request->user()->currentAccessToken()->delete();

        // ✅ logout session (WEB)
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }
}
