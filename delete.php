<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

require "connection.php";

// Terima body JSON
$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"] ?? null;

// Validasi ID
if (!$id || !is_numeric($id)) {
    echo json_encode([
        "status" => "error",
        "message" => "ID tidak valid atau tidak dikirim"
    ]);
    exit;
}

$sql = "DELETE FROM mhs_nama WHERE id='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "Data dengan ID $id berhasil dihapus"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($koneksi)
    ]);
}

mysqli_close($koneksi);
?>
