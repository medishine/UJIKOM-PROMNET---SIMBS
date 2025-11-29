<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
$error=""; $success="";
if (isset($_POST['submit'])){
    if (tambah_kategori($_POST) > 0) {
        $success = "Kategori berhasil ditambahkan";
    } else $error = "Gagal menambahkan kategori";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Kategori - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Kategori</h3>
  <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
  <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif;?>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Nama Kategori</label>
      <input name="nama_kategori" class="form-control" required>
    </div>
    <button name="submit" class="btn btn-primary">Simpan</button>
    <a href="kategori.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
