<?php 

include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_dosen = $_POST['nama_dosen'];
    $nidn = $_POST['nidn'];
    $password = md5($_POST['password']);
    $jk = $_POST['jk'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];

    $query = "INSERT INTO dosen (nidn, nama_dosen, password, jk, email, hp) VALUES ('$nidn', '$nama_dosen', '$password', '$jk', '$email', '$hp')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data dosen berhasil ditambahkan.'); window.location.href='dosen.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='form_dosen.php';</script>";
    }
}
?>