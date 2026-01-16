<?php

namespace App\Http\Controllers;

use App\Models\MusicTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MusicController extends Controller
{
    // === ADMIN: Halaman Kelola Musik ===
    public function index()
    {
        $tracks = MusicTrack::orderBy('is_default', 'desc')
                            ->orderBy('created_at', 'desc')
                            ->get();
        return view('admin.music.index', compact('tracks'));
    }

    // === ADMIN: Proses Upload ===
    public function store(Request $request)
    {
        // Limit Max 10 Lagu
        if (MusicTrack::count() >= 10) {
            return back()->with('error', 'Maksimal hanya 10 lagu yang diperbolehkan.');
        }

        try {
            // Check if file is uploaded
            if (!$request->hasFile('audio_file')) {
                return back()->with('error', 'No file uploaded.');
            }

            $file = $request->file('audio_file');
            Log::info('Attempting upload', [
                'name' => $file->getClientOriginalName(),
                'mime' => $file->getMimeType(),
                'size' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'path' => $file->getRealPath()
            ]);

            $request->validate([
                'title' => 'required|string|max:100',
                // Validasi file audio max 15MB (15360 KB)
                'audio_file' => 'required|file|max:15360',
            ]);

            $path = $file->store('music', 'public'); // Simpan di storage/app/public/music

            // Jika ini lagu pertama, jadikan default otomatis
            $isFirst = MusicTrack::count() === 0;

            MusicTrack::create([
                'title' => $request->title,
                'file_path' => $path,
                'is_default' => $isFirst
            ]);

            return back()->with('success', 'Lagu berhasil diupload!');
        } catch (\Exception $e) {
            Log::error('Upload failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal upload: ' . $e->getMessage());
        }
    }

    // === ADMIN: Hapus Lagu ===
    public function destroy($id)
    {
        $track = MusicTrack::findOrFail($id);

        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($track->file_path)) {
            Storage::disk('public')->delete($track->file_path);
        }

        $track->delete();
        return back()->with('success', 'Lagu dihapus.');
    }

    // === ADMIN: Set Default ===
    public function setDefault($id)
    {
        // Reset semua jadi false
        MusicTrack::query()->update(['is_default' => false]);
        // Set yang dipilih jadi true
        MusicTrack::where('id', $id)->update(['is_default' => true]);

        return back()->with('success', 'Lagu default diperbarui.');
    }

    // === ADMIN: Unset Default ===
    public function unsetDefault($id)
    {
        MusicTrack::where('id', $id)->update(['is_default' => false]);
        return back()->with('success', 'Default dihapus.');
    }

    // === API: Untuk Player Frontend (JSON) ===
    public function playlist()
    {
        $playlist = MusicTrack::orderBy('is_default', 'desc')
                              ->orderBy('created_at', 'desc')
                              ->get(['id', 'title', 'file_path', 'is_default']);

        // Tambahkan URL lengkap agar bisa diputar
        $playlist->transform(function ($track) {
            $track->url = asset('storage/' . $track->file_path);
            return $track;
        });

        return response()->json($playlist);
    }
}
