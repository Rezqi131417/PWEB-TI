<?php
include 'koneksi.php';
// ambil data dosen berdasarkan NIDN
if (isset($_GET['nidn'])) {   
    $nidn = $_GET['nidn'];
    $query = "SELECT * FROM dosen WHERE nidn = '$nidn'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $dosen = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('Data dosen tidak ditemukan.'); window.location.href='dosen.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID dosen tidak valid.'); window.location.href='dosen.php';</script>";
    exit;
}   
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
 <div class="wrapper">
        <header class="navbar">
            <div class="brand">SIAKAD</div>
            <?php 
            include 'menu.php';
            ?>
        </header>

    <h1>Form Edit Data Dosen</h1>

    <form action="proses_editdosen.php" method="post">
        <div class="form-group">
            <label for="fullname">Nama Dosen</label>
            <input type="text" id="nama_dosen" name="nama_dosen" value="<?php echo htmlspecialchars($dosen['nama_dosen']); ?>" placeholder="Masukkan nama Dosen..." required>
        </div>

        <div class="form-group">
            <label for="username">NIDN</label>
            <input type="text" id="nidn" name="nidn" value="<?php echo htmlspecialchars($dosen['nidn']); ?>" placeholder="Masukkan NIDN" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"  value="<?php echo htmlspecialchars($dosen['password']); ?>" placeholder="Masukkan password" required>
        </div>
           <div class="form-group">
                <label for="jk">Jenis Kelamin</label>
                <select id="jk" name="jk">
                    <option value="Laki-laki" <?php echo ($dosen['jk'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php echo ($dosen['jk'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($dosen['email']); ?>" placeholder="Masukkan email" required>
        </div>
        <div class="form-group">
            <label for="hp">Handphone</label>
            <input type="text" id="hp" name="hp" value="<?php echo htmlspecialchars($dosen['hp']); ?>" placeholder="Masukkan nomor handphone" required>
        </div>
        <div class="form-group">           
              <input type="submit" name="edit" value="Simpan">
        </div>
    </form>
</body>
</html>

