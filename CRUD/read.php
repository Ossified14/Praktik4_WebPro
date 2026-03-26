<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database);
// cek Koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$sql = "SELECT * FROM tabel_mahasiswa";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo
    "<tr>
      <td>{$row['id']}</td>
      <td>{$row['NIM']}</td>
      <td>{$row['Nama']}</td>
      <td>{$row['Jurusan']}</td>
    </tr>";
  }
} else {
  echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
}

$conn->close();
?>