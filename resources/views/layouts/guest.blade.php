<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LibraryMS') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink:       #1a1612;
            --parchment: #f5f0e8;
            --cream:     #faf7f2;
            --gold:      #c9954a;
            --gold-lt:   #e8c07a;
            --muted:     #7a7065;
            --border:    #e0d8cc;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Left panel (decorative) ── */
        .auth-left {
            display: none;
            flex: 1;
            background: linear-gradient(160deg, #2a2018 0%, var(--ink) 60%);
            position: relative;
            overflow: hidden;
            padding: 3rem;
            flex-direction: column;
            justify-content: space-between;
        }
        @media (min-width: 900px) { .auth-left { display: flex; } }

        .auth-left-grain {
            position: absolute; inset: 0; pointer-events: none; opacity: .05;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size: 200px;
        }
        .auth-left::before {
            content: '';
            position: absolute; bottom: -10%; right: -10%;
            width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,149,74,.15) 0%, transparent 70%);
        }

        .auth-left-logo {
            display: flex; align-items: center; gap: .6rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem; font-weight: 700;
            color: var(--gold-lt); text-decoration: none; position: relative; z-index: 1;
        }

        .auth-left-body { position: relative; z-index: 1; }
        .auth-left-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem; font-weight: 700; line-height: 1.2;
            color: #fff; margin-bottom: 1rem;
        }
        .auth-left-title em {
            font-style: italic;
            background: linear-gradient(135deg, var(--gold), var(--gold-lt));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .auth-left-sub {
            font-size: .95rem; color: rgba(255,255,255,.45); line-height: 1.7;
            max-width: 340px;
        }

        .auth-left-features {
            position: relative; z-index: 1;
            display: flex; flex-direction: column; gap: .85rem;
        }
        .auth-feature {
            display: flex; align-items: center; gap: .75rem;
            font-size: .85rem; color: rgba(255,255,255,.55);
        }
        .auth-feature-dot {
            width: 28px; height: 28px; border-radius: 8px; flex-shrink: 0;
            background: rgba(201,149,74,.15); border: 1px solid rgba(201,149,74,.25);
            display: flex; align-items: center; justify-content: center; font-size: .9rem;
        }

        /* ── Right panel (form) ── */
        .auth-right {
            width: 100%;
            max-width: 480px;
            background: var(--cream);
            display: flex; flex-direction: column;
            justify-content: center;
            padding: 3rem 2.5rem;
            position: relative;
        }
        @media (min-width: 900px) { .auth-right { min-height: 100vh; } }

        .auth-right-logo {
            display: flex; align-items: center; gap: .5rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; font-weight: 700;
            color: var(--ink); text-decoration: none;
            margin-bottom: 2.5rem;
        }
        @media (min-width: 900px) { .auth-right-logo { display: none; } }

        .auth-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2.25rem 2rem;
            box-shadow: 0 4px 24px rgba(26,22,18,.08);
        }

        .auth-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700; color: var(--ink);
            margin-bottom: .4rem;
        }
        .auth-card-sub {
            font-size: .875rem; color: var(--muted);
            margin-bottom: 1.75rem;
        }

        /* override Breeze input styles to match design */
        .auth-card label {
            font-size: .78rem; font-weight: 600; letter-spacing: .04em;
            text-transform: uppercase; color: var(--muted);
        }
        .auth-card input[type=email],
        .auth-card input[type=password],
        .auth-card input[type=text] {
            width: 100%; margin-top: .35rem;
            padding: .65rem .9rem;
            border: 1.5px solid var(--border); border-radius: 8px;
            font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--ink);
            background: var(--cream); outline: none;
            transition: border-color .18s, box-shadow .18s;
        }
        .auth-card input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,149,74,.15);
        }
        .auth-card input[type=checkbox] {
            accent-color: var(--gold);
        }

        .auth-submit {
            width: 100%; padding: .75rem;
            background: var(--gold); color: var(--ink);
            font-family: 'DM Sans', sans-serif; font-size: .95rem; font-weight: 700;
            border: none; border-radius: 8px; cursor: pointer;
            transition: background .18s, transform .12s, box-shadow .18s;
            box-shadow: 0 2px 12px rgba(201,149,74,.3);
        }
        .auth-submit:hover { background: var(--gold-lt); transform: translateY(-1px); box-shadow: 0 4px 18px rgba(201,149,74,.4); }

        .auth-link {
            color: var(--gold); font-size: .85rem; font-weight: 500;
            text-decoration: none; transition: color .15s;
        }
        .auth-link:hover { color: var(--ink); text-decoration: underline; }

        .auth-divider {
            text-align: center; font-size: .8rem; color: var(--muted);
            margin: 1.5rem 0;
            display: flex; align-items: center; gap: .75rem;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        .auth-footer {
            margin-top: 1.5rem; text-align: center;
            font-size: .85rem; color: var(--muted);
        }
    </style>
</head>
<body>

    {{-- Left decorative panel --}}
    <div class="auth-left">
        <div class="auth-left-grain"></div>
        <a href="/" class="auth-left-logo">📚 LibraryMS</a>

        <div class="auth-left-body">
            <h2 class="auth-left-title">Your personal<br><em>reading universe</em></h2>
            <p class="auth-left-sub">Track every book, rate what you love, and discover your next great read — all in one place.</p>
        </div>

        <div class="auth-left-features">
            <div class="auth-feature">
                <div class="auth-feature-dot">⭐</div>
                Rate books from 1 to 5 stars
            </div>
            <div class="auth-feature">
                <div class="auth-feature-dot">📖</div>
                Track your reading progress
            </div>
            <div class="auth-feature">
                <div class="auth-feature-dot">🏷️</div>
                Browse books by genre
            </div>
            <div class="auth-feature">
                <div class="auth-feature-dot">❤️</div>
                Save your favourites
            </div>
        </div>
    </div>

    {{-- Right form panel --}}
    <div class="auth-right">
        <a href="/" class="auth-right-logo">📚 LibraryMS</a>

        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
