<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\AccountDeleted;
use Illuminate\Database\QueryException; // Wajib Import ini

class AdminUserController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Query Dasar: Ambil semua user KECUALI diri sendiri (Admin yang sedang login)
        $query = User::where('id', '!=', Auth::id());

        // Logika Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")  // Cari Nama
                  ->orWhere('email', 'LIKE', "%{$search}%") // Cari Email
                  ->orWhere('role', 'LIKE', "%{$search}%"); // Cari Role (misal: cari 'moderator')
            });
        }

        $users = $query->latest()->get();

        return view('admin.users', compact('users'));
    }
    /**
     * Mengubah Role User (Hanya Admin)
     */
    public function updateRole(Request $request, $id)
    {
        // Keamanan: Hanya Admin Asli yang boleh ganti role
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Akses Ditolak. Hanya Admin utama yang bisa mengubah role.');
        }

        $user = User::findOrFail($id);

        $request->validate([
            'role' => 'required|in:member,moderator,admin'
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', "Role pengguna {$user->name} berhasil diubah menjadi {$request->role}.");
    }

    /**
     * Menghapus pengguna dari sistem.
     */
    public function destroy(Request $request, $id)
    {
        // 1. KEAMANAN LEVEL 1: Cek Role di Controller
        // Moderator akan ditendang balik jika mencoba mengakses URL ini
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', '⛔ AKSES DITOLAK: Hanya Admin yang memiliki otoritas menghapus pengguna.');
        }

        try {
            $user = User::findOrFail($id);

            // Cek jangan sampai hapus diri sendiri
            if ($user->id === Auth::id()) {
                return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            }

            // 2. KEAMANAN LEVEL 2: Cek Relasi Data Penting (Mencegah Error SQL)
            // Cek apakah user ini adalah seller yang barangnya sudah laku (ada di tabel transaksi)
            if ($user->shop) {
                $hasTransactions = \App\Models\Transaction::whereHas('product', function ($q) use ($user) {
                    $q->where('shop_id', $user->shop->id);
                })->exists();

                if ($hasTransactions) {
                    return back()->with('error', '⛔ TIDAK BISA DIHAPUS: User ini memiliki Toko dengan riwayat transaksi. Menghapusnya akan merusak data keuangan. Silakan ubah Role menjadi "Member" atau hapus produknya satu per satu jika mendesak.');
                }
            }

            // Cek apakah user ini pembeli yang punya riwayat belanja
            if ($user->transactions()->exists()) {
                 return back()->with('error', '⛔ TIDAK BISA DIHAPUS: User ini memiliki riwayat belanja (Invoice). Data transaksi harus dijaga.');
            }

            // --- PROSES PENGHAPUSAN AMAN ---

            // Kirim Email Notifikasi (Opsional, di dalam try agar tidak error kalau mailer mati)
            try {
                $reason = $request->input('reason', 'Pelanggaran Syarat dan Ketentuan.');
                Mail::to($user->email)->send(new AccountDeleted($user->name, $reason));
            } catch (\Exception $e) {
                Log::error("Gagal mengirim email hapus akun: " . $e->getMessage());
            }

            // Hapus Toko & Produk (Jika aman/tidak ada transaksi)
            if ($user->shop) {
                $user->shop->products()->delete(); // Soft delete produk
                $user->shop->delete();
            }

            $userName = $user->name;
            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', "Pengguna '{$userName}' berhasil dihapus.");

        } catch (QueryException $e) {
            // 3. PENANGANAN ERROR SQL (Fallback terakhir)
            // Error 23000 adalah Integrity Constraint Violation (Foreign Key)
            if ($e->getCode() == "23000") {
                return back()->with('error', '⛔ SYSTEM ERROR: Data user ini terkunci oleh data lain (Chat/Transaksi/Produk) di database. Tidak dapat dihapus demi keamanan data.');
            }

            // Jika error lain, tampilkan pesan umum
            return back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }
    public function toggleModerator($id) {
    if (Auth::user()->role !== 'admin') abort(403);

    $user = User::findOrFail($id);
    if ($user->id === Auth::id()) return back()->with('error', 'Tidak bisa mengubah role sendiri.');

    $newRole = ($user->role === 'moderator') ? 'member' : 'moderator';
    $user->update(['role' => $newRole]);

    return back()->with('success', "Status {$user->name} berhasil diubah menjadi {$newRole}.");
}
}
