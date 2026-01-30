<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$d = mysqli_fetch_assoc($barang);

if(isset($_POST['update'])){
    $nama = $_POST['nama_barang'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga_beli='$harga_beli', harga_jual='$harga_jual', stok='$stok' WHERE id_barang='$id'");
    echo "<script>alert('Barang berhasil diupdate'); window.location='barang.php';</script>";
}
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Edit Barang</h4>
        </div>
        <div class="panel-body">
            <form method="post">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $d['nama_barang']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" value="<?= $d['harga_beli']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" value="<?= $d['harga_jual']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $d['stok']; ?>" required>
                </div>
                <input type="submit" name="update" value="Update" class="btn btn-primary">
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
