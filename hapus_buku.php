<?php
require("function.php");
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = (int)$_GET['id'];
if (hapus_buku($id) > 0) {
    echo "<script>alert('Buku berhasil dihapus');window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus buku');window.location='index.php';</script>";
}
?>
