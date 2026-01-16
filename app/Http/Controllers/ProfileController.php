<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User; // Tambahan: Import Model User untuk pencarian di method show
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        // ==========================================
        // 1. LOGIKA GANTI NAMA USER (COOLDOWN 14 HARI)
        // ==========================================
        if ($validated['name'] !== $user->name) {
            if (method_exists($user, 'canChangeUsername') && !$user->canChangeUsername()) {
                return back()->withErrors(['name' => 'Anda baru bisa mengganti nama pengguna lagi dalam 14 hari.']);
            }
            $user->username_last_changed_at = now();
        }

        // ==========================================
        // 2. LOGIKA UPLOAD AVATAR
        // ==========================================
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        // ==========================================
        // 3. SIMPAN PERUBAHAN USER
        // ==========================================
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // ==========================================
        // 4. LOGIKA UPDATE DATA TOKO (BARU)
        // ==========================================
        if ($user->shop) {
            $shop = $user->shop;

            // A. Update Deskripsi Toko
            if ($request->has('shop_description')) {
                $shop->description = $request->input('shop_description');
                $shop->save();
            }

            // B. Update Nama Toko (Dengan Cooldown & Slug)
            if ($request->filled('shop_name') && $request->input('shop_name') !== $shop->name) {
                // Validasi Unik
                $request->validate([
                    'shop_name' => 'string|max:50|unique:shops,name,' . $shop->id,
                ]);

                // Cek Cooldown Nama Toko
                if (method_exists($shop, 'canChangeName') && !$shop->canChangeName()) {
                    return back()->withErrors(['shop_name' => 'Anda baru bisa mengganti nama toko lagi dalam 30 hari.']);
                }

                $shop->name = $request->input('shop_name');
                $shop->slug = Str::slug($request->input('shop_name')) . '-' . rand(100, 999);
                $shop->name_last_changed_at = now();
                $shop->save();
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Update Settings (Logika Lama / Khusus Toko)
     */
    public function updateSettings(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'shop_name' => 'nullable|string|max:50|unique:shops,name,' . ($user->shop->id ?? ''),
            'shop_description' => 'nullable|string|max:1000',
        ]);

        // 1. UPDATE USERNAME
        if ($request->name !== $user->name) {
            if (method_exists($user, 'canChangeUsername') && !$user->canChangeUsername()) {
                return back()->withErrors(['name' => 'Anda baru bisa mengganti nama pengguna lagi dalam 14 hari.']);
            }
            $user->name = $request->name;
            $user->username_last_changed_at = now();
            $user->save();
        }

        // 2. UPDATE TOKO
        if ($user->shop) {
            // Update Deskripsi
            if ($request->has('shop_description')) {
                $user->shop->description = $request->shop_description;
                $user->shop->save();
            }

            // Update Nama Toko
            if ($request->has('shop_name') && $request->shop_name !== $user->shop->name) {
                if (method_exists($user->shop, 'canChangeName') && !$user->shop->canChangeName()) {
                    return back()->withErrors(['shop_name' => 'Anda baru bisa mengganti nama toko lagi dalam 30 hari.']);
                }

                $user->shop->name = $request->shop_name;
                $user->shop->slug = Str::slug($request->shop_name) . '-' . rand(100, 999);
                $user->shop->name_last_changed_at = now();
                $user->shop->save();
            }
        }

        return back()->with('status', 'settings-updated');
    }

    public function updateShop(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Cek apakah user punya toko
        if (!$user->shop) {
            return Redirect::route('profile.edit');
        }

        // Validasi HANYA input toko
        $request->validate([
            'shop_name' => 'required|string|max:50|unique:shops,name,' . $user->shop->id,
            'shop_description' => 'nullable|string|max:1000',
        ]);

        $shop = $user->shop;
        $shouldSave = false;

        // 1. Update Deskripsi
        if ($request->has('shop_description') && $request->shop_description !== $shop->description) {
            $shop->description = $request->shop_description;
            $shouldSave = true;
        }

        // 2. Update Nama Toko (Cek Cooldown)
        if ($request->filled('shop_name') && $request->shop_name !== $shop->name) {
            if (method_exists($shop, 'canChangeName') && !$shop->canChangeName()) {
                return back()->withErrors(['shop_name' => 'Anda baru bisa mengganti nama toko lagi dalam 30 hari.']);
            }

            $shop->name = $request->shop_name;
            $shop->slug = Str::slug($request->shop_name) . '-' . rand(100, 999);
            $shop->name_last_changed_at = now();
            $shouldSave = true;
        }

        if ($shouldSave) {
            $shop->save();
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * MENAMPILKAN PROFIL PUBLIK (FIX ERROR 404)
     * Method ini ditambahkan untuk menangani pencarian user dengan nama berspasi.
     */
    public function show(Request $request, $username)
    {
        // Decode username agar spasi (%20) terbaca kembali sebagai spasi biasa
        $decodedName = urldecode($username);

        // Cari user berdasarkan nama yang sudah di-decode
        $user = User::where('name', $decodedName)->firstOrFail();

        // Tampilkan view profile/show.blade.php
        return view('profile.show', [
            'user' => $user,
        ]);
    }
}
