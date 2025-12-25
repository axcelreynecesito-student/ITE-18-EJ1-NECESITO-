<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bhousekeeper | Boarding House Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-1: #C0DFD9;
            --green-2: #BCCBC9;
            --green-3: #AABBB6;
            --gray-1: #545B5A;
            --gray-2: rgba(84, 91, 90, 0.8);
            --card: #ffffff;
            --shadow-soft: 0 20px 50px rgba(0, 0, 0, 0.08);
            --shadow-strong: 0 30px 70px rgba(0, 0, 0, 0.12);
            --radius-lg: 24px;
            --radius-xl: 28px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--green-1), var(--green-2), var(--green-3));
            color: var(--gray-1);
            min-height: 100vh;
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }

        /* Soft floating blurs */
        .bg-bubble {
            position: absolute;
            filter: blur(120px);
            opacity: 0.4;
            z-index: 0;
        }
        .bubble-1 { width: 360px; height: 360px; background: #ffffff; top: 10%; right: 6%; }
        .bubble-2 { width: 420px; height: 420px; background: rgba(233, 236, 230, 0.7); bottom: 5%; left: 4%; }

        .page {
            position: relative;
            z-index: 1;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 22px;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            z-index: 10;
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.6);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 22px;
            color: var(--gray-1);
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--gray-1), var(--green-3));
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 700;
            box-shadow: var(--shadow-soft);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--gray-1);
            font-weight: 500;
            padding: 8px 10px;
            border-radius: 12px;
            transition: all 0.25s ease;
        }

        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.7);
            color: #2d312f;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 14px;
            font-weight: 600;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
            padding: 12px 18px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--gray-1), var(--green-3));
            color: #fff;
            box-shadow: var(--shadow-soft);
        }

        .btn-primary:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: var(--shadow-strong);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.7);
            color: var(--gray-1);
            border: 1px solid rgba(170, 187, 182, 0.6);
        }

        .btn-ghost:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-soft);
        }

        /* Hero */
        .hero {
            padding: 90px 0 60px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 42px;
        }

        @media (min-width: 960px) {
            .hero-grid {
                grid-template-columns: 1.1fr 0.9fr;
                align-items: center;
            }
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 14px;
            border-radius: 20px;
            font-weight: 600;
            color: var(--gray-2);
            box-shadow: var(--shadow-soft);
        }

        .hero h1 {
            font-size: clamp(36px, 4vw, 56px);
            line-height: 1.1;
            margin: 18px 0 14px;
            color: var(--gray-1);
        }

        .hero p {
            font-size: 18px;
            color: var(--gray-2);
            max-width: 640px;
            margin-bottom: 26px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 14px;
            margin-top: 24px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            padding: 16px;
            box-shadow: var(--shadow-soft);
            text-align: left;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--gray-1);
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--gray-2);
            font-size: 14px;
        }

        /* Illustration */
        .illustration {
            position: relative;
            min-height: 360px;
            display: grid;
            place-items: center;
        }

        .building {
            position: relative;
            width: 320px;
            height: 320px;
            background: linear-gradient(135deg, #ffffff, rgba(255, 255, 255, 0.92));
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-strong);
            padding: 28px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .room {
            background: linear-gradient(135deg, #a8c0f0, #c5a8f0);
            border-radius: 14px;
            box-shadow: var(--shadow-soft);
        }

        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(6px);
            border-radius: 18px;
            padding: 14px 16px;
            box-shadow: var(--shadow-strong);
            width: 220px;
        }

        .floating-card h4 {
            font-size: 15px;
            color: var(--gray-2);
            margin-bottom: 6px;
        }

        .floating-card p {
            font-size: 20px;
            font-weight: 700;
            color: var(--gray-1);
        }

        .card-chip {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            font-weight: 700;
            box-shadow: var(--shadow-soft);
        }

        .floating-1 { left: -26px; top: 60px; display: flex; gap: 12px; align-items: center; }
        .floating-2 { right: -26px; bottom: 60px; display: flex; gap: 12px; align-items: center; }

        /* Sections */
        section {
            margin-top: 40px;
        }

        .card-section {
            background: rgba(255, 255, 255, 0.92);
            border-radius: var(--radius-xl);
            padding: 64px 42px;
            box-shadow: var(--shadow-strong);
        }

        .section-heading {
            text-align: center;
            margin-bottom: 24px;
        }

        .section-heading h2 {
            font-size: 36px;
            color: #ffffff;
        }

        .section-heading p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.85);
            max-width: 760px;
            margin: 10px auto 0;
        }

        .feature-grid {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 18px;
            padding: 22px;
            box-shadow: var(--shadow-soft);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-strong);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: #fff;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .feature-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--gray-1);
        }

        .feature-text {
            color: var(--gray-2);
            font-size: 15px;
        }

        .cta-card {
            text-align: center;
            background: rgba(255, 255, 255, 0.94);
            padding: 60px 36px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-strong);
        }

        .cta-card h3 {
            font-size: 32px;
            margin-bottom: 12px;
            color: var(--gray-1);
        }

        .cta-card p {
            color: var(--gray-2);
            margin-bottom: 20px;
            font-size: 17px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        @media (min-width: 960px) {
            .about-grid {
                grid-template-columns: 1fr 1fr;
                align-items: center;
            }
        }

        .pill-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .pill {
            background: linear-gradient(135deg, rgba(168, 192, 240, 0.92), rgba(197, 168, 240, 0.92));
            border-radius: 18px;
            padding: 18px;
            color: #fff;
            font-weight: 600;
            text-align: center;
            box-shadow: var(--shadow-soft);
        }

        .pill:nth-child(2) { background: linear-gradient(135deg, #7dd3a0, #6bc492); }
        .pill:nth-child(3) { background: linear-gradient(135deg, #8bc5e8, #6fb5dc); }
        .pill:nth-child(4) { background: linear-gradient(135deg, #f5a097, #f08a7f); }

        .about-text h3 {
            font-size: 30px;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .about-text p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 14px;
            font-size: 16px;
        }

        .about-list {
            list-style: none;
            color: rgba(255, 255, 255, 0.9);
            display: grid;
            gap: 10px;
        }

        .about-list li::before {
            content: "✓";
            color: #ffffff;
            margin-right: 10px;
            font-weight: 700;
        }

        /* Footer */
        footer {
            margin-top: 40px;
            padding: 26px 0 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.28);
            color: rgba(255, 255, 255, 0.85);
            text-align: center;
        }

        footer .links {
            display: flex;
            gap: 18px;
            justify-content: center;
            margin-top: 12px;
        }

        footer a {
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-weight: 600;
        }

        footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="bg-bubble bubble-1"></div>
    <div class="bg-bubble bubble-2"></div>

    <div class="page">
        <header>
            <div class="container">
                <nav>
                    <div class="brand">
                        <div class="brand-mark">B</div>
                        <span>Bhousekeeper</span>
                    </div>
                    <div class="nav-links">
                        <a href="#features">Features</a>
                        <a href="#about">About</a>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-ghost">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </nav>
            </div>
        </header>

        <main class="container">
            <section class="hero">
                <div class="hero-grid">
                    <div>
                        <div class="eyebrow">Boarding house toolkit • Simple by design</div>
                        <h1>Manage your boarding house with ease</h1>
                        <p>Track rooms, beds, boarders, invoices, and payments from one clean workspace. No fluff—just the tools you actually need.</p>
                        <div class="hero-actions">
                            <a href="/dashboard" class="btn btn-primary">Start using now</a>
                            <a href="#features" class="btn btn-ghost">See features</a>
                        </div>
                        <div class="stats">
                            <div class="stat-card">
                                <div class="stat-value">500+</div>
                                <div class="stat-label">Rooms managed</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">1,200+</div>
                                <div class="stat-label">Happy boarders</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-value">99%</div>
                                <div class="stat-label">Satisfaction rate</div>
                            </div>
                        </div>
                    </div>

                    <div class="illustration">
                        <div class="building">
                            <div class="room"></div><div class="room"></div><div class="room"></div>
                            <div class="room"></div><div class="room"></div><div class="room"></div>
                            <div class="room"></div><div class="room"></div><div class="room"></div>
                        </div>

                        <div class="floating-card floating-1">
                            <div class="card-chip" style="background: linear-gradient(135deg, #7dd3a0, #6bc492);">₱</div>
                            <div>
                                <h4>Monthly Revenue</h4>
                                <p>₱18,620</p>
                            </div>
                        </div>

                        <div class="floating-card floating-2">
                            <div class="card-chip" style="background: linear-gradient(135deg, #f5c97a, #f0b860);">👥</div>
                            <div>
                                <h4>Active Boarders</h4>
                                <p>124</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="features">
                <div class="section-heading">
                    <h2>Everything you need in one place</h2>
                    <p>No complicated extras. Just the essentials to keep your boarding house running smoothly.</p>
                </div>
                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #a8c0f0, #c5a8f0);">🛏️</div>
                        <div class="feature-title">Room & Bed Tracking</div>
                        <div class="feature-text">See occupancy at a glance. Track which rooms and beds are available in seconds.</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #7dd3a0, #6bc492);">👥</div>
                        <div class="feature-title">Boarder Management</div>
                        <div class="feature-text">Keep boarder info, check-ins, and check-outs organized without spreadsheets.</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #8bc5e8, #6fb5dc);">🧾</div>
                        <div class="feature-title">Easy Invoicing</div>
                        <div class="feature-text">Generate invoices in one click—individually or for the entire month.</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #f5c97a, #f0b860);">💳</div>
                        <div class="feature-title">Payment Tracking</div>
                        <div class="feature-text">Record payments across cash, bank, or e-wallets. Stay current on who’s paid.</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #f5a097, #f08a7f);">📈</div>
                        <div class="feature-title">Simple Reports</div>
                        <div class="feature-text">Understand revenue, occupancy, and trends with clear, digestible summaries.</div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #c5a8f0, #b597e0);">📅</div>
                        <div class="feature-title">Stay Organized</div>
                        <div class="feature-text">Never miss rent day or move-outs. Keep schedules tight and predictable.</div>
                    </div>
                </div>
            </section>

            <section style="margin-top: 56px;">
                <div class="cta-card">
                    <h3>Ready to get organized?</h3>
                    <p>Join boarding house owners who simplified their operations with Bhousekeeper.</p>
                    <a href="/dashboard" class="btn btn-primary" style="padding: 14px 22px;">Get started now</a>
                </div>
            </section>

            <section id="about" style="margin-top: 56px;">
                <div class="card-section" style="background: linear-gradient(135deg, rgba(84, 91, 90, 0.94), rgba(170, 187, 182, 0.9)); box-shadow: var(--shadow-strong);">
                    <div class="about-grid">
                        <div>
                            <div class="pill-grid">
                                <div class="pill">48 Rooms</div>
                                <div class="pill">124 Boarders</div>
                                <div class="pill">Auto Invoicing</div>
                                <div class="pill">Analytics</div>
                            </div>
                        </div>
                        <div class="about-text">
                            <h3>Built by boarding house owners, for boarding house owners</h3>
                            <p>We know the day-to-day because we live it. Bhousekeeper keeps your essentials tight—without forcing you through steep learning curves.</p>
                            <p>No more juggling notebooks or files. Keep every detail organized and export whenever you need.</p>
                            <ul class="about-list">
                                <li>No credit card required to start</li>
                                <li>Your data stays on your device</li>
                                <li>Simple interface, zero clutter</li>
                                <li>Export anytime</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <div class="container">
                <div>© {{ date('Y') }} Bhousekeeper. All rights reserved.</div>
                <div class="links">
                    <a href="#features">Features</a>
                    <a href="#about">About</a>
                    <a href="/dashboard">Dashboard</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
