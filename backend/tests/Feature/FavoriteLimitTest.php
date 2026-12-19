<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FavoriteLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_favorit_ke_6_ditolak_dengan_422(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $books = Book::factory()->count(6)->create();

        foreach ($books->take(5) as $book) {
            $this->postJson('/api/favorites', ['book_id' => $book->id])->assertCreated();
        }

        $this->postJson('/api/favorites', ['book_id' => $books->last()->id])
            ->assertStatus(422);

        $this->assertDatabaseCount('favorites', 5);
    }
}