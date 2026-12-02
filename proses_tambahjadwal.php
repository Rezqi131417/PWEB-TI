<?php
include 'koneksi.php';
if (isset($_POST['simpan'])) {
    $nidn = $_POST['nidn'];
    $kd_mk= $_POST['kode_MK'];
    $kd_prodi = $_POST['prodi'];
    $ta = $_POST['TA'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $query = "INSERT INTO jadwal (TA,kode_MK, kd_prodi,hari, jam_mulai, jam_selesai,nidn) VALUES ('$ta', '$kd_mk', '$kd_prodi', '$hari', '$jam_mulai', '$jam_selesai', '$nidn')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data jadwal berhasil ditambahkan.'); window.location.href='jadwal.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='form_jadwal.php';</script>";
    }
}