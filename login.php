<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$data = mysqli_query($koneksi,
    "SELECT * FROM user WHERE username='$username' AND password='$password'"
);

$cek = mysqli_num_rows($data);

if ($cek > 0) {

    $user = mysqli_fetch_assoc($data);

    $status = trim($user['user_status']); 

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_status'] = $status;
    $_SESSION['status'] = "login";

    if ($status === "1") {
        header("Location: admin/index.php");
        exit();
    } 
    else if ($status === "2") {
        header("Location: kasir/index.php");
        exit();
    } 
    else {
        header("Location: index.php?pesan=unknown_role");
        exit();
    }

} else {
    header("Location: index.php?pesan=gagal");
    exit();
}
?>
