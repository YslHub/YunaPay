<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminTaxController extends Controller
{
    public function index()
    {
        // Mengambil data pengaturan pajak terbaru
        $taxData = DB::table('site_settings')->first();
        return view('admin.tax.index', compact('taxData'));
    }

    public function updatePercent(Request $request)
    {
        // Hanya Admin Utama yang bisa mengubah tarif persentase
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Moderator tidak diizinkan mengubah tarif pajak.');
        }

        $request->validate([
            'buyer_tax' => 'required|numeric|min:0|max:100',
            'seller_tax' => 'required|numeric|min:0|max:100',
        ]);

        DB::table('site_settings')->where('id', 1)->update([
            'buyer_tax_percent' => $request->buyer_tax,
            'seller_tax_percent' => $request->seller_tax,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Persentase pajak berhasil diperbarui.');
    }

    public function withdrawTax(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $settings = DB::table('site_settings')->first();
        $amount = $settings->total_tax_collected;
        $method = $request->input('method', 'admin_balance');

        if ($amount <= 0) return back()->with('error', 'Tidak ada saldo pajak untuk dicairkan.');

        try {
            DB::transaction(function () use ($amount, $method) {
                if ($method === 'split_moderators') {
                    // Logika Bagi Rata ke semua Moderator
                    $moderators = User::where('role', 'moderator')->get();

                    if ($moderators->count() > 0) {
                        $splitAmount = $amount / $moderators->count();
                        foreach ($moderators as $mod) {
                            $mod->increment('dana_balance', $splitAmount);
                        }
                    } else {
                        throw new \Exception('Tidak ada moderator aktif untuk menerima pembagian.');
                    }
                } else {
                    // Logika Masuk ke Saldo Admin yang sedang login
                    Auth::user()->increment('dana_balance', $amount);
                }

                // Reset Saldo Kas Pajak setelah dicairkan
                DB::table('site_settings')->where('id', 1)->update(['total_tax_collected' => 0]);
            });

            $msg = $method === 'split_moderators'
                   ? "Kas pajak Rp " . number_format($amount) . " berhasil dibagikan ke semua moderator."
                   : "Kas pajak Rp " . number_format($amount) . " berhasil masuk ke saldo Anda.";

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}
