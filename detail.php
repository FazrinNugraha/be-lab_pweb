<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require "connection.php";

/* Validasi parameter */
if (!isset($_GET['id']) || $_GET['id'] === '') {
    echo json_encode([
        "data" => null,
        "message" => "ID tidak dikirim"
    ]);
    exit;
}

/* Ambil ID */
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

/* Query READ BY ID */
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM mhs_nama WHERE id = '$id' LIMIT 1"
);

/* Cek query */
if (!$query) {
    echo json_encode([
        "data" => null,
        "error" => mysqli_error($koneksi)
    ]);
    exit;
}

/* Ambil data */
$data = mysqli_fetch_assoc($query);

/* Response */
echo json_encode([
    "data" => $data
]);
