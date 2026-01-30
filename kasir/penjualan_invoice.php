<?php
include '../koneksi.php';

$id = $_GET['id'];

$query = "
  SELECT 
    p.id_jual,
    p.tgl_jual,
    p.total_harga,
    b.nama_barang,
    u.username
  FROM penjualan p
  JOIN barang b ON p.id_barang = b.id_barang
  JOIN user u ON p.user_id = u.user_id
  WHERE p.id_jual = '$id'
";

$data = mysqli_query($koneksi, $query);
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Invoice Penjualan</title>
  <style>
    body {
      font-family: Arial;
    }
    .invoice-box {
      width: 600px;
      margin: auto;
      border: 1px solid #000;
      padding: 20px;
    }
    h2 {
      text-align: center;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    table, th, td {
      border: 1px solid #000;
      padding: 8px;
    }
    .right {
      text-align: right;
    }
    .center {
      text-align: center;
    }
    .btn {
      margin-top: 20px;
      text-align: center;
    }
  </style>
</head>

<body>

<div class="invoice-box">
  <h2>INVOICE PENJUALAN</h2>
  <hr>

  <p>
    <b>Invoice :</b>
    <?php echo "INV-".date('Y')."-".str_pad($d['id_jual'], 4, '0', STR_PAD_LEFT); ?>
  </p>
  <p><b>Tanggal :</b> <?php echo $d['tgl_jual']; ?></p>
  <p><b>Kasir :</b> <?php echo $d['username']; ?></p>

  <table>
    <tr>
      <th>Nama Barang</th>
      <th class="right">Total Harga</th>
    </tr>
    <tr>
      <td><?php echo $d['nama_barang']; ?></td>
      <td class="right"><?php echo "Rp ".number_format($d['total_harga']); ?></td>
    </tr>
    <tr>
      <th class="right">TOTAL</th>
      <th class="right"><?php echo "Rp ".number_format($d['total_harga']); ?></th>
    </tr>
  </table>

  <div class="btn">
    <button onclick="window.print()">Cetak Invoice</button>
  </div>
</div>

</body>
</html>