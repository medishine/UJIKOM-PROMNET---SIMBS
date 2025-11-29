<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
$kategori = get_all_kategori();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kategori - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">SIMBS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Buku</a></li>
        <li class="nav-item"><a class="nav-link active" href="kategori.php">Kategori</a></li>
      </ul>
      <span class="navbar-text text-white me-2">Login sebagai: <b><?=htmlspecialchars($_SESSION['username'])?></b></span>
      <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kategori</h3>
    <a href="tambah_kategori.php" class="btn btn-primary">Tambah Kategori</a>
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-light"><tr><th>No</th><th>Nama Kategori</th><th>Tanggal Input</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php $no=1; foreach($kategori as $k): ?>
      <tr>
        <td><?=$no++?></td>
        <td><?=htmlspecialchars($k['nama_kategori'])?></td>
        <td><?=htmlspecialchars($k['tanggal_input'])?></td>
        <td>
          <a href="ubah_kategori.php?id=<?=$k['id_kategori']?>" class="btn btn-sm btn-warning">Ubah</a>
          <a href="hapus_kategori.php?id=<?=$k['id_kategori']?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach;?>
    </tbody>
  </table>

  <a href="index.php" class="btn btn-secondary">Kembali ke Buku</a>
</div>
</body>
</html>
