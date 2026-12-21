<?php
header("Content-Type: application/json; charset=UTF-8");

require_once "../koneksi.php";

// Mengambil data SPAB dari database
$sql = "SELECT
            objectid,
            nama_pen,
            bentuk_pen,
            status_pen,
            kecamatan,
            desa,
            dusun,
            tahun,
            ancaman,
            x,
            y
        FROM data_spab
        WHERE x IS NOT NULL
        AND y IS NOT NULL
        AND x != 0
        AND y != 0";

$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data SPAB"
    ]);

    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "jumlah_data" => count($data),
    "data" => $data
], JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>