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

    <h2>Data Dosen</h2>
    <a href="form_dosen.php" class="btn">+ Tambah Data Baru</a>

    <?php
    include 'koneksi.php';
    // Menampilkan data dari database
    $query = "SELECT * FROM dosen";
    $result = mysqli_query($conn, $query);
    $no = 1;

    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIDN</th>   
                    <th>Password</th>                   
                    <th>Jenis Kelamin</th>       
                    <th>Email</th> 
                    <th>Handphone</th>             
                    <th>Aksi</th>                      
                </tr>
              </thead>
              <tbody>";    
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['nama_dosen']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nidn']) . "</td>";
            echo "<td>" . htmlspecialchars($row['password']) . "</td>";
            echo "<td>" . htmlspecialchars($row['jk']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . htmlspecialchars($row['hp']) . "</td>";
               echo "<td>
                        <a href='edit_dosen.php?nidn=" . $row['nidn'] . "' class='btn-edit'>Edit</a>
                        <a href='hapus_dosen.php?nidn=" . $row['nidn'] . "' class='btn-delete' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">Hapus</a>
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
