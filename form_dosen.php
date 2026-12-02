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

    <h1>Form Tambah Data Dosen</h1>

    <form action="proses_tambahdosen.php" method="post">
        <div class="form-group">
            <label for="fullname">Nama Dosen</label>
            <input type="text" id="nama_dosen" name="nama_dosen" placeholder="Masukkan nama Dosen..." required>
        </div>

        <div class="form-group">
            <label for="username">NIDN</label>
            <input type="text" id="nidn" name="nidn" placeholder="Masukkan NIDN" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
           <div class="form-group">
                <label for="jk">Jenis Kelamin</label>
                <select id="jk" name="jk">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email" required>
        </div>
        <div class="form-group">
            <label for="hp">Handphone</label>
            <input type="text" id="hp" name="hp" placeholder="Masukkan nomor handphone" required>
        </div>
        <div class="form-group">           
              <input type="submit" name="simpan" value="Simpan">
        </div>
    </form>
</body>
</html>

