@extends('layouts.app')

@push('structured-data')
<script type="application/ld+json">
{!! json_encode([
    "\x40context" => 'https://schema.org',
    "\x40type" => 'Organization',
    'name' => 'Barujari',
    'url' => url('/'),
    'logo' => asset('images/logo-barujari.png'),
    'contactPoint' => [
        "\x40type" => 'ContactPoint',
        'telephone' => '+6282326999915',
        'contactType' => 'customer service',
        'availableLanguage' => 'Indonesian'
    ],
    'address' => [
        "\x40type" => 'PostalAddress',
        'streetAddress' => 'Jl. Adi Sucipto No., 27, Ampenan Utara, Kec. Ampenan',
        'addressLocality' => 'Kota Mataram',
        'addressRegion' => 'Nusa Tenggara Bar.',
        'postalCode' => '83511',
        'addressCountry' => 'ID'
    ],
    'email' => 'info@barujari.co.id'
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
    <!-- 2. HERO -->
    <section class="hero">
        <div class="container hero-container">
            <div class="hero-content reveal">
                <span class="hero-badge">
                    <span class="dot"></span> Produk Kebanggaan Lokal NTB
                </span>
                <h1 class="hero-title">Segar, alami, dan<br>asli dari alam <span>Lombok.</span></h1>
                <p class="hero-desc">Pilihan utama keluarga NTB. Barujari adalah satu-satunya air minum dalam kemasan yang bersumber dari mata air pegunungan asli Rinjani. Hadirkan kesegaran alami langsung ke rumah Anda.</p>
                <div class="hero-actions">
                    <a href="https://app.barujari.co.id" target="_blank" class="btn btn-primary">Pesan Sekarang</a>
                    <a href="#produk" class="btn btn-outline">Lihat Produk</a>
                </div>
            </div>

            <div class="hero-image reveal delay-200">
                <img src="{{ asset('images/hero.jpg') }}?v={{ file_exists(public_path('images/hero.jpg')) ? filemtime(public_path('images/hero.jpg')) : '2' }}" alt="Produk Barujari — Air Mineral dari Gunung Rinjani">
            </div>

            <div class="hero-stats reveal delay-300">
                <div class="stat-item">
                    <div class="stat-num"><span class="counter" data-target="5">0</span>+</div>
                    <div class="stat-label">Tahun berpengalaman</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num"><span class="counter" data-target="10000">0</span>+</div>
                    <div class="stat-label">Pelanggan aktif</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num"><span class="counter" data-target="20">0</span>+</div>
                    <div class="stat-label">Kecamatan terlayani</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KEUNGGULAN -->
    <section id="tentang" class="features">
        <div class="container">
            <div class="section-header reveal">
                <span class="label">Keunggulan kami</span>
                <h2>Kenapa pilih Barujari?</h2>
                <p>Kami berkomitmen menghadirkan air mineral berkualitas terbaik.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Mata air pegunungan asli</h3>
                    <p class="feature-desc">Bersumber langsung dari mata air urat Gunung Rinjani yang alami dan senantiasa terjaga kualitasnya.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Halal & tersertifikasi</h3>
                    <p class="feature-desc">Sertifikasi Halal dan memenuhi standar BPOM.</p>
                    <a href="{{ route('legalitas') }}" class="feature-link">
                        <span>Lihat Sertifikat</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="15" height="13" x="1" y="3" rx="1" />
                            <path d="M16 8h4l3 3v5h-7V8z" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Antar ke pintu rumah</h3>
                    <p class="feature-desc">Pengiriman setiap hari 08.00–22.00 WITA ke seluruh Lombok.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                            <path d="M17 18h1" />
                            <path d="M12 18h1" />
                            <path d="M7 18h1" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Proses higienis</h3>
                    <p class="feature-desc">Teknologi modern dengan standar kebersihan pabrik terkontrol.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Dipercaya ribuan keluarga</h3>
                    <p class="feature-desc">Lebih dari 10.000 pelanggan aktif di Lombok.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2 2.5 0 4.5 1 6.5 2a1 1 0 0 1 1 1z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="feature-title">Garansi kualitas</h3>
                    <p class="feature-desc">Tidak puas? Kami siap ganti tanpa syarat.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. PRODUK -->
    <section id="produk" class="products">
        <div class="container">
            <div class="section-header reveal">
                <span class="label">Produk kami</span>
                <h2>Tersedia dalam berbagai ukuran</h2>
                <p>Pilih sesuai kebutuhan harian, mingguan, atau untuk usaha Anda.</p>
            </div>

            <div class="products-grid">
                <div class="product-card reveal">
                    <div class="product-img">
                        <img src="images/produk/19L.jpg" alt="Galon 19L" loading="lazy">
                    </div>
                    <h3 class="product-name">Galon 19L</h3>
                </div>
                <div class="product-card reveal">
                    <div class="product-img">
                        <img src="images/produk/1500ML.png" alt="Botol 1500ml" loading="lazy">
                    </div>
                    <h3 class="product-name">Botol 1500ml</h3>
                </div>
                <div class="product-card reveal">
                    <div class="product-img">
                        <img src="images/produk/600ML.png" alt="Botol 600ml" loading="lazy">
                    </div>
                    <h3 class="product-name">Botol 600ml</h3>
                </div>
                <div class="product-card reveal">
                    <div class="product-img">
                        <img src="images/produk/330ML.png" alt="Botol 330ml" loading="lazy">
                    </div>
                    <h3 class="product-name">Botol 330ml</h3>
                </div>
                <div class="product-card reveal">
                    <div class="product-img">
                        <img src="images/produk/220ML.png" alt="Gelas 200ml" loading="lazy">
                    </div>
                    <h3 class="product-name">Gelas 200ml</h3>
                </div>
            </div>

            <div class="products-action">
                <a href="https://app.barujari.co.id" target="_blank" class="btn btn-primary">Pesan Sekarang</a>
            </div>
        </div>
    </section>

    <!-- 5. RINJANI -->
    <section class="rinjani">
        <div class="container">
            <span class="label reveal">Dari alam untuk Anda</span>
            <h2 class="reveal delay-100">Kesegaran sejati dari mata air pegunungan asli</h2>
            <p class="reveal delay-200">Barujari bangga menjadi satu-satunya air minum di NTB yang bersumber dari mata air pegunungan asli. Berasal dari Gunung Rinjani, kekayaan mineral alaminya terbukti menjaga kualitas dan kesegaran air selama berabad-abad.</p>

            <div class="rinjani-stats reveal delay-300">
                <div class="r-stat-item">
                    <div class="r-stat-num">±<span class="counter" data-target="445">0</span> mdpl</div>
                    <div class="r-stat-label">Sumber Mata Air</div>
                </div>
                <div class="r-stat-item">
                    <div class="r-stat-num">pH 7.4</div>
                    <div class="r-stat-label">Tingkat keasaman ideal</div>
                </div>
                <div class="r-stat-item">
                    <div class="r-stat-num"><span class="counter" data-target="100">0</span>%</div>
                    <div class="r-stat-label">Alami tanpa tambahan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. KONTAK -->
    <section id="kontak" class="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info reveal">
                    <span class="label">Hubungi kami</span>
                    <h2>Kami siap melayani Anda</h2>

                    <div class="contact-list">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <div class="contact-text">Jl. Adi Sucipto No., 27, Ampenan Utara, Kec. Ampenan, Kota Mataram, Nusa Tenggara Bar. 83511</div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>
                            <div class="contact-text"><a href="https://wa.me/6282326999915" target="_blank">0823-2699-9915</a></div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <div class="contact-text">Senin–Sabtu, 08.00–22.00 WITA</div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <div class="contact-text"><a href="mailto:info@barujari.co.id">info@barujari.co.id</a></div>
                        </div>
                    </div>
                </div>
                <div class="contact-map-container reveal delay-200">
                    <div class="contact-map" style="overflow: hidden; display: block;">
                        <iframe
                            src="https://maps.google.com/maps?q=Jl.+Adi+Sucipto+No.+27,+Ampenan+Utara,+Kec.+Ampenan,+Kota+Mataram,+Nusa+Tenggara+Bar.+83511&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
