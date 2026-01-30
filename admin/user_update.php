<?php
    include '../koneksi.php';
    $id = $_POST['id'];
    $username = $_POST['username'];
    $nama     = $_POST['user_nama'];
    $password = $_POST['password'];
    $status = $_POST['user_status'];

  mysqli_query($koneksi, "
        UPDATE user SET
            username='$username',
            user_nama='$nama',
            password='$password', 
            user_status='$status'
        WHERE user_id='$id'
    ");
    
    echo "<script>alert('Data sudah diubah'); window.location.href='user.php'</script>";
?>