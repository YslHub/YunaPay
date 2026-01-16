<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use App\Helpers\RankHelper;

class HomeController extends Controller
{
    // ==========================================================
    // 1. HALAMAN UTAMA (HOME + LEADERBOARD KOMPLIT)
    // ==========================================================
    public function index(Request $request)
    {
        // Status valid untuk semua perhitungan
        $validStatus = ['paid', 'processing', 'sent', 'done'];

        // 1. LOGIKA GAME & POPULER
        $games = Game::withCount('products')
            ->withCount(['products as total_sold' => function($query) use ($validStatus) {
                $query->join('transactions', 'products.id', '=', 'transactions.product_id')
                      ->whereIn('transactions.status', $validStatus)
                      ->whereNull('products.deleted_at') // Filter produk terhapus
                      ->select(DB::raw('sum(transactions.quantity)'));
            }])
            ->orderByDesc('total_sold')
            ->get();

        $popularGames = $games->take(6);
        $allGames = $games;

        // 2. LOGIKA LEADERBOARD
        $filter = $request->query('period', 'all');
        $leaderboard = $this->getLeaderboardByPeriod($filter);

        // Ekstrak data untuk View
        $topSpender = $leaderboard['global'];
        $topIncome  = $leaderboard['income'];
        $topSold    = $leaderboard['sold'];
        $topLevels  = $leaderboard['levels'];

        // Jika Request AJAX (saat klik tombol filter), kirim partial view
        if ($request->ajax()) {
            return view('components.leaderboard-content', [
                'topSpender' => $topSpender,
                'topIncome'  => $topIncome,
                'topSold'    => $topSold,
                'topLevels'  => $topLevels,
                'formatMoney'=> true
            ])->render();
        }

        return view('welcome', compact(
            'popularGames',
            'allGames',
            'leaderboard',
            'filter',
            'topSpender',
            'topIncome',
            'topSold',
            'topLevels'
        ));
    }

    private function getLeaderboardByPeriod($period)
    {
        $validStatus = ['paid', 'processing', 'sent', 'done'];
        $startDate = null;
        $endDate   = null;

        if ($period == 'weekly') {
            $startDate = Carbon::now()->startOfWeek();
            $endDate   = Carbon::now()->endOfWeek();
        } elseif ($period == 'monthly') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate   = Carbon::now()->endOfMonth();
        }

        // 1. TOP SPENDER (Buyer)
        $querySpend = DB::table('transactions')
            ->select('user_id', DB::raw('SUM(amount) as score_raw'))
            ->whereIn('status', $validStatus);
        if($startDate) $querySpend->whereBetween('created_at', [$startDate, $endDate]);
        $topSpenders = $querySpend->groupBy('user_id')->orderByDesc('score_raw')->limit(10)->get();

        // 2. TOP INCOME (Seller) - [LOGIKA DIPERBAIKI]
        if ($period == 'all') {
            // [KHUSUS OVERALL] Ambil dari Saldo Aktif (Balance) User
            // Sesuai logika Withdraw & Profile
            $topIncome = DB::table('users')
                ->join('shops', 'users.id', '=', 'shops.user_id') // Pastikan user punya toko
                ->select('users.id as user_id', 'users.balance as score_raw')
                ->orderByDesc('users.balance')
                ->limit(10)
                ->get();
        } else {
            // [KHUSUS WEEKLY/MONTHLY] Hitung Transaksi Masuk pada Periode Tersebut
            $queryIncome = DB::table('transactions')
                ->join('products', 'transactions.product_id', '=', 'products.id')
                ->join('shops', 'products.shop_id', '=', 'shops.id')
                ->select('shops.user_id', DB::raw('SUM(transactions.amount) as score_raw'))
                ->whereIn('transactions.status', $validStatus)
                ->whereNull('products.deleted_at'); // Filter produk terhapus (Soft Delete)

            if($startDate) $queryIncome->whereBetween('transactions.created_at', [$startDate, $endDate]);

            $topIncome = $queryIncome->groupBy('shops.user_id')->orderByDesc('score_raw')->limit(10)->get();
        }

        // 3. TOP SOLD (Quantity)
        $querySold = DB::table('transactions')
            ->join('products', 'transactions.product_id', '=', 'products.id')
            ->join('shops', 'products.shop_id', '=', 'shops.id')
            ->select('shops.user_id', DB::raw('SUM(transactions.quantity) as score_raw'))
            ->whereIn('transactions.status', $validStatus)
            ->whereNull('products.deleted_at'); // Filter produk terhapus

        if($startDate) $querySold->whereBetween('transactions.created_at', [$startDate, $endDate]);

        $topSold = $querySold->groupBy('shops.user_id')->orderByDesc('score_raw')->limit(10)->get();

        // 4. TOP LEVELS (All Time)
        $topLevels = User::orderByDesc('level')
            ->orderByDesc('xp')
            ->take(10)
            ->get();

        return [
            'global' => $this->mapUsers($topSpenders, 'money'),
            'income' => $this->mapUsers($topIncome, 'money'),
            'sold'   => $this->mapUsers($topSold, 'qty'),

            // Mapping Data Levels
            'levels' => $topLevels->map(function($u) {
                $rankData = RankHelper::getRank($u);
                $u->rank_name = $rankData['name'];

                // Gunakan INTEGER murni untuk menghindari error number_format()
                $u->rank_points = $u->level;
                $u->leaderboard_val = $u->level;

                return $u;
            })
        ];
    }

    private function mapUsers($data, $type)
    {
        return $data->map(function($row) use ($type) {
            $user = User::find($row->user_id);
            if($user) {
                $rankData = RankHelper::getRank($user);
                $user->rank_name = $rankData['name'];

                // Assign Nilai ke semua kemungkinan field agar aman di View
                $user->leaderboard_val = $row->score_raw;
                $user->total_spent = $row->score_raw;
                $user->total_income = $row->score_raw;
                $user->total_sold = $row->score_raw;

                return $user;
            }
        })->filter()->values();
    }

    // ==========================================================
    // 2. HALAMAN DASHBOARD (TIDAK BERUBAH)
    // ==========================================================
   // [UPDATE BAGIAN INI]
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        // JIKA USER ADALAH ADMIN / MODERATOR
        if ($user->role === 'admin' || $user->role === 'moderator') {

            // 1. Statistik Dasar (Biarkan tetap ada)
            $totalUsers = User::count();
            $totalShops = Shop::count();
            $totalTransactions = Transaction::where('status', 'completed')->count();

            // 2. LOGIKA PENCARIAN PRODUK
            $search = $request->input('search_product');

            $productsQuery = Product::with(['shop', 'game', 'category'])
                                    ->latest(); // Urutkan dari yang terbaru

            if ($search) {
                $productsQuery->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%") // Cari Nama Produk
                      ->orWhereHas('shop', function($s) use ($search) {
                          $s->where('name', 'LIKE', "%{$search}%"); // Cari Nama Toko
                      })
                      ->orWhereHas('game', function($g) use ($search) {
                          $g->where('name', 'LIKE', "%{$search}%"); // Cari Nama Game
                      });
                });
            }

            // Gunakan Paginate agar halaman tidak terlalu panjang
            $products = $productsQuery->paginate(10)->appends(['search_product' => $search]);

            return view('dashboard', compact('totalUsers', 'totalShops', 'totalTransactions', 'products'));
        }

        // JIKA MEMBER BIASA (Seller/Buyer)
        return view('dashboard');
    }

    // ==========================================================
    // 3. HALAMAN DETAIL GAME (TIDAK BERUBAH)
    // ==========================================================
    public function show(Request $request, $slug)
    {
        $game = Game::where('slug', $slug)->firstOrFail();

        $query = $game->products()
            ->with(['shop.user', 'category'])
            ->withCount(['transactions as sold_count' => function($q) {
                $q->where('status', 'done');
            }]);

        $sort = $request->query('sort', 'popular');

        switch ($sort) {
            case 'cheapest': $query->orderBy('price', 'asc'); break;
            case 'expensive': $query->orderBy('price', 'desc'); break;
            case 'bestseller': $query->orderByDesc('sold_count'); break;
            case 'rare': $query->orderBy('sold_count', 'asc'); break;
            default: $query->orderByDesc('sold_count')->orderBy('price', 'asc'); break;
        }

        $products = $query->get();
        $topups = $products->filter(fn($p) => $p->category->slug == 'top-up');
        $items = $products->filter(fn($p) => $p->category->slug != 'top-up');

        return view('details', compact('game', 'topups', 'items', 'sort'));
    }
}
