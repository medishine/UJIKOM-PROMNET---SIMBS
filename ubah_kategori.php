<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
if (!isset($_GET['id'])) { header("Location: kategori.php"); exit; }
$id = (int)$_GET['id'];
$k = get_kategori_by_id($id);
if (!$k) { header("Location: kategori.php"); exit; }
$error=""; $success="";
if (isset($_POST['submit'])){
    $_POST['id_kategori'] = $id;
    if (ubah_kategori($_POST) > 0) {
        $success = "Kategori berhasil diubah";
        $k = get_kategori_by_id($id);
    } else $error = "Gagal mengubah kategori (atau tidak ada perubahan)";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ubah Kategori - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Ubah Kategori</h3>
  <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
  <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif;?>
  <form method="post">
    <input type="hidden" name="id_kategori" value="<?=$k['id_kategori']?>">
    <div class="mb-3">
      <label class="form-label">Nama Kategori</label>
      <input name="nama_kategori" class="form-control" value="<?=htmlspecialchars($k['nama_kategori'])?>" required>
    </div>
    <button name="submit" class="btn btn-warning">Simpan</button>
    <a href="kategori.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
