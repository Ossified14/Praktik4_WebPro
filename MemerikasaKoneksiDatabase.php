<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "modul_webpro";

$conn = new mysqli($host, $username, $password, $database);
// cek Koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}else{
  // data yang akan dimasukkan
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = $_POST["nim"];
    $nama = $_POST["nama"];
    $jurusan = $_POST["jurusan"];

  // Query untuk memasukkan data
    $sql = "INSERT INTO tabel_mahasiswa (NIM, Nama, Jurusan) VALUES (?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nim, $nama, $jurusan);

    if ($stmt->execute()) {
      header("Location: form.html");
      exit();
    }else {
      echo "<p>Error: ". $stmt->error . "</p>";
    }

    $stmt->close();
  }
}

$conn->close();
?>