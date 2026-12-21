<?php
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WebGIS SPAB Kabupaten Sleman</title>

    <meta name="description"
        content="WebGIS Persebaran Satuan Pendidikan Aman Bencana di Kabupaten Sleman.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/landing.css">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 85px;
        }

        .navbar-custom .nav-link {
            color: var(--text);
            font-weight: 600;
            padding: 10px 16px;
            transition: 0.3s ease;
        }

        .navbar-custom .nav-link:hover {
            color: var(--green);
        }

        .navbar-custom .nav-modal-link {
            background: transparent;
            border: none;
            font-family: inherit;
            cursor: pointer;
        }

        .navbar-custom .navbar-toggler {
            border: 1px solid rgba(24, 54, 83, 0.2);
        }

        .navbar-custom .navbar-toggler:focus {
            box-shadow: none;
        }

        .modal-content {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(16, 42, 67, 0.15);
        }

        .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid #edf0ed;
        }

        .modal-subtitle {
            display: block;
            margin-bottom: 6px;
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .modal-title {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .modal-body {
            padding: 28px;
        }

        .modal-footer {
            padding: 16px 28px;
            border-top: 1px solid #edf0ed;
        }

        .btn-modal-close {
            padding: 9px 22px;
            border: none;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-modal-close:hover {
            background: var(--navy-dark);
            color: #fff;
        }

        .info-modal-section {
            display: flex;
            gap: 18px;
            padding: 20px 0;
            border-bottom: 1px solid #edf0ed;
        }

        .info-modal-section:first-child {
            padding-top: 0;
        }

        .info-modal-section:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-modal-icon {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #edf4ef;
            color: var(--green);
            font-size: 21px;
        }

        .info-modal-section h6 {
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 16px;
            font-weight: 700;
        }

        .info-modal-section p {
            margin-bottom: 10px;
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.8;
        }

        .modal-link {
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .modal-link:hover {
            color: var(--navy);
        }

        .news-modal-image {
            width: 100%;
            height: 230px;
            margin-bottom: 22px;
            overflow: hidden;
            border-radius: 12px;
        }

        .news-modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .news-category {
            display: inline-block;
            margin-bottom: 12px;
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .news-title {
            margin-bottom: 14px;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.4;
        }

        .news-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
            color: var(--text-light);
            font-size: 12px;
        }

        .news-meta i {
            margin-right: 5px;
            color: var(--green);
        }

        .news-description {
            color: var(--text-light);
            font-size: 14px;
            line-height: 1.9;
            text-align: justify;
        }

        .btn-news-read {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 10px;
            padding: 11px 20px;
            border-radius: 8px;
            background: var(--navy);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .btn-news-read:hover {
            background: var(--green);
            color: #fff;
        }

        .news-source {
            margin-top: 18px;
            margin-bottom: 0;
            color: var(--text-light);
            font-size: 11px;
        }

        @media (max-width: 576px) {
            .modal-header,
            .modal-body {
                padding: 20px;
            }

            .modal-title,
            .news-title {
                font-size: 21px;
            }

            .news-modal-image {
                height: 180px;
            }

            .info-modal-section {
                gap: 12px;
            }

            .info-modal-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <span class="brand-logo">
                <i class="bi bi-shield-check"></i>
            </span>
            <span>
                <strong>SPAB</strong>
                <small>SLEMAN</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <a class="nav-link" href="#about">Tentang</a>

                <button class="nav-link nav-modal-link" type="button"
                    data-bs-toggle="modal" data-bs-target="#informasiModal">
                    Informasi
                </button>

                <button class="nav-link nav-modal-link" type="button"
                    data-bs-toggle="modal" data-bs-target="#beritaModal">
                    Berita
                </button>

            </div>
        </div>
    </div>
</nav>

<main>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="hero-content">

                        <h1>
                            Mewujudkan
                            <span>Pendidikan</span>
                            yang Aman dan
                            Tangguh Bencana
                        </h1>

                        <p class="hero-description">
                            Jelajahi informasi persebaran Satuan Pendidikan
                            Aman Bencana (SPAB) di Kabupaten Sleman melalui
                            visualisasi geografis yang interaktif dan informatif.
                        </p>

                        <div class="hero-buttons">
                            <a href="peta.php" class="btn btn-primary-custom">
                                Jelajahi Peta
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="data.php" class="btn btn-outline-custom">
                                Lihat Database
                            </a>
                        </div>

                        <div class="hero-location">
                            <i class="bi bi-geo-alt-fill"></i>
                            Kabupaten Sleman, Daerah Istimewa Yogyakarta
                        </div>

                    </div>
                </div>

                <!-- HERO VISUAL -->
                <div class="col-lg-6">
                    <div class="hero-visual">

                        <div class="hero-photo">
                            <img src="20250426162832.jpg"
                                alt="Ilustrasi lanskap alam">
                            <div class="photo-overlay"></div>
                        </div>

                        <!-- KARTU PETA PERSEBARAN SPAB -->
                        <div class="map-preview-card">

                            <div class="preview-header">
                                <div>
                                    <span class="preview-eyebrow">
                                        VISUALISASI SPASIAL
                                    </span>
                                    <h6>Persebaran SPAB</h6>
                                </div>

                                <span class="preview-icon">
                                    <i class="bi bi-map"></i>
                                </span>
                            </div>

                            <!-- GAMBAR PETA PNG -->
                            <div class="mini-map">
                                <img
                                    src="image.png"
                                    alt="Peta Persebaran SPAB Kabupaten Sleman"
                                    class="peta-spab-img">

                                <div class="map-label">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    Kabupaten Sleman
                                </div>
                            </div>

                            <div class="preview-footer">
                                <span>
                                    <span class="legend-dot"></span>
                                    Lokasi satuan pendidikan
                                </span>
                                <span>WebGIS SPAB</span>
                            </div>

                        </div>

                        <div class="floating-note">
                            <div class="floating-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <strong>102 Lokasi</strong>
                                <small>Data sekolah SPAB</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- TENTANG SPAB -->
    <section class="about-section" id="about">
        <div class="container">

            <div class="section-heading text-center">
                <span class="section-label">TENTANG WEBGIS</span>

                <h2>
                    Mengenal Satuan Pendidikan<br>
                    Aman Bencana
                </h2>

                <p>
                    Informasi spasial sebagai sarana mengenali persebaran
                    satuan pendidikan SPAB di Kabupaten Sleman.
                </p>
            </div>

            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <div class="about-visual">

                        <div class="about-image">
                            <img
                                src="bencana.png"
                                alt="Ilustrasi lingkungan pendidikan">
                        </div>

                        <div class="about-image-caption">
                            <i class="bi bi-mortarboard-fill"></i>
                            <div>
                                <strong>Lingkungan Pendidikan Aman</strong>
                                <span>Membangun kesiapsiagaan sejak dini</span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="about-content">

                        <h3>
                            Informasi Geografis untuk Mendukung
                            Kesiapsiagaan Bencana
                        </h3>

                        <p>
                            Satuan Pendidikan Aman Bencana (SPAB) merupakan
                            upaya untuk membangun lingkungan pendidikan yang
                            aman dari risiko bencana. Informasi mengenai
                            lokasi satuan pendidikan menjadi salah satu
                            aspek penting dalam mengenali persebaran SPAB.
                        </p>

                        <p>
                            WebGIS ini menyajikan data lokasi satuan
                            pendidikan SPAB di Kabupaten Sleman dalam
                            bentuk peta digital. Informasi tersebut dapat
                            digunakan untuk melihat persebaran sekolah,
                            mengenali wilayah administrasi, serta menelusuri
                            informasi setiap satuan pendidikan.
                        </p>

                        <div class="about-points">
                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Informasi lokasi sekolah
                            </div>

                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Pemetaan persebaran SPAB
                            </div>

                            <div>
                                <i class="bi bi-check-circle-fill"></i>
                                Informasi atribut satuan pendidikan
                            </div>
                        </div>

                        <a href="peta.php" class="text-link">
                            Lihat Peta Persebaran
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FITUR WEBGIS -->
    <section class="features-section">
        <div class="container">

            <div class="section-heading text-center">
                <span class="section-label">FITUR UTAMA</span>

                <h2>Jelajahi Informasi SPAB</h2>

                <p>
                    Berbagai fitur untuk membantu pengguna memahami
                    persebaran dan informasi satuan pendidikan.
                </p>
            </div>

            <div class="row g-4 justify-content-center">

                <div class="col-md-6">
                    <div class="feature-card">

                        <div class="feature-icon green">
                            <i class="bi bi-search"></i>
                        </div>

                        <h5>Pencarian dan Filter</h5>

                        <p>
                            Menelusuri sekolah berdasarkan nama,
                            kecamatan, dan bentuk pendidikan.
                        </p>

                        <a href="peta.php">
                            Cari Sekolah
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

                <div class="col-md-6">
                    <div class="feature-card">

                        <div class="feature-icon orange">
                            <i class="bi bi-database"></i>
                        </div>

                        <h5>Database SPAB</h5>

                        <p>
                            Melihat informasi atribut satuan pendidikan
                            yang tersimpan dalam database.
                        </p>

                        <a href="data.php">
                            Lihat Data
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<!-- MODAL INFORMASI -->
<div class="modal fade"
    id="informasiModal"
    tabindex="-1"
    aria-labelledby="informasiModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="modal-subtitle">WEBGIS SPAB SLEMAN</span>
                    <h5 class="modal-title" id="informasiModalLabel">
                        Informasi Sistem
                    </h5>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="info-modal-section">
                    <div class="info-modal-icon">
                        <i class="bi bi-database-fill"></i>
                    </div>

                    <div>
                        <h6>Sumber Data</h6>

                        <p>
                            Informasi persebaran Satuan Pendidikan Aman
                            Bencana (SPAB) pada WebGIS ini menggunakan
                            data yang bersumber dari Badan Nasional Penanggulangan
                            Bencana (BNPB) Kabupaten Sleman.
                        </p>

                        <a href="https://data.bnpb.go.id/dataset/sebaran-satuan-pendidikan-aman-bencana1"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="modal-link">
                            Kunjungi BNPB Kabupaten Sleman
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>

                <div class="info-modal-section">
                    <div class="info-modal-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <div>
                        <h6>Profil Kabupaten Sleman</h6>

                        <p>
                            Kabupaten Sleman merupakan salah satu wilayah
                            administratif di Daerah Istimewa Yogyakarta.
                            Wilayah ini memiliki karakteristik geografis
                            yang beragam, mulai dari kawasan lereng Gunung
                            Merapi hingga kawasan permukiman dan perkotaan.
                        </p>

                        <a href="https://slemankab.go.id/profil-kabupaten%20sleman/geografi/letak-dan-luas-wilayah/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="modal-link">
                            Informasi Profil Kabupaten Sleman
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-close"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<!-- MODAL BERITA -->
<div class="modal fade"
    id="beritaModal"
    tabindex="-1"
    aria-labelledby="beritaModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <span class="modal-subtitle">BERITA TERKINI</span>
                    <h5 class="modal-title" id="beritaModalLabel">
                        Informasi SPAB Sleman
                    </h5>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>

            <div class="modal-body">

                <div class="news-modal-image">
                    <img
                        src="berita.png"
                        alt="Ilustrasi kegiatan pendidikan">
                </div>

                <span class="news-category">
                    PENDIDIKAN DAN KEBENCANAAN
                </span>

                <h4 class="news-title">
                    10 Sekolah di Kapanewon Ngaglik Resmi Dikukuhkan
                    sebagai SPAB
                </h4>

                <div class="news-meta">
                    <span>
                        <i class="bi bi-calendar3"></i>
                        17 Desember 2026
                    </span>

                    <span>
                        <i class="bi bi-building"></i>
                        Pemerintah Kabupaten Sleman
                    </span>
                </div>

                <p class="news-description">
                    Sebanyak 10 sekolah di Kapanewon Ngaglik resmi
                    dikukuhkan sebagai Satuan Pendidikan Aman Bencana
                    (SPAB). Sekolah yang dikukuhkan terdiri atas tujuh
                    Sekolah Dasar (SD) dan tiga Sekolah Menengah Pertama
                    (SMP).
                </p>

                <p class="news-description">
                    Pengukuhan tersebut menjadi bagian dari upaya
                    memperkuat kesiapsiagaan satuan pendidikan dalam
                    menghadapi potensi bencana serta mendorong
                    terciptanya lingkungan belajar yang lebih aman.
                </p>

                <a href="https://slemankab.go.id/10-sekolah-di-kapanewon-ngaglik-resmi-dikukuhkan-sebagai-spab/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-news-read">
                    Baca Berita Selengkapnya
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <p class="news-source">
                    Sumber: Pemerintah Kabupaten Sleman
                </p>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-close"
                    data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>