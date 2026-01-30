<?php
include "../koneksi.php";

if (!isset($_GET['id'])) {echo "ID tidak ditemukan";exit;}

$id = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_jual='$id'");

if ($hapus) {echo "<script>alert('Data penjualan berhasil dihapus');window.location='penjualan.php';</script>";
} else {echo mysqli_error($koneksi);}
?>