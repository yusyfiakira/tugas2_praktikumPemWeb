<?php require __DIR__ . '/connection.php'; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajemen Film</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="index.php">Manajemen Film</a>
    <div class="navbar-nav">
      <a class="nav-link" href="index.php">Home</a>
      <a class="nav-link" href="tambah.php">Tambah Film</a>
    </div>
  </div>
</nav>
<div class="container">
  <div class="col-lg-6 mx-auto">
    <div class="p-4 bg-white rounded-3 shadow-sm">
      <h1 class="h4 mb-4 text-center">Tambah FILM</h1>
      <form method="POST" action="create.php" novalidate>
        <div class="mb-3">
          <label class="form-label">Judul Film</label>
          <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Genre</label>
          <select name="genre" class="form-select" required>
            <option value="">-- Pilih Genre --</option>
            <option value="romance">Romance</option>
            <option value="action">Action</option>
            <option value="horror">Horror</option>
            <option value="comedy">Comedy</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Sutradara</label>
          <input type="text" name="sutradara" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tahun</label>
          <input type="number" name="tahun" class="form-control" min="1888" max="2025" required>
          <div class="form-text">Rentang yang diperbolehkan: 1888 - 2025.</div>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-success">Tambah</button>
        </div>
      </form>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>