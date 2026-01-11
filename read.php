
<?php
// ===== HEADER CORS =====
header("Content-Type: application/json");

// Izinkan request dari Vite (localhost:5173)
header("Access-Control-Allow-Origin: *");

// Izinkan metode HTTP
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Izinkan header custom
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Tangani preflight OPTIONS request (harus sebelum include / echo)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ===== LANJUTKAN KODE =====
require('connection.php');

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT * FROM mhs_nama";
    $result = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = array();

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = array(
                "id" => $row['id'],
                "npm" => $row['npm'],
                "nama" => $row['nama'],
                "kelas" => $row['kelas']
            );
        }

        $response['status'] = 'success';
        $response['data'] = $data;
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Tidak ada data.';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Metode HTTP tidak valid.';
}

mysqli_close($koneksi);

// Output final JSON
echo json_encode($response);
?>
