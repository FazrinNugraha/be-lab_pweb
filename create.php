<?php
// 1. Header CORS (PENTING: Ubah port jika React kamu tidak jalan di 5173)
// Gunakan tanda bintang '*' untuk mengizinkan semua port saat development
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// 2. Handle Preflight Request (Browser cek koneksi dulu sebelum kirim data)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

header('Content-Type: application/json');

// 3. Panggil file koneksi
require('connection.php');

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 4. Ambil data dengan pengecekan (agar tidak error jika kosong)
    $npm   = $_POST['npm'] ?? '';
    $nama  = $_POST['nama'] ?? '';
    $kelas = $_POST['kelas'] ?? '';

    // Validasi input tidak boleh kosong
    if (!empty($npm) && !empty($nama) && !empty($kelas)) {
        
        // 5. Query AMAN menggunakan Prepared Statement (Mencegah SQL Injection)
        // Pastikan nama tabel 'mhs_nama' SESUAI dengan database kamu
        $query = "INSERT INTO mhs_nama (npm, nama, kelas) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);

        if ($stmt) {
            // "sss" artinya string, string, string
            mysqli_stmt_bind_param($stmt, "sss", $npm, $nama, $kelas);
            
            if (mysqli_stmt_execute($stmt)) {
                $response['status'] = 'success';
                $response['message'] = 'Data berhasil ditambahkan.';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Gagal menyimpan data.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Query error: ' . mysqli_error($koneksi);
        }

    } else {
        $response['status'] = 'error';
        $response['message'] = 'Data tidak lengkap (Nama, NPM, atau Kelas kosong).';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Metode request salah (Harus POST).';
}

mysqli_close($koneksi);
echo json_encode($response);
?>