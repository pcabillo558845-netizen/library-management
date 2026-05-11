<nav style="
    font-family: 'DM Sans', sans-serif;
    background: #1a1612;
    border-bottom: 1px solid #2e2820;
    position: sticky; top: 0; z-index: 50;
">
    <style>
        /* ── Nav links ── */
        .nav-link {
            display: inline-flex; align-items: center;
            font-size: .82rem; font-weight: 500; color: rgba(255,255,255,.5);
            text-decoration: none; padding: .2rem 0;
            border-bottom: 2px solid transparent;
            transition: color .15s, border-color .15s;
            white-space: nowrap;
        }
        .nav-link:hover  { color: #e8c07a; }
        .nav-link.active { color: #e8c07a; border-bottom-color: #c9954a; }

        /* ── Centre search ── */
        .nav-search-wrap {
            flex: 1; max-width: 480px;
            display: flex; align-items: center;
            background: rgba(255,255,255,.07);
            border: 1.5px solid rgba(255,255,255,.1);
            border-radius: 8px;
            overflow: hidden;
            transition: border-color .18s, box-shadow .18s;
        }
        .nav-search-wrap:focus-within {
            border-color: #c9954a;
            box-shadow: 0 0 0 3px rgba(201,149,74,.15);
        }
        .nav-search-select {
            background: rgba(255,255,255,.08);
            border: none; border-right: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.6);
            font-family: 'DM Sans', sans-serif; font-size: .78rem; font-weight: 500;
            padding: 0 .65rem; height: 36px; cursor: pointer; outline: none;
            appearance: none; -webkit-appearance: none;
            padding-right: 1.4rem;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='rgba(255,255,255,.4)' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right .45rem center;
        }
        .nav-search-select option { background: #1a1612; color: #fff; }
        .nav-search-input {
            flex: 1; background: none; border: none; outline: none;
            color: #fff; font-family: 'DM Sans', sans-serif; font-size: .875rem;
            padding: 0 .75rem; height: 36px;
        }
        .nav-search-input::placeholder { color: rgba(255,255,255,.3); }
        .nav-search-btn {
            background: none; border: none; cursor: pointer;
            color: rgba(255,255,255,.4); padding: 0 .75rem; height: 36px;
            display: flex; align-items: center;
            transition: color .15s;
        }
        .nav-search-btn:hover { color: #c9954a; }

        /* ── Profile dropdown ── */
        .nav-user-btn {
            display: inline-flex; align-items: center; gap: .45rem;
            background: none; border: 1.5px solid #2e2820; border-radius: 8px;
            padding: .4rem .75rem; cursor: pointer; color: rgba(255,255,255,.65);
            font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 500;
            transition: border-color .15s, color .15s; white-space: nowrap;
        }
        .nav-user-btn:hover { border-color: #c9954a; color: #e8c07a; }
        .nav-avatar {
            width: 26px; height: 26px; border-radius: 50%;
            background: linear-gradient(135deg, #c9954a, #e8c07a);
            color: #1a1612; font-size: .72rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .nav-dropdown { position: relative; }
        .nav-dropdown-menu {
            display: none; position: absolute; right: 0; top: calc(100% + .5rem);
            background: #fff; border: 1px solid #e0d8cc; border-radius: 10px;
            box-shadow: 0 8px 28px rgba(0,0,0,.18);
            min-width: 180px; overflow: hidden; z-index: 100;
        }
        .nav-dropdown-menu.show { display: block; }
        .nav-dropdown-item {
            display: block; padding: .65rem 1rem;
            font-size: .85rem; color: #3d3830; text-decoration: none;
            transition: background .13s;
        }
        .nav-dropdown-item:hover { background: #faf7f2; color: #1a1612; }
        .nav-dropdown-divider { border: none; border-top: 1px solid #e0d8cc; margin: .25rem 0; }
        .nav-dropdown-header { padding: .65rem 1rem .4rem; }
        .nav-dropdown-header-name  { font-size: .85rem; font-weight: 600; color: #1a1612; }
        .nav-dropdown-header-email { font-size: .75rem; color: #7a7065; margin-top: .1rem; }

        /* ── Mobile ── */
        .mob-menu { display: none; background: #111009; border-top: 1px solid #2e2820; }
        .mob-menu.open { display: block; }
        .mob-search-row {
            padding: .75rem 1.25rem;
            border-bottom: 1px solid #2e2820;
        }
        .mob-search-inner {
            display: flex; align-items: center;
            background: rgba(255,255,255,.07); border: 1.5px solid rgba(255,255,255,.1);
            border-radius: 8px; overflow: hidden;
        }
        .mob-search-inner:focus-within { border-color: #c9954a; }
        .mob-search-input {
            flex: 1; background: none; border: none; outline: none;
            color: #fff; font-family: 'DM Sans', sans-serif; font-size: .875rem;
            padding: .55rem .75rem;
        }
        .mob-search-input::placeholder { color: rgba(255,255,255,.3); }
        .mob-search-btn {
            background: none; border: none; cursor: pointer;
            color: rgba(255,255,255,.4); padding: 0 .75rem;
            display: flex; align-items: center;
        }
        .mob-link {
            display: block; padding: .7rem 1.25rem;
            font-size: .875rem; font-weight: 500; color: rgba(255,255,255,.55);
            text-decoration: none; border-left: 3px solid transparent;
            transition: color .14s, background .14s, border-color .14s;
        }
        .mob-link:hover  { color: #e8c07a; background: rgba(255,255,255,.03); }
        .mob-link.active { color: #e8c07a; border-left-color: #c9954a; background: rgba(201,149,74,.07); }
        .mob-user-section { border-top: 1px solid #2e2820; padding: .75rem 1.25rem 1rem; }
        .mob-user-name  { font-size: .85rem; font-weight: 600; color: rgba(255,255,255,.75); }
        .mob-user-email { font-size: .75rem; color: rgba(255,255,255,.35); margin-top: .1rem; }
        .mob-action {
            display: block; padding: .55rem 0;
            font-size: .85rem; color: rgba(255,255,255,.45); text-decoration: none;
            transition: color .14s;
        }
        .mob-action:hover { color: #e8c07a; }
        .hamburger-btn {
            background: none; border: none; cursor: pointer; padding: .4rem;
            color: rgba(255,255,255,.5); transition: color .15s;
        }
        .hamburger-btn:hover { color: #e8c07a; }
    </style>

    {{-- ══ DESKTOP BAR ══ --}}
    <div style="max-width:1200px;margin:0 auto;padding:0 1.5rem;display:flex;align-items:center;gap:1.25rem;height:56px">

        {{-- Logo --}}
        <a href="{{ route('books.index') }}" style="display:flex;align-items:center;gap:.5rem;text-decoration:none;flex-shrink:0">
            <span style="font-size:1.25rem">📚</span>
            <span style="font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:#e8c07a;letter-spacing:-.3px">LibraryMS</span>
        </a>

        {{-- Nav links --}}
        <div id="navLinks" style="display:flex;align-items:center;gap:1.25rem;flex-shrink:0">
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.activity.index') }}"
                   class="nav-link {{ request()->routeIs('admin.activity.*') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    Users
                </a>
            @endif
            <a href="{{ route('books.index') }}"
               class="nav-link {{ request()->routeIs('books.index') ? 'active' : '' }}">
                Library
            </a>
            <a href="{{ route('profile.activity') }}"
               class="nav-link {{ request()->routeIs('profile.activity') ? 'active' : '' }}">
                My Activity
            </a>
        </div>

        {{-- ── Centre search ── --}}
        <form method="GET" action="{{ route('books.index') }}" id="navSearchForm"
              style="flex:1;display:flex;justify-content:center">
            <div class="nav-search-wrap">
                <select class="nav-search-select" name="_scope" onchange="updateSearchAction(this)">
                    <option value="books">All</option>
                    <option value="books" {{ request()->routeIs('books.*') ? 'selected' : '' }}>Books</option>
                    <option value="genres" {{ request()->routeIs('genres.*') ? 'selected' : '' }}>Genre</option>
                </select>
                <input class="nav-search-input" type="text" name="search"
                       value="{{ request()->routeIs('books.*') ? request('search') : '' }}"
                       placeholder="Search titles, authors, genres…">
                <button type="submit" class="nav-search-btn" aria-label="Search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </button>
            </div>
        </form>

        {{-- ── Profile dropdown ── --}}
        <div class="nav-dropdown" id="navDropdown" style="flex-shrink:0">
            <button class="nav-user-btn" onclick="toggleDropdown()" id="dropdownTrigger">
                <div class="nav-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <span style="max-width:110px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ Auth::user()->name }}</span>
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="opacity:.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>

            <div class="nav-dropdown-menu" id="dropdownMenu">
                <div class="nav-dropdown-header">
                    <div class="nav-dropdown-header-name">{{ Auth::user()->name }}</div>
                    <div class="nav-dropdown-header-email">{{ Auth::user()->email }}</div>
                </div>
                <hr class="nav-dropdown-divider">
                <a href="{{ route('profile.edit') }}" class="nav-dropdown-item">⚙️ &nbsp;Profile Settings</a>
                <a href="{{ route('profile.activity') }}" class="nav-dropdown-item">❤️ &nbsp;My Activity</a>
                <hr class="nav-dropdown-divider">
                <form method="POST" action="{{ route('logout') }}" style="display:contents">
                    @csrf
                    <button type="submit" class="nav-dropdown-item"
                            style="width:100%;text-align:left;background:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif">
                        🚪 &nbsp;Log Out
                    </button>
                </form>
            </div>
        </div>

        {{-- Hamburger --}}
        <button class="hamburger-btn" id="hamburger" onclick="toggleMobile()" style="display:none;flex-shrink:0">
            <svg id="iconMenu"  width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            <svg id="iconClose" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    {{-- ══ MOBILE MENU ══ --}}
    <div class="mob-menu" id="mobileMenu">

        {{-- Mobile search --}}
        <div class="mob-search-row">
            <form method="GET" action="{{ route('books.index') }}">
                <div class="mob-search-inner">
                    <input class="mob-search-input" type="text" name="search"
                           value="{{ request('search') }}" placeholder="Search books…">
                    <button type="submit" class="mob-search-btn" aria-label="Search">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.activity.index') }}" class="mob-link {{ request()->routeIs('admin.activity.*') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.users.index') }}"    class="mob-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
        @endif
        <a href="{{ route('books.index') }}"      class="mob-link {{ request()->routeIs('books.index') ? 'active' : '' }}">Library</a>
        <a href="{{ route('profile.activity') }}" class="mob-link {{ request()->routeIs('profile.activity') ? 'active' : '' }}">My Activity</a>

        <div class="mob-user-section">
            <div class="mob-user-name">{{ Auth::user()->name }}</div>
            <div class="mob-user-email">{{ Auth::user()->email }}</div>
            <div style="margin-top:.75rem;display:flex;flex-direction:column;gap:.1rem">
                <a href="{{ route('profile.edit') }}" class="mob-action">⚙️ Profile Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mob-action"
                            style="background:none;border:none;cursor:pointer;padding:.55rem 0;font-family:'DM Sans',sans-serif;font-size:.85rem;color:rgba(255,255,255,.45)">
                        🚪 Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ── Responsive ──
        (function () {
            const ham   = document.getElementById('hamburger');
            const drop  = document.getElementById('navDropdown');
            const links = document.getElementById('navLinks');
            const form  = document.getElementById('navSearchForm');
            function check() {
                const mobile = window.innerWidth < 768;
                if (ham)   ham.style.display   = mobile ? 'flex'  : 'none';
                if (drop)  drop.style.display  = mobile ? 'none'  : 'flex';
                if (links) links.style.display = mobile ? 'none'  : 'flex';
                if (form)  form.style.display  = mobile ? 'none'  : 'flex';
            }
            check();
            window.addEventListener('resize', check);
        })();

        // ── Dropdown ──
        function toggleDropdown() {
            document.getElementById('dropdownMenu').classList.toggle('show');
        }
        document.addEventListener('click', function (e) {
            const d = document.getElementById('navDropdown');
            if (d && !d.contains(e.target)) {
                document.getElementById('dropdownMenu').classList.remove('show');
            }
        });

        // ── Mobile menu ──
        function toggleMobile() {
            const menu  = document.getElementById('mobileMenu');
            const iMenu = document.getElementById('iconMenu');
            const iX    = document.getElementById('iconClose');
            const open  = menu.classList.toggle('open');
            iMenu.style.display = open ? 'none'  : 'block';
            iX.style.display    = open ? 'block' : 'none';
        }

        // ── Search scope: redirect to genres page if "Genre" selected ──
        function updateSearchAction(sel) {
            const form = document.getElementById('navSearchForm');
            if (sel.value === 'genres') {
                form.setAttribute('data-genre-search', '1');
            } else {
                form.removeAttribute('data-genre-search');
            }
        }
        document.getElementById('navSearchForm').addEventListener('submit', function (e) {
            if (this.getAttribute('data-genre-search')) {
                e.preventDefault();
                const q = this.querySelector('input[name=search]').value.trim();
                if (q) window.location = '{{ url("/genres") }}/' + encodeURIComponent(q);
            }
        });
    </script>
</nav>
