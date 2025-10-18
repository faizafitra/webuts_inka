<?php
include '../koneksi.php';
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];
  $umur = $_POST['umur'];
  mysqli_query($conn, "INSERT INTO mahasiswa (nama, jurusan, umur) VALUES ('$nama','$jurusan','$umur')");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Mahasiswa</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>Tambah Mahasiswa</h1>
  <form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Jurusan</label>
    <input type="text" name="jurusan" required>

    <label>Umur</label>
    <input type="number" name="umur" required>

    <button type="submit" name="simpan">Simpan</button>
  </form>
</div>
</body>
</html>
