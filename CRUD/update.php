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
  // data yang akan dimasukkan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST["id"];
  $nim = $_POST["nim"];
  $nama = $_POST["nama"];
  $jurusan = $_POST["jurusan"];

  // Query untuk update data
  $sql = "UPDATE tabel_mahasiswa SET NIN=?, Nama=?, Jurusan? WHERE id=?"
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssi", $nim, $nama, $jurusan, $id);

  if ($stmt->execute()) {
    header("Location: index.php ");
    exit();
  } else {
    echo "Gagal memperbarui data: ". $stmt->error;
  }

  $stmt->close();
}

$conn->close();
?>