<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</head>
<body style="background: #f0f0f0;">
    <?php
        session_start();
        if ($_SESSION['status']!="login"){
            header("location:../index.php?pesan=belum_login");
        }
    ?>

    <nav class="navbar navbar-inverse"style="border-radius: 0px;">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">PENJUALAN</a>
            </div>
            <div class="collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="index.php"><i class="glyphicon glyphicon-home"></i>Dasboard</a></li>
                    <li><a href="barang.php"><i class="glyphicon glyphicon-user"></i>Data Barang</a></li>
                    <li><a href="penjualan.php"><i class="glyphicon glyphicon-random"></i>Penjualan</a></li>
                    <li><a href="laporan.php"><i class="glyphicon glyphicon-user"></i>Laporan</a></li>
                    <li><a href="user.php"><i class="glyphicon glyphicon-list-alt"></i>User</a></li>

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="glyphicon glyphicon-wrench"></i>Pengaturan<span class="carret"></span></a>
                        <ul class="dropdown-menu">
                            <li><a href="ganti_password.php"><i glyphicon glyphicon-lock></i>Ganti Password</a></li>
                        </ul>
                    </li>

                    <li><a href="logout.php"><i class="glyphicon glyphicon-log-out"></i>Log Out</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><p class="navbar-text">Halo, <b> <?php echo $_SESSION['username']; ?></b>!</p></li>
                </ul>
            </div>
        </div>
    </nav>
</body>
</html>