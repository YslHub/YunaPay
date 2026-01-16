<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
   public function storeUserReport(Request $request)
    {
        $request->validate([
            'reported_user_id' => 'required|exists:users,id',
            'transaction_id'   => 'nullable|exists:transactions,id', // [BARU] Validasi Transaksi
            'reason'           => 'required|string|max:500',
            'proof_image'      => 'nullable|image|max:10240',
        ]);

        if ($request->reported_user_id == Auth::id()) {
            return response()->json(['message' => 'Anda tidak bisa melaporkan diri sendiri.'], 400);
        }

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('report-proofs', 'public');
        }

        // Tentukan Tipe Laporan
        $desc = $request->transaction_id ? 'Laporan Transaksi' : 'Laporan Profil Pengguna';

        Report::create([
            'reporter_id'      => Auth::id(),
            'reported_user_id' => $request->reported_user_id,
            'transaction_id'   => $request->transaction_id, // [BARU] Simpan ID Transaksi
            'reason'           => $request->reason,
            'description'      => $desc,
            'proof_image'      => $proofPath,
            'status'           => 'open',
        ]);

        // Jika request dari AJAX (Modal), return JSON. Jika dari form biasa, redirect.
        if ($request->ajax()) {
            return response()->json(['message' => 'Laporan berhasil dikirim.']);
        }

        return back()->with('success', 'Laporan berhasil dikirim.');
    }
}
