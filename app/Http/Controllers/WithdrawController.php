<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WithdrawController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $shop = $user->shop;

        // === A. LOGIKA STATISTIK PENJUALAN ===
        $now = Carbon::now();

        $totalSold = Transaction::whereHas('product.shop', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'done')
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->sum('amount');

        $productsSoldCount = Transaction::whereHas('product.shop', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'done')
            ->whereMonth('created_at', $now->month)
            ->count();

        $topProducts = Transaction::with('product.game')
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(amount) as total_revenue'))
            ->whereHas('product.shop', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('status', 'done')
            ->whereMonth('created_at', $now->month)
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // === B. RIWAYAT PENARIKAN ===
        $withdrawals = Withdrawal::where('user_id', $user->id)
                        ->latest()
                        ->paginate(10);

        // Total yang SUDAH Dicairkan
        $totalWithdrawn = Withdrawal::where('user_id', $user->id)
                            ->where('status', 'approved')
                            ->sum('amount');

        return view('seller.withdraw.index', compact(
            'user',
            'totalSold',
            'productsSoldCount',
            'topProducts',
            'withdrawals',
            'totalWithdrawn'
        ));
    }

    // [LOGIKA BARU: TANPA ADMIN & PINDAH SALDO]
    public function process(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
        ]);

        // Cek Saldo TOKO (balance), BUKAN Saldo DANA (dana_balance)
        if ($user->balance < $request->amount) {
            return back()->with('error', 'Saldo toko tidak mencukupi.');
        }

        try {
            DB::transaction(function () use ($user, $request) {
                // 1. Kunci User
                $userLocked = User::where('id', $user->id)->lockForUpdate()->first();

                // 2. Potong Saldo Toko (Hasil Jualan)
                $userLocked->decrement('balance', $request->amount);

                // 3. Tambah ke Saldo DANA (Dompet Pribadi) - INSTANT
                $userLocked->increment('dana_balance', $request->amount);

                // 4. Catat Withdrawal Langsung APPROVED
                Withdrawal::create([
                    'user_id' => $user->id,
                    'amount' => $request->amount,
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number,
                    'account_name' => $request->account_name,
                    'status' => 'approved', // Langsung Sukses
                    'admin_note' => 'Pencairan Instan ke Saldo DANA',
                ]);
            });

            return back()->with('success', 'Berhasil! Saldo telah dipindahkan ke Dompet DANA Anda.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan sistem.');
        }
    }
}
