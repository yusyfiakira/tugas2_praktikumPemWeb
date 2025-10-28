<?php
require __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$judul = trim($_POST['judul'] ?? '');
$genre = strtolower(trim($_POST['genre'] ?? ''));
$sutradara = trim($_POST['sutradara'] ?? '');
$tahun = intval($_POST['tahun'] ?? 0);

$allowed_genres = ['romance','action','horror','comedy'];

if ($judul === '' || $sutradara === '' || !in_array($genre, $allowed_genres, true) || $tahun < 1888 || $tahun > 2025) {
    header('Location: tambah.php');
    exit;
}

$stmt = $conn->prepare("INSERT INTO film (judul, genre, sutradara, tahun) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $judul, $genre, $sutradara, $tahun);
$stmt->execute();
$stmt->close();

header('Location: index.php?status=created');
exit;
