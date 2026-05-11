<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
        ]);

        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['value' => $validated['rating']]
        );

        return redirect()->back()->with('status', 'Rating submitted successfully.');
    }
}
