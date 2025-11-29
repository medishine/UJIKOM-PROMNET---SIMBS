<?php
require("function.php");
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$perPage = 3;
$total = count_buku();
$pages = ceil($total / $perPage);
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page -1) * $perPage;

$buku = get_buku_paginated($perPage, $offset);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Data Buku - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">SIMBS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Buku</a></li>
        <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
      </ul>
      <span class="navbar-text text-white me-2">Login sebagai: <b><?=htmlspecialchars($_SESSION['username'])?></b></span>
      <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Buku</h3>
    <div>
      <a href="tambah_buku.php" class="btn btn-primary">Tambah Buku</a>
    </div>
  </div>

  <table class="table table-striped table-bordered">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Cover</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Harga</th>
        <th>Kategori</th>
        <th>Tanggal Input</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = $offset + 1; foreach($buku as $b): ?>
      <tr>
        <td><?=$no++?></td>

        <!-- Cover -->
        <td>
          <?php if (!empty($b['cover'])): ?>
            <img src="img/<?=htmlspecialchars($b['cover'])?>" width="60">
          <?php else: ?>
            <span class="text-muted">-</span>
          <?php endif; ?>
        </td>

        <td><?=htmlspecialchars($b['judul'])?></td>
        <td><?=htmlspecialchars($b['penulis'])?></td>
        <td><?=htmlspecialchars($b['penerbit'])?></td>

        <!-- Harga -->
        <td>Rp <?=number_format($b['harga'],0,',','.')?></td>

        <td><?=htmlspecialchars($b['nama_kategori'])?></td>
        <td><?=htmlspecialchars($b['tanggal_input'])?></td>
        <td><?=htmlspecialchars($b['keterangan'])?></td>

        <td>
          <a href="ubah_buku.php?id=<?=$b['id_buku']?>" class="btn btn-sm btn-success">Edit</a>
          <a href="hapus_buku.php?id=<?=$b['id_buku']?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus buku ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- pagination -->
  <nav>
    <ul class="pagination">
      <?php if($page>1): ?>
        <li class="page-item"><a class="page-link" href="?page=<?=$page-1?>">&laquo;</a></li>
      <?php endif;?>
      <?php for($i=1;$i<=$pages;$i++): ?>
        <li class="page-item <?=($i==$page)?'active':''?>"><a class="page-link" href="?page=<?=$i?>"><?=$i?></a></li>
      <?php endfor;?>
      <?php if($page<$pages): ?>
        <li class="page-item"><a class="page-link" href="?page=<?=$page+1?>">&raquo;</a></li>
      <?php endif;?>
    </ul>
  </nav>

</div>
</body>
</html>
