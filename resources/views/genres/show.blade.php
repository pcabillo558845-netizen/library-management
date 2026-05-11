<x-app-layout>
    <x-slot name="header">
        <style>
            /* ── Design Tokens ── */
            :root {
                --ink:       #1a1612;
                --parchment: #f5f0e8;
                --cream:     #faf7f2;
                --gold:      #c9954a;
                --gold-lt:   #e8c07a;
                --rust:      #8b3a2a;
                --sage:      #4a6741;
                --muted:     #7a7065;
                --border:    #e0d8cc;
                --card-bg:   #ffffff;
                --shadow-sm: 0 1px 3px rgba(26,22,18,.08);
                --shadow-md: 0 4px 16px rgba(26,22,18,.12);
                --shadow-lg: 0 12px 40px rgba(26,22,18,.16);
                --r:         10px;
            }

            .lib-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); }

            /* ── Page header bar ── */
            .lib-header {
                background: var(--ink);
                padding: 1.5rem 2rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }
            .lib-header-title {
                font-family: 'Playfair Display', serif;
                font-size: 1.6rem;
                font-weight: 700;
                color: var(--gold-lt);
                letter-spacing: -.5px;
                display: flex;
                align-items: center;
                gap: .6rem;
            }
            .lib-header-title span { color: #fff; }
            .lib-header-back {
                display: inline-flex; align-items: center; gap: .4rem;
                color: var(--gold-lt); font-size: .85rem; font-weight: 500;
                text-decoration: none; opacity: .8;
                transition: opacity .18s;
            }
            .lib-header-back:hover { opacity: 1; }

            /* ── Stats strip ── */
            .lib-stats {
                background: var(--parchment);
                border-bottom: 1px solid var(--border);
                padding: .75rem 2rem;
                display: flex; gap: 2rem; align-items: center;
                font-size: .82rem; color: var(--muted);
            }
            .lib-stats strong { color: var(--ink); font-weight: 600; }
            .stat-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--border); }

            /* ── Toolbar ── */
            .lib-toolbar {
                padding: 1.25rem 2rem .5rem;
                display: flex; gap: .75rem; align-items: center; flex-wrap: wrap;
            }
            .search-wrap {
                flex: 1; min-width: 200px;
                position: relative;
            }
            .search-wrap svg {
                position: absolute; left: .75rem; top: 50%; transform: translateY(-50%);
                color: var(--muted); pointer-events: none;
            }
            .search-input {
                width: 100%; padding: .6rem .9rem .6rem 2.4rem;
                border: 1.5px solid var(--border); border-radius: 8px;
                font-family: 'DM Sans', sans-serif; font-size: .875rem;
                background: #fff; color: var(--ink);
                transition: border-color .18s, box-shadow .18s;
                outline: none;
            }
            .search-input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,149,74,.15); }
            .search-input::placeholder { color: #b0a898; }
            .btn-search {
                padding: .6rem 1.2rem; background: var(--gold); color: var(--ink);
                border: none; border-radius: 8px; font-family: 'DM Sans', sans-serif;
                font-size: .875rem; font-weight: 600; cursor: pointer;
                transition: background .18s;
            }
            .btn-search:hover { background: var(--gold-lt); }
            .btn-clear {
                padding: .6rem 1rem; background: #fff; color: var(--muted);
                border: 1.5px solid var(--border); border-radius: 8px;
                font-size: .875rem; cursor: pointer; text-decoration: none;
                font-family: 'DM Sans', sans-serif; transition: border-color .18s;
            }
            .btn-clear:hover { border-color: var(--gold); color: var(--ink); }

            /* ── Active search notice ── */
            .search-notice {
                margin: .5rem 2rem 0;
                padding: .6rem 1rem; border-radius: 8px;
                background: #fdf4e0; border: 1px solid #d4b87a;
                color: #7a5c1a; font-size: .875rem;
                display: flex; align-items: center; gap: .5rem;
            }
            .search-notice a { color: var(--gold); font-weight: 600; text-decoration: none; }
            .search-notice a:hover { text-decoration: underline; }

            /* ── Section label ── */
            .lib-section-label {
                padding: .75rem 2rem .5rem;
                font-size: .75rem; font-weight: 600; letter-spacing: .08em;
                text-transform: uppercase; color: var(--muted);
            }

            /* ── Book grid ── */
            .books-grid {
                padding: .5rem 2rem 2rem;
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1.25rem;
            }

            .book-card {
                background: var(--card-bg);
                border-radius: var(--r);
                border: 1px solid var(--border);
                overflow: hidden;
                display: flex; flex-direction: column;
                box-shadow: var(--shadow-sm);
                transition: transform .2s, box-shadow .2s;
            }
            .book-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

            .book-cover-link { display: block; position: relative; }
            .book-cover-img { width: 100%; height: 220px; object-fit: cover; display: block; }
            .book-cover-placeholder {
                width: 100%; height: 220px;
                background: linear-gradient(135deg, #e8e0d0 0%, #d4c9b5 100%);
                display: flex; align-items: center; justify-content: center;
                font-size: 3.5rem;
            }
            .book-cover-overlay {
                position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,22,18,.55) 0%, transparent 60%);
                opacity: 0; transition: opacity .2s;
            }
            .book-card:hover .book-cover-overlay { opacity: 1; }
            .book-cover-view {
                position: absolute; bottom: .6rem; left: 50%; transform: translateX(-50%);
                background: var(--gold); color: var(--ink);
                font-size: .75rem; font-weight: 700; padding: .3rem .9rem;
                border-radius: 20px; opacity: 0; transition: opacity .2s; white-space: nowrap;
                text-decoration: none;
            }
            .book-card:hover .book-cover-view { opacity: 1; }

            .book-badge {
                position: absolute; top: .6rem; right: .6rem;
                background: rgba(255,255,255,.9); backdrop-filter: blur(4px);
                border-radius: 20px; padding: .15rem .6rem;
                font-size: .7rem; font-weight: 600; color: var(--ink);
                border: 1px solid var(--border);
                text-decoration: none;
            }

            .book-body { padding: .9rem .9rem .75rem; flex: 1; display: flex; flex-direction: column; gap: .35rem; }
            .book-title {
                font-family: 'Playfair Display', serif;
                font-size: .95rem; font-weight: 600; color: var(--ink);
                overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
                line-height: 1.35;
            }
            .book-author { font-size: .78rem; color: var(--muted); }

            /* ── Star rating display ── */
            .book-rating {
                display: flex; align-items: center; gap: .35rem;
                font-size: .75rem; color: var(--muted);
            }
            .book-rating .stars { color: var(--gold); letter-spacing: -.05em; }
            .book-rating .no-ratings { font-style: italic; font-size: .72rem; }

            /* ── Rating form ── */
            .rating-form {
                padding: .5rem .9rem .6rem;
                border-top: 1px solid var(--border);
                background: #faf8f5;
            }
            .rating-form-label {
                font-size: .68rem; color: var(--muted); margin-bottom: .3rem;
                font-weight: 500; text-transform: uppercase; letter-spacing: .06em;
            }
            .star-btns { display: flex; gap: .2rem; }
            .star-btn {
                background: none; border: none; cursor: pointer;
                font-size: 1.1rem; padding: .1rem .15rem; line-height: 1;
                transition: transform .12s;
                opacity: .35;
            }
            .star-btn:hover,
            .star-btn.active { opacity: 1; transform: scale(1.2); }

            /* ── Empty state ── */
            .empty-state {
                text-align: center; padding: 5rem 2rem;
                display: flex; flex-direction: column; align-items: center; gap: 1rem;
            }
            .empty-icon { font-size: 4rem; opacity: .45; }
            .empty-title { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--ink); }
            .empty-sub { color: var(--muted); font-size: .9rem; }

            /* ── Pagination ── */
            .lib-pagination { padding: 0 2rem 2.5rem; }

            /* ── Responsive ── */
            @media (max-width: 640px) {
                .lib-header { padding: 1rem; }
                .lib-toolbar { padding: 1rem 1rem .5rem; }
                .books-grid { padding: .5rem 1rem 2rem; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
                .lib-pagination { padding: 0 1rem 2rem; }
                .lib-stats { padding: .6rem 1rem; gap: 1rem; }
                .lib-section-label { padding: .6rem 1rem .25rem; }
                .search-notice { margin: .5rem 1rem 0; }
            }
        </style>

        {{-- ── Header bar ── --}}
        <div class="lib-header">
            <div class="lib-header-title">
                🏷️ <span>{{ $genre }}</span>
            </div>
            <a href="{{ route('books.index') }}" class="lib-header-back">
                ← All Books
            </a>
        </div>
    </x-slot>

    <div class="lib-root">

        {{-- Stats strip --}}
        <div class="lib-stats">
            <span>📚 <strong>{{ $books->total() }}</strong> book{{ $books->total() === 1 ? '' : 's' }} in this genre</span>
            @if($books->lastPage() > 1)
                <div class="stat-dot"></div>
                <span>📄 Page <strong>{{ $books->currentPage() }}</strong> of <strong>{{ $books->lastPage() }}</strong></span>
            @endif
            @if($search)
                <div class="stat-dot"></div>
                <span>🔍 Searching for <strong>"{{ $search }}"</strong></span>
            @endif
        </div>

        {{-- Toolbar / Search form --}}
        <div class="lib-toolbar">
            <form method="GET" action="{{ route('genres.show', $genre) }}" style="display:contents">
                <div class="search-wrap">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Search by title or author…"
                           class="search-input">
                </div>
                <button type="submit" class="btn-search">Search</button>
                @if($search)
                    <a href="{{ route('genres.show', $genre) }}" class="btn-clear">✕ Clear</a>
                @endif
            </form>
        </div>

        {{-- Active search notice --}}
        @if($search)
            <div class="search-notice">
                🔍 Showing results for <strong>"{{ $search }}"</strong> in <strong>{{ $genre }}</strong> —
                <a href="{{ route('genres.show', $genre) }}">clear search</a>
            </div>
        @endif

        {{-- ─────────── EMPTY STATE ─────────── --}}
        @if($books->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <div class="empty-title">No books found</div>
                <p class="empty-sub">
                    @if($search)
                        No books in <strong>{{ $genre }}</strong> match "<strong>{{ $search }}</strong>".
                        <a href="{{ route('genres.show', $genre) }}" style="color:var(--gold)">Clear search</a> to see all books in this genre.
                    @else
                        There are no books in the <strong>{{ $genre }}</strong> genre yet.
                        <a href="{{ route('books.index') }}" style="color:var(--gold)">Browse all books</a>.
                    @endif
                </p>
            </div>

        {{-- ─────────── BOOKS ─────────── --}}
        @else

            <div class="lib-section-label">
                {{ $search ? 'Search Results' : 'All Books' }}
            </div>

            <div class="books-grid">
                @foreach($books as $book)
                    <div class="book-card">

                        {{-- Cover --}}
                        <a href="{{ route('books.show', $book) }}" class="book-cover-link">
                            @if($book->cover_image)
                                <img src="{{ $book->cover_image }}"
                                     alt="{{ $book->title }}" class="book-cover-img">
                            @else
                                <div class="book-cover-placeholder">📖</div>
                            @endif
                            <div class="book-cover-overlay"></div>
                            <span class="book-cover-view">View Details</span>
                            @if($book->genre)
                                <a href="{{ route('genres.show', $book->genre) }}" class="book-badge">{{ $book->genre }}</a>
                            @endif
                        </a>

                        {{-- Body --}}
                        <div class="book-body">
                            <div class="book-title">{{ $book->title }}</div>
                            <div class="book-author">{{ $book->author }}</div>
                            {{-- Rating display --}}
                            <div class="book-rating">
                                @if($book->ratings_count > 0)
                                    <span class="stars">★</span>
                                    <span>{{ number_format($book->ratings_avg_value, 1) }}</span>
                                    <span>({{ $book->ratings_count }})</span>
                                @else
                                    <span class="no-ratings">No ratings yet</span>
                                @endif
                            </div>
                        </div>

                        {{-- Rating form (auth only) --}}
                        @auth
                        @php $userRatingVal = $book->ratings->first()->value ?? null; @endphp
                        <div class="rating-form">
                            <div class="rating-form-label">Your rating</div>
                            <form method="POST" action="{{ route('books.rating.store', $book) }}" class="star-btns">
                                @csrf
                                @for($s = 1; $s <= 5; $s++)
                                    <button type="submit" name="rating" value="{{ $s }}"
                                            class="star-btn {{ $userRatingVal >= $s ? 'active' : '' }}"
                                            title="{{ $s }} star{{ $s > 1 ? 's' : '' }}">★</button>
                                @endfor
                            </form>
                        </div>
                        @endauth

                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="lib-pagination">
                {{ $books->links() }}
            </div>

        @endif

    </div>
</x-app-layout>
