<?php
session_start();
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// FUNGSI CREATE (Tambah)
if (isset($_POST['add_mahasiswa'])) {
    $nim = mysqli_real_escape_string($conn, $_POST['NIM']);
    $nama = mysqli_real_escape_string($conn, $_POST['Nama']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['Jurusan']);

    $query = "INSERT INTO tabel_mahasiswa (NIM, Nama, Jurusan) VALUES ('$nim', '$nama', '$jurusan')";
    mysqli_query($conn, $query);
    header("Location: dashboard.php"); // Refresh agar input tidak double saat reload
}

// FUNGSI UPDATE (Simpan Perubahan)
if (isset($_POST['update_mahasiswa'])) {
    $id = $_POST['id'];
    $nim = mysqli_real_escape_string($conn, $_POST['NIM']);
    $nama = mysqli_real_escape_string($conn, $_POST['Nama']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['Jurusan']);

    $query = "UPDATE tabel_mahasiswa SET NIM='$nim', Nama='$nama', Jurusan='$jurusan' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: dashboard.php");
}

// FUNGSI DELETE (Hapus)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tabel_mahasiswa WHERE id=$id");
    header("Location: dashboard.php");
}

// FUNGSI LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}

// AMBIL DATA UNTUK EDIT (Jika tombol edit diklik)
$data_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res_edit = mysqli_query($conn, "SELECT * FROM tabel_mahasiswa WHERE id=$id_edit");
    $data_edit = mysqli_fetch_assoc($res_edit);
}

// Ambil Data Utama
$result = mysqli_query($conn, "SELECT * FROM tabel_mahasiswa ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Data Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; background: #f8f9fa; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #fcfcfc; }
        .form-box { background: #f1f3f5; padding: 20px; border-radius: 6px; margin-bottom: 20px; }
        .form-box.edit { background: #fff3cd; border: 1px solid #ffeeba; }
        input { padding: 8px; margin-right: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-add { padding: 8px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-update { padding: 8px 15px; background: #ffc107; color: black; border: none; border-radius: 4px; cursor: pointer; }
        .btn-edit { color: #ffc107; text-decoration: none; margin-right: 10px; font-weight: bold; }
        .btn-delete { color: #dc3545; text-decoration: none; font-weight: bold; }
        .logout { color: #dc3545; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Halo, <?php echo $_SESSION['user']; ?>!</h1>
        <a href="?logout=1" class="logout">Logout</a>
    </header>

    <?php if ($data_edit): ?>
    <div class="form-box edit">
        <h3>Edit Data Mahasiswa</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $data_edit['id']; ?>">
            <input type="text" name="NIM" value="<?php echo $data_edit['NIM']; ?>" required>
            <input type="text" name="Nama" value="<?php echo $data_edit['Nama']; ?>" required>
            <input type="text" name="Jurusan" value="<?php echo $data_edit['Jurusan']; ?>" required>
            <button type="submit" name="update_mahasiswa" class="btn-update">Simpan Perubahan</button>
            <a href="dashboard.php" style="font-size: 0.8rem; color: #666;">Batal</a>
        </form>
    </div>
    <?php endif; ?>

    <div class="form-box">
        <h3>Tambah Data Mahasiswa</h3>
        <form method="POST">
            <input type="text" name="NIM" placeholder="NIM" required>
            <input type="text" name="Nama" placeholder="Nama Lengkap" required>
            <input type="text" name="Jurusan" placeholder="Jurusan" required>
            <button type="submit" name="add_mahasiswa" class="btn-add">Simpan Data</button>
        </form>
    </div>

    <h3>Daftar Mahasiswa</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr><td colspan="5" style="text-align:center;">Data kosong.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['NIM']; ?></td>
                        <td><?php echo $row['Nama']; ?></td>
                        <td><?php echo $row['Jurusan']; ?></td>
                        <td>
                            <a href="?edit=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>