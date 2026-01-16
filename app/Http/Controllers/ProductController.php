<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\InboxMessage;
use Illuminate\Http\Request; // Pastikan ini ada
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductController extends Controller
{
    // 1. CREATE (Tidak Berubah)
    public function create()
    {
        $shop = Auth::user()->shop;
        if ($shop && !$shop->is_active) {
            if ($shop->banned_until && Carbon::now()->greaterThan($shop->banned_until)) {
                $shop->is_active = true;
                $shop->banned_until = null;
                $shop->save();
            } else {
                return redirect()->route('dashboard')->with('error', '🚫 Toko sedang dibekukan.');
            }
        }
        $games = Game::all();
        $categories = Category::all();
        return view('products.create', compact('games', 'categories'));
    }

    // 2. STORE (Tidak Berubah)
    public function store(Request $request)
    {
        $shop = Auth::user()->shop;

        $request->validate([
            'game_id' => 'required',
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:100',
            'stock' => 'required|numeric|min:1',
            'description' => 'required|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('product_image')) {
            $imagePath = $request->file('product_image')->store('product_images', 'public');
        }

        Product::create([
            'shop_id' => $shop->id,
            'game_id' => $request->game_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dijual!');
    }

    // 3. EDIT (Tidak Berubah)
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        if ($product->shop_id != Auth::user()->shop->id) abort(403);

        // Cek transaksi aktif
        $hasActiveTransaction = Transaction::where('product_id', $product->id)
            ->whereIn('status', ['paid', 'processing', 'sent'])
            ->exists();

        $games = Game::all();
        $categories = Category::all();

        return view('products.edit', compact('product', 'games', 'categories', 'hasActiveTransaction'));
    }

    // 4. UPDATE (Tidak Berubah)
public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);
    if ($product->shop_id != Auth::user()->shop->id) abort(403);

    $hasActiveTransaction = Transaction::where('product_id', $product->id)
        ->whereIn('status', ['paid', 'processing', 'sent'])
        ->exists();

    if ($hasActiveTransaction) {
        $request->validate(['stock' => 'required|numeric|min:0']);
        $product->update(['stock' => $request->stock]);
        return redirect()->route('dashboard')->with('warning', 'Hanya STOK yang diperbarui karena produk sedang diproses transaksi.');
    } else {
        $request->validate([
            'game_id' => 'required',
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:100',
            'stock' => 'required|numeric|min:1',
            'description' => 'required|string',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // [BARU] Cari kategori untuk mengecek slug-nya
        $category = Category::findOrFail($request->category_id);
        $imagePath = $product->image_path;

        // [LOGIKA OTOMATISASI]
        if ($category->slug === 'top-up') {
            // Jika kategori diubah ke Top Up, hapus gambar custom agar sistem
            // otomatis menggunakan icon currency game di view detail & show
            if ($product->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image_path);
            }
            $imagePath = null;
        } else {
            // Jika kategori selain Top Up (misal Item), proses upload gambar jika ada
            if ($request->hasFile('product_image')) {
                if ($product->image_path) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image_path);
                }
                $imagePath = $request->file('product_image')->store('product_images', 'public');
            }
        }

        $product->update([
            'game_id' => $request->game_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image_path' => $imagePath
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil diperbarui!');
    }
}

    // 5. DESTROY (Tidak Berubah)
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->shop_id != Auth::user()->shop->id) {
            abort(403, 'Bukan milik Anda');
        }

        DB::transaction(function () use ($product) {
            $activeTransactions = Transaction::where('product_id', $product->id)
                                    ->whereIn('status', ['paid', 'processing', 'sent'])
                                    ->lockForUpdate()
                                    ->get();

            foreach ($activeTransactions as $trx) {
                $buyer = $trx->user;
                $buyer->dana_balance += $trx->amount;
                $buyer->save();

                $trx->update([
                    'status' => 'cancelled',
                    'note_for_seller' => $trx->note_for_seller . ' [SYSTEM: PRODUK DIHAPUS SELLER]'
                ]);

                // [FIX] Ubah sender_id jadi NULL agar tertulis dari SYSTEM
                InboxMessage::create([
                    'user_id' => $buyer->id,
                    'sender_id' => null, // <--- NULL = SYSTEM
                    'subject' => '🗑️ Produk Telah Dihapus Penjual',
                    'message' => "Halo Kak,\n\nKami menginformasikan bahwa produk **'{$product->name}'** yang sedang Kakak pesan telah **DIHAPUS** dari etalase oleh penjual.\n\nOleh karena itu, pesanan otomatis dibatalkan dan dana sebesar **Rp " . number_format($trx->amount, 0, ',', '.') . "** telah dikembalikan sepenuhnya ke Saldo DANA Kakak.\n\nMohon maaf atas ketidaknyamanan ini.",
                    'type' => 'warning'
                ]);
            }

            Transaction::where('product_id', $product->id)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);

            $product->delete();
        });

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus.');
    }

    // 6. REVIEWS (BAGIAN YANG DIPERBAIKI UTAMA)
    // Menambahkan (Request $request) agar bisa menangkap ?sort=highest dari URL
    public function reviews(Request $request, $slug)
    {
        // 1. Cari Produk (termasuk yang soft delete agar history tetap ada)
        $product = Product::withTrashed()->where('slug', $slug)->firstOrFail();

        // 2. Mulai Query Builder
        $query = $product->reviews()->with('user');

        // 3. Logika Filter (Sortir)
        if ($request->sort == 'highest') {
            // Rating Tertinggi
            $query->orderBy('rating', 'desc');
        } elseif ($request->sort == 'lowest') {
            // Rating Terendah
            $query->orderBy('rating', 'asc');
        } else {
            // Default: Terbaru (latest)
            $query->latest();
        }

        // 4. Eksekusi Query dengan Pagination
        $reviews = $query->paginate(20);

        // 5. Hitung Statistik (Untuk Header Halaman)
        $stats = [
            'avg' => $product->reviews()->avg('rating'),
            'count' => $product->reviews()->count(),
            'stars' => [
                5 => $product->reviews()->where('rating', 5)->count(),
                4 => $product->reviews()->where('rating', 4)->count(),
                3 => $product->reviews()->where('rating', 3)->count(),
                2 => $product->reviews()->where('rating', 2)->count(),
                1 => $product->reviews()->where('rating', 1)->count(),
            ]
        ];

        return view('products.reviews', compact('product', 'reviews', 'stats'));
    }
}
