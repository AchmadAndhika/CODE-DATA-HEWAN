<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Hewan</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Tambah Hewan</h2>

<form action="create.php" method="POST">

  <label>Nama Hewan</label>
  <input type="text" name="nama_hewan" required>

  <label>Jenis Hewan</label>
  <input type="text" name="jenis_hewan" required>

  <label>Umur</label>
  <input type="text" name="umur">

  <label>Keterangan</label>
  <textarea name="keterangan"></textarea>

  <button type="submit" name="simpan" class="btn btn-submit">Simpan</button>
  <a href="index.php" class="btn btn-delete">Kembali</a>

</form>

</div>

</body>
</html>
