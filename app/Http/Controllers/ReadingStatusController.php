<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReadingStatusController extends Controller
{
    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:want_to_read,currently_reading,finished,none',
        ]);

        if ($validated['status'] === 'none') {
            ReadingStatus::where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->delete();

            return redirect()->back()->with('success', 'Reading status removed.');
        }

        ReadingStatus::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['status' => $validated['status']]
        );

        return redirect()->back()->with('success', 'Reading status updated.');
    }
}
