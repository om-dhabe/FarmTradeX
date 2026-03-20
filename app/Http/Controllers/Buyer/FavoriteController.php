<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BuyerFavorite;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display all favorites (products and sellers).
     */
    public function index()
    {
        $favoriteProducts = BuyerFavorite::with('favoritable')
            ->where('user_id', auth()->id())
            ->where('favoritable_type', Product::class)
            ->latest()
            ->get();

        $favoriteSellers = BuyerFavorite::with('favoritable')
            ->where('user_id', auth()->id())
            ->where('favoritable_type', User::class)
            ->latest()
            ->get();

        return view('buyer.favorites.index', compact('favoriteProducts', 'favoriteSellers'));
    }

    /**
     * Toggle favorite status (add/remove).
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,seller',
            'id' => 'required|integer|exists:' . ($request->type === 'product' ? 'products' : 'users') . ',id',
        ]);

        $modelClass = $request->type === 'product' ? Product::class : User::class;

        $added = BuyerFavorite::toggle(
            auth()->id(),
            $modelClass,
            $request->id
        );

        return response()->json([
            'success' => true,
            'is_favorited' => $added,
            'message' => $added ? 'Added to favorites' : 'Removed from favorites',
        ]);
    }

    /**
     * Check if item is favorited.
     */
    public function check(Request $request)
    {
        $request->validate([
            'type' => 'required|in:product,seller',
            'id' => 'required|integer',
        ]);

        $modelClass = $request->type === 'product' ? Product::class : User::class;

        $isFavorited = BuyerFavorite::isFavorited(
            auth()->id(),
            $modelClass,
            $request->id
        );

        return response()->json([
            'is_favorited' => $isFavorited,
        ]);
    }
}
