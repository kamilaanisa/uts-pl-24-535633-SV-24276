<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_memfavoritkan_buku_mengembalikan_201(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $book = Book::factory()->create();

        $this->postJson('/api/favorites', ['book_id' => $book->id])->assertCreated();

        $this->assertDatabaseHas('favorites', ['user_id' => $user->id, 'book_id' => $book->id]);
    }

    public function test_tanpa_token_ditolak_401(): void
    {
        $book = Book::factory()->create();

        $this->postJson('/api/favorites', ['book_id' => $book->id])->assertUnauthorized();
    }

    public function test_buku_yang_sama_dua_kali_ditolak_409(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $book = Book::factory()->create();

        $this->postJson('/api/favorites', ['book_id' => $book->id])->assertCreated();
        $this->postJson('/api/favorites', ['book_id' => $book->id])->assertStatus(409);

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_book_id_yang_tidak_ada_ditolak_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/favorites', ['book_id' => 9999])->assertStatus(422);
    }
}