<x-app-layout>
    <x-slot name="header">
        <style>
            :root {
                --ink:      #1a1612;
                --cream:    #faf7f2;
                --parchment:#f5f0e8;
                --gold:     #c9954a;
                --gold-lt:  #e8c07a;
                --muted:    #7a7065;
                --border:   #e0d8cc;
                --sage:     #4a6741;
                --rust:     #8b3a2a;
                --r:        10px;
            }

            .act-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); min-height: 100vh; }

            /* topbar */
            .act-topbar {
                background: var(--ink); padding: 1rem 2rem;
                display: flex; align-items: center; justify-content: space-between;
            }
            .act-topbar-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--gold-lt); }
            .act-back {
                display: inline-flex; align-items: center; gap: .35rem;
                color: rgba(255,255,255,.55); font-size: .8rem; text-decoration: none;
                transition: color .15s;
            }
            .act-back:hover { color: var(--gold-lt); }

            /* summary strip */
            .act-strip {
                background: var(--parchment); border-bottom: 1px solid var(--border);
                padding: .7rem 2rem; display: flex; gap: 2rem; flex-wrap: wrap;
            }
            .strip-stat { font-size: .8rem; color: var(--muted); }
            .strip-stat strong { color: var(--ink); font-weight: 600; }

            /* page body */
            .act-body { max-width: 1100px; margin: 0 auto; padding: 2rem; display: flex; flex-direction: column; gap: 2.5rem; }

            /* section */
            .act-section {}
            .section-head { display: flex; align-items: center; gap: .75rem; margin-bottom: 1rem; }
            .section-icon { font-size: 1.1rem; }
            .section-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 700; color: var(--ink); }
            .section-count {
                font-size: .72rem; font-weight: 700; letter-spacing: .05em;
                background: var(--parchment); border: 1px solid var(--border);
                color: var(--muted); padding: .15rem .55rem; border-radius: 20px;
            }

            /* status group label */
            .group-label {
                display: inline-flex; align-items: center; gap: .4rem;
                font-size: .72rem; font-weight: 700; letter-spacing: .06em;
                text-transform: uppercase; padding: .25rem .75rem;
                border-radius: 20px; margin-bottom: .75rem;
            }
            .group-label.want    { background: #fdf8ec; color: #7a5c1a; border: 1px solid #e8c07a; }
            .group-label.reading { background: #eef3fb; color: #2c4a7a; border: 1px solid #a8c0e8; }
            .group-label.done    { background: #eef7ee; color: var(--sage); border: 1px solid #b5d5b2; }

            /* book grid */
            .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 1rem; }

            /* book card */
            .bk {
                background: #fff; border: 1px solid var(--border); border-radius: var(--r);
                overflow: hidden; display: flex; flex-direction: column;
                transition: transform .18s, box-shadow .18s;
            }
            .bk:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(26,22,18,.13); }
            .bk-thumb { position: relative; display: block; }
            .bk-thumb img { width: 100%; height: 180px; object-fit: cover; display: block; }
            .bk-thumb-ph {
                width: 100%; height: 180px;
                background: linear-gradient(135deg, #e8e0d0, #d4c9b5);
                display: flex; align-items: center; justify-content: center; font-size: 2.5rem;
            }
            .bk-body { padding: .7rem .8rem .8rem; flex: 1; display: flex; flex-direction: column; gap: .2rem; }
            .bk-title { font-size: .82rem; font-weight: 600; color: var(--ink); overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.35; }
            .bk-author { font-size: .72rem; color: var(--muted); }
            .bk-link {
                margin-top: auto; padding-top: .5rem;
                font-size: .72rem; font-weight: 600; color: var(--gold);
                text-decoration: none; display: inline-flex; align-items: center; gap: .2rem;
            }
            .bk-link:hover { color: var(--rust); }

            /* empty state */
            .empty {
                padding: 2.5rem 1.5rem; text-align: center;
                background: #fff; border: 1px solid var(--border); border-radius: var(--r);
                color: var(--muted); font-size: .875rem;
            }
            .empty a { color: var(--gold); text-decoration: none; font-weight: 600; }
            .empty a:hover { text-decoration: underline; }

            /* divider */
            .act-divider { border: none; border-top: 1px solid var(--border); }

            @media (max-width: 600px) {
                .act-topbar, .act-strip, .act-body { padding-left: 1rem; padding-right: 1rem; }
                .book-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); }
            }
        </style>

        <div class="act-topbar">
            <span class="act-topbar-title">My Activity</span>
            <a href="{{ route('books.index') }}" class="act-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                Back to Library
            </a>
        </div>
    </x-slot>

    <div class="act-root">

        {{-- summary strip --}}
        <div class="act-strip">
            <span class="strip-stat">❤️ <strong>{{ $favorites->count() }}</strong> favorite{{ $favorites->count() === 1 ? '' : 's' }}</span>
            <span class="strip-stat">📚 <strong>{{ $grouped->flatten()->count() }}</strong> books tracked</span>
            @if($grouped->has('finished'))
                <span class="strip-stat">✅ <strong>{{ count($grouped['finished']) }}</strong> finished</span>
            @endif
            @if($grouped->has('currently_reading'))
                <span class="strip-stat">📖 <strong>{{ count($grouped['currently_reading']) }}</strong> in progress</span>
            @endif
        </div>

        <div class="act-body">

            {{-- ── FAVORITES ── --}}
            <section class="act-section">
                <div class="section-head">
                    <span class="section-icon">❤️</span>
                    <span class="section-title">Favorites</span>
                    @if($favorites->isNotEmpty())
                        <span class="section-count">{{ $favorites->count() }}</span>
                    @endif
                </div>

                @if($favorites->isEmpty())
                    <div class="empty">
                        No favorites yet. <a href="{{ route('books.index') }}">Browse the library</a> to add some.
                    </div>
                @else
                    <div class="book-grid">
                        @foreach($favorites as $favorite)
                            <div class="bk">
                                <a href="{{ route('books.show', $favorite->book) }}" class="bk-thumb">
                                    @if($favorite->book->cover_image)
                                        <img src="{{ $favorite->book->cover_image }}" alt="{{ $favorite->book->title }}">
                                    @else
                                        <div class="bk-thumb-ph">📖</div>
                                    @endif
                                </a>
                                <div class="bk-body">
                                    <div class="bk-title">{{ $favorite->book->title }}</div>
                                    <div class="bk-author">{{ $favorite->book->author }}</div>
                                    <a href="{{ route('books.show', $favorite->book) }}" class="bk-link">View →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <hr class="act-divider">

            {{-- ── READING HISTORY ── --}}
            <section class="act-section">
                <div class="section-head">
                    <span class="section-icon">📚</span>
                    <span class="section-title">Reading History</span>
                    @if($grouped->isNotEmpty())
                        <span class="section-count">{{ $grouped->flatten()->count() }}</span>
                    @endif
                </div>

                @if($grouped->isEmpty())
                    <div class="empty">
                        No books tracked yet. <a href="{{ route('books.index') }}">Start reading</a>.
                    </div>
                @else
                    @php
                        $groups = [
                            'currently_reading' => ['icon' => '📖', 'label' => 'Currently Reading', 'class' => 'reading'],
                            'want_to_read'      => ['icon' => '📌', 'label' => 'Want to Read',      'class' => 'want'],
                            'finished'          => ['icon' => '✅', 'label' => 'Finished',           'class' => 'done'],
                        ];
                    @endphp

                    <div style="display:flex;flex-direction:column;gap:1.75rem">
                        @foreach($groups as $key => $meta)
                            @if($grouped->has($key))
                                <div>
                                    <span class="group-label {{ $meta['class'] }}">
                                        {{ $meta['icon'] }} {{ $meta['label'] }} · {{ count($grouped[$key]) }}
                                    </span>
                                    <div class="book-grid">
                                        @foreach($grouped[$key] as $entry)
                                            <div class="bk">
                                                <a href="{{ route('books.show', $entry->book) }}" class="bk-thumb">
                                                    @if($entry->book->cover_image)
                                                        <img src="{{ $entry->book->cover_image }}" alt="{{ $entry->book->title }}">
                                                    @else
                                                        <div class="bk-thumb-ph">📖</div>
                                                    @endif
                                                </a>
                                                <div class="bk-body">
                                                    <div class="bk-title">{{ $entry->book->title }}</div>
                                                    <div class="bk-author">{{ $entry->book->author }}</div>
                                                    <a href="{{ route('books.show', $entry->book) }}" class="bk-link">View →</a>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>