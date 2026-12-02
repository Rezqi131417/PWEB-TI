<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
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
    <h2>Data Jadwal Kuliah</h2>
    <a href="form_jadwal.php" class="btn">+ Tambah Data Baru</a>

    <?php
    include 'koneksi.php';
    // Menampilkan data dari database
    $query = "SELECT * FROM jadwal, dosen, matakuliah,ta,prodi WHERE jadwal.nidn = dosen.nidn AND jadwal.kode_MK = matakuliah.kode_MK AND jadwal.kd_prodi = prodi.kd_prodi AND jadwal.TA = ta.kode_TA ORDER BY jadwal.id_jadwal ASC";
    $result = mysqli_query($conn, $query);
    $no = 1;

    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<thead>
                <tr>
                    <th>No</th>
                    <th>TA</th>
                    <th>Mata Kuliah</th> 
                    <th>Prodi</th> 
                    <th>SKS</th>  
                    <th>Dosen</th>                   
                    <th>Hari</th>       
                    <th>Jam</th> 
                            
                    <th>Aksi</th>                      
                </tr>
              </thead>
              <tbody>";    
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
             echo "<td>" . htmlspecialchars($row['TA']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_MK']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_prodi']) . "</td>";
            echo "<td>" . htmlspecialchars($row['SKS']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_dosen']) . "</td>";
            echo "<td>" . htmlspecialchars($row['hari']) . "</td>";
            echo "<td>" . htmlspecialchars($row['jam_mulai']) . " - " . htmlspecialchars($row['jam_selesai']) . "</td>";
        
               echo "<td>
                        <a href='edit_jadwal.php?id_jadwal=" . $row['id_jadwal'] . "' class='btn-edit'>Edit</a>
                        <a href='hapus_jadwal.php?id_jadwal=" . $row['id_jadwal'] . "' class='btn-delete' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
                    </td>";          
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p style='color: var(--text-muted); margin-top: 15px;'>Tidak ada data user.</p>";
    }
    ?>

    <br>
    
</body>
</html>
