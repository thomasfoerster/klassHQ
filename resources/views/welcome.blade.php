<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('homepage.title') }}</title>
    <meta name="description" content="{{ __('homepage.meta_description') }}">
    <meta property="og:title" content="{{ __('homepage.og_title') }}">
    <meta property="og:description" content="{{ __('homepage.og_description') }}">
    <meta property="og:type" content="website">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:700|figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        :root {
            --text: #134e4a;
            --text-muted: #3f6864;
            --text-muted-2: #5f807c;
            --border: #d5e5e2;
            --bg-subtle: #f3faf8;
            --primary: #0f766e;
            --primary-dark: #115e59;
            --primary-soft: rgba(15, 118, 110, 0.08);
            --panel: #ccfbf1;
            --ok: #059669;
            --hero-glow: #99f6e4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Figtree', system-ui, sans-serif;
            color: var(--text);
            line-height: 1.6;
            background:
                radial-gradient(1200px 500px at 50% -10%, rgba(153, 246, 228, 0.45), transparent 60%),
                radial-gradient(800px 400px at 100% 20%, rgba(204, 251, 241, 0.5), transparent 55%),
                #fff;
        }
        .container { max-width: 1080px; margin: 0 auto; padding: 0 24px; }
        .brand { font-family: 'Fraunces', Georgia, serif; font-weight: 700; letter-spacing: -0.02em; }
        .brand span { color: var(--primary); }
        a { color: inherit; }

        nav {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            z-index: 50;
        }
        .nav-inner { display: flex; align-items: center; gap: 22px; height: 64px; }
        .nav-inner .brand { font-size: 1.55rem; margin-right: auto; text-decoration: none; }
        .nav-inner a:not(.brand):not(.btn) {
            text-decoration: none;
            font-size: 15px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .nav-inner a:not(.brand):not(.btn):hover { color: var(--primary); }
        .nav-lang { margin-left: 4px; }
        .btn {
            display: inline-block;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 15px;
            transition: all .15s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { border: 1px solid var(--border); color: var(--text); background: #fff; }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary); }

        .hero { padding: 72px 0 40px; text-align: center; }
        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.35rem);
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #0f3d3a;
            animation: fadeUp .7s ease-out both;
        }
        .hero h1 em { font-style: normal; color: var(--primary); }
        .hero p.sub {
            max-width: 640px;
            margin: 20px auto 0;
            font-size: 1.15rem;
            color: var(--text-muted);
            animation: fadeUp .7s ease-out .08s both;
        }
        .hero .ctas {
            margin-top: 32px;
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeUp .7s ease-out .16s both;
        }
        .hero .ctas .btn { padding: 13px 28px; font-size: 16px; }
        .hero .note {
            margin-top: 14px;
            font-size: 13px;
            color: var(--text-muted-2);
            animation: fadeUp .7s ease-out .22s both;
        }
        .shot {
            margin: 52px auto 0;
            max-width: 980px;
            padding: 0 24px;
            animation: fadeUp .8s ease-out .28s both;
        }
        .shot img {
            width: 100%;
            height: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 24px 60px -24px rgba(15, 61, 58, 0.28);
            display: block;
            background: #fff;
        }

        section { padding: 72px 0; }
        section.alt {
            background: var(--bg-subtle);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .kicker {
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        h2.title {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin-top: 8px;
            color: #0f3d3a;
        }
        p.lead { color: var(--text-muted); margin-top: 10px; max-width: 620px; }
        .text-center { text-align: center; }
        .text-center .lead { margin-left: auto; margin-right: auto; }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }
        @media (max-width: 860px) {
            .grid { grid-template-columns: 1fr; }
            .nav-inner a:not(.brand):not(.btn):not(.nav-mobile) { display: none; }
        }
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -18px rgba(15, 61, 58, 0.25);
        }
        .card .icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--panel);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 18px;
        }
        .card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 6px; color: #0f3d3a; }
        .card p { font-size: 14.5px; color: var(--text-muted); }

        .compare-wrap { overflow-x: auto; margin-top: 40px; }
        table.compare {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            min-width: 560px;
        }
        .compare th, .compare td {
            padding: 14px 18px;
            text-align: left;
            font-size: 14.5px;
            border-bottom: 1px solid var(--border);
        }
        .compare thead th {
            background: var(--bg-subtle);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
        }
        .compare tr:last-child td { border-bottom: none; }
        .compare td.yes { color: var(--ok); font-weight: 600; }
        .compare td.no { color: var(--text-muted-2); }
        .compare .hq { background: rgba(204, 251, 241, 0.45); font-weight: 600; }

        .plans {
            display: grid;
            grid-template-columns: minmax(0, 440px);
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
        }
        .plan {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
            display: flex;
            flex-direction: column;
        }
        .plan.featured {
            border-color: var(--primary);
            box-shadow: 0 12px 40px -18px rgba(15, 118, 110, 0.35);
            position: relative;
        }
        .plan .tag {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .plan h3 { font-size: 1.1rem; font-weight: 700; }
        .plan .price { font-size: 2.2rem; font-weight: 700; margin: 10px 0 2px; color: #0f3d3a; }
        .plan .price small { font-size: 0.95rem; color: var(--text-muted-2); font-weight: 500; }
        .plan .price-note { font-size: 14px; color: var(--text-muted); margin-bottom: 8px; }
        .plan ul { list-style: none; margin: 18px 0 24px; font-size: 14.5px; color: var(--text-muted); }
        .plan li { padding: 5px 0 5px 26px; position: relative; }
        .plan li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 10px;
            width: 16px;
            height: 16px;
            background-color: var(--ok);
            border-radius: 4px;
            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E") center/12px no-repeat;
            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3'%3E%3Cpolyline points='20 6 9 17 4 12'/%3E%3C/svg%3E") center/12px no-repeat;
        }
        .plan .btn { margin-top: auto; text-align: center; }

        footer { border-top: 1px solid var(--border); padding: 32px 0; background: #fff; }
        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 14px;
            color: var(--text-muted-2);
        }
        .footer-inner .brand { font-size: 1.1rem; text-decoration: none; }
        .footer-inner a { text-decoration: none; }
        .footer-inner a:hover { color: var(--primary); }
        .footer-links { display: flex; gap: 14px; flex-wrap: wrap; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav>
        <div class="container nav-inner">
            <a href="/" class="brand">klass<span>HQ</span></a>
            <a href="#features">{{ __('homepage.nav_features') }}</a>
            <a href="#compare">{{ __('homepage.nav_compare') }}</a>
            <a href="#pricing">{{ __('homepage.nav_pricing') }}</a>
            <div class="nav-lang">
                <x-language-switcher />
            </div>
            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-outline">{{ __('homepage.nav_dashboard') }}</a>
            @else
                <a href="{{ route('login') }}">{{ __('homepage.nav_login') }}</a>
                <a href="{{ route('register') }}" class="btn btn-primary">{{ __('homepage.get_started') }}</a>
            @endauth
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <h1>{!! __('homepage.main_headline') !!}</h1>
            <p class="sub">{{ __('homepage.main_sub') }}</p>
            <div class="ctas">
                <a href="{{ route('register') }}" class="btn btn-primary">{{ __('homepage.get_started_free') }}</a>
                <a href="#features" class="btn btn-outline">{{ __('homepage.learn_more') }}</a>
            </div>
            <p class="note">{{ __('homepage.hero_note') }}</p>
        </div>
        <div class="shot">
            <img
                src="{{ asset('images/screenshot-dashboard.png') }}"
                alt="{{ __('homepage.screenshot_alt') }}"
                width="2240"
                height="1400"
            >
        </div>
    </header>

    <section id="features">
        <div class="container">
            <span class="kicker">{{ __('homepage.features_kicker') }}</span>
            <h2 class="title">{{ __('homepage.features_headline') }}</h2>
            <p class="lead">{{ __('homepage.features_sub') }}</p>
            <div class="grid">
                <div class="card">
                    <div class="icon">▦</div>
                    <h3>{{ __('homepage.attendance_headline') }}</h3>
                    <p>{{ __('homepage.attendance_text') }}</p>
                </div>
                <div class="card">
                    <div class="icon">↗</div>
                    <h3>{{ __('homepage.progress_headline') }}</h3>
                    <p>{{ __('homepage.progress_text') }}</p>
                </div>
                <div class="card">
                    <div class="icon">☰</div>
                    <h3>{{ __('homepage.inventory_headline') }}</h3>
                    <p>{{ __('homepage.inventory_text') }}</p>
                </div>
                <div class="card">
                    <div class="icon">◎</div>
                    <h3>{{ __('homepage.waitinglist_headline') }}</h3>
                    <p>{{ __('homepage.waitinglist_text') }}</p>
                </div>
                <div class="card">
                    <div class="icon">◷</div>
                    <h3>{{ __('homepage.timetable_headline') }}</h3>
                    <p>{{ __('homepage.timetable_text') }}</p>
                </div>
                <div class="card">
                    <div class="icon">◆</div>
                    <h3>{{ __('homepage.students_headline') }}</h3>
                    <p>{{ __('homepage.students_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="compare" class="alt">
        <div class="container">
            <span class="kicker">{{ __('homepage.compare_kicker') }}</span>
            <h2 class="title">{{ __('homepage.compare_headline') }}</h2>
            <p class="lead">{{ __('homepage.compare_sub') }}</p>
            <div class="compare-wrap">
                <table class="compare">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="hq">klassHQ</th>
                            <th>{{ __('homepage.compare_excel') }}</th>
                            <th>{{ __('homepage.compare_notebook') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ __('homepage.compare_row_schedule') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_yes') }}</td>
                            <td class="no">{{ __('homepage.compare_manual') }}</td>
                            <td class="no">{{ __('homepage.compare_paper') }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('homepage.compare_row_attendance') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_yes') }}</td>
                            <td class="no">{{ __('homepage.compare_manual') }}</td>
                            <td class="no">{{ __('homepage.compare_paper') }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('homepage.compare_row_progress') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_yes') }}</td>
                            <td class="no">{{ __('homepage.compare_scattered') }}</td>
                            <td class="no">{{ __('homepage.compare_paper') }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('homepage.compare_row_inventory') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_yes') }}</td>
                            <td class="no">{{ __('homepage.compare_manual') }}</td>
                            <td class="no">{{ __('homepage.compare_no') }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('homepage.compare_row_waiting') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_yes') }}</td>
                            <td class="no">{{ __('homepage.compare_no') }}</td>
                            <td class="no">{{ __('homepage.compare_no') }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('homepage.compare_row_access') }}</td>
                            <td class="hq yes">{{ __('homepage.compare_anywhere') }}</td>
                            <td class="no">{{ __('homepage.compare_one_device') }}</td>
                            <td class="no">{{ __('homepage.compare_one_place') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="pricing">
        <div class="container">
            <div class="text-center">
                <span class="kicker">{{ __('homepage.pricing_kicker') }}</span>
                <h2 class="title">{{ __('homepage.pricing_headline') }}</h2>
                <p class="lead">{{ __('homepage.pricing_sub') }}</p>
            </div>
            <div class="plans">
                <div class="plan featured">
                    <span class="tag">{{ __('homepage.pricing_tag') }}</span>
                    <h3>klassHQ</h3>
                    <div class="price">{{ __('homepage.pricing_amount') }} <small>{{ __('homepage.pricing_period') }}</small></div>
                    <p class="price-note">{{ __('homepage.pricing_note') }}</p>
                    <ul>
                        <li>{{ __('homepage.pricing_li_students') }}</li>
                        <li>{{ __('homepage.pricing_li_attendance') }}</li>
                        <li>{{ __('homepage.pricing_li_inventory') }}</li>
                        <li>{{ __('homepage.pricing_li_waiting') }}</li>
                        <li>{{ __('homepage.pricing_li_languages') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('homepage.get_started') }}</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-inner">
            <a href="/" class="brand">klass<span>HQ</span></a>
            <span>{{ __('homepage.footer_tagline') }}</span>
            <div class="footer-links">
                <a href="{{ route('pages.roadmap') }}">{{ __('homepage.footer_roadmap') }}</a>
                <a href="{{ route('pages.imprint') }}">{{ __('homepage.footer_imprint') }}</a>
                <a href="{{ route('pages.privacy') }}">{{ __('homepage.footer_privacy') }}</a>
                <a href="{{ route('pages.terms') }}">{{ __('homepage.footer_terms') }}</a>
            </div>
            <div>{{ __('homepage.copyright') }}</div>
        </div>
    </footer>

    {{-- No Livewire component on this page, so assets (incl. Alpine for the language dropdown) must be injected manually --}}
    @livewireScripts
</body>
</html>
