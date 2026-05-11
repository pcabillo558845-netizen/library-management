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
                --sidebar-w: 240px;
            }

            .adm-root { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--ink); min-height: 100vh; }

            /* topbar */
            .adm-topbar {
                background: var(--ink); padding: 1rem 2rem;
                display: flex; align-items: center; justify-content: space-between;
            }
            .adm-topbar-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--gold-lt); display: flex; align-items: center; gap: .5rem; }
            .adm-badge {
                font-size: .65rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
                background: var(--gold); color: var(--ink); padding: .15rem .55rem; border-radius: 20px;
            }

            /* layout */
            .adm-layout { display: flex; height: calc(100vh - 56px); overflow: hidden; }

            /* ── sidebar ── */
            .adm-sidebar {
                width: var(--sidebar-w); flex-shrink: 0;
                background: #fff; border-right: 1px solid var(--border);
                display: flex; flex-direction: column; overflow: hidden;
            }
            .sidebar-head {
                padding: .9rem 1rem .7rem;
                border-bottom: 1px solid var(--border);
                background: var(--parchment);
            }
            .sidebar-head-label {
                font-size: .65rem; font-weight: 700; letter-spacing: .09em;
                text-transform: uppercase; color: var(--muted); margin-bottom: .5rem;
            }
            .sidebar-search {
                width: 100%; padding: .45rem .7rem;
                border: 1.5px solid var(--border); border-radius: 7px;
                font-family: 'DM Sans', sans-serif; font-size: .8rem;
                color: var(--ink); background: #fff; outline: none;
                transition: border-color .15s;
            }
            .sidebar-search:focus { border-color: var(--gold); }
            .sidebar-search::placeholder { color: #b0a898; }

            .sidebar-list { flex: 1; overflow-y: auto; }
            .sidebar-list::-webkit-scrollbar { width: 4px; }
            .sidebar-list::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

            .user-item {
                display: flex; align-items: center; gap: .65rem;
                padding: .7rem 1rem; text-decoration: none;
                border-bottom: 1px solid #f5f2ee;
                transition: background .14s;
            }
            .user-item:hover { background: var(--parchment); }
            .user-item.active { background: #fdf8ef; border-left: 3px solid var(--gold); padding-left: calc(1rem - 3px); }
            .user-avatar {
                width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
                background: linear-gradient(135deg, var(--gold), var(--gold-lt));
                color: var(--ink); font-size: .78rem; font-weight: 700;
                display: flex; align-items: center; justify-content: center;
            }
            .user-item.active .user-avatar { background: var(--ink); color: var(--gold-lt); }
            .user-info { flex: 1; min-width: 0; }
            .user-name { font-size: .82rem; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
            .user-role { font-size: .68rem; color: var(--muted); }
            .user-item.active .user-name { color: var(--ink); }

            /* ── main panel ── */
            .adm-main { flex: 1; overflow-y: auto; }
            .adm-main::-webkit-scrollbar { width: 5px; }
            .adm-main::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

            /* empty state */
            .adm-empty {
                height: 100%; display: flex; flex-direction: column;
                align-items: center; justify-content: center; gap: .75rem;
                color: var(--muted); text-align: center; padding: 2rem;
            }
            .adm-empty-icon { font-size: 2.5rem; opacity: .4; }
            .adm-empty-text { font-size: .9rem; }

            /* user hero */
            .user-hero {
                background: var(--ink); padding: 1.25rem 2rem;
                display: flex; align-items: center; gap: 1rem;
            }
            .user-hero-avatar {
                width: 48px; height: 48px; border-radius: 50%; flex-shrink: 0;
                background: linear-gradient(135deg, var(--gold), var(--gold-lt));
                color: var(--ink); font-size: 1.2rem; font-weight: 700;
                display: flex; align-items: center; justify-content: center;
                border: 2px solid rgba(255,255,255,.15);
            }
            .user-hero-name { font-family: 'Playfair Display', serif; font-size: 1.15rem; color: #fff; font-weight: 700; }
            .user-hero-email { font-size: .8rem; color: rgba(255,255,255,.5); margin-top: .1rem; }
            .user-hero-stats { margin-left: auto; display: flex; gap: 1.5rem; }
            .hero-stat { text-align: center; }
            .hero-stat-num { font-size: 1.3rem; font-weight: 700; color: var(--gold-lt); font-family: 'Playfair Display', serif; }
            .hero-stat-label { font-size: .65rem; text-transform: uppercase; letter-spacing: .07em; color: rgba(255,255,255,.4); }

            /* content */
            .adm-content { padding: 1.75rem 2rem 3rem; display: flex; flex-direction: column; gap: 2rem; }

            /* section */
            .adm-section {}
            .adm-section-head { display: flex; align-items: center; gap: .65rem; margin-bottom: .9rem; }
            .adm-section-icon { font-size: 1rem; }
            .adm-section-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--ink); }
            .adm-section-count {
                font-size: .68rem; font-weight: 700; background: var(--parchment);
                border: 1px solid var(--border); color: var(--muted);
                padding: .12rem .5rem; border-radius: 20px;
            }

            /* group label */
            .group-label {
                display: inline-flex; align-items: center; gap: .35rem;
                font-size: .68rem; font-weight: 700; letter-spacing: .06em;
                text-transform: uppercase; padding: .2rem .65rem;
                border-radius: 20px; margin-bottom: .65rem;
            }
            .group-label.want    { background: #fdf8ec; color: #7a5c1a;     border: 1px solid #e8c07a; }
            .group-label.reading { background: #eef3fb; color: #2c4a7a;     border: 1px solid #a8c0e8; }
            .group-label.done    { background: #eef7ee; color: var(--sage);  border: 1px solid #b5d5b2; }

            /* book grid */
            .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: .85rem; }

            .bk {
                background: #fff; border: 1px solid var(--border); border-radius: 8px;
                overflow: hidden; display: flex; flex-direction: column;
                transition: transform .17s, box-shadow .17s;
            }
            .bk:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(26,22,18,.12); }
            .bk-thumb { display: block; }
            .bk-thumb img { width: 100%; height: 160px; object-fit: cover; display: block; }
            .bk-thumb-ph {
                width: 100%; height: 160px;
                background: linear-gradient(135deg, #e8e0d0, #d4c9b5);
                display: flex; align-items: center; justify-content: center; font-size: 2.2rem;
            }
            .bk-body { padding: .6rem .7rem .7rem; }
            .bk-title { font-size: .78rem; font-weight: 600; color: var(--ink); overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.3; }
            .bk-author { font-size: .68rem; color: var(--muted); margin-top: .1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

            /* divider */
            .adm-divider { border: none; border-top: 1px solid var(--border); }

            /* empty section */
            .section-empty {
                padding: 1.5rem; text-align: center; font-size: .8rem;
                color: var(--muted); background: #fff;
                border: 1px solid var(--border); border-radius: var(--r);
            }

            @media (max-width: 700px) {
                .adm-layout { flex-direction: column; height: auto; overflow: visible; }
                .adm-sidebar { width: 100%; height: auto; border-right: none; border-bottom: 1px solid var(--border); }
                .sidebar-list { max-height: 220px; }
                .user-hero-stats { display: none; }
                .adm-content { padding: 1.25rem 1rem 2rem; }
            }
        </style>

        <div class="adm-topbar">
            <div class="adm-topbar-title">
                👥 User Activity
                <span class="adm-badge">Admin</span>
            </div>
        </div>
    </x-slot>

    <div class="adm-root">
        <div class="adm-layout">

            {{-- ── SIDEBAR ── --}}
            <aside class="adm-sidebar">
                <div class="sidebar-head">
                    <div class="sidebar-head-label">{{ $users->count() }} Users</div>
                    <input type="text" class="sidebar-search" placeholder="Filter users…"
                           oninput="filterUsers(this.value)">
                </div>
                <div class="sidebar-list" id="userList">
                    @foreach($users as $user)
                        <a href="{{ route('admin.activity.show', $user) }}"
                           class="user-item {{ isset($selectedUser) && $selectedUser->id === $user->id ? 'active' : '' }}"
                           data-name="{{ strtolower($user->name) }}">
                            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <div class="user-info">
                                <div class="user-name">{{ $user->name }}</div>
                                <div class="user-role">{{ $user->isAdmin() ? 'Admin' : 'Member' }}</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>

            {{-- ── MAIN PANEL ── --}}
            <main class="adm-main">

                {{-- ── Stats Overview (always visible) ── --}}
                <div style="padding:1.75rem 2rem 0">
                        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;margin-bottom:2rem">
                            @php
                                $cards = [
                                    ['icon'=>'📚','label'=>'Total Books',    'value'=>$stats['totalBooks']],
                                    ['icon'=>'👥','label'=>'Total Users',    'value'=>$stats['totalUsers']],
                                    ['icon'=>'❤️','label'=>'Total Favorites','value'=>$stats['totalFavorites']],
                                    ['icon'=>'✅','label'=>'Books Finished', 'value'=>$stats['totalFinished']],
                                ];
                            @endphp
                            @foreach($cards as $card)
                                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r);padding:1.1rem 1.25rem;display:flex;flex-direction:column;gap:.35rem">
                                    <span style="font-size:1.4rem">{{ $card['icon'] }}</span>
                                    <span style="font-family:'Playfair Display',serif;font-size:1.8rem;font-weight:700;color:var(--ink);line-height:1">{{ $card['value'] }}</span>
                                    <span style="font-size:.72rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)">{{ $card['label'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2rem">
                            {{-- Most Favorited --}}
                            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden">
                                <div style="padding:.85rem 1.1rem;border-bottom:1px solid var(--border);background:var(--parchment);font-size:.7rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted)">
                                    ❤️ Most Favorited
                                </div>
                                @forelse($stats['topFavorited'] as $book)
                                    <a href="{{ route('books.show', $book) }}" style="display:flex;align-items:center;gap:.75rem;padding:.65rem 1.1rem;border-bottom:1px solid #f5f2ee;text-decoration:none;transition:background .13s" onmouseover="this.style.background='var(--parchment)'" onmouseout="this.style.background=''">
                                        @if($book->cover_image)
                                            <img src="{{ $book->cover_image }}" style="width:32px;height:44px;object-fit:cover;border-radius:3px;flex-shrink:0">
                                        @else
                                            <div style="width:32px;height:44px;background:#e8e0d0;border-radius:3px;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0">📖</div>
                                        @endif
                                        <div style="flex:1;min-width:0">
                                            <div style="font-size:.82rem;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $book->title }}</div>
                                            <div style="font-size:.7rem;color:var(--muted)">{{ $book->author }}</div>
                                        </div>
                                        <span style="font-size:.75rem;font-weight:700;color:#c0334d;flex-shrink:0">❤️ {{ $book->favorites_count }}</span>
                                    </a>
                                @empty
                                    <div style="padding:1.25rem;text-align:center;font-size:.8rem;color:var(--muted)">No data yet.</div>
                                @endforelse
                            </div>

                            {{-- Most Read --}}
                            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden">
                                <div style="padding:.85rem 1.1rem;border-bottom:1px solid var(--border);background:var(--parchment);font-size:.7rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted)">
                                    ✅ Most Finished
                                </div>
                                @forelse($stats['topRead'] as $book)
                                    <a href="{{ route('books.show', $book) }}" style="display:flex;align-items:center;gap:.75rem;padding:.65rem 1.1rem;border-bottom:1px solid #f5f2ee;text-decoration:none;transition:background .13s" onmouseover="this.style.background='var(--parchment)'" onmouseout="this.style.background=''">
                                        @if($book->cover_image)
                                            <img src="{{ $book->cover_image }}" style="width:32px;height:44px;object-fit:cover;border-radius:3px;flex-shrink:0">
                                        @else
                                            <div style="width:32px;height:44px;background:#e8e0d0;border-radius:3px;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0">📖</div>
                                        @endif
                                        <div style="flex:1;min-width:0">
                                            <div style="font-size:.82rem;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $book->title }}</div>
                                            <div style="font-size:.7rem;color:var(--muted)">{{ $book->author }}</div>
                                        </div>
                                        <span style="font-size:.75rem;font-weight:700;color:var(--sage);flex-shrink:0">✅ {{ $book->finished_count }}</span>
                                    </a>
                                @empty
                                    <div style="padding:1.25rem;text-align:center;font-size:.8rem;color:var(--muted)">No data yet.</div>
                                @endforelse
                            </div>
                        </div>

                        {{-- Recent Activity --}}
                        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden;margin-bottom:2rem">
                            <div style="padding:.85rem 1.1rem;border-bottom:1px solid var(--border);background:var(--parchment);font-size:.7rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted)">
                                🕐 Recent Reading Activity
                            </div>
                            @forelse($stats['recentActivity'] as $entry)
                                @php
                                    $statusMeta = [
                                        'want_to_read'      => ['label'=>'Want to Read',      'color'=>'#7a5c1a','bg'=>'#fdf8ec'],
                                        'currently_reading' => ['label'=>'Currently Reading', 'color'=>'#2c4a7a','bg'=>'#eef3fb'],
                                        'finished'          => ['label'=>'Finished',           'color'=>'var(--sage)','bg'=>'#eef7ee'],
                                    ];
                                    $sm = $statusMeta[$entry->status] ?? ['label'=>$entry->status,'color'=>'var(--muted)','bg'=>'#f5f2ee'];
                                @endphp
                                <div style="display:flex;align-items:center;gap:.85rem;padding:.65rem 1.1rem;border-bottom:1px solid #f5f2ee">
                                    <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-lt));color:var(--ink);font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        {{ strtoupper(substr($entry->user->name, 0, 1)) }}
                                    </div>
                                    <div style="flex:1;min-width:0">
                                        <span style="font-size:.82rem;font-weight:600;color:var(--ink)">{{ $entry->user->name }}</span>
                                        <span style="font-size:.8rem;color:var(--muted)"> marked </span>
                                        <span style="font-size:.82rem;font-weight:600;color:var(--ink)">{{ $entry->book->title }}</span>
                                    </div>
                                    <span style="font-size:.7rem;font-weight:600;padding:.15rem .55rem;border-radius:20px;background:{{ $sm['bg'] }};color:{{ $sm['color'] }};flex-shrink:0">
                                        {{ $sm['label'] }}
                                    </span>
                                    <span style="font-size:.7rem;color:var(--muted);flex-shrink:0;white-space:nowrap">{{ $entry->updated_at->diffForHumans() }}</span>
                                </div>
                            @empty
                                <div style="padding:1.25rem;text-align:center;font-size:.8rem;color:var(--muted)">No activity yet.</div>
                            @endforelse
                        </div>
                    </div>
                @if(isset($selectedUser))
                    <div style="border-top:2px solid var(--border)">
                    {{-- User hero --}}
                    <div class="user-hero">
                        <div class="user-hero-avatar">{{ strtoupper(substr($selectedUser->name, 0, 1)) }}</div>
                        <div>
                            <div class="user-hero-name">{{ $selectedUser->name }}</div>
                            <div class="user-hero-email">{{ $selectedUser->email }}</div>
                        </div>
                        <div class="user-hero-stats">
                            <div class="hero-stat">
                                <div class="hero-stat-num">{{ $favorites->count() }}</div>
                                <div class="hero-stat-label">Favorites</div>
                            </div>
                            <div class="hero-stat">
                                <div class="hero-stat-num">{{ $grouped->flatten()->count() }}</div>
                                <div class="hero-stat-label">Tracked</div>
                            </div>
                            @if($grouped->has('finished'))
                            <div class="hero-stat">
                                <div class="hero-stat-num">{{ count($grouped['finished']) }}</div>
                                <div class="hero-stat-label">Finished</div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="adm-content">

                        {{-- Favorites --}}
                        <section class="adm-section">
                            <div class="adm-section-head">
                                <span class="adm-section-icon">❤️</span>
                                <span class="adm-section-title">Favorites</span>
                                @if($favorites->isNotEmpty())
                                    <span class="adm-section-count">{{ $favorites->count() }}</span>
                                @endif
                            </div>
                            @if($favorites->isEmpty())
                                <div class="section-empty">No favorites yet.</div>
                            @else
                                <div class="book-grid">
                                    @foreach($favorites as $favorite)
                                        <a href="{{ route('books.show', $favorite->book) }}" class="bk">
                                            <div class="bk-thumb">
                                                @if($favorite->book->cover_image)
                                                    <img src="{{ $favorite->book->cover_image }}" alt="{{ $favorite->book->title }}">
                                                @else
                                                    <div class="bk-thumb-ph">📖</div>
                                                @endif
                                            </div>
                                            <div class="bk-body">
                                                <div class="bk-title">{{ $favorite->book->title }}</div>
                                                <div class="bk-author">{{ $favorite->book->author }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <hr class="adm-divider">

                        {{-- Reading History --}}
                        <section class="adm-section">
                            <div class="adm-section-head">
                                <span class="adm-section-icon">📚</span>
                                <span class="adm-section-title">Reading History</span>
                                @if($grouped->isNotEmpty())
                                    <span class="adm-section-count">{{ $grouped->flatten()->count() }}</span>
                                @endif
                            </div>
                            @if($grouped->isEmpty())
                                <div class="section-empty">No reading history yet.</div>
                            @else
                                @php
                                    $groups = [
                                        'currently_reading' => ['icon'=>'📖','label'=>'Currently Reading','class'=>'reading'],
                                        'want_to_read'      => ['icon'=>'📌','label'=>'Want to Read',      'class'=>'want'],
                                        'finished'          => ['icon'=>'✅','label'=>'Finished',           'class'=>'done'],
                                    ];
                                @endphp
                                <div style="display:flex;flex-direction:column;gap:1.5rem">
                                    @foreach($groups as $key => $meta)
                                        @if($grouped->has($key))
                                            <div>
                                                <span class="group-label {{ $meta['class'] }}">
                                                    {{ $meta['icon'] }} {{ $meta['label'] }} · {{ count($grouped[$key]) }}
                                                </span>
                                                <div class="book-grid">
                                                    @foreach($grouped[$key] as $entry)
                                                        <a href="{{ route('books.show', $entry->book) }}" class="bk">
                                                            <div class="bk-thumb">
                                                                @if($entry->book->cover_image)
                                                                    <img src="{{ $entry->book->cover_image }}" alt="{{ $entry->book->title }}">
                                                                @else
                                                                    <div class="bk-thumb-ph">📖</div>
                                                                @endif
                                                            </div>
                                                            <div class="bk-body">
                                                                <div class="bk-title">{{ $entry->book->title }}</div>
                                                                <div class="bk-author">{{ $entry->book->author }}</div>
                                                            </div>
                                                        </a>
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
                @endif
            </main>

        </div>
    </div>

    <script>
        function filterUsers(q) {
            const term = q.toLowerCase().trim();
            document.querySelectorAll('#userList .user-item').forEach(el => {
                el.style.display = el.dataset.name.includes(term) ? '' : 'none';
            });
        }
    </script>
</x-app-layout>