<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteReadDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_hanya_melihat_favorit_miliknya_sendiri(): void
    {
        $pemilik = User::factory()->create();
        $book = Book::factory()->create();
        Favorite::create(['user_id' => $pemilik->id, 'book_id' => $book->id]);

        Sanctum::actingAs($pemilik);

        $this->getJson('/api/favorites')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_pengguna_lain_tidak_melihat_favorit_orang(): void
    {
        $pemilik = User::factory()->create();
        $orangLain = User::factory()->create();
        $book = Book::factory()->create();
        Favorite::create(['user_id' => $pemilik->id, 'book_id' => $book->id]);

        Sanctum::actingAs($orangLain);

        $this->getJson('/api/favorites')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_menghapus_favorit_milik_sendiri_berhasil(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $favorite = Favorite::create(['user_id' => $user->id, 'book_id' => $book->id]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/favorites/{$favorite->id}")->assertOk();

        $this->assertDatabaseCount('favorites', 0);
    }

    public function test_menghapus_favorit_milik_orang_lain_ditolak_404(): void
    {
        $pemilik = User::factory()->create();
        $orangLain = User::factory()->create();
        $book = Book::factory()->create();
        $favorite = Favorite::create(['user_id' => $pemilik->id, 'book_id' => $book->id]);

        Sanctum::actingAs($orangLain);

        $this->deleteJson("/api/favorites/{$favorite->id}")->assertNotFound();

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_menghapus_buku_ikut_menghapus_favoritnya(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create();
        Favorite::create(['user_id' => $user->id, 'book_id' => $book->id]);

        $book->delete();

        $this->assertDatabaseCount('favorites', 0);
    }
}