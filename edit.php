<?php
include("koneksi.php");

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM hewan WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Hewan</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Edit Data Hewan</h2>

<form action="update.php" method="POST">
  <input type="hidden" name="id" value="<?= $data['id']; ?>">

  <label>Nama Hewan</label><br>
  <input type="text" name="nama_hewan" value="<?= $data['nama_hewan']; ?>" required><br><br>

  <label>Jenis Hewan</label><br>
  <input type="text" name="jenis_hewan" value="<?= $data['jenis_hewan']; ?>" required><br><br>

  <label>Umur</label><br>
  <input type="text" name="umur" value="<?= $data['umur']; ?>"><br><br>

  <label>Keterangan</label><br>
  <input type="text" name="keterangan" value="<?= $data['keterangan']; ?>"><br><br>

  <button type="submit" name="update">Simpan Perubahan</button>
  <a href="index.php">Kembali</a>
</form>

</body>
</html>
