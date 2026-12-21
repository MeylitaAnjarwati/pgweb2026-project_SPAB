
<?php
require_once "koneksi.php";

// Mengambil jumlah seluruh data SPAB
$queryTotal = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM data_spab"
);

$totalSekolah = 0;

if ($queryTotal) {
    $hasilTotal = mysqli_fetch_assoc($queryTotal);
    $totalSekolah = (int) $hasilTotal['total'];
}

// Menghitung jumlah kecamatan yang memiliki data SPAB
$queryKecamatan = mysqli_query(
    $conn,
    "SELECT COUNT(DISTINCT kecamatan) AS total
     FROM data_spab
     WHERE kecamatan IS NOT NULL
     AND kecamatan != ''"
);

$totalKecamatan = 0;

if ($queryKecamatan) {
    $hasilKecamatan = mysqli_fetch_assoc($queryKecamatan);
    $totalKecamatan = (int) $hasilKecamatan['total'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peta Persebaran SPAB | Kabupaten Sleman</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Leaflet Fullscreen CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.fullscreen@3.0.2/Control.FullScreen.css">

    <!-- Leaflet Locate Control CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.css">

    <!-- Leaflet MiniMap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-minimap@3.6.1/dist/Control.MiniMap.min.css">

    <!-- CSS Halaman Peta -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        /* Navbar konsisten dengan landing page */

        .navbar-custom {
            background: #ffffff !important;
            border-bottom: 1px solid #e6e9e7;
            min-height: 76px;
        }

        .navbar-custom .navbar-brand {
            color: #183653 !important;
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 800;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: #183653;
            color: #ffffff;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .navbar-custom .nav-link {
            color: #647386 !important;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px !important;
            transition: 0.2s ease;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #183653 !important;
        }

        .navbar-custom .nav-link.active {
            font-weight: 800;
        }

        .navbar-custom .navbar-toggler {
            border-color: #dce3e8;
        }

        .navbar-custom .navbar-toggler:focus {
            box-shadow: none;
        }

        @media (max-width: 991px) {
            .navbar-custom .navbar-nav {
                padding: 12px 0;
            }

            .navbar-custom .nav-link {
                padding: 10px 0 !important;
            }
        }
    </style>

</head>

<body>

    <!-- =====================================
         NAVBAR
    ====================================== -->

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">

        <div class="container-fluid px-4">

            <!-- BRAND -->
            <a class="navbar-brand" href="index.php">

                <span>
                    WebGIS SPAB Sleman
                </span>

            </a>

            <!-- TOGGLER MOBILE -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- MENU NAVIGASI -->
            <div class="collapse navbar-collapse" id="navbarMenu">

                <div class="navbar-nav ms-auto align-items-lg-center">

                    <a class="nav-link" href="index.php">
                        Beranda
                    </a>

                    <a class="nav-link active" href="peta.php">
                        Peta Persebaran
                    </a>

                    <a class="nav-link" href="data.php">
                        Data SPAB
                    </a>

                </div>

            </div>

        </div>

    </nav>


    <!-- =====================================
         KONTEN UTAMA
    ====================================== -->

    <main class="container-fluid px-4 py-4">

        <!-- JUDUL HALAMAN -->
        <section class="page-heading mb-4">

            <h2>
                Peta Persebaran Satuan Pendidikan Aman Bencana
            </h2>

            <p>
                Kabupaten Sleman, Daerah Istimewa Yogyakarta
            </p>

        </section>


        <!-- =====================================
             STATISTIK
        ====================================== -->

        <section class="row g-3 mb-4">

            <!-- TOTAL SEKOLAH -->
            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon blue">
                        <i class="bi bi-building"></i>
                    </div>

                    <div>
                        <p>Total Sekolah SPAB</p>

                        <h3 id="totalSekolah">
                            <?= number_format($totalSekolah, 0, ',', '.') ?>
                        </h3>
                    </div>

                </div>

            </div>


            <!-- TOTAL KECAMATAN -->
            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon green">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div>
                        <p>Kecamatan Terdata</p>

                        <h3 id="totalKecamatan">
                            <?= number_format($totalKecamatan, 0, ',', '.') ?>
                        </h3>
                    </div>

                </div>

            </div>


            <!-- TITIK DITAMPILKAN -->
            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon orange">
                        <i class="bi bi-geo"></i>
                    </div>

                    <div>
                        <p>Titik Ditampilkan</p>

                        <h3 id="jumlahTampil">0</h3>
                    </div>

                </div>

            </div>

        </section>



        <!-- =====================================
             PANEL FILTER
        ====================================== -->

        <section class="filter-card mb-4">

            <div class="filter-heading">

                <div>
                    <h5>Temukan Sekolah</h5>
                    <p>Cari dan saring data sekolah SPAB</p>
                </div>

            </div>


            <div class="row g-3 align-items-end">

                <!-- PENCARIAN NAMA SEKOLAH -->
                <div class="col-lg-4 col-md-12">

                    <label for="cariSekolah" class="form-label">
                        Nama Sekolah
                    </label>

                    <input
                        type="text"
                        id="cariSekolah"
                        class="form-control"
                        placeholder="Masukkan nama sekolah...">

                </div>


                <!-- FILTER KECAMATAN -->
                <div class="col-lg-3 col-md-6">

                    <label for="filterKecamatan" class="form-label">
                        Kecamatan
                    </label>

                    <select
                        id="filterKecamatan"
                        class="form-select">

                        <option value="">
                            Semua Kecamatan
                        </option>

                    </select>

                </div>


                <!-- FILTER BENTUK PENDIDIKAN -->
                <div class="col-lg-3 col-md-6">

                    <label for="filterBentuk" class="form-label">
                        Bentuk Pendidikan
                    </label>

                    <select
                        id="filterBentuk"
                        class="form-select">

                        <option value="">
                            Semua Jenjang
                        </option>

                    </select>

                </div>


                <!-- RESET FILTER -->
                <div class="col-lg-2 col-md-12">

                    <button
                        type="button"
                        id="resetFilter"
                        class="btn btn-reset w-100">

                        Reset Filter

                    </button>

                </div>

            </div>

        </section>


        <!-- =====================================
             PETA INTERAKTIF
        ====================================== -->

        <section class="map-card">

            <!-- HEADER PETA -->
            <div class="map-header">

                <div>

                    <h5>
                        Peta  Persebaran SPAB
                    </h5>

                    <p>
                        Lokasi satuan pendidikan di Kabupaten Sleman
                    </p>

                </div>

            </div>


            <!-- AREA PETA LEAFLET -->
            <div id="map"></div>


            <!-- FOOTER PETA -->
            <div class="map-footer">

                <span>
                    Sumber data: data.bnpb.go.id
                </span>

                <span id="statusData">
                    Memuat data...
                </span>

            </div>

        </section>

    </main>


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Fullscreen -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet.fullscreen@3.0.2/Control.FullScreen.js"></script>

    <!-- Locate Control -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol@0.79.0/dist/L.Control.Locate.min.js"></script>

    <!-- MiniMap -->
    <script src="https://cdn.jsdelivr.net/npm/leaflet-minimap@3.6.1/dist/Control.MiniMap.min.js"></script>

    <!-- JavaScript Peta -->
    <script src="js/map.js"></script>

</body>

</html>
