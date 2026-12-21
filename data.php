
<?php
require_once "koneksi.php";

// ============================================
// 1. PENGATURAN KONEKSI
// ============================================

if (!isset($conn) || !$conn) {
    die("Koneksi database gagal. Periksa file koneksi.php.");
}

// ============================================
// 2. PENGATURAN PENCARIAN DAN FILTER
// ============================================

$cari = trim($_GET['cari'] ?? '');
$kecamatan = trim($_GET['kecamatan'] ?? '');
$bentuk = trim($_GET['bentuk'] ?? '');

$batas = 10;
$halaman = max(1, (int)($_GET['halaman'] ?? 1));

// ============================================
// 3. FUNGSI PENGAMAN OUTPUT
// ============================================

function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// ============================================
// 4. MENGAMBIL PILIHAN FILTER
// ============================================

$daftarKecamatan = [];
$daftarBentuk = [];

$queryKecamatan = mysqli_query(
    $conn,
    "SELECT DISTINCT kecamatan
     FROM data_spab
     WHERE kecamatan IS NOT NULL
     AND kecamatan != ''
     ORDER BY kecamatan ASC"
);

if (!$queryKecamatan) {
    die("Gagal mengambil daftar kecamatan: " . e(mysqli_error($conn)));
}

while ($row = mysqli_fetch_assoc($queryKecamatan)) {
    $daftarKecamatan[] = $row['kecamatan'];
}


$queryBentuk = mysqli_query(
    $conn,
    "SELECT DISTINCT bentuk_pen
     FROM data_spab
     WHERE bentuk_pen IS NOT NULL
     AND bentuk_pen != ''
     ORDER BY bentuk_pen ASC"
);

if (!$queryBentuk) {
    die("Gagal mengambil bentuk pendidikan: " . e(mysqli_error($conn)));
}

while ($row = mysqli_fetch_assoc($queryBentuk)) {
    $daftarBentuk[] = $row['bentuk_pen'];
}

// ============================================
// 5. MENYUSUN KONDISI QUERY
// ============================================

$where = [];
$params = [];
$types = "";

if ($cari !== '') {
    $where[] = "nama_pen LIKE ?";
    $params[] = "%" . $cari . "%";
    $types .= "s";
}

if ($kecamatan !== '') {
    $where[] = "kecamatan = ?";
    $params[] = $kecamatan;
    $types .= "s";
}

if ($bentuk !== '') {
    $where[] = "bentuk_pen = ?";
    $params[] = $bentuk;
    $types .= "s";
}

$kondisi = "";

if (!empty($where)) {
    $kondisi = " WHERE " . implode(" AND ", $where);
}

// ============================================
// 6. MENGHITUNG JUMLAH DATA
// ============================================

$sqlJumlah = "
    SELECT COUNT(*) AS total
    FROM data_spab
    $kondisi
";

$stmtJumlah = mysqli_prepare($conn, $sqlJumlah);

if (!$stmtJumlah) {
    die("Query jumlah data gagal: " . e(mysqli_error($conn)));
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmtJumlah, $types, ...$params);
}

mysqli_stmt_execute($stmtJumlah);

$resultJumlah = mysqli_stmt_get_result($stmtJumlah);
$totalData = (int)mysqli_fetch_assoc($resultJumlah)['total'];

mysqli_stmt_close($stmtJumlah);

// ============================================
// 7. PENGATURAN PAGINATION
// ============================================

$totalHalaman = max(1, (int)ceil($totalData / $batas));

$halaman = min($halaman, $totalHalaman);

$offset = ($halaman - 1) * $batas;

$nomorAwal = $totalData > 0 ? $offset + 1 : 0;
$nomorAkhir = min($offset + $batas, $totalData);

// ============================================
// 8. MENGAMBIL DATA SESUAI FILTER
// ============================================

$sqlData = "
    SELECT
        objectid,
        nama_pen,
        bentuk_pen,
        status_pen,
        kecamatan,
        desa,
        dusun,
        tahun,
        ancaman
    FROM data_spab
    $kondisi
    ORDER BY objectid ASC
    LIMIT ? OFFSET ?
";

$stmtData = mysqli_prepare($conn, $sqlData);

if (!$stmtData) {
    die("Query data gagal: " . e(mysqli_error($conn)));
}

$paramsData = $params;
$typesData = $types . "ii";

$paramsData[] = $batas;
$paramsData[] = $offset;

mysqli_stmt_bind_param(
    $stmtData,
    $typesData,
    ...$paramsData
);

mysqli_stmt_execute($stmtData);

$resultData = mysqli_stmt_get_result($stmtData);

// ============================================
// 9. MEMBENTUK URL PAGINATION
// ============================================

function urlHalaman($nomor)
{
    $parameter = $_GET;
    $parameter['halaman'] = $nomor;

    return 'data.php?' . http_build_query($parameter);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Database SPAB | Kabupaten Sleman</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- BOOTSTRAP ICONS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- CSS CUSTOM -->
    <link rel="stylesheet" href="css/style.css">

    <style>

        /* =====================================
           DASAR HALAMAN
        ====================================== */

        body {
            background: #f5f7f8;
            color: #263b4d;
            font-family: 'DM Sans', sans-serif;
        }

        /* =====================================
           NAVBAR
        ====================================== */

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

        /* =====================================
           JUDUL HALAMAN
        ====================================== */

        .data-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #183653;
        }

        .data-heading p {
            color: #7d8995;
            margin-bottom: 0;
            font-size: 14px;
        }

        /* =====================================
           KARTU STATISTIK
        ====================================== */

        .summary-card {
            background: #ffffff;
            border: 1px solid #e6ebef;
            border-radius: 13px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(24, 54, 83, 0.035);
        }

        .summary-card p {
            color: #7d8995;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .summary-card h3 {
            font-size: 26px;
            font-weight: 800;
            margin: 0;
            color: #183653;
        }

        /* =====================================
           FILTER
        ====================================== */

        .filter-card {
            background: #ffffff;
            border: 1px solid #e6ebef;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 3px 12px rgba(24, 54, 83, 0.035);
        }

        .filter-card h5 {
            color: #183653;
            font-weight: 700;
        }

        .filter-card p {
            font-size: 13px;
            color: #8995a0;
        }

        .form-label {
            color: #34495b;
            font-size: 13px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            min-height: 43px;
            border-color: #dfe5e9;
            border-radius: 8px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #7894aa;
            box-shadow: 0 0 0 3px rgba(24, 54, 83, 0.08);
        }

        /* =====================================
           TOMBOL
        ====================================== */

        .btn-primary {
            background: #183653;
            border-color: #183653;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 15px;
        }

        .btn-primary:hover {
            background: #254b6c;
            border-color: #254b6c;
        }

        .btn-reset {
            background: #eef2f5;
            color: #183653;
            border: 1px solid #e0e7ed;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            padding: 10px 15px;
        }

        .btn-reset:hover {
            background: #e0e8ee;
            color: #183653;
        }

        /* =====================================
           TABEL DATA
        ====================================== */

        .data-card {
            background: #ffffff;
            border: 1px solid #e6ebef;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(24, 54, 83, 0.035);
        }

        .data-card-header {
            padding: 22px;
            border-bottom: 1px solid #e8edf0;
        }

        .data-card-header h5 {
            font-weight: 700;
            color: #183653;
            margin-bottom: 5px;
        }

        .data-card-header p {
            color: #8995a0;
            font-size: 13px;
            margin: 0;
        }

        .table {
            font-size: 13px;
            margin-bottom: 0;
        }

        .table thead th {
            background: #edf2f5;
            color: #29445b;
            font-weight: 700;
            white-space: nowrap;
            padding: 15px;
            border-bottom: 1px solid #dfe6eb;
        }

        .table tbody td {
            padding: 13px 15px;
            vertical-align: middle;
            color: #485968;
        }

        .table tbody tr:hover {
            background: #f5f8fa;
        }

        .table-responsive {
            min-height: 250px;
        }

        /* =====================================
           PAGINATION
        ====================================== */

        .pagination .page-link {
            color: #183653;
            border-color: #e0e7ed;
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: #183653;
            border-color: #183653;
            color: #ffffff;
        }

        .pagination .page-link:focus {
            box-shadow: none;
        }

        /* =====================================
           RESPONSIVE
        ====================================== */

        @media (max-width: 991px) {

            .navbar-custom .navbar-nav {
                padding: 12px 0;
            }

            .navbar-custom .nav-link {
                padding: 10px 0 !important;
            }

        }

        @media (max-width: 768px) {

            .data-heading h2 {
                font-size: 22px;
            }

            .summary-card {
                padding: 17px;
            }

            .summary-card h3 {
                font-size: 23px;
            }

            .filter-card {
                padding: 17px;
            }

            .data-card-header {
                padding: 17px;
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

                    <a class="nav-link" href="peta.php">
                        Peta Persebaran
                    </a>

                    <a class="nav-link active" href="data.php">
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

        <section class="data-heading mb-4">

            <h2>
                Database Satuan Pendidikan Aman Bencana
            </h2>

            <p>
                Kabupaten Sleman, Daerah Istimewa Yogyakarta
            </p>

        </section>


        <!-- =====================================
             STATISTIK DATA
        ====================================== -->

        <section class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="summary-card">

                    <p>Total Data SPAB</p>

                    <h3>
                        <?= number_format($totalData, 0, ',', '.') ?>
                    </h3>

                </div>

            </div>


            <div class="col-md-4">

                <div class="summary-card">

                    <p>Kecamatan Terdata</p>

                    <h3>
                        <?= number_format(count($daftarKecamatan), 0, ',', '.') ?>
                    </h3>

                </div>

            </div>


            <div class="col-md-4">

                <div class="summary-card">

                    <p>Data Per Halaman</p>

                    <h3>
                        <?= $totalData > 0 ? ($nomorAwal . '–' . $nomorAkhir) : '0' ?>
                    </h3>

                </div>

            </div>

        </section>


        <!-- =====================================
             FILTER DAN PENCARIAN
        ====================================== -->

        <section class="filter-card mb-4">

            <div class="mb-3">

                <h5 class="fw-bold mb-1">
                    Temukan Data Sekolah
                </h5>

                <p class="mb-0">
                    Cari dan saring informasi satuan pendidikan SPAB.
                </p>

            </div>


            <form action="data.php" method="GET">

                <div class="row g-3 align-items-end">

                    <!-- PENCARIAN NAMA SEKOLAH -->

                    <div class="col-lg-4 col-md-12">

                        <label class="form-label" for="cari">
                            Nama Sekolah
                        </label>

                        <input
                            type="text"
                            id="cari"
                            name="cari"
                            class="form-control"
                            placeholder="Masukkan nama sekolah..."
                            value="<?= e($cari) ?>"
                        >

                    </div>


                    <!-- FILTER KECAMATAN -->

                    <div class="col-lg-3 col-md-6">

                        <label class="form-label" for="kecamatan">
                            Kecamatan
                        </label>

                        <select
                            name="kecamatan"
                            id="kecamatan"
                            class="form-select">

                            <option value="">
                                Semua Kecamatan
                            </option>

                            <?php foreach ($daftarKecamatan as $item): ?>

                                <option
                                    value="<?= e($item) ?>"
                                    <?= $kecamatan === $item ? 'selected' : '' ?>
                                >

                                    <?= e($item) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- FILTER BENTUK PENDIDIKAN -->

                    <div class="col-lg-3 col-md-6">

                        <label class="form-label" for="bentuk">
                            Bentuk Pendidikan
                        </label>

                        <select
                            name="bentuk"
                            id="bentuk"
                            class="form-select">

                            <option value="">
                                Semua Jenjang
                            </option>

                            <?php foreach ($daftarBentuk as $item): ?>

                                <option
                                    value="<?= e($item) ?>"
                                    <?= $bentuk === $item ? 'selected' : '' ?>
                                >

                                    <?= e($item) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- TOMBOL PENCARIAN -->

                    <div class="col-lg-2 col-md-12 d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Cari

                        </button>

                        <a
                            href="data.php"
                            class="btn btn-reset w-100">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </section>


        <!-- =====================================
             TABEL DATA SPAB
        ====================================== -->

        <section class="data-card">

            <div class="data-card-header">

                <h5>
                    Data Satuan Pendidikan Aman Bencana
                </h5>

                <p>
                    Daftar sekolah yang terdaftar dalam database SPAB Kabupaten Sleman.
                </p>

            </div>


            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead>

                        <tr>

                            <th>No.</th>
                            <th>Nama Sekolah</th>
                            <th>Bentuk Pendidikan</th>
                            <th>Status</th>
                            <th>Kecamatan</th>
                            <th>Desa</th>
                            <th>Dusun</th>
                            <th>Tahun</th>
                            <th>Ancaman Bencana</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if ($totalData > 0): ?>

                            <?php $no = $nomorAwal; ?>

                            <?php while ($row = mysqli_fetch_assoc($resultData)): ?>

                                <tr>

                                    <td>
                                        <?= $no++ ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= e($row['nama_pen']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['bentuk_pen']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['status_pen']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['kecamatan']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['desa']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['dusun']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['tahun']) ?>
                                    </td>

                                    <td>
                                        <?= e($row['ancaman']) ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="9" class="text-center py-5">

                                    <i class="bi bi-database-x fs-2 text-secondary"></i>

                                    <p class="mt-2 mb-0">
                                        Data sekolah tidak ditemukan.
                                    </p>

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <!-- =====================================
                 INFORMASI DAN PAGINATION
            ====================================== -->

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 p-3">

                <div class="text-secondary small">

                    Menampilkan

                    <strong><?= $nomorAwal ?></strong>

                    sampai

                    <strong><?= $nomorAkhir ?></strong>

                    dari

                    <strong><?= $totalData ?></strong>

                    data.

                </div>


                <?php if ($totalHalaman > 1): ?>

                    <nav aria-label="Navigasi halaman">

                        <ul class="pagination pagination-sm mb-0">

                            <!-- SEBELUMNYA -->

                            <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">

                                <a
                                    class="page-link"
                                    href="<?= $halaman > 1 ? e(urlHalaman($halaman - 1)) : '#' ?>"
                                >

                                    Sebelumnya

                                </a>

                            </li>


                            <!-- NOMOR HALAMAN -->

                            <?php

                            $awal = max(1, $halaman - 2);
                            $akhir = min($totalHalaman, $halaman + 2);

                            ?>

                            <?php for ($i = $awal; $i <= $akhir; $i++): ?>

                                <li class="page-item <?= $i === $halaman ? 'active' : '' ?>">

                                    <a
                                        class="page-link"
                                        href="<?= e(urlHalaman($i)) ?>"
                                    >

                                        <?= $i ?>

                                    </a>

                                </li>

                            <?php endfor; ?>


                            <!-- BERIKUTNYA -->

                            <li class="page-item <?= $halaman >= $totalHalaman ? 'disabled' : '' ?>">

                                <a
                                    class="page-link"
                                    href="<?= $halaman < $totalHalaman ? e(urlHalaman($halaman + 1)) : '#' ?>"
                                >

                                    Berikutnya

                                </a>

                            </li>

                        </ul>

                    </nav>

                <?php endif; ?>

            </div>

        </section>


        <!-- TOMBOL KEMBALI KE PETA -->

        <div class="mt-4">

            <a href="peta.php" class="btn btn-primary">

                <i class="bi bi-map"></i>
                Lihat Peta Persebaran

            </a>

        </div>

    </main>


    <!-- BOOTSTRAP JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
mysqli_stmt_close($stmtData);
?>
