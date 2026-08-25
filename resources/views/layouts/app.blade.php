<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @hasSection('seo')
        @yield('seo')
    @else
        <x-seo-meta
            title="Barujari — Air Mineral Alami dari Gunung Rinjani, Lombok"
            description="Barujari adalah air mineral alami yang bersumber dari mata air urat Gunung Rinjani, Lombok. Pesan sekarang, antar ke rumah Anda."
            :canonicalUrl="url('/')"
        />
    @endif
    <meta name="keywords" content="air mineral lombok, barujari, air rinjani, amdk lombok">
    <link rel="icon" href="{{ asset('images/fav-barujari.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary: #8b4cd8;
            --primary-rgb: 139, 76, 216;
            --primary-light: #f3edfb;
            --primary-dark: #613597;
            --primary-gradient: linear-gradient(90deg, #35be98, #8b4cd8);
            --dark: #1a1a2e;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --bg-soft: #faf9ff;
            --border: #e8e4f8;
            --white: #ffffff;

            --font-main: 'Plus Jakarta Sans', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-main);
            color: var(--dark);
            line-height: 1.6;
            background-color: var(--white);
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        button {
            cursor: pointer;
            font-family: inherit;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Typography */
        h1,
        h2,
        h3,
        h4 {
            font-weight: 700;
            line-height: 1.2;
            color: var(--dark);
        }

        .label {
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .section-header p {
            color: var(--gray);
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
            text-align: center;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: var(--white);
            border: none;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: none;
            box-shadow: inset 0 0 0 2px var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary-light);
        }

        /* 1. NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            z-index: 100;
            padding: 16px 0;
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            display: flex;
            align-items: center;
        }

        .nav-logo img {
            height: 44px;
            object-fit: contain;
        }

        .nav-logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 32px;
        }

        .nav-links a {
            font-weight: 500;
            color: var(--dark);
            transition: color 0.2s;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--primary);
        }

        .nav-links a.active {
            font-weight: 700;
        }

        .nav-action {
            display: flex;
            align-items: center;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            font-size: 28px;
            color: var(--dark);
        }

        .mobile-menu {
            display: none;
            background-color: var(--white);
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            padding: 20px 24px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu a {
            display: block;
            padding: 12px 0;
            font-weight: 500;
            border-bottom: 1px solid var(--border);
            transition: color 0.2s;
        }

        .mobile-menu a:hover, .mobile-menu a.active {
            color: var(--primary);
        }

        .mobile-menu a.active {
            font-weight: 700;
        }

        .mobile-menu a:last-child {
            border-bottom: none;
        }

        .mobile-menu .btn {
            display: block;
            text-align: center;
            margin-top: 16px;
            border-bottom: none;
            color: var(--white) !important;
        }

        /* 2. HERO */
        .hero {
            background-color: var(--bg-soft);
            padding: 80px 0 100px;
            text-align: center;
            overflow: hidden;
        }

        .hero-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--primary-light);
            color: var(--primary-dark);
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .hero-badge .dot {
            width: 6px;
            height: 6px;
            background-color: var(--primary);
            border-radius: 50%;
        }

        .hero-title {
            font-size: 56px;
            letter-spacing: -1px;
            line-height: 1.15;
            margin-bottom: 24px;
        }

        .hero-title span {
            color: var(--primary);
        }

        .hero-desc {
            color: var(--gray);
            font-size: 18px;
            max-width: 600px;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        .hero-image {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(var(--primary-rgb), 0.12);
        }

        .hero-image img {
            width: 100%;
            height: auto;
            display: block;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 80px;
            width: 100%;
            margin-top: 24px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item .stat-num {
            font-weight: 700;
            color: var(--primary);
            font-size: 32px;
            margin-bottom: 8px;
        }

        .stat-item .stat-label {
            color: var(--gray);
            font-size: 14px;
            font-weight: 500;
        }

        /* 3. KEUNGGULAN */
        .features {
            padding: 80px 0;
            background-color: var(--white);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 32px rgba(var(--primary-rgb), 0.08);
            border-color: rgba(var(--primary-rgb), 0.2);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            background-color: var(--primary-light);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }

        .feature-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .feature-desc {
            font-size: 14px;
            color: var(--gray);
        }

        .feature-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .feature-link:hover {
            color: var(--primary-dark);
            gap: 9px;
        }

        /* 4. PRODUK */
        .products {
            padding: 80px 0;
            background-color: var(--bg-soft);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 24px;
            margin-bottom: 48px;
        }

        .product-card {
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 32px rgba(var(--primary-rgb), 0.08);
            border-color: rgba(var(--primary-rgb), 0.2);
        }

        .product-img {
            height: 240px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
            background-color: transparent;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-img img {
            transform: scale(1.04);
        }

        .product-name {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 4px;
        }

        .products-action {
            text-align: center;
        }

        /* 5. RINJANI */
        .rinjani {
            padding: 80px 0;
            background: linear-gradient(90deg, #35be98, #8b4cd8, #35be98);
            background-size: 200% 200%;
            animation: gradientMove 8s ease infinite;
            color: var(--white);
            text-align: center;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .rinjani .label {
            color: rgba(255, 255, 255, 0.85);
        }

        .rinjani h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: var(--white);
        }

        .rinjani p {
            color: rgba(255, 255, 255, 0.85);
            max-width: 560px;
            margin: 0 auto 48px;
            font-size: 16px;
        }

        .rinjani-stats {
            display: flex;
            justify-content: center;
            gap: 48px;
        }

        .r-stat-item {
            position: relative;
        }

        .r-stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -24px;
            top: 10%;
            height: 80%;
            width: 1px;
            background-color: rgba(255, 255, 255, 0.2);
        }

        .r-stat-num {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .r-stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
        }

        /* 9. KONTAK */
        .contact {
            padding: 80px 0;
            background-color: var(--bg-soft);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
        }

        .contact-info h2 {
            font-size: 32px;
            margin-bottom: 32px;
        }

        .contact-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        .contact-icon {
            font-size: 20px;
        }

        .contact-text {
            color: var(--dark);
            font-size: 15px;
        }

        .contact-text a {
            color: var(--primary);
            font-weight: 500;
        }

        .contact-map {
            background-color: var(--border);
            border-radius: 16px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            font-size: 14px;
        }

        /* 10. FOOTER */
        .footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 24px 0;
        }

        .footer-bottom {
            text-align: center;
            color: var(--white);
            font-size: 14px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 36px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .section-header {
                margin-bottom: 32px;
            }

            .nav-links,
            .nav-action .btn {
                display: none;
            }

            .hamburger {
                display: block;
            }

            .mobile-menu[x-show="open"] {
                display: block;
            }

            .hero {
                padding: 48px 0;
            }

            .hero-container {
                gap: 32px;
            }

            .hero-title {
                font-size: 40px;
            }

            .hero-actions {
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }

            .hero-stats {
                flex-direction: column;
                gap: 32px;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 32px;
            }

            .hero-actions {
                flex-wrap: nowrap;
                width: 100%;
                gap: 8px;
            }

            .hero-actions .btn {
                flex: 1;
                padding: 12px 10px;
                font-size: 14px;
                white-space: nowrap;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .rinjani-stats {
                flex-direction: column;
                gap: 24px;
            }

            .r-stat-item:not(:last-child)::after {
                display: none;
            }
        }

        /* Scroll Animation */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-100 {
            transition-delay: 100ms;
        }

        .delay-200 {
            transition-delay: 200ms;
        }

        .delay-300 {
            transition-delay: 300ms;
        }
    </style>
    @stack('structured-data')
</head>

<body x-data="{ open: false }">

    <!-- 1. NAVBAR -->
    <nav class="navbar">
        <div class="container navbar-content">
            <a href="{{ route('home') }}" class="nav-logo">
                <img src="{{ asset('images/logo-barujari.png') }}" alt="Barujari"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span class="nav-logo-text" style="display: none;">Barujari</span>
            </a>

            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('home') }}#tentang">Tentang</a></li>
                <li><a href="{{ route('home') }}#produk">Produk</a></li>
                <li><a href="{{ route('legalitas') }}" class="{{ request()->routeIs('legalitas') ? 'active' : '' }}">Legalitas</a></li>
                <li><a href="{{ route('blog.index') }}" class="{{ request()->is('blog*') ? 'active' : '' }}">Blog</a></li>
                <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>

            <div class="nav-action">
                <a href="https://app.barujari.co.id" target="_blank" class="btn btn-primary">Pesan Sekarang</a>
                <button class="hamburger" @click="open = !open">
                    ☰
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" x-show="open" @click.away="open = false" x-transition>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}" @click="open = false">Beranda</a>
            <a href="{{ route('home') }}#tentang" @click="open = false">Tentang</a>
            <a href="{{ route('home') }}#produk" @click="open = false">Produk</a>
            <a href="{{ route('legalitas') }}" class="{{ request()->routeIs('legalitas') ? 'active' : '' }}" @click="open = false">Legalitas</a>
            <a href="{{ route('blog.index') }}" class="{{ request()->is('blog*') ? 'active' : '' }}" @click="open = false">Blog</a>
            <a href="{{ route('home') }}#kontak" @click="open = false">Kontak</a>
            <a href="https://app.barujari.co.id" target="_blank" @click="open = false" class="btn btn-primary">Pesan
                Sekarang</a>
        </div>
    </nav>

    @yield('content')

    <!-- 10. FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                &copy; 2026 Barujari. All rights reserved.
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");

                        // Counter animation
                        const counters = entry.target.querySelectorAll('.counter');
                        counters.forEach(counter => {
                            const updateCount = () => {
                                const target = +counter.getAttribute('data-target');
                                const count = +counter.innerText.replace(/\./g, '');

                                const inc = target / 40;

                                if (count < target) {
                                    counter.innerText = Math.ceil(count + inc).toLocaleString('id-ID');
                                    setTimeout(updateCount, 40);
                                } else {
                                    counter.innerText = target.toLocaleString('id-ID');
                                }
                            };
                            updateCount();
                        });

                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: "0px 0px -50px 0px"
            });

            document.querySelectorAll(".reveal").forEach((el) => {
                observer.observe(el);
            });
        });
    </script>
</body>

</html>
