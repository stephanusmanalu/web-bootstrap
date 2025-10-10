<?php
include "koneksi.php";

$apiKey = "eb41405ad6c71e23bdd556358367958c"; // ganti dengan API key sendiri
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data gunung
$sql = "SELECT * FROM gunung WHERE id = $id";
$result = $koneksi->query($sql);
$gunung = $result->fetch_assoc();

if (!$gunung) {
    echo json_encode(['error' => 'Gunung tidak ditemukan']);
    exit;
}

$lat = $gunung['latitude'];
$lon = $gunung['longitude'];

// Ambil data cuaca dari API
$url = "https://api.openweathermap.org/data/2.5/weather?lat=$lat&lon=$lon&appid=$apiKey&units=metric&lang=id";

// Gunakan file_get_contents dengan pengecekan error
$response = @file_get_contents($url);
if (!$response) {
    echo json_encode(['error' => 'Gagal mengambil data cuaca']);
    exit;
}

$data = json_decode($response, true);
if (!$data || !isset($data['main'])) {
    echo json_encode(['error' => 'Data cuaca tidak tersedia']);
    exit;
}

// Ambil data penting
$cuaca = [
    'nama' => $gunung['judul'],
    'suhu' => $data['main']['temp'],
    'kondisi' => $data['weather'][0]['description'],
    'kelembapan' => $data['main']['humidity'],
    'icon' => $data['weather'][0]['icon']
];

header('Content-Type: application/json');
echo json_encode($cuaca);
?>
