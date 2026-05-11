<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Property 5: Genre badge links are correct (index page)
 * Validates: Requirements 3.1
 *
 * For any book with a non-null genre value, the book card on the index page
 * SHALL render the genre badge as an anchor element whose href is /genres/{genre}.
 */
class GenreBadgeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Property 5: Genre badge links are correct (index page)
     * Validates: Requirements 3.1
     *
     * Vary genre strings across many books and assert each badge is an <a> link
     * pointing to the correct genres.show route.
     */
    public function test_genre_badge_is_a_link_on_index_page(): void
    {
        $user = User::factory()->create();

        $genres = ['Fiction', 'Science', 'History', 'Fantasy', 'Biography', 'Mystery'];

        foreach ($genres as $genre) {
            Book::create([
                'title'  => "Book about {$genre}",
                'author' => 'Test Author',
                'genre'  => $genre,
            ]);
        }

        $response = $this->actingAs($user)->get(route('books.index'));

        $response->assertOk();

        foreach ($genres as $genre) {
            $expectedHref = route('genres.show', $genre);
            $response->assertSee('href="' . $expectedHref . '"', false);
        }
    }

    /**
     * Property 5 (extended): Books without a genre do not render a broken badge link.
     * Validates: Requirements 3.1
     */
    public function test_book_without_genre_has_no_genre_badge_link(): void
    {
        $user = User::factory()->create();

        Book::create([
            'title'  => 'No Genre Book',
            'author' => 'Test Author',
            'genre'  => null,
        ]);

        $response = $this->actingAs($user)->get(route('books.index'));

        $response->assertOk();
        // The genres.show route should not appear for a null-genre book
        $response->assertDontSee('href="' . url('/genres/') . '"', false);
    }

    /**
     * Property 5 (property-based): Vary genre strings and assert badge href matches.
     * Validates: Requirements 3.1
     */
    public function test_genre_badge_href_matches_route_for_varied_genres(): void
    {
        $user = User::factory()->create();

        $genreVariants = [
            'Science Fiction',
            'Non-Fiction',
            'Self-Help',
            'Young Adult',
            'Horror',
            'Romance',
            'Thriller',
            'Classic',
            'Poetry',
            'Drama',
        ];

        foreach ($genreVariants as $i => $genre) {
            Book::create([
                'title'  => "Title {$i}",
                'author' => "Author {$i}",
                'genre'  => $genre,
            ]);

            $response = $this->actingAs($user)->get(route('books.index'));
            $response->assertOk();

            $expectedHref = route('genres.show', $genre);
            $response->assertSee('href="' . $expectedHref . '"', false);
        }
    }
}
