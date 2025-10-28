<?php
require __DIR__ . '/connection.php';
$status = $_GET['status'] ?? null;

// Ambil semua data film
$result = $conn->query("SELECT id, judul, genre, sutradara, tahun FROM film ORDER BY id DESC");
?>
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
  <div class="p-4 bg-white rounded-3 shadow-sm">
    <h1 class="h4 mb-4">Selamat Datang di Manajemen Film</h1>

    <?php if ($status): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php
          if ($status === 'created') { echo 'Data film berhasil ditambahkan.'; }
          elseif ($status === 'updated') { echo 'Data film berhasil diperbarui.'; }
          elseif ($status === 'deleted') { echo 'Data film berhasil dihapus.'; }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-success">
          <tr>
            <th style="width:60px;">No</th>
            <th>Judul Film</th>
            <th style="width:140px;">Genre</th>
            <th style="width:140px;">Tahun Rilis</th>
            <th>Sutradara</th>
            <th style="width:160px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($row['judul']) ?></td>
                <td><?= ucfirst(esc($row['genre'])) ?></td>
                <td><?= esc($row['tahun']) ?></td>
                <td><?= esc($row['sutradara']) ?></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                  <a class="btn btn-sm btn-danger" href="delete.php?id=<?= (int)$row['id'] ?>"
                     onclick="return confirm('Apakah kamu yakin?')">Delete</a>
                </td>
              </tr>
            <?php endwhile;
          else: ?>
            <tr>
              <td colspan="6" class="text-center text-muted">Tidak ada data film.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>