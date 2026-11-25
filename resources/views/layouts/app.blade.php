<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ledgerline Estimating') — Atlanta Construction Estimating</title>
    <meta name="description" content="@yield('meta_description', 'CSI divisions, conceptual and detailed quantity takeoffs, bid packages, and bid-day support for contractors across Metro Atlanta by Ledgerline Estimating.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1a1510;
            --copper: #c46b2b;
            --copper-deep: #9a4f1c;
            --forest: #2d5a3d;
            --mist: #6b6358;
            --surface: #f0ebe3;
            --panel: #faf7f2;
            --white: #ffffff;
            --font-display: "Syne", sans-serif;
            --font-body: "DM Sans", sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: var(--font-body);
            color: var(--ink);
            background:
                radial-gradient(900px 420px at 100% 0%, rgba(196,107,43,.12), transparent 60%),
                radial-gradient(640px 380px at 0% 35%, rgba(45,90,61,.1), transparent 55%),
                linear-gradient(175deg, var(--panel) 0%, var(--surface) 45%, #e4ddd3 100%);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .wrap { width: min(1120px, calc(100% - 2rem)); margin-inline: auto; }
        .site-header {
            position: sticky; top: 0; z-index: 40;
            backdrop-filter: blur(14px);
            background: rgba(26,21,16,.94);
            border-bottom: 1px solid rgba(196,107,43,.22);
        }
        .nav {
            display: flex; align-items: center; justify-content: space-between;
            padding: .95rem 0; gap: 1rem;
        }
        .brand {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.35rem;
            color: #fff;
            letter-spacing: -.02em;
        }
        .brand span { color: var(--copper); }
        .nav-links { display: flex; flex-wrap: wrap; gap: .9rem 1.1rem; align-items: center; }
        .nav-links a { color: rgba(255,255,255,.84); font-size: .92rem; font-weight: 500; }
        .nav-links a:hover { color: var(--copper); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: .4rem; padding: .75rem 1.25rem; border-radius: .35rem;
            font-weight: 700; border: 0; cursor: pointer;
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
            font-family: var(--font-body);
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: var(--copper); color: #fff; box-shadow: 0 12px 28px rgba(196,107,43,.32); }
        .btn-primary:hover { background: var(--copper-deep); }
        .btn-ghost { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.25); }
        .btn-dark { background: var(--ink); color: #fff; }
        .hero {
            min-height: calc(100vh - 68px);
            display: grid;
            align-items: center;
            position: relative;
            overflow: hidden;
            color: #fff;
            background:
                linear-gradient(118deg, rgba(26,21,16,.94) 0%, rgba(26,21,16,.72) 42%, rgba(26,21,16,.45) 100%),
                url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=2000&q=80') center/cover no-repeat;
        }
        .hero::before {
            content: "";
            position: absolute; inset: 0;
            background: repeating-linear-gradient(
                -12deg,
                transparent,
                transparent 48px,
                rgba(196,107,43,.06) 48px,
                rgba(196,107,43,.06) 49px
            );
            pointer-events: none;
        }
        .hero-inner { padding: 5rem 0 4.5rem; max-width: 680px; animation: rise .8s ease both; position: relative; z-index: 1; }
        .hero-kicker {
            display: inline-block;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .14em;
            color: var(--copper);
            margin-bottom: .85rem;
        }
        .hero h1 {
            font-family: var(--font-display);
            font-size: clamp(2.6rem, 6.5vw, 4.2rem);
            line-height: 1.02;
            margin: 0 0 1.1rem;
            letter-spacing: -.03em;
            font-weight: 800;
        }
        .hero h1 em { font-style: normal; color: var(--copper); }
        .hero p { font-size: 1.1rem; line-height: 1.65; color: rgba(255,255,255,.9); margin: 0 0 1.6rem; max-width: 36rem; }
        .hero-ctas { display: flex; flex-wrap: wrap; gap: .75rem; }
        .section { padding: 4.5rem 0; }
        .section h2 {
            font-family: var(--font-display);
            font-size: clamp(1.85rem, 4vw, 2.65rem);
            letter-spacing: -.02em;
            margin: 0 0 .75rem;
            font-weight: 800;
        }
        .lede { color: var(--mist); max-width: 42rem; line-height: 1.65; margin: 0 0 2rem; }
        .grid-3 { display: grid; gap: 1.25rem; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-2 { display: grid; gap: 1.5rem; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .service-tile {
            position: relative; overflow: hidden; min-height: 260px; color: #fff;
            border-radius: .35rem;
            isolation: isolate;
        }
        .service-tile img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2;
            transition: transform .6s ease;
        }
        .service-tile:hover img { transform: scale(1.05); }
        .service-tile::after {
            content: ""; position: absolute; inset: 0; z-index: -1;
            background: linear-gradient(165deg, rgba(26,21,16,.15), rgba(26,21,16,.88));
        }
        .service-tile .pad { position: absolute; left: 0; right: 0; bottom: 0; padding: 1.25rem; }
        .service-tile h3 { margin: 0 0 .35rem; font-family: var(--font-display); font-size: 1.2rem; font-weight: 700; letter-spacing: -.01em; }
        .service-tile p { margin: 0; color: rgba(255,255,255,.88); font-size: .92rem; }
        .panel {
            background: rgba(255,255,255,.78);
            border: 1px solid rgba(26,21,16,.07);
            padding: 1.4rem;
            border-radius: .35rem;
        }
        .panel h3 { margin: 0 0 .5rem; font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; }
        .dash-preview {
            display: grid; gap: 1rem; grid-template-columns: 1.2fr .8fr;
            background: var(--ink); color: #fff; padding: 1.5rem; overflow: hidden;
            border-radius: .35rem;
            border: 1px solid rgba(196,107,43,.25);
        }
        .metric { padding: 1rem; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08); border-radius: .3rem; }
        .metric strong { display: block; font-size: 1.55rem; color: var(--copper); font-family: var(--font-display); font-weight: 800; }
        .bars { display: flex; align-items: end; gap: .45rem; height: 140px; margin-top: 1rem; }
        .bars span {
            flex: 1; border-radius: 3px 3px 0 0;
            background: linear-gradient(180deg, var(--copper), var(--forest));
            animation: grow .9s ease both;
        }
        form.stack { display: grid; gap: .85rem; }
        label { font-weight: 600; font-size: .9rem; }
        input, textarea, select {
            width: 100%; padding: .8rem .9rem; border: 1px solid rgba(26,21,16,.12);
            background: #fff; font: inherit; border-radius: .3rem;
        }
        .flash {
            background: rgba(45,90,61,.12); border: 1px solid rgba(45,90,61,.35);
            color: #1e3d2a; padding: .9rem 1rem; margin-bottom: 1rem; border-radius: .3rem;
        }
        .site-footer {
            background: var(--ink); color: rgba(255,255,255,.78); padding: 2.5rem 0;
            margin-top: 2rem;
        }
        .site-footer .brand { margin-bottom: .5rem; }
        .wa-float {
            position: fixed; right: 1.1rem; bottom: 1.1rem; z-index: 50;
            width: 56px; height: 56px; border-radius: 999px;
            display: grid; place-items: center;
            background: #25d366; color: #fff; font-weight: 800;
            box-shadow: 0 12px 28px rgba(0,0,0,.25);
            animation: pulse 2.4s ease infinite;
        }
        .chat-widget {
            position: fixed; left: 1.1rem; bottom: 1.1rem; z-index: 50; width: min(360px, calc(100vw - 2rem));
        }
        .chat-toggle {
            background: var(--ink); color: #fff; border: 0; padding: .8rem 1rem;
            font-weight: 700; cursor: pointer; width: 100%; border-radius: .35rem .35rem 0 0;
            font-family: var(--font-body);
        }
        .chat-panel {
            display: none; background: #fff; border: 1px solid rgba(26,21,16,.1);
            box-shadow: 0 18px 40px rgba(26,21,16,.18); overflow: hidden; border-radius: .35rem .35rem 0 0;
        }
        .chat-panel.open { display: block; animation: rise .25s ease; }
        .chat-log { height: 240px; overflow: auto; padding: .9rem; background: var(--panel); }
        .bubble { margin: .4rem 0; padding: .65rem .75rem; border-radius: .4rem; max-width: 90%; font-size: .9rem; line-height: 1.4; }
        .bubble.bot { background: #fff; border: 1px solid rgba(26,21,16,.08); }
        .bubble.user { background: var(--ink); color: #fff; margin-left: auto; }
        .chat-form { display: flex; gap: .4rem; padding: .65rem; }
        .chat-form input { flex: 1; }
        @keyframes rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        @keyframes grow { from { transform: scaleY(.2); transform-origin: bottom; } to { transform: scaleY(1); } }
        @keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @media (max-width: 900px) {
            .grid-3, .grid-2, .dash-preview { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero { min-height: 78vh; }
        }
    </style>
    @stack('head')
</head>
<body>
<header class="site-header">
    <div class="wrap nav">
        <a class="brand" href="{{ route('home') }}">Ledger<span>line</span> Estimating</a>
        <nav class="nav-links">
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('blog') }}">Blog</a>
            <a href="{{ route('knowledge') }}">Knowledge</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a class="btn btn-primary" href="{{ route('contact') }}">Request takeoff</a>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <div class="brand">Ledger<span>line</span> Estimating</div>
        <p>Atlanta · Marietta · Decatur · Sandy Springs — Metro Atlanta construction estimating & quantity takeoff.</p>
        <p style="margin-top:1rem;font-size:.9rem;">(404) 555-0187 · hello@ledgerlineest.com · <a href="/admin" style="color:var(--copper)">Admin ERP</a></p>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/14045550187" target="_blank" rel="noopener" aria-label="WhatsApp">WA</a>

<div class="chat-widget" id="ll-chat">
    <div class="chat-panel" id="chat-panel">
        <div class="chat-log" id="chat-log">
            <div class="bubble bot">Hi — ask Ledgerline about takeoffs, CSI bid packages, conceptual budgets, change orders, or Atlanta bid-day support.</div>
        </div>
        <form class="chat-form" id="chat-form">
            <input type="text" id="chat-input" placeholder="Ask about estimating…" required maxlength="2000">
            <button class="btn btn-primary" type="submit">Send</button>
        </form>
    </div>
    <button class="chat-toggle" type="button" id="chat-toggle">AI Estimating Assistant</button>
</div>

<script>
(() => {
    const panel = document.getElementById('chat-panel');
    const toggle = document.getElementById('chat-toggle');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const log = document.getElementById('chat-log');
    const sessionId = 'll-' + Math.random().toString(36).slice(2);
    toggle.addEventListener('click', () => panel.classList.toggle('open'));
    const add = (text, who) => {
        const el = document.createElement('div');
        el.className = 'bubble ' + who;
        el.textContent = text;
        log.appendChild(el);
        log.scrollTop = log.scrollHeight;
    };
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = input.value.trim();
        if (!message) return;
        add(message, 'user');
        input.value = '';
        try {
            const res = await fetch(@json(route('ai.chat')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message, session_id: sessionId }),
            });
            const data = await res.json();
            add(data.reply || 'Something went wrong.', 'bot');
        } catch (err) {
            add('Network error — please try again or call (404) 555-0187.', 'bot');
        }
    });
})();
</script>
@stack('scripts')
</body>
</html>