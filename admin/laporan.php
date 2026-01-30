<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h4>Laporan Penjualan</h4>
		</div>

		<div class="panel-body">
			<table class="table table-bordered table-striped">
				<tr>
					<th>No</th>
					<th>ID Jual</th>
					<th>Tanggal</th>
					<th>Nama User</th>
					<th>Nama Barang</th>
					<th>Total Harga</th>
				</tr>

				<?php
				$no = 1;
				$total = 0;

				$data = mysqli_query($koneksi,"
					SELECT penjualan.*, user.user_nama, barang.nama_barang
					FROM penjualan
					JOIN user ON penjualan.user_id = user.user_id
					JOIN barang ON penjualan.id_barang = barang.id_barang
					ORDER BY penjualan.id_jual DESC
				");

				while($d = mysqli_fetch_array($data)){
					$total += $d['total_harga'];
				?>
				<tr>
					<td><?= $no++; ?></td>
					<td><?= $d['id_jual']; ?></td>
					<td><?= $d['tgl_jual']; ?></td>
					<td><?= $d['user_nama']; ?></td>
					<td><?= $d['nama_barang']; ?></td>
					<td>Rp <?= number_format($d['total_harga']); ?></td>
				</tr>
				<?php } ?>

				<tr>
					<th colspan="5" class="text-right">Total Penjualan</th>
					<th>Rp <?= number_format($total); ?></th>
				</tr>
			</table>
		</div>
	</div>
</div>

<?php include 'footer.php'; ?>