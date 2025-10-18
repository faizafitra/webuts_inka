<?php
include '../koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM matakuliah");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Mata Kuliah</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>📖 Data Mata Kuliah</h1>
  <a href="tambah.php" class="btn btn-add">+ Tambah Mata Kuliah</a>
  <a href="../index.php" class="btn btn-home">🏠 Dashboard</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama Mata Kuliah</th>
      <th>Dosen Pengampu</th>
      <th>SKS</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= $row['nama']; ?></td>
      <td><?= $row['dosen_pengampu']; ?></td>
      <td><?= $row['sks']; ?></td>
      <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
