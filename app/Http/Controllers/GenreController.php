<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function show(Request $request, string $genre): View
    {
        $search = $request->input('search');

        $books = Book::where('genre', $genre)
            ->when($search, fn($q) => $q->where(fn($q2) =>
                $q2->where('title', 'like', "%{$search}%")
                   ->orWhere('author', 'like', "%{$search}%")
            ))
            ->withAvg('ratings', 'value')
            ->withCount('ratings')
            ->when(auth()->check(), fn($q) =>
                $q->with(['ratings' => fn($q2) => $q2->where('user_id', auth()->id())])
            )
            ->paginate(12)
            ->withQueryString();

        return view('genres.show', compact('genre', 'books', 'search'));
    }
}
