<x-app-layout>
    <x-slot name="header">
        {{-- Inject Google Fonts and custom styles once in the header slot --}}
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

            /* ── Reset context ── */
            .lib-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); }

            .btn-primary {
                display: inline-flex; align-items: center; gap: .4rem;
                background: var(--gold); color: var(--ink);
                font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 600;
                padding: .55rem 1.1rem; border-radius: 6px; border: none;
                cursor: pointer; text-decoration: none; white-space: nowrap;
                transition: background .18s, transform .12s;
            }
            .btn-primary:hover { background: var(--gold-lt); transform: translateY(-1px); }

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
                padding: .75rem 2rem;
                display: flex; gap: .75rem; align-items: center; flex-wrap: wrap;
                background: var(--parchment);
                border-bottom: 1px solid var(--border);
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

            /* ── View toggle ── */
            .view-toggle { display: flex; gap: 2px; background: var(--border); border-radius: 8px; padding: 3px; }
            .view-btn {
                padding: .45rem .65rem; border-radius: 6px; border: none;
                background: none; cursor: pointer; color: var(--muted);
                transition: background .15s, color .15s;
            }
            .view-btn.active { background: #fff; color: var(--ink); box-shadow: var(--shadow-sm); }

            /* ── Flash ── */
            .flash-success {
                margin: .75rem 2rem 0;
                padding: .75rem 1rem; border-radius: 8px;
                background: #edf7ed; border: 1px solid #a8d5a8;
                color: #2d6a2d; font-size: .875rem; display: flex; align-items: center; gap: .5rem;
            }

            /* ── Section label ── */
            .lib-section-label {
                padding: .75rem 2rem .5rem;
                font-size: .75rem; font-weight: 600; letter-spacing: .08em;
                text-transform: uppercase; color: var(--muted);
            }

            /* ══════════════ TRENDING ══════════════ */
            .trending-section {
                padding: 1.25rem 2rem 0;
            }
            .trending-header {
                display: flex; align-items: baseline; gap: .65rem;
                margin-bottom: .85rem;
            }
            .trending-label {
                font-family: 'Playfair Display', serif;
                font-size: 1rem; font-weight: 700; color: var(--ink);
            }
            .trending-sub {
                font-size: .75rem; color: var(--muted); font-weight: 500;
            }
            .trending-strip {
                display: flex; gap: .85rem; flex-wrap: wrap; justify-content: center;
                padding-bottom: .75rem;
            }

            .trending-card {
                display: flex; align-items: center; gap: .75rem;
                background: #fff; border: 1px solid var(--border);
                border-radius: 10px; padding: .75rem;
                text-decoration: none; color: inherit;
                min-width: 220px; flex-shrink: 0;
                transition: box-shadow .18s, transform .18s;
                position: relative;
            }
            .trending-card:hover { box-shadow: 0 6px 20px rgba(26,22,18,.1); transform: translateY(-2px); }

            .trending-rank {
                position: absolute; top: .5rem; left: .5rem;
                font-size: .65rem; font-weight: 800; color: var(--gold);
                letter-spacing: .04em;
            }
            .trending-cover {
                width: 48px; height: 64px; flex-shrink: 0; border-radius: 5px;
                overflow: hidden; border: 1px solid var(--border);
                margin-top: .5rem;
            }
            .trending-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }
            .trending-cover-ph {
                width: 100%; height: 100%;
                background: linear-gradient(135deg, #e8e0d0, #d4c9b5);
                display: flex; align-items: center; justify-content: center;
                font-size: 1.4rem;
            }
            .trending-info { flex: 1; min-width: 0; }
            .trending-title {
                font-family: 'Playfair Display', serif;
                font-size: .85rem; font-weight: 600; color: var(--ink);
                white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
                margin-bottom: .15rem;
            }
            .trending-author { font-size: .72rem; color: var(--muted); margin-bottom: .35rem; }
            .trending-meta {
                display: flex; gap: .5rem;
                font-size: .72rem; color: var(--muted); font-weight: 500;
            }
            .trending-meta span { display: flex; align-items: center; gap: .2rem; }

            /* ══════════════ GRID VIEW ══════════════ */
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
            .book-genre {
                display: inline-flex; align-items: center;
                background: #f0ede8; border: 1px solid var(--border);
                color: #5c5248; font-size: .68rem; font-weight: 500;
                padding: .15rem .55rem; border-radius: 20px; width: fit-content;
                text-decoration: none;
            }
            .book-genre:hover { background: #e8e0d0; color: var(--ink); }

            /* Social row */
            .book-social {
                display: flex; align-items: center; gap: .6rem;
                padding: .5rem .9rem;
                border-top: 1px solid var(--border);
                background: #faf8f5;
            }
            .fav-form { display: contents; }
            .fav-btn {
                background: none; border: none; cursor: pointer; padding: 0;
                font-size: 1rem; line-height: 1; transition: transform .15s;
            }
            .fav-btn:hover { transform: scale(1.25); }
            .social-count { font-size: .72rem; color: var(--muted); }
            .social-divider { color: var(--border); font-size: .65rem; }

            /* Status select */
            .status-wrap { padding: 0 .9rem .75rem; }
            .status-select {
                width: 100%; font-size: .78rem; color: var(--muted);
                border: 1.5px solid var(--border); border-radius: 6px;
                padding: .35rem .5rem; background: #fff;
                font-family: 'DM Sans', sans-serif;
                cursor: pointer; outline: none;
                transition: border-color .18s;
            }
            .status-select:focus { border-color: var(--gold); }

            /* Admin actions */
            .book-actions {
                display: flex; gap: .4rem;
                padding: 0 .9rem .9rem;
            }
            .act-btn {
                flex: 1; text-align: center; font-size: .72rem; font-weight: 600;
                padding: .35rem .2rem; border-radius: 6px; text-decoration: none;
                border: 1.5px solid; transition: background .15s, transform .1s;
                display: inline-flex; align-items: center; justify-content: center; gap: .2rem;
            }
            .act-btn:hover { transform: translateY(-1px); }
            .act-btn-read   { color: var(--sage);  border-color: #b5d1b2; }
            .act-btn-read:hover  { background: #eef5ed; }
            .act-btn-edit   { color: #7a5c1a; border-color: #d4b87a; }
            .act-btn-edit:hover  { background: #fdf4e0; }
            .act-btn-del    { color: var(--rust);  border-color: #deb0a8; }
            .act-btn-del:hover   { background: #faeae8; }
            .act-del-form { display: contents; }

            /* ══════════════ LIST VIEW ══════════════ */
            .books-list { padding: .5rem 2rem 2rem; display: flex; flex-direction: column; gap: .6rem; }
            .book-row {
                background: var(--card-bg);
                border: 1px solid var(--border);
                border-radius: var(--r);
                display: flex; align-items: center; gap: 1rem;
                padding: .75rem 1rem;
                box-shadow: var(--shadow-sm);
                transition: box-shadow .18s, transform .18s;
            }
            .book-row:hover { box-shadow: var(--shadow-md); transform: translateX(3px); }
            .book-row-thumb {
                width: 48px; height: 64px; border-radius: 5px;
                object-fit: cover; flex-shrink: 0; border: 1px solid var(--border);
            }
            .book-row-thumb-ph {
                width: 48px; height: 64px; border-radius: 5px; flex-shrink: 0;
                background: linear-gradient(135deg, #e8e0d0, #d4c9b5);
                display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
            }
            .book-row-meta { flex: 1; min-width: 0; }
            .book-row-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .book-row-sub { font-size: .8rem; color: var(--muted); display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
            .book-row-actions { display: flex; align-items: center; gap: .5rem; flex-shrink: 0; }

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

            /* ── Responsive ── */
            @media (max-width: 640px) {
                .lib-toolbar { padding: .6rem 1rem; flex-wrap: wrap; gap: .5rem; }
                .books-grid { padding: .5rem 1rem 2rem; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
                .books-list { padding: .5rem 1rem 2rem; }
                .lib-pagination { padding: 0 1rem 2rem; }
                .lib-section-label { padding: .6rem 1rem .25rem; }
                .flash-success { margin: .6rem 1rem 0; }
            }
        </style>

        {{-- no header bar --}}
    </x-slot>

    {{-- ======================================================= --}}
    {{--  MAIN CONTENT                                           --}}
    {{-- ======================================================= --}}
    <div class="lib-root">

        {{-- Flash --}}
        @if(session('success'))
            <div class="flash-success">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Toolbar: stats + view toggle + add book --}}
        <div class="lib-toolbar">
            {{-- Left: stats info --}}
            <div style="display:flex;align-items:center;gap:1.25rem;flex:1;font-size:.82rem;color:var(--muted)">
                <span>📖 <strong style="color:var(--ink)">{{ $books->total() }}</strong> book{{ $books->total() === 1 ? '' : 's' }}</span>
                <span class="stat-dot"></span>
                <span>Page <strong style="color:var(--ink)">{{ $books->currentPage() }}</strong> of <strong style="color:var(--ink)">{{ $books->lastPage() }}</strong></span>
                @if(request('search'))
                    <span class="stat-dot"></span>
                    <span>🔍 <strong style="color:var(--ink)">"{{ request('search') }}"</strong>
                        <a href="{{ route('books.index') }}" style="color:var(--gold);margin-left:.35rem;font-size:.78rem">✕ clear</a>
                    </span>
                @endif
            </div>

            {{-- Right: view toggle + add book --}}
            <div style="display:flex;align-items:center;gap:.75rem">
                {{-- View toggle --}}
                <div class="view-toggle" id="viewToggle">
                    <button class="view-btn active" id="btnGrid" onclick="setView('grid')" title="Grid view">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </button>
                    <button class="view-btn" id="btnList" onclick="setView('list')" title="List view">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    </button>
                </div>

                {{-- Add Book --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('books.create') }}" class="btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Add Book
                    </a>
                @endif
            </div>
        </div>

        {{-- ─────────── TRENDING ─────────── --}}
        @if($trending && $trending->isNotEmpty())
        <div class="trending-section">
            <div class="trending-header">
                <span class="trending-label">🔥 Trending</span>
            </div>
            <div class="trending-strip">
                @foreach($trending as $i => $tb)
                <a href="{{ route('books.show', $tb) }}" class="trending-card">
                    <div class="trending-rank">#{{ $i + 1 }}</div>
                    <div class="trending-cover">
                        @if($tb->cover_image)
                            <img src="{{ $tb->cover_image }}" alt="{{ $tb->title }}">
                        @else
                            <div class="trending-cover-ph">📖</div>
                        @endif
                    </div>
                    <div class="trending-info">
                        <div class="trending-title">{{ $tb->title }}</div>
                        <div class="trending-author">{{ $tb->author }}</div>
                        <div class="trending-meta">
                            <span>❤️ {{ $tb->favorites_count }}</span>
                            @if($tb->ratings_count > 0)
                                <span>★ {{ number_format($tb->ratings_avg_value, 1) }}</span>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ─────────── EMPTY STATE ─────────── --}}
        @if($books->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <div class="empty-title">No books found</div>
                <p class="empty-sub">
                    @if(request('search'))
                        Try a different search term, or
                        <a href="{{ route('books.index') }}" style="color:var(--gold)">browse all books</a>.
                    @else
                        The library is empty.
                    @endif
                </p>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('books.create') }}" class="btn-primary" style="margin-top:.5rem">+ Add the first book</a>
                @endif
            </div>

        {{-- ─────────── BOOKS ─────────── --}}
        @else

            {{-- section label --}}
            <div class="lib-section-label" id="sectionLabel">All Books</div>

            {{-- ═══ GRID ═══ --}}
            <div class="books-grid" id="viewGrid">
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

                        {{-- Social --}}
                        @auth
                        <div class="book-social">
                            <form method="POST" action="{{ route('books.favorite.toggle', $book) }}" class="fav-form">
                                @csrf
                                <button type="submit" class="fav-btn"
                                        title="{{ $book->favorites->isNotEmpty() ? 'Remove from favorites' : 'Add to favorites' }}">
                                    {{ $book->favorites->isNotEmpty() ? '❤️' : '🤍' }}
                                </button>
                            </form>
                            <span class="social-count">{{ $book->favorites_count }}</span>
                            <span class="social-divider">·</span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--muted)"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span class="social-count">{{ $book->finished_count }} read</span>
                        </div>

                        {{-- Reading status --}}
                        <div class="status-wrap">
                            <form method="POST" action="{{ route('books.reading-status.update', $book) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="status-select">
                                    <option value="none"          {{ ($book->readingStatuses->first()->status ?? 'none') === 'none'             ? 'selected' : '' }}>— My Status —</option>
                                    <option value="want_to_read"  {{ ($book->readingStatuses->first()->status ?? '') === 'want_to_read'          ? 'selected' : '' }}>📌 Want to Read</option>
                                    <option value="currently_reading" {{ ($book->readingStatuses->first()->status ?? '') === 'currently_reading' ? 'selected' : '' }}>📖 Currently Reading</option>
                                    <option value="finished"      {{ ($book->readingStatuses->first()->status ?? '') === 'finished'              ? 'selected' : '' }}>✅ Finished</option>
                                </select>
                            </form>
                        </div>
                        @endauth

                        {{-- Actions --}}
                        <div class="book-actions">
                            @if($book->read_link)
                                <a href="{{ $book->read_link }}" target="_blank" rel="noopener noreferrer"
                                   class="act-btn act-btn-read">📗 Read</a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('books.edit', $book) }}" class="act-btn act-btn-edit">✏️ Edit</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}"
                                      onsubmit="return confirm('Delete this book?')" class="act-del-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act-btn act-btn-del">🗑</button>
                                </form>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- ═══ LIST ═══ --}}
            <div class="books-list" id="viewList" style="display:none">
                @foreach($books as $book)
                    <div class="book-row">

                        {{-- Thumb --}}
                        <a href="{{ route('books.show', $book) }}">
                            @if($book->cover_image)
                                <img src="{{ $book->cover_image }}"
                                     alt="{{ $book->title }}" class="book-row-thumb">
                            @else
                                <div class="book-row-thumb-ph">📖</div>
                            @endif
                        </a>

                        {{-- Meta --}}
                        <div class="book-row-meta">
                            <a href="{{ route('books.show', $book) }}" style="text-decoration:none">
                                <div class="book-row-title">{{ $book->title }}</div>
                            </a>
                            <div class="book-row-sub">
                                <span>{{ $book->author }}</span>
                                @if($book->genre)
                                    <a href="{{ route('genres.show', $book->genre) }}" class="book-genre">{{ $book->genre }}</a>
                                @endif
                                <span>❤️ {{ $book->favorites_count }}</span>
                                <span>✅ {{ $book->finished_count }} read</span>
                                @if($book->ratings_count > 0)
                                    <span style="color:var(--gold)">★ {{ number_format($book->ratings_avg_value, 1) }} ({{ $book->ratings_count }})</span>
                                @else
                                    <span style="font-style:italic;font-size:.72rem">No ratings yet</span>
                                @endif
                                @auth
                                @php $status = $book->readingStatuses->first()->status ?? 'none'; @endphp
                                @if($status !== 'none')
                                    <span style="color:var(--gold);font-weight:600">
                                        {{ ['want_to_read'=>'📌 Want to Read','currently_reading'=>'📖 Reading','finished'=>'✅ Finished'][$status] }}
                                    </span>
                                @endif
                                @endauth
                            </div>
                        </div>

                        {{-- Row actions --}}
                        <div class="book-row-actions">
                            @auth
                            <form method="POST" action="{{ route('books.favorite.toggle', $book) }}">
                                @csrf
                                <button type="submit" class="fav-btn" style="font-size:1.15rem">
                                    {{ $book->favorites->isNotEmpty() ? '❤️' : '🤍' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('books.reading-status.update', $book) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="status-select" style="width:auto">
                                    <option value="none"              {{ ($book->readingStatuses->first()->status ?? 'none') === 'none'             ? 'selected' : '' }}>— Status —</option>
                                    <option value="want_to_read"      {{ ($book->readingStatuses->first()->status ?? '') === 'want_to_read'          ? 'selected' : '' }}>📌 Want</option>
                                    <option value="currently_reading" {{ ($book->readingStatuses->first()->status ?? '') === 'currently_reading'      ? 'selected' : '' }}>📖 Reading</option>
                                    <option value="finished"          {{ ($book->readingStatuses->first()->status ?? '') === 'finished'              ? 'selected' : '' }}>✅ Done</option>
                                </select>
                            </form>
                            @endauth

                            @if($book->read_link)
                                <a href="{{ $book->read_link }}" target="_blank" rel="noopener" class="act-btn act-btn-read" style="flex:none;padding:.35rem .75rem">📗</a>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('books.edit', $book) }}" class="act-btn act-btn-edit" style="flex:none;padding:.35rem .75rem">✏️</a>
                                <form method="POST" action="{{ route('books.destroy', $book) }}"
                                      onsubmit="return confirm('Delete this book?')" class="act-del-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="act-btn act-btn-del" style="flex:none;padding:.35rem .75rem">🗑</button>
                                </form>
                            @endif
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="lib-pagination">
                {{ $books->links() }}
            </div>

        @endif
    </div>

    {{-- ── View toggle JS (no framework needed) ── --}}
    <script>
        (function () {
            const grid = document.getElementById('viewGrid');
            const list = document.getElementById('viewList');
            const btnG = document.getElementById('btnGrid');
            const btnL = document.getElementById('btnList');
            const label = document.getElementById('sectionLabel');

            let current = localStorage.getItem('lib_view') || 'grid';
            applyView(current);

            function setView(v) {
                current = v;
                localStorage.setItem('lib_view', v);
                applyView(v);
            }
            function applyView(v) {
                if (!grid) return;
                if (v === 'list') {
                    grid.style.display = 'none';
                    list.style.display = 'flex';
                    btnG.classList.remove('active');
                    btnL.classList.add('active');
                    if (label) label.textContent = 'All Books — List View';
                } else {
                    grid.style.display = 'grid';
                    list.style.display = 'none';
                    btnG.classList.add('active');
                    btnL.classList.remove('active');
                    if (label) label.textContent = 'All Books';
                }
            }
            window.setView = setView;
        })();
    </script>
</x-app-layout>