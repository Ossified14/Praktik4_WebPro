<?php
session_start();
// Proteksi halaman: Jika belum login, tendang balik ke login.php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Inisialisasi array tasks jika belum ada
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// FUNGSI CREATE (Tambah Data)
if (isset($_POST['add_task'])) {
    $newTask = [
        'judul'    => htmlspecialchars($_POST['judul']),
        'deadline' => $_POST['deadline'],
        'status'   => $_POST['status']
    ];
    // Memasukkan data baru ke dalam array session
    array_push($_SESSION['tasks'], $newTask);
}

// Fungsi Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Project Task Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .form-box { background: #f9f9f9; padding: 20px; border: 1px solid #ccc; margin-bottom: 30px; }
    </style>
</head>
<body>

    <h1>Selamat Datang, <?php echo $_SESSION['user']; ?>!</h1>
    <a href="?logout=1" style="color: red;">Logout</a>

    <div class="form-box">
        <h3>Tambah Tugas Baru (Create)</h3>
        <form method="POST">
            <input type="text" name="judul" placeholder="Nama Tugas/Proyek" required>
            <input type="date" name="deadline" required>
            <select name="status">
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>
            <button type="submit" name="add_task">Simpan Tugas</button>
        </form>
    </div>

    <h3>Daftar Tugas Saya (Read)</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Tugas</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($_SESSION['tasks'])): ?>
                <tr><td colspan="4" style="text-align:center;">Belum ada tugas.</td></tr>
            <?php else: ?>
                <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo $task['judul']; ?></td>
                        <td><?php echo $task['deadline']; ?></td>
                        <td><strong><?php echo $task['status']; ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>