<?php 
if (isset($_POST['edit'])) {
    include 'koneksi.php';

    $nama_dosen = $_POST['nama_dosen'];
    $nidn = $_POST['nidn'];
    $password = md5($_POST['password']);
    $jk = $_POST['jk'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];

    $query = "UPDATE dosen SET nama_dosen='$nama_dosen', password='$password', jk='$jk', email='$email', hp='$hp' WHERE nidn='$nidn'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data dosen berhasil diperbarui.'); window.location.href='dosen.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='edit_dosen.php';</script>";
    }
}