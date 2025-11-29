<?php
require("function.php");

// Wajib login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Cek ID ada atau tidak
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$buku = get_buku_by_id($id);

// Jika buku tidak ditemukan
if (!$buku) {
    header("Location: index.php");
    exit;
}

$kategori = get_all_kategori();
$error = "";
$success = "";

// Jika tombol ubah ditekan
if (isset($_POST['tombol_ubah'])) {

    // Tambahkan ID dan cover lama ke POST
    $_POST['id_buku'] = $id;
    $_POST['cover_lama'] = $buku['cover'];

    if (ubah_buku($_POST) > 0) {
        $success = "Data buku berhasil diubah!";
        $buku = get_buku_by_id($id); // refresh
    } else {
        $error = "Gagal mengubah data (cek format/ukuran file cover)";
    }
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ubah Buku - SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3>Ubah Buku</h3>

  <?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <?php if($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">

    <input type="hidden" name="id_buku" value="<?= $buku['id_buku'] ?>">
    <input type="hidden" name="cover_lama" value="<?= htmlspecialchars($buku['cover']) ?>">

    <!-- Judul -->
    <div class="mb-3">
      <label class="form-label">Judul</label>
      <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
    </div>

    <!-- Penulis -->
    <div class="mb-3">
      <label class="form-label">Penulis</label>
      <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
    </div>

    <!-- Penerbit -->
    <div class="mb-3">
      <label class="form-label">Penerbit</label>
      <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($buku['penerbit']) ?>">
    </div>

    <!-- Harga -->
    <div class="mb-3">
      <label class="form-label">Harga (Rp)</label>
      <input type="number" name="harga" class="form-control" min="0"
             value="<?= htmlspecialchars($buku['harga']) ?>">
    </div>

    <!-- Kategori -->
    <div class="mb-3">
      <label class="form-label">Kategori</label>
      <select name="id_kategori" class="form-control" required>
        <?php foreach($kategori as $k): ?>
          <option value="<?= $k['id_kategori'] ?>"
            <?= ($k['id_kategori'] == $buku['id_kategori']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($k['nama_kategori']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Cover -->
    <div class="mb-3">
      

      <label class="form-label">Ganti Cover</label>
      <input type="file" name="cover" class="form-control" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <!-- Keterangan -->
    <div class="mb-3">
      <label class="form-label">Keterangan</label>
      <textarea name="keterangan" class="form-control"><?= htmlspecialchars($buku['keterangan']) ?></textarea>
    </div>

    <button name="tombol_ubah" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>

  </form>
</div>
</body>
</html>
