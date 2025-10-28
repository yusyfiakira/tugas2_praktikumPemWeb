<?php
require __DIR__ . '/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$judul = trim($_POST['judul'] ?? '');
$genre = strtolower(trim($_POST['genre'] ?? ''));
$sutradara = trim($_POST['sutradara'] ?? '');
$tahun = intval($_POST['tahun'] ?? 0);

$allowed_genres = ['romance','action','horror','comedy'];

if ($id <= 0 || $judul === '' || $sutradara === '' || !in_array($genre, $allowed_genres, true) || $tahun < 1888 || $tahun > 2025) {
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare("UPDATE film SET judul = ?, genre = ?, sutradara = ?, tahun = ? WHERE id = ?");
$stmt->bind_param("sssii", $judul, $genre, $sutradara, $tahun, $id);
$stmt->execute();
$stmt->close();

header('Location: index.php?status=updated');
exit;
