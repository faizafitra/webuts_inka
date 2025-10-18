<?php
include '../koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Mahasiswa</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
  <h1>📚 Data Mahasiswa</h1>
  <a href="tambah.php" class="btn btn-add">+ Tambah Mahasiswa</a>
  <a href="../index.php" class="btn btn-home">🏠 Dashboard</a>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Jurusan</th>
      <th>Umur</th>
      <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= $row['nama']; ?></td>
      <td><?= $row['jurusan']; ?></td>
      <td><?= $row['umur']; ?></td>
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
