<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST["id"];

  $sql = "DELETE FROM tabel_mahasiswa WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  }else {
    echo "Gagal menghapus data: " . $stmt->error;
  }

  $stmt->close();
}

$conn->close();
?>