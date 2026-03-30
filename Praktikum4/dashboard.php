<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// FUNGSI CREATE (Tambah ke MySQL)
if (isset($_POST['add_mahasiswa'])) {
    $nim = mysqli_real_escape_string($conn, $_POST['NIM']);
    $nama = mysqli_real_escape_string($conn, $_POST['Nama']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['Jurusan']);

    $query = "INSERT INTO tabel_mahasiswa (NIM, Nama, Jurusan) VALUES ('$nim', '$nama', '$jurusan')";
    mysqli_query($conn, $query);
}

// Fungsi Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}

// Ambil Data dari MySQL
$result = mysqli_query($conn, "SELECT * FROM tabel_mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Data Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background: #f8f9fa; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        .form-box { background: #f1f3f5; padding: 20px; border-radius: 6px; margin-bottom: 30px; }
        input, select { padding: 8px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-add { padding: 8px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .logout { color: #dc3545; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Halo, <?php echo $_SESSION['user']; ?>!</h1>
        <a href="?logout=1" class="logout">Logout</a>
    </header>

    <div class="form-box">
        <h3>Tambah Data Mahasiswa</h3>
        <form method="POST">
            <input type="text" name="NIM" placeholder="NIM" required>
            <input type="text" name="Nama" placeholder="Nama Lengkap" required>
            <input type="text" name="Jurusan" placeholder="Jurusan" required>
            <button type="submit" name="add_mahasiswa" class="btn-add">Simpan Data</button>
        </form>
    </div>

    <h3>Daftar Mahasiswa (Database: modul_webpro)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="4" style="text-align:center;">Data kosong di database.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['NIM']; ?></td>
                        <td><?php echo $row['Nama']; ?></td>
                        <td><?php echo $row['Jurusan']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>