<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AccountSettingsController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        $user->load(['studentProfile', 'partnerProfile']);

        return view('settings.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'mahasiswa') {
            $profile = $user->studentProfile;

            $validated = $request->validate([
                'nim' => [
                    'required',
                    'string',
                    'max:30',
                    Rule::unique('student_profiles', 'nim')
                        ->ignore($profile?->id),
                ],
                'study_program' => 'nullable|string|max:150',
                'faculty' => 'nullable|string|max:150',
                'phone' => 'nullable|string|max:30',
                'address' => 'nullable|string|max:1000',
                'graduation_year' => 'nullable|integer|min:2000|max:2100',
                'bio' => 'nullable|string|max:2000',
            ]);

            $user->studentProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $validated
            );
        } elseif ($user->role === 'mitra') {
            $validated = $request->validate([
                'company_name' => 'required|string|max:255',
                'contact_person' => 'nullable|string|max:255',
                'industry' => 'nullable|string|max:150',
                'website' => 'nullable|url|max:255',
                'phone' => 'nullable|string|max:30',
                'address' => 'nullable|string|max:1000',
                'description' => 'nullable|string|max:2000',
            ]);

            $user->partnerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $validated
            );
        } else {
            abort(403, 'Admin tidak memiliki profil mahasiswa atau mitra.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Model User menggunakan cast hashed.
        $user->password = $validated['password'];
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }


    public function updatePhoto(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.required' => 'Silakan pilih foto terlebih dahulu.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = Auth::user();

        // Simpan foto baru terlebih dahulu.
        $newPath = $request->file('avatar')->store('profile-photos', 'public');

        if (!$newPath) {
            return back()->withErrors([
                'avatar' => 'Foto gagal disimpan. Silakan coba kembali.',
            ]);
        }

        // Hapus foto lama setelah foto baru berhasil disimpan.
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $user->avatar_path = $newPath;
        $user->save();

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deletePhoto()
    {
        $user = Auth::user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);

            $user->avatar_path = null;
            $user->save();
        }

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

}
