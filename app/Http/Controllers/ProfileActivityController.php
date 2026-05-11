<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileActivityController extends Controller
{
    public function show(Request $request): View
    {
        $favorites = auth()->user()->favorites()->with('book')->get();
        $readingEntries = auth()->user()->readingStatuses()->with('book')->get();
        $grouped = $readingEntries->groupBy('status');

        return view('profile.activity', compact('favorites', 'grouped'));
    }
}
