<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminGameController extends Controller
{
    // Helper untuk cek izin
    private function checkPermission() {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang bisa mengelola Master Game.');
        }
    }

    public function create()
    {
        $this->checkPermission();
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $this->checkPermission();

        $request->validate([
            'name' => 'required|string|max:255',
            'currency_name' => 'required|string|max:50',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:15360', // 15MB
            'currency_icon' => 'nullable|image|mimes:jpeg,png,jpg|max:15360', // 15MB
        ]);

        try {
            $thumbnailPath = $request->file('thumbnail')->store('games', 'public');
            $iconPath = null;
            if ($request->hasFile('currency_icon')) {
                $iconPath = $request->file('currency_icon')->store('icons', 'public');
            }

            Game::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'currency_name' => $request->currency_name,
                'thumbnail' => '/storage/' . $thumbnailPath,
                'currency_icon' => $iconPath ? '/storage/' . $iconPath : null,
            ]);

            return redirect()->route('dashboard')->with('success', 'Game berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah game: ' . $e->getMessage())->withInput();
        }
    }

    // [BARU] TAMPILKAN FORM EDIT
    public function edit($id)
    {
        $this->checkPermission();
        $game = Game::findOrFail($id);
        return view('admin.games.edit', compact('game'));
    }

    // [BARU] PROSES UPDATE GAME
    public function update(Request $request, $id)
    {
        $this->checkPermission();
        $game = Game::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'currency_name' => 'required|string|max:50',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:15360', // Nullable (tidak wajib ganti gambar)
            'currency_icon' => 'nullable|image|mimes:jpeg,png,jpg|max:15360',
        ]);

        try {
            // Update Data Teks
            $game->name = $request->name;
            $game->slug = Str::slug($request->name);
            $game->currency_name = $request->currency_name;

            // Update Thumbnail jika ada upload baru
            if ($request->hasFile('thumbnail')) {
                // Hapus gambar lama (Opsional: Storage::disk('public')->delete(str_replace('/storage/', '', $game->thumbnail));)
                $path = $request->file('thumbnail')->store('games', 'public');
                $game->thumbnail = '/storage/' . $path;
            }

            // Update Icon jika ada upload baru
            if ($request->hasFile('currency_icon')) {
                $path = $request->file('currency_icon')->store('icons', 'public');
                $game->currency_icon = '/storage/' . $path;
            }

            $game->save();

            return redirect()->route('dashboard')->with('success', 'Game berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update game: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id) {
        $this->checkPermission();
        $game = Game::findOrFail($id);
        // Hapus gambar juga jika perlu
        Game::destroy($id);
        return back()->with('success', 'Game dihapus.');
    }
}
