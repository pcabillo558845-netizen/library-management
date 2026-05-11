<x-app-layout>
    <x-slot name="header">
        <style>
            :root {
                --ink:        #1a1612;
                --parchment:  #f5f0e8;
                --cream:      #faf7f2;
                --gold:       #c9954a;
                --gold-lt:    #e8c07a;
                --gold-dim:   #f0dbb5;
                --rust:       #8b3a2a;
                --sage:       #4a6741;
                --muted:      #7a7065;
                --border:     #e0d8cc;
                --shadow-sm:  0 1px 3px rgba(26,22,18,.08);
                --shadow-md:  0 6px 24px rgba(26,22,18,.13);
                --shadow-lg:  0 20px 60px rgba(26,22,18,.18);
                --r:          12px;
            }

            .show-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); min-height: 100vh; }

            /* ── back bar ── */
            .show-topbar {
                background: var(--ink);
                padding: 1rem 2rem;
                display: flex; align-items: center; justify-content: space-between;
            }
            .show-back {
                display: inline-flex; align-items: center; gap: .4rem;
                color: var(--gold-lt); font-size: .875rem; font-weight: 500;
                text-decoration: none; transition: color .15s;
            }
            .show-back:hover { color: #fff; }
            .show-back svg { flex-shrink: 0; }
            .show-topbar-title {
                font-family: 'Playfair Display', serif;
                font-size: 1rem; color: rgba(255,255,255,.45);
                letter-spacing: .02em;
            }

            /* ── hero ── */
            .show-hero {
                position: relative;
                background: var(--ink);
                overflow: hidden;
                min-height: 320px;
                display: flex; align-items: flex-end;
            }
            /* blurred backdrop */
            .hero-backdrop {
                position: absolute; inset: 0;
                background-size: cover; background-position: center;
                filter: blur(28px) brightness(.35) saturate(1.4);
                transform: scale(1.08);
            }
            .hero-backdrop-plain {
                position: absolute; inset: 0;
                background: linear-gradient(135deg, #2a2018 0%, #1a1612 100%);
            }
            /* golden grain overlay */
            .hero-grain {
                position: absolute; inset: 0; opacity: .06;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
                background-size: 200px;
            }
            .hero-bottom-fade {
                position: absolute; bottom: 0; left: 0; right: 0; height: 60%;
                background: linear-gradient(to top, rgba(26,22,18,.9) 0%, transparent 100%);
            }
            .hero-content {
                position: relative; z-index: 2;
                width: 100%; padding: 2.5rem 2rem 2rem;
                display: flex; align-items: flex-end; gap: 2rem;
            }
            .hero-cover-wrap {
                flex-shrink: 0;
                width: 160px;
                transform: translateY(40px);
                filter: drop-shadow(0 24px 32px rgba(0,0,0,.5));
            }
            .hero-cover-img {
                width: 160px; border-radius: 8px;
                display: block; border: 3px solid rgba(255,255,255,.12);
            }
            .hero-cover-ph {
                width: 160px; height: 220px; border-radius: 8px;
                background: linear-gradient(135deg, #3a3020, #2a2018);
                display: flex; align-items: center; justify-content: center;
                font-size: 4rem; border: 3px solid rgba(255,255,255,.1);
            }
            .hero-text { padding-bottom: .5rem; }
            .hero-genre {
                display: inline-block;
                background: var(--gold); color: var(--ink);
                font-size: .7rem; font-weight: 700; letter-spacing: .07em;
                text-transform: uppercase; padding: .2rem .7rem;
                border-radius: 20px; margin-bottom: .75rem;
            }
            .hero-title {
                font-family: 'Playfair Display', serif;
                font-size: clamp(1.6rem, 4vw, 2.4rem);
                font-weight: 700; color: #fff; line-height: 1.2;
                text-shadow: 0 2px 12px rgba(0,0,0,.4);
                margin-bottom: .4rem;
            }
            .hero-author {
                font-size: 1rem; color: var(--gold-lt);
                font-style: italic;
            }

            /* ── body layout ── */
            .show-body {
                max-width: 900px; margin: 0 auto;
                padding: 3.5rem 2rem 4rem; /* top padding clears the lifted cover */
                display: grid;
                grid-template-columns: 1fr 280px;
                gap: 2rem;
                align-items: start;
            }
            @media (max-width: 680px) {
                .show-body { grid-template-columns: 1fr; padding-top: 2.5rem; }
                .hero-cover-wrap { width: 110px; transform: translateY(28px); }
                .hero-cover-img, .hero-cover-ph { width: 110px; }
                .hero-cover-ph { height: 155px; }
                .show-topbar { padding: .85rem 1rem; }
                .hero-content { padding: 2rem 1rem 1.5rem; gap: 1rem; }
                .show-body { padding: 2.5rem 1rem 3rem; }
            }

            /* ── cards ── */
            .card {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: var(--r);
                box-shadow: var(--shadow-sm);
                overflow: hidden;
            }
            .card-section { padding: 1.5rem; }
            .card-section + .card-section { border-top: 1px solid var(--border); }
            .card-label {
                font-size: .7rem; font-weight: 700; letter-spacing: .09em;
                text-transform: uppercase; color: var(--muted); margin-bottom: .75rem;
            }

            /* Description */
            .book-desc {
                font-size: .9375rem; color: #3d3830; line-height: 1.75;
            }
            .book-desc.clamped {
                display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .read-more-btn {
                background: none; border: none; cursor: pointer;
                color: var(--gold); font-size: .825rem; font-weight: 600;
                padding: .4rem 0 0; display: block;
                font-family: 'DM Sans', sans-serif;
            }
            .read-more-btn:hover { color: var(--rust); }

            /* Meta grid */
            .meta-grid {
                display: grid; grid-template-columns: 1fr 1fr; gap: .85rem;
            }
            .meta-item {}
            .meta-item-label { font-size: .7rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); margin-bottom: .2rem; }
            .meta-item-value { font-size: .9rem; color: var(--ink); font-weight: 500; }
            .meta-item-value.mono { font-family: 'Courier New', monospace; font-size: .825rem; }

            /* Availability badge */
            .copies-badge {
                display: inline-flex; align-items: center; gap: .4rem;
                padding: .3rem .75rem; border-radius: 20px;
                font-size: .825rem; font-weight: 600;
            }
            .copies-badge.good  { background: #eef7ee; color: var(--sage);  border: 1px solid #b5d5b2; }
            .copies-badge.warn  { background: #fef8ec; color: #7a5c1a; border: 1px solid #e8c07a; }
            .copies-badge.none  { background: #faeae8; color: var(--rust);  border: 1px solid #deb0a8; }
            .copies-dot { width: 7px; height: 7px; border-radius: 50%; }
            .copies-badge.good .copies-dot  { background: var(--sage); }
            .copies-badge.warn .copies-dot  { background: #c9954a; }
            .copies-badge.none .copies-dot  { background: var(--rust); }

            /* Sidebar: actions card */
            .sidebar { display: flex; flex-direction: column; gap: 1.25rem; }

            .action-btn {
                display: flex; align-items: center; justify-content: center; gap: .5rem;
                width: 100%; padding: .75rem 1rem;
                border-radius: 8px; font-family: 'DM Sans', sans-serif;
                font-size: .9rem; font-weight: 600; border: none; cursor: pointer;
                text-decoration: none; transition: transform .15s, box-shadow .15s, background .15s;
            }
            .action-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.12); }
            .action-btn-read   { background: var(--gold); color: var(--ink); }
            .action-btn-read:hover { background: var(--gold-lt); }
            .action-btn-edit   { background: #fdf4e0; color: #7a5c1a; border: 1.5px solid #d4b87a; }
            .action-btn-edit:hover { background: #fbefd0; }
            .action-btn-del    { background: #faeae8; color: var(--rust); border: 1.5px solid #deb0a8; }
            .action-btn-del:hover { background: #f5d8d4; }

            /* Reading status card */
            .status-card { }
            .status-options { display: flex; flex-direction: column; gap: .5rem; margin-top: .5rem; }
            .status-radio-label {
                display: flex; align-items: center; gap: .65rem;
                padding: .6rem .85rem; border-radius: 8px; cursor: pointer;
                border: 1.5px solid var(--border); background: #faf8f5;
                font-size: .875rem; font-weight: 500; color: var(--ink);
                transition: border-color .15s, background .15s;
            }
            .status-radio-label:hover { border-color: var(--gold); background: #fff; }
            .status-radio-label input[type=radio] { display: none; }
            .status-radio-label.checked {
                border-color: var(--gold); background: #fdf8ef;
                color: var(--ink); font-weight: 600;
            }
            .status-icon { font-size: 1rem; }

            /* Social / favorites */
            .social-row {
                display: flex; align-items: center; gap: 1rem;
                padding: 1rem 1.5rem; background: #faf8f5;
                border-top: 1px solid var(--border);
            }
            .fav-big-btn {
                display: flex; align-items: center; gap: .5rem;
                background: none; border: 1.5px solid var(--border);
                padding: .5rem .9rem; border-radius: 8px; cursor: pointer;
                font-family: 'DM Sans', sans-serif; font-size: .875rem;
                font-weight: 600; color: var(--muted); transition: border-color .18s, color .18s, background .18s;
            }
            .fav-big-btn:hover { border-color: #e87a9a; color: #c0334d; background: #fff0f3; }
            .fav-big-btn.faved { border-color: #e87a9a; color: #c0334d; background: #fff0f3; }
            .fav-big-btn .heart { font-size: 1.1rem; }
            .stat-pill {
                display: flex; align-items: center; gap: .35rem;
                font-size: .8rem; color: var(--muted);
            }

            /* ── Rating display ── */
            .rating-display {
                display: flex; align-items: center; gap: .4rem;
                font-size: .85rem; color: var(--muted);
                margin-top: .25rem;
            }
            .rating-display .stars { color: var(--gold); font-size: .95rem; }
            .rating-display .no-ratings { font-style: italic; font-size: .8rem; }

            /* ── Rating widget (sidebar) ── */
            .rating-widget {}
            .rating-widget-label {
                font-size: .7rem; font-weight: 700; letter-spacing: .09em;
                text-transform: uppercase; color: var(--muted); margin-bottom: .6rem;
            }
            .rating-widget-current {
                font-size: .82rem; color: var(--muted); margin-bottom: .5rem;
            }
            .rating-widget-current strong { color: var(--gold); font-size: 1rem; }
            .star-btns { display: flex; gap: .25rem; }
            .star-btn {
                background: none; border: none; cursor: pointer;
                font-size: 1.4rem; padding: .1rem .15rem; line-height: 1;
                transition: transform .12s, opacity .12s;
                opacity: .3;
            }
            .star-btn:hover,
            .star-btn.active { opacity: 1; transform: scale(1.2); }

            /* ── Hero genre link ── */
            .hero-genre-link {
                display: inline-block;
                background: var(--gold); color: var(--ink);
                font-size: .7rem; font-weight: 700; letter-spacing: .07em;
                text-transform: uppercase; padding: .2rem .7rem;
                border-radius: 20px; margin-bottom: .75rem;
                text-decoration: none; transition: background .15s;
            }
            .hero-genre-link:hover { background: var(--gold-lt); }
        </style>

        <div class="show-topbar">
            <a href="{{ route('books.index') }}" class="show-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Library
            </a>
            <span class="show-topbar-title">Book Details</span>
        </div>
    </x-slot>

    <div class="show-root">

        {{-- ══════════ HERO ══════════ --}}
        <div class="show-hero">
            {{-- Blurred cover backdrop --}}
            @if($book->cover_image)
                <div class="hero-backdrop" style="background-image: url('{{ $book->cover_image }}')"></div>
            @else
                <div class="hero-backdrop-plain"></div>
            @endif
            <div class="hero-grain"></div>
            <div class="hero-bottom-fade"></div>

            <div class="hero-content" style="max-width:900px;margin:0 auto;width:100%">
                {{-- Lifted cover --}}
                <div class="hero-cover-wrap">
                    @if($book->cover_image)
                        <img src="{{ $book->cover_image }}"
                             alt="{{ $book->title }}" class="hero-cover-img">
                    @else
                        <div class="hero-cover-ph">📖</div>
                    @endif
                </div>

                {{-- Title block --}}
                <div class="hero-text">
                    @if($book->genre)
                        <a href="{{ route('genres.show', $book->genre) }}" class="hero-genre-link">{{ $book->genre }}</a>
                    @endif
                    <div class="hero-title">{{ $book->title }}</div>
                    <div class="hero-author">by {{ $book->author }}</div>
                    {{-- Average rating --}}
                    <div class="rating-display" style="margin-top:.5rem">
                        @if($book->ratings_count > 0)
                            <span class="stars">★</span>
                            <span style="color:#fff;font-weight:600">{{ number_format($book->ratings_avg_value, 1) }}</span>
                            <span style="color:rgba(255,255,255,.55)">({{ $book->ratings_count }} {{ Str::plural('rating', $book->ratings_count) }})</span>
                        @else
                            <span class="no-ratings" style="color:rgba(255,255,255,.45)">No ratings yet</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════════ BODY ══════════ --}}
        <div class="show-body">

            {{-- ── MAIN COLUMN ── --}}
            <div style="display:flex;flex-direction:column;gap:1.25rem">

                {{-- Description --}}
                @if($book->description)
                <div class="card">
                    <div class="card-section">
                        <div class="card-label">About this Book</div>
                        <p class="book-desc clamped" id="descText">{{ $book->description }}</p>
                        <button class="read-more-btn" id="readMoreBtn" onclick="toggleDesc()">Read more ↓</button>
                    </div>

                    {{-- Favorites + finished stats in same card --}}
                    @auth
                    <div class="social-row">
                        <form method="POST" action="{{ route('books.favorite.toggle', $book) }}">
                            @csrf
                            <button type="submit" class="fav-big-btn {{ $book->favorites->isNotEmpty() ? 'faved' : '' }}">
                                <span class="heart">{{ $book->favorites->isNotEmpty() ? '❤️' : '🤍' }}</span>
                                {{ $book->favorites->isNotEmpty() ? 'Favorited' : 'Add to Favorites' }}
                            </button>
                        </form>
                        <div class="stat-pill">
                            <span>❤️</span>
                            <strong>{{ $book->favorites_count }}</strong>
                            <span>favorites</span>
                        </div>
                        <div class="stat-pill">
                            <span>✅</span>
                            <strong>{{ $book->finished_count }}</strong>
                            <span>finished</span>
                        </div>
                    </div>
                    @endauth
                </div>
                @endif

                {{-- Book metadata --}}
                <div class="card">
                    <div class="card-section">
                        <div class="card-label">Book Information</div>
                        <div class="meta-grid">
                            <div class="meta-item">
                                <div class="meta-item-label">Author</div>
                                <div class="meta-item-value">{{ $book->author }}</div>
                            </div>
                            @if($book->published_year)
                            <div class="meta-item">
                                <div class="meta-item-label">Published</div>
                                <div class="meta-item-value">{{ $book->published_year }}</div>
                            </div>
                            @endif
                            @if($book->genre)
                            <div class="meta-item">
                                <div class="meta-item-label">Genre</div>
                                <div class="meta-item-value">
                                    <a href="{{ route('genres.show', $book->genre) }}"
                                       style="color:var(--gold);text-decoration:none;font-weight:600">{{ $book->genre }}</a>
                                </div>
                            </div>
                            @endif
                            @if($book->isbn)
                            <div class="meta-item">
                                <div class="meta-item-label">ISBN</div>
                                <div class="meta-item-value mono">{{ $book->isbn }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>{{-- /main column --}}

            {{-- ── SIDEBAR ── --}}
            <div class="sidebar">

                {{-- Primary actions --}}
                <div class="card">
                    <div class="card-section" style="display:flex;flex-direction:column;gap:.6rem">
                        <div class="card-label">Actions</div>
                        @if($book->read_link)
                            <a href="{{ $book->read_link }}" target="_blank" rel="noopener noreferrer"
                               class="action-btn action-btn-read">
                                📗 Read Book
                            </a>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('books.edit', $book) }}" class="action-btn action-btn-edit">
                                ✏️ Edit Book
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}"
                                  onsubmit="return confirm('Permanently delete this book?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn action-btn-del">
                                    🗑 Delete Book
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- Reading status --}}
                @auth
                <div class="card status-card">
                    <div class="card-section">
                        <div class="card-label">My Reading Status</div>
                        <form method="POST" action="{{ route('books.reading-status.update', $book) }}" id="statusForm">
                            @csrf
                            <input type="hidden" name="status" id="statusInput"
                                   value="{{ $book->readingStatuses->first()->status ?? 'none' }}">
                            <div class="status-options">
                                @php
                                    $currentStatus = $book->readingStatuses->first()->status ?? 'none';
                                    $statuses = [
                                        'none'             => ['icon' => '—',  'label' => 'No Status'],
                                        'want_to_read'     => ['icon' => '📌', 'label' => 'Want to Read'],
                                        'currently_reading'=> ['icon' => '📖', 'label' => 'Currently Reading'],
                                        'finished'         => ['icon' => '✅', 'label' => 'Finished'],
                                    ];
                                @endphp
                                @foreach($statuses as $val => $info)
                                    <label class="status-radio-label {{ $currentStatus === $val ? 'checked' : '' }}"
                                           onclick="pickStatus('{{ $val }}', this)">
                                        <span class="status-icon">{{ $info['icon'] }}</span>
                                        {{ $info['label'] }}
                                    </label>
                                @endforeach
                            </div>
                        </form>
                    </div>
                </div>
                @endauth

                {{-- Rating widget --}}
                @auth
                <div class="card">
                    <div class="card-section rating-widget">
                        <div class="rating-widget-label">My Rating</div>
                        @if($userRating)
                            <div class="rating-widget-current">
                                Your rating: <strong>{{ $userRating }} ★</strong>
                            </div>
                        @else
                            <div class="rating-widget-current">You haven't rated this book yet.</div>
                        @endif
                        <form method="POST" action="{{ route('books.rating.store', $book) }}" class="star-btns">
                            @csrf
                            @for($s = 1; $s <= 5; $s++)
                                <button type="submit" name="rating" value="{{ $s }}"
                                        class="star-btn {{ ($userRating ?? 0) >= $s ? 'active' : '' }}"
                                        title="{{ $s }} star{{ $s > 1 ? 's' : '' }}">★</button>
                            @endfor
                        </form>
                    </div>
                </div>
                @endauth

            </div>{{-- /sidebar --}}

        </div>{{-- /show-body --}}
    </div>{{-- /show-root --}}

    <script>
        // ── Expand/collapse description ──
        function toggleDesc() {
            const txt = document.getElementById('descText');
            const btn = document.getElementById('readMoreBtn');
            if (txt.classList.contains('clamped')) {
                txt.classList.remove('clamped');
                btn.textContent = 'Show less ↑';
            } else {
                txt.classList.add('clamped');
                btn.textContent = 'Read more ↓';
            }
        }
        // Hide "Read more" if text isn't actually clamped
        window.addEventListener('DOMContentLoaded', () => {
            const txt = document.getElementById('descText');
            const btn = document.getElementById('readMoreBtn');
            if (txt && btn && txt.scrollHeight <= txt.clientHeight + 2) {
                btn.style.display = 'none';
                txt.classList.remove('clamped');
            }
        });

        // ── Reading status click (submit on pick) ──
        function pickStatus(val, el) {
            document.querySelectorAll('.status-radio-label').forEach(l => l.classList.remove('checked'));
            el.classList.add('checked');
            document.getElementById('statusInput').value = val;
            document.getElementById('statusForm').submit();
        }
    </script>
</x-app-layout>
