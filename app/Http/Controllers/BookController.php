<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }

        $books = $query
            ->withCount('favorites')
            ->withCount(['readingStatuses as finished_count' => fn($q) => $q->where('status', 'finished')])
            ->withAvg('ratings', 'value')
            ->withCount('ratings')
            ->when(auth()->check(), fn($q) => $q
                ->with(['favorites' => fn($q) => $q->where('user_id', auth()->id())])
                ->with(['readingStatuses' => fn($q) => $q->where('user_id', auth()->id())])
                ->with(['ratings' => fn($q) => $q->where('user_id', auth()->id())])
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Trending: top 5 most-favorited books, cached for 10 minutes
        $trending = null;
        if (!$request->filled('search')) {
            $trending = cache()->remember('trending_books', now()->addMinutes(10), function () {
                return Book::withCount('favorites')
                    ->withAvg('ratings', 'value')
                    ->withCount('ratings')
                    ->orderByDesc('favorites_count')
                    ->limit(5)
                    ->get();
            });
        }

        return view('books.index', compact('books', 'trending'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn',
            'genre'          => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'copies'         => 'required|integer|min:1',
            'cover_image'    => 'nullable|url|max:2048',
            'read_link'      => 'nullable|url|max:500',
        ]);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function show(Book $book)
    {
        $book->loadCount('ratings')->loadAvg('ratings', 'value');
        $userRating = auth()->check() ? $book->ratings()->where('user_id', auth()->id())->value('value') : null;

        return view('books.show', compact('book', 'userRating'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn,' . $book->id,
            'genre'          => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'cover_image'    => 'nullable|url|max:2048',
            'read_link'      => 'nullable|url|max:500',
        ]);

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
