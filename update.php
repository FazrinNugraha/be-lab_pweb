<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

require 'connection.php';

$data = json_decode(file_get_contents("php://input"), true);

$npm = $data["npm"];
$nama = $data["nama"];
$kelas = $data["kelas"];

$sql = "UPDATE mhs_nama SET nama='$nama', kelas='$kelas' WHERE npm='$npm'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(["status" => "success", "message" => "Data berhasil diupdate"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($koneksi)]);
}

mysqli_close($koneksi);
?>
