<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id"));

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $jurusan = $_POST['jurusan'];
  $umur = $_POST['umur'];
  mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan', umur='$umur' WHERE id=$id");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Mahasiswa</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>Edit Mahasiswa</h1>
  <form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>">

    <label>Jurusan</label>
    <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>">

    <label>Umur</label>
    <input type="number" name="umur" value="<?= $data['umur']; ?>">

    <button type="submit" name="update">Update</button>
  </form>
</div>
</body>
</html>
