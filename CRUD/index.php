<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data mahasiswa</title>
</head>
<body>
  <h2>Daftar mahasiswa</h2>

  <!-- menampilkan data pada tabel_mahasiswa -->
  <table>
    <th>
      <tr>ID</tr>
      <tr>NIM</tr>
      <tr>Nama</tr>
      <tr>Jurusan</tr>
    </th>
    <tb>
      <?php include 'read.php'?>
    </tb>
  </table>

  <!-- tombol aksi -->
  <br>
  <button onclick="location.href='form_input.html'">Tambah</button>
  <button onclick="location.href='update.html'">Update</button>
  <button onclick="location.href='delete.html'">Hapus</button>
</body>
</html>