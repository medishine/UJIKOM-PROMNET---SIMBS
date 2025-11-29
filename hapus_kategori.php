<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
if (!isset($_GET['id'])) { header("Location: kategori.php"); exit; }
$id = (int)$_GET['id'];
if (hapus_kategori($id) > 0) {
    echo "<script>alert('Kategori berhasil dihapus');window.location='kategori.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus kategori');window.location='kategori.php';</script>";
}
?>
