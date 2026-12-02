<?php
include 'koneksi.php';
$nidn = $_GET['nidn'];
// proses hapus data dosen
if (isset($nidn)) {
    // Hapus data dosen berdasarkan NIDN
    $query = "DELETE FROM dosen WHERE nidn = '$nidn'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data dosen berhasil dihapus.'); window.location.href='dosen.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='dosen.php';</script>";
    }
} else {
    echo "<script>alert('NIDN tidak ditemukan.'); window.location.href='dosen.php';</script>";
}