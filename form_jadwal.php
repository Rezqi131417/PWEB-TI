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

    <h1>Form Tambah Data Jadwal Matakuliah</h1>

    <form action="proses_tambahjadwal.php" method="post">
        <div class="form-group">
            <label for="fullname">Tahun Akademik</label>
            <select id="TA" name="TA" required>
                <?php
                include 'koneksi.php';
                $query = "SELECT * FROM ta WHERE status = 'Y'";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . htmlspecialchars($row['kode_TA']) . "'>" . htmlspecialchars($row['nama_TA'].' - '.$row['kode_TA']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label for="username">Pilih Matakuliah</label>
            <select id="kode_MK" name="kode_MK" required>
                <?php
                include 'koneksi.php';
                $query = "SELECT * FROM matakuliah";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . htmlspecialchars($row['kode_MK']) . "'>" . htmlspecialchars($row['nama_MK']) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Pilih Dosen</label>
            <select id="nidn" name="nidn" required>
                <?php
                include 'koneksi.php';
                $query = "SELECT * FROM dosen";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . htmlspecialchars($row['nidn']) . "'>" . htmlspecialchars($row['nama_dosen']) . "</option>";
                }
                ?>
            </select>

      </div>
          <div class="form-group">
            <label for="prodi">Program Studi</label>
            <select id="prodi" name="prodi" required>
               <?php
                include 'koneksi.php';
                $query = "SELECT * FROM prodi";
                $result = mysqli_query($conn, $query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . htmlspecialchars($row['kd_prodi']) . "'>" . htmlspecialchars($row['nama_prodi']) . "</option>";
                }
                ?>
            </select>   
            </div>
        <div class="form-group">
            <label for="hari">Hari</label>
            <select id="hari" name="hari" required>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
                 <option value="Minggu">Minggu</option>
            </select>
        </div>
        <div class="form-group">
            <label for="jam_mulai">Jam Mulai</label>
            <input type="time" id="jam_mulai" name="jam_mulai" required>
            </div>
        <div class="form-group">
            <label for="jam_selesai">Jam Selesai</label>
            <input type="time" id="jam_selesai" name="jam_selesai" required>
            </div>
    
        </div>
        <div class="form-group">           
              <input type="submit" name="simpan" value="Simpan">
        </div>
    </form>
</body>
</html>

