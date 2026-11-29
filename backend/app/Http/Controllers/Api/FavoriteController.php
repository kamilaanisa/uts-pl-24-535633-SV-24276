<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFavoriteRequest;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    public function store(StoreFavoriteRequest $request)
    {
        $user = $request->user();
        $bookId = $request->validated('book_id');

        return DB::transaction(function () use ($user, $bookId) {
            // Kunci baris pengguna supaya dua permintaan bersamaan tidak
            // sama-sama lolos dari batas
            User::whereKey($user->id)->lockForUpdate()->first();

            if ($user->favorites()->where('book_id', $bookId)->exists()) {
                return response()->json(['message' => 'Buku sudah ada di daftar favorit'], 409);
            }

            if ($user->favorites()->count() >= Favorite::BATAS) {
                return response()->json([
                    'message' => 'Batas ' . Favorite::BATAS . ' buku favorit sudah tercapai',
                ], 422);
            }

            $favorite = $user->favorites()->create(['book_id' => $bookId]);

            Log::info('Buku difavoritkan', [
                'aksi'    => 'favorite.create',
                'user_id' => $user->id,
                'book_id' => $bookId,
            ]);

            return response()->json([
                'message' => 'Ditambahkan ke favorit',
                'data'    => $favorite->load('book'),
            ], 201);
        });
    }
}