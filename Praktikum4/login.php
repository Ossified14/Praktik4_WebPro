<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $nama_input = mysqli_real_escape_string($conn, $_POST['username']);
    $nim_input = mysqli_real_escape_string($conn, $_POST['password']);

    // Mencocokkan Nama (sebagai username) dan NIM (sebagai password) ke database
    $query = "SELECT * FROM tabel_mahasiswa WHERE Nama = '$nama_input' AND NIM = '$nim_input'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $data['Nama']; // Simpan nama di session
        $_SESSION['nim'] = $data['NIM'];   // Simpan NIM di session jika perlu
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Nama atau NIM tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Mahasiswa</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #e9ecef; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 2.5rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 1.5rem; }
        label { font-size: 0.9rem; color: #666; }
        input { width: 100%; padding: 12px; margin: 8px 0 20px 0; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; border: none; color: white; border-radius: 6px; cursor: pointer; font-size: 1rem; font-weight: 600; transition: 0.3s; }
        button:hover { background: #218838; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; font-size: 0.85rem; text-align: center; margin-bottom: 1rem; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login Mahasiswa</h2>
        
        <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
        
        <form method="post">
            <label>Nama Lengkap</label>
            <input type="text" name="username" placeholder="Masukkan Nama" required>
            
            <label>NIM (Sebagai Password)</label>
            <input type="password" name="password" placeholder="Masukkan NIM" required>
            
            <button type="submit" name="login">Masuk ke Sistem</button>
        </form>
    </div>
</body>
</html>