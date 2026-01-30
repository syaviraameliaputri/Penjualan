<?php
include '../koneksi.php';
include 'header.php';
?>

<div class="container">
  <div class="panel">
    <div class="panel-heading">
      <h4>Data Penjualan</h4>
    </div>

    <div class="panel-body">
      <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">
        Tambah Penjualan
      </a>
      <br><br>

      <table class="table table-bordered table-striped">
        <tr>
          <th width="1%">No</th>
          <th>Invoice</th>
          <th>Tanggal</th>
          <th>Nama Barang</th>
          <th>Total Harga</th>
          <th>User</th>
          <th width="20%">Opsi</th>
        </tr>

        <?php
        $no = 1;

        $query = "SELECT p.id_jual, p.tgl_jual, p.total_harga, b.nama_barang, u.username FROM penjualan p JOIN barang b ON p.id_barang = b.id_barang JOIN user u ON p.user_id = u.user_id ORDER BY p.id_jual DESC";

        $data = mysqli_query($koneksi, $query);

        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
          <td><?php echo $no++; ?></td>

          <td>
            <?php
              echo "INV-" . date('Y') . "-" . str_pad($d['id_jual'], 4, '0', STR_PAD_LEFT);
            ?>
          </td>

          <td><?php echo $d['tgl_jual']; ?></td>
          <td><?php echo $d['nama_barang']; ?></td>
          <td><?php echo "Rp ".number_format($d['total_harga']); ?></td>
          <td><?php echo $d['username']; ?></td>
          <td>
            <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>"target="_blank"class="btn btn-sm btn-warning">Invoice</a>
            <a href="penjualan_edit.php?id=<?php echo $d['id_jual']; ?>" class="btn btn-sm btn-info ">Edit</a>
            <a href="penjualan_hapus.php?id=<?php echo $d['id_jual']; ?>"class="btn btn-sm btn-danger"onclick="return confirm('Yakin dihapus?')">Hapus</a>
          </td>
        </tr>
        <?php } ?>

      </table>
    </div>
  </div>
</div>