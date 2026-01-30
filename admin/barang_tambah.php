<?php
include 'header.php';
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_barang'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    mysqli_query($koneksi, "INSERT INTO barang (nama_barang, harga_beli, harga_jual, stok) VALUES ('$nama','$harga_beli','$harga_jual','$stok')");
    echo "<script>alert('Barang berhasil ditambahkan'); window.location='barang.php';</script>";
}
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Tambah Barang</h4>
        </div>
        <div class="panel-body">
            <form method="post">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
