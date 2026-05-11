<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Favorite;
use App\Models\ReadingStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminActivityController extends Controller
{
    private function stats(): array
    {
        return [
            'totalBooks'     => Book::count(),
            'totalUsers'     => User::count(),
            'totalFavorites' => Favorite::count(),
            'totalFinished'  => ReadingStatus::where('status', 'finished')->count(),
            'topFavorited'   => Book::withCount('favorites')
                                    ->orderByDesc('favorites_count')
                                    ->take(5)->get(),
            'topRead'        => Book::withCount(['readingStatuses as finished_count' => fn($q) => $q->where('status', 'finished')])
                                    ->orderByDesc('finished_count')
                                    ->take(5)->get(),
            'recentActivity' => ReadingStatus::with(['user', 'book'])
                                    ->latest()->take(10)->get(),
        ];
    }

    public function index(Request $request): View
    {
        $users = User::orderBy('name')->get();

        return view('admin.activity', [
            'users'        => $users,
            'selectedUser' => null,
            'favorites'    => collect(),
            'grouped'      => collect(),
            'stats'        => $this->stats(),
        ]);
    }

    public function show(Request $request, User $user): View
    {
        $users         = User::orderBy('name')->get();
        $favorites     = $user->favorites()->with('book')->get();
        $readingEntries = $user->readingStatuses()->with('book')->get();
        $grouped       = $readingEntries->groupBy('status');

        return view('admin.activity',
            compact('users', 'favorites', 'grouped') + [
                'selectedUser' => $user,
                'stats'        => $this->stats(),
            ]
        );
    }
}
