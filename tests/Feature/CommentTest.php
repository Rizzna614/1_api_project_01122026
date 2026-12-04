<?php

namespace Tests\Feature;

use App\Models\Books;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    private function makeBook(User $owner): Books
    {
        return $owner->books()->create([
            'title' => 'Test Book',
            'author' => 'Test Author',
            'released_at' => '2024-01-01',
        ]);
    }

    public function test_guests_cannot_create_comments(): void
    {
        $book = $this->makeBook(User::factory()->create());

        $this->postJson("/api/books/{$book->id}/comments", ['body' => 'Hello'])
            ->assertUnauthorized();
    }

    public function test_authenticated_users_can_create_comments(): void
    {
        $book = $this->makeBook(User::factory()->create());
        $commenter = User::factory()->create();

        Sanctum::actingAs($commenter);

        $this->postJson("/api/books/{$book->id}/comments", ['body' => 'Great book'])
            ->assertCreated()
            ->assertJsonPath('body', 'Great book');

        $this->assertDatabaseHas('comments', [
            'book_id' => $book->id,
            'user_id' => $commenter->id,
            'body' => 'Great book',
        ]);
    }

    public function test_comment_body_is_required(): void
    {
        $book = $this->makeBook(User::factory()->create());

        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/books/{$book->id}/comments", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');
    }

    public function test_a_comment_author_can_delete_their_comment(): void
    {
        $book = $this->makeBook(User::factory()->create());
        $commenter = User::factory()->create();
        $comment = $book->comments()->create([
            'user_id' => $commenter->id,
            'body' => 'Delete me',
        ]);

        Sanctum::actingAs($commenter);

        $this->deleteJson("/api/comments/{$comment->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_a_book_owner_cannot_delete_someone_elses_comment(): void
    {
        $owner = User::factory()->create();
        $book = $this->makeBook($owner);
        $comment = $book->comments()->create([
            'user_id' => User::factory()->create()->id,
            'body' => 'Keep me',
        ]);

        Sanctum::actingAs($owner);

        $this->deleteJson("/api/comments/{$comment->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }

    public function test_unrelated_users_cannot_delete_comments(): void
    {
        $book = $this->makeBook(User::factory()->create());
        $comment = $book->comments()->create([
            'user_id' => User::factory()->create()->id,
            'body' => 'Keep me',
        ]);

        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/comments/{$comment->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id]);
    }
}
