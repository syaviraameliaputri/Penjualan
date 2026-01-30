<?php
include '../koneksi.php';

$id    = $_POST['id_barang'];
$nama  = $_POST['nama_barang'];
$beli  = $_POST['harga_beli'];
$jual  = $_POST['harga_jual'];
$stok  = $_POST['stok'];

mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga_beli='$beli', harga_jual='$jual', stok='$stok' WHERE id_barang='$id'");

header("location:barang.php");