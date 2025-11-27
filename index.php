<?php include("koneksi.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Hewan - CRUD</title>
  <style>
    table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    th { background: #f2f2f2; }
  </style>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Data Hewan - Padalarang Pet House</h2>

<!-- Notifikasi -->
<?php if (isset($_GET['msg'])): ?>
  <div style="background:#c8e6c9;padding:10px;border-left:4px solid #2e7d32;margin-bottom:15px;">
    <?= htmlspecialchars($_GET['msg']); ?>
  </div>
<?php endif; ?>

<!-- Tombol Tambah Data -->
<a href="tambah.php">Tambah Hewan</a>
<br><br>

<table>
  <tr>
    <th>ID</th>
    <th>Nama Hewan</th>
    <th>Jenis</th>
    <th>Umur</th>
    <th>Keterangan</th>
    <th>Aksi</th>
  </tr>

  <?php
  $sql = "SELECT * FROM hewan ORDER BY id DESC";
  $result = mysqli_query($conn, $sql);

  while ($data = mysqli_fetch_assoc($result)) {
  ?>
    <tr>
      <td><?= $data['id']; ?></td>
      <td><?= htmlspecialchars($data['nama_hewan']); ?></td>
      <td><?= htmlspecialchars($data['jenis_hewan']); ?></td>
      <td><?= htmlspecialchars($data['umur']); ?></td>
      <td><?= htmlspecialchars($data['keterangan']); ?></td>
      <td>
        <a href="edit.php?id=<?= $data['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?= $data['id']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
      </td>
    </tr>
  <?php } ?>

</table>

</body>
</html>
