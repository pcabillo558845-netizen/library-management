<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Favorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function toggle(Request $request, Book $book): RedirectResponse
    {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return redirect()->back()->with('status', 'Removed from favorites.');
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
        ]);

        return redirect()->back()->with('status', 'Added to favorites.');
    }
}
