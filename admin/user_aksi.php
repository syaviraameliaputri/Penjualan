<?php
include '../koneksi.php';

$id        = $_POST['user_id'];
$username  = $_POST['username'];
$password  = $_POST['password'];
$user_nama = $_POST['user_nama'];
$status    = $_POST['status'];

mysqli_query($koneksi, "
    INSERT INTO user (user_id, username, password, user_nama, user_status)
    VALUES ('$id', '$username', '$password', '$user_nama', '$status')
");

    echo "<script>alert('Data tersimpan?'); window.location.href='user.php'</script>";


header("location:user.php")
?>