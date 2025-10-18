<?php
include '../koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM matakuliah WHERE id=$id"));

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $dosen = $_POST['dosen_pengampu'];
  $sks = $_POST['sks'];
  mysqli_query($conn, "UPDATE matakuliah SET nama='$nama', dosen_pengampu='$dosen', sks='$sks' WHERE id=$id");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Mata Kuliah</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>Edit Mata Kuliah</h1>
  <form method="POST">
    <label>Nama Mata Kuliah</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>">

    <label>Dosen Pengampu</label>
    <input type="text" name="dosen_pengampu" value="<?= $data['dosen_pengampu']; ?>">

    <label>SKS</label>
    <input type="number" name="sks" value="<?= $data['sks']; ?>">

    <button type="submit" name="update">Update</button>
  </form>
</div>
</body>
</html>
