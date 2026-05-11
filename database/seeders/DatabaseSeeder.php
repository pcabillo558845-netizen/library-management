<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\Rating;
use App\Models\ReadingStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@library.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Regular users
        $users = [
            User::create(['name' => 'John Reader',    'email' => 'user@library.com',    'password' => Hash::make('password'), 'is_admin' => false]),
            User::create(['name' => 'Alice Bookworm', 'email' => 'alice@library.com',   'password' => Hash::make('password'), 'is_admin' => false]),
            User::create(['name' => 'Bob Pages',      'email' => 'bob@library.com',     'password' => Hash::make('password'), 'is_admin' => false]),
            User::create(['name' => 'Clara Story',    'email' => 'clara@library.com',   'password' => Hash::make('password'), 'is_admin' => false]),
            User::create(['name' => 'David Novel',    'email' => 'david@library.com',   'password' => Hash::make('password'), 'is_admin' => false]),
        ];

        // Sample books
        $bookData = [
            ['title' => 'The Great Gatsby',                          'author' => 'F. Scott Fitzgerald', 'genre' => 'Fiction',    'published_year' => 1925, 'copies' => 3, 'description' => 'A story of the fabulously wealthy Jay Gatsby and his love for the beautiful Daisy Buchanan.'],
            ['title' => 'To Kill a Mockingbird',                     'author' => 'Harper Lee',           'genre' => 'Fiction',    'published_year' => 1960, 'copies' => 5, 'description' => 'The story of racial injustice and the loss of innocence in the American South.'],
            ['title' => '1984',                                      'author' => 'George Orwell',        'genre' => 'Dystopian',  'published_year' => 1949, 'copies' => 4, 'description' => 'A dystopian novel set in a totalitarian society ruled by Big Brother.'],
            ['title' => 'Pride and Prejudice',                       'author' => 'Jane Austen',          'genre' => 'Romance',    'published_year' => 1813, 'copies' => 2, 'description' => 'A romantic novel following the character development of Elizabeth Bennet.'],
            ['title' => 'The Hobbit',                                'author' => 'J.R.R. Tolkien',       'genre' => 'Fantasy',    'published_year' => 1937, 'copies' => 6, 'description' => 'The adventure of Bilbo Baggins, a hobbit who embarks on an unexpected journey.'],
            ['title' => "Harry Potter and the Philosopher's Stone",  'author' => 'J.K. Rowling',         'genre' => 'Fantasy',    'published_year' => 1997, 'copies' => 8, 'description' => 'A young boy discovers he is a wizard and begins his education at Hogwarts School.'],
            ['title' => 'The Alchemist',                             'author' => 'Paulo Coelho',         'genre' => 'Adventure',  'published_year' => 1988, 'copies' => 4, 'description' => 'A philosophical novel about a young Andalusian shepherd on a journey to find treasure.'],
            ['title' => 'Brave New World',                           'author' => 'Aldous Huxley',        'genre' => 'Dystopian',  'published_year' => 1932, 'copies' => 3, 'description' => 'A futuristic society where humans are engineered and conditioned for their roles.'],
            ['title' => 'The Catcher in the Rye',                    'author' => 'J.D. Salinger',        'genre' => 'Fiction',    'published_year' => 1951, 'copies' => 4, 'description' => 'The story of Holden Caulfield, a teenager navigating alienation and identity in New York City.'],
            ['title' => 'The Lord of the Rings',                     'author' => 'J.R.R. Tolkien',       'genre' => 'Fantasy',    'published_year' => 1954, 'copies' => 5, 'description' => 'An epic quest to destroy the One Ring and defeat the dark lord Sauron.'],
            ['title' => 'Dune',                                      'author' => 'Frank Herbert',        'genre' => 'Sci-Fi',     'published_year' => 1965, 'copies' => 4, 'description' => 'A sweeping tale of politics, religion, and ecology on the desert planet Arrakis.'],
            ['title' => 'The Hitchhiker\'s Guide to the Galaxy',     'author' => 'Douglas Adams',        'genre' => 'Sci-Fi',     'published_year' => 1979, 'copies' => 3, 'description' => 'The comedic misadventures of Arthur Dent after Earth is demolished to make way for a hyperspace bypass.'],
            ['title' => 'Sense and Sensibility',                     'author' => 'Jane Austen',          'genre' => 'Romance',    'published_year' => 1811, 'copies' => 2, 'description' => 'Two sisters navigate love, heartbreak, and social expectations in Regency-era England.'],
            ['title' => 'The Martian',                               'author' => 'Andy Weir',            'genre' => 'Sci-Fi',     'published_year' => 2011, 'copies' => 4, 'description' => 'An astronaut stranded on Mars must use his ingenuity to survive until rescue.'],
            ['title' => 'Into the Wild',                             'author' => 'Jon Krakauer',         'genre' => 'Adventure',  'published_year' => 1996, 'copies' => 3, 'description' => 'The true story of Christopher McCandless, who abandoned his possessions to live in the Alaskan wilderness.'],
            ['title' => 'Animal Farm',                               'author' => 'George Orwell',        'genre' => 'Dystopian',  'published_year' => 1945, 'copies' => 5, 'description' => 'A satirical allegory of Soviet totalitarianism told through a farm animal rebellion.'],
            ['title' => 'The Name of the Wind',                      'author' => 'Patrick Rothfuss',     'genre' => 'Fantasy',    'published_year' => 2007, 'copies' => 3, 'description' => 'The first-person account of Kvothe, a legendary wizard, recounting his extraordinary life.'],
            ['title' => 'Ender\'s Game',                             'author' => 'Orson Scott Card',     'genre' => 'Sci-Fi',     'published_year' => 1985, 'copies' => 4, 'description' => 'A gifted child is trained at a military academy in space to fight an alien invasion.'],
        ];

        $books = [];
        foreach ($bookData as $data) {
            $books[] = Book::create($data);
        }

        // Seed ratings — each user rates a random subset of books (1–5 stars)
        $ratingMatrix = [
            // [user_index, book_index, value]
            [0, 0, 5], [0, 1, 4], [0, 4, 5], [0, 5, 4], [0, 10, 3],
            [1, 0, 4], [1, 2, 5], [1, 3, 4], [1, 6, 3], [1, 11, 5],
            [2, 1, 3], [2, 4, 5], [2, 5, 5], [2, 7, 2], [2, 12, 4],
            [3, 2, 4], [3, 6, 5], [3, 9, 4], [3, 13, 5], [3, 14, 3],
            [4, 3, 5], [4, 8, 4], [4, 10, 3], [4, 15, 4], [4, 16, 5],
            // admin also rates a few
            [0, 17, 4], [1, 17, 5], [2, 17, 3],
        ];

        $allUsers = array_merge([$admin], $users);
        foreach ($ratingMatrix as [$ui, $bi, $val]) {
            Rating::create([
                'user_id' => $allUsers[$ui]->id,
                'book_id' => $books[$bi]->id,
                'value'   => $val,
            ]);
        }

        // Seed favorites
        $favoriteMatrix = [
            [0, 0], [0, 4], [0, 5],
            [1, 1], [1, 2], [1, 10],
            [2, 4], [2, 5], [2, 11],
            [3, 6], [3, 9], [3, 13],
            [4, 3], [4, 8], [4, 16],
        ];

        foreach ($favoriteMatrix as [$ui, $bi]) {
            Favorite::create([
                'user_id' => $allUsers[$ui]->id,
                'book_id' => $books[$bi]->id,
            ]);
        }

        // Seed reading statuses
        $statusMatrix = [
            [0, 0,  'finished'],
            [0, 4,  'finished'],
            [0, 10, 'currently_reading'],
            [1, 1,  'finished'],
            [1, 2,  'currently_reading'],
            [1, 6,  'want_to_read'],
            [2, 5,  'finished'],
            [2, 7,  'want_to_read'],
            [2, 11, 'currently_reading'],
            [3, 9,  'finished'],
            [3, 13, 'currently_reading'],
            [3, 14, 'want_to_read'],
            [4, 3,  'finished'],
            [4, 16, 'currently_reading'],
            [4, 8,  'want_to_read'],
        ];

        foreach ($statusMatrix as [$ui, $bi, $status]) {
            ReadingStatus::create([
                'user_id' => $allUsers[$ui]->id,
                'book_id' => $books[$bi]->id,
                'status'  => $status,
            ]);
        }
    }
}
