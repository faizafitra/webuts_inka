<?php
include '../koneksi.php';
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $dosen = $_POST['dosen_pengampu'];
  $sks = $_POST['sks'];
  mysqli_query($conn, "INSERT INTO matakuliah (nama, dosen_pengampu, sks) VALUES ('$nama','$dosen','$sks')");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Mata Kuliah</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>Tambah Mata Kuliah</h1>
  <form method="POST">
    <label>Nama Mata Kuliah</label>
    <input type="text" name="nama" required>

    <label>Dosen Pengampu</label>
    <input type="text" name="dosen_pengampu" required>

    <label>SKS</label>
    <input type="number" name="sks" required>

    <button type="submit" name="simpan">Simpan</button>
  </form>
</div>
</body>
</html>
