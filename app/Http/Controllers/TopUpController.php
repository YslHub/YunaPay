<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TopUpController extends Controller
{
    public function create() { return view('topup.create'); }

    public function store(Request $request)
    {
        // 1. Validasi Dasar
        $request->validate([
            'amount' => 'required|numeric|min:10000'
        ]);

        // 2. [BARU] Validasi Maksimal Rp 50.000.000
        $maxLimit = 50000000;

        if ($request->amount > $maxLimit) {
            // Kembalikan ke halaman sebelumnya dengan pesan error khusus 'error_limit'
            return back()->with('error_limit', 'Nominal maksimal Top Up adalah Rp ' . number_format($maxLimit, 0, ',', '.'));
        }

        return redirect()->route('topup.payment', ['amount' => $request->amount]);
    }

    public function payment(Request $request)
    {
        $amount = $request->amount;
        if(!$amount) return redirect()->route('topup.create');
        return view('topup.payment', compact('amount'));
    }

    public function success(Request $request)
    {
        $user = Auth::user();
        $amount = $request->amount;

        // Tambah Saldo DANA
        $user->dana_balance += $amount;
        $user->save();

        // Kirim session 'topup_success' berisi nominal
        return redirect()->to('/')->with('topup_success', $amount);
    }
}
