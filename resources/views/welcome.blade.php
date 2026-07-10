<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="YummyScans adalah platform baca manga, manhwa, dan manhua dengan katalog cepat, bookmark, riwayat baca, dan reader horizontal yang nyaman.">

        <title>YummyScans - Baca Komik Tanpa Ribet</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a class="skip-link" href="#content">Lewati ke konten</a>

        <header class="site-header" aria-label="Navigasi utama">
            <a class="brand-mark" href="/" aria-label="YummyScans beranda">
                <span class="brand-seal" aria-hidden="true">YS</span>
                <span>YummyScans</span>
            </a>

            <nav class="main-nav" aria-label="Menu">
                <a href="#katalog">Katalog</a>
                <a href="#reader">Reader</a>
                <a href="#fitur">Fitur</a>
                <a href="#roadmap">Roadmap</a>
            </nav>

            <div class="header-actions">
                <a class="nav-link" href="#history">Riwayat</a>
                <a class="button button-small button-primary" href="#katalog">Mulai Baca</a>
            </div>
        </header>

        <main id="content">
            <section class="hero-section" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow">Manga. Manhwa. Manhua.</p>
                    <h1 id="hero-title">Baca lanjut tanpa hilang posisi.</h1>
                    <p class="hero-lede">Katalog cepat, bookmark komik, dan reader horizontal untuk sesi baca panjang.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#katalog">Mulai Baca</a>
                        <a class="button button-secondary" href="#reader">Lihat Reader</a>
                    </div>
                </div>

                <div class="hero-art" aria-label="Ilustrasi panel komik YummyScans">
                    <img src="/images/yummyscans-hero.png" alt="Kolase panel komik gelap dengan garis tinta, screentone, dan aksen teal">
                    <div class="hero-art-card hero-art-card-one">
                        <span class="mono-label">Ch. 142</span>
                        <strong>Terakhir dibaca</strong>
                    </div>
                    <div class="hero-art-card hero-art-card-two">
                        <span class="progress-track"><span style="width: 72%"></span></span>
                        <strong>Progress otomatis</strong>
                    </div>
                </div>
            </section>

            <section class="quick-search" aria-labelledby="search-title">
                <div>
                    <h2 id="search-title">Cari komik tanpa buka banyak tab.</h2>
                    <p>Temukan judul, pilih tipe komik, lalu lanjutkan dari chapter terakhir yang tersimpan.</p>
                </div>

                <form class="search-panel" action="#katalog" method="GET">
                    <label for="q">Judul atau alternative title</label>
                    <div class="search-row">
                        <input id="q" name="q" type="search" placeholder="Contoh: return of the mount hua sect">
                        <button class="button button-primary" type="submit">Cari</button>
                    </div>
                    <div class="filter-row" aria-label="Filter type komik">
                        <button class="filter-chip is-active" type="button" data-filter="semua">Semua</button>
                        <button class="filter-chip" type="button" data-filter="manga">Manga</button>
                        <button class="filter-chip" type="button" data-filter="manhwa">Manhwa</button>
                        <button class="filter-chip" type="button" data-filter="manhua">Manhua</button>
                    </div>
                </form>
            </section>

            <section class="catalog-section" id="katalog" aria-labelledby="catalog-title">
                <div class="section-heading">
                    <h2 id="catalog-title">Update yang enak dipilih.</h2>
                    <p>Card memakai rasio cover 2:3, badge hanko untuk chapter baru, dan metadata ringkas supaya mata cepat memindai.</p>
                </div>

                <div class="catalog-grid" data-comic-grid>
                    <article class="comic-card" data-type="manhwa">
                        <a href="#reader" aria-label="Preview Ghost Market di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-ghost-market/480/720" alt="Cover komik Ghost Market">
                                <span class="hanko-stamp">BARU</span>
                            </span>
                            <span class="comic-title">Ghost Market</span>
                            <span class="comic-meta"><span class="type-tag manhwa">Manhwa</span> Ch. 48</span>
                        </a>
                    </article>

                    <article class="comic-card" data-type="manga">
                        <a href="#reader" aria-label="Preview Kurogane No Rain di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-kurogane-rain/480/720" alt="Cover komik Kurogane No Rain">
                            </span>
                            <span class="comic-title">Kurogane No Rain</span>
                            <span class="comic-meta"><span class="type-tag manga">Manga</span> Ch. 12.5</span>
                        </a>
                    </article>

                    <article class="comic-card" data-type="manhua">
                        <a href="#reader" aria-label="Preview Jade Courier di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-jade-courier/480/720" alt="Cover komik Jade Courier">
                            </span>
                            <span class="comic-title">Jade Courier</span>
                            <span class="comic-meta"><span class="type-tag manhua">Manhua</span> Ch. 91</span>
                        </a>
                    </article>

                    <article class="comic-card" data-type="manhwa">
                        <a href="#reader" aria-label="Preview Solo Kitchen Raid di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-solo-kitchen-raid/480/720" alt="Cover komik Solo Kitchen Raid">
                                <span class="hanko-stamp">BARU</span>
                            </span>
                            <span class="comic-title">Solo Kitchen Raid</span>
                            <span class="comic-meta"><span class="type-tag manhwa">Manhwa</span> Ch. 37</span>
                        </a>
                    </article>

                    <article class="comic-card" data-type="manga">
                        <a href="#reader" aria-label="Preview Paper Lantern Club di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-paper-lantern-club/480/720" alt="Cover komik Paper Lantern Club">
                            </span>
                            <span class="comic-title">Paper Lantern Club</span>
                            <span class="comic-meta"><span class="type-tag manga">Manga</span> Ch. 22</span>
                        </a>
                    </article>

                    <article class="comic-card" data-type="manhua">
                        <a href="#reader" aria-label="Preview Dragon Ink Apothecary di reader">
                            <span class="cover-frame">
                                <img src="https://picsum.photos/seed/yummyscans-dragon-ink-apothecary/480/720" alt="Cover komik Dragon Ink Apothecary">
                            </span>
                            <span class="comic-title">Dragon Ink Apothecary</span>
                            <span class="comic-meta"><span class="type-tag manhua">Manhua</span> Ch. 64</span>
                        </a>
                    </article>
                </div>

                <div class="catalog-empty" data-empty-state role="status" aria-live="polite" hidden>
                    <strong>Belum ada komik untuk filter ini.</strong>
                    <span>Pilih tipe lain atau tampilkan semua katalog.</span>
                </div>
            </section>

            <section class="history-section" id="history" aria-labelledby="history-title">
                <div class="history-card">
                    <div>
                        <h2 id="history-title">Lanjutkan membaca.</h2>
                        <p>History login tersimpan di server. Guest tetap bisa lanjut membaca dari perangkat yang sama.</p>
                    </div>
                    <a class="button button-secondary" href="#history">Buka Riwayat</a>
                </div>

                <div class="history-list" aria-label="Contoh riwayat baca">
                    <a href="#reader" class="history-item">
                        <span class="history-cover"></span>
                        <span>
                            <strong>Ghost Market</strong>
                            <small>Chapter 48 tersimpan otomatis</small>
                        </span>
                        <span class="mono-value">72%</span>
                    </a>
                    <a href="#reader" class="history-item">
                        <span class="history-cover cover-two"></span>
                        <span>
                            <strong>Paper Lantern Club</strong>
                            <small>Chapter 22 dari localStorage</small>
                        </span>
                        <span class="mono-value">31%</span>
                    </a>
                </div>
            </section>

            <section class="reader-section" id="reader" aria-labelledby="reader-title">
                <div class="reader-copy">
                    <h2 id="reader-title">Reader horizontal yang tidak mengganggu panel.</h2>
                    <p>Scroll-snap menjaga halaman tetap rapi. Kontrol cukup besar untuk sentuhan dan tetap jelas untuk keyboard.</p>
                </div>

                <div class="reader-demo" aria-label="Preview reader horizontal">
                    <div class="reader-topbar">
                        <span>Ghost Market</span>
                        <span class="mono-label">Ch. 48</span>
                    </div>
                    <div class="reader-pages">
                        <img src="/images/yummyscans-hero.png" alt="Panel baca halaman pertama">
                        <img src="/images/yummyscans-hero.png" alt="Panel baca halaman kedua">
                        <img src="/images/yummyscans-hero.png" alt="Panel baca halaman ketiga">
                    </div>
                    <div class="reader-progress" aria-hidden="true"><span></span></div>
                    <div class="reader-controls" aria-label="Navigasi reader">
                        <button type="button" aria-label="Chapter sebelumnya">←</button>
                        <button type="button" aria-label="Chapter berikutnya">→</button>
                    </div>
                </div>
            </section>

            <section class="feature-section" id="fitur" aria-labelledby="feature-title">
                <div class="section-heading">
                    <h2 id="feature-title">Fokus MVP, tidak melebar.</h2>
                    <p>Fitur premium dan iklan sengaja ditahan. Versi pertama beres dulu untuk baca, cari, bookmark, dan admin upload.</p>
                </div>

                <div class="feature-board">
                    <article class="feature-panel feature-large">
                        <span class="mono-label">Discovery</span>
                        <h3>Tab Terbaru dan Populer.</h3>
                        <p>Urutan terbaru memakai waktu publikasi chapter. Populer memakai jumlah views komik.</p>
                    </article>
                    <article class="feature-panel tone-teal">
                        <h3>Bookmark level komik</h3>
                        <p>Simpan komik favorit tanpa membebani pembaca dengan notifikasi tambahan.</p>
                    </article>
                    <article class="feature-panel tone-gold">
                        <h3>Admin manual dulu</h3>
                        <p>Tambah komik, upload cover, dan susun chapter dengan form yang jelas.</p>
                    </article>
                    <article class="feature-panel tone-line">
                        <h3>State siap pakai</h3>
                        <div class="state-row">
                            <span>Loading</span>
                            <span class="skeleton-line"></span>
                        </div>
                        <div class="state-row">
                            <span>Kosong</span>
                            <span>Jelajahi katalog</span>
                        </div>
                        <div class="state-row">
                            <span>Error</span>
                            <span>Coba lagi</span>
                        </div>
                        <div class="state-row">
                            <span>Saved</span>
                            <span>Bookmark aktif</span>
                        </div>
                    </article>
                </div>
            </section>

            <section class="roadmap-section" id="roadmap" aria-labelledby="roadmap-title">
                <h2 id="roadmap-title">Urutan kerja yang realistis.</h2>
                <div class="roadmap-track">
                    <article>
                        <strong>Fondasi</strong>
                        <p>Migration, auth Jetstream, admin CRUD.</p>
                    </article>
                    <article>
                        <strong>Core Reading</strong>
                        <p>Listing, detail komik, reader horizontal.</p>
                    </article>
                    <article>
                        <strong>Retensi</strong>
                        <p>History, bookmark, search dan filter.</p>
                    </article>
                    <article>
                        <strong>Otomasi</strong>
                        <p>Scraping queue setelah risiko legal dipantau.</p>
                    </article>
                </div>
            </section>
        </main>

        <footer class="site-footer">
            <span>YummyScans</span>
            <span>Ink & Panel untuk katalog, history, reader, dan admin.</span>
        </footer>
    </body>
</html>
