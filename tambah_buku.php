<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$kategori = get_all_kategori();
$error=""; $success="";

if (isset($_POST['tombol_tambah'])){
    if (tambah_buku($_POST) > 0) {
        $success = "Buku berhasil ditambahkan";
    } else {
        $error = "Gagal menambahkan buku (cek file cover)";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Buku - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Tambah Buku</h3>

  <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
  <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif;?>

  <form method="post" enctype="multipart/form-data">

    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Penulis</label>
      <input name="penulis" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Penerbit</label>
      <input name="penerbit" class="form-control">
    </div>

    <!-- Harga -->
    <div class="mb-3">
      <label class="form-label">Harga (Rp)</label>
      <input type="number" name="harga" class="form-control" required min="0">
    </div>

    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <select name="id_kategori" class="form-control" required>
        <option value="">-- Pilih --</option>
        <?php foreach($kategori as $k): ?>
          <option value="<?=$k['id_kategori']?>"><?=htmlspecialchars($k['nama_kategori'])?></option>
        <?php endforeach;?>
      </select>
    </div>

    <!-- Cover -->
    <div class="mb-3">
      <label class="form-label">Cover Buku</label>
      <input type="file" name="cover" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button name="tombol_tambah" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>

  </form>
</div>
</body>
</html>
