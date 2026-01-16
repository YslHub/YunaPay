<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'is_anonymous' => 'nullable', // Validasi input checkbox
        ]);

        $transaction = Transaction::findOrFail($request->transaction_id);

        // Validasi: Harus milik user login, status done, dan belum direview
        if ($transaction->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }
        if ($transaction->status !== 'done' && $transaction->status !== 'completed') {
            return back()->with('error', 'Pesanan belum selesai.');
        }

        // Cek manual di table reviews apakah transaction_id ini sudah ada
        $exists = Review::where('transaction_id', $transaction->id)->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah mengulas pesanan ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $transaction->product_id,
            'transaction_id' => $transaction->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_anonymous' => $request->has('is_anonymous'), // Simpan status True jika dicentang
        ]);

        return back()->with('success', 'Terima kasih! Ulasan berhasil dikirim.');
    }
}
