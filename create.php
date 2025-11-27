<?php
include("koneksi.php");

if (isset($_POST['simpan'])) {

  $nama = $_POST['nama_hewan'];
  $jenis = $_POST['jenis_hewan'];
  $umur = $_POST['umur'];
  $ket = $_POST['keterangan'];

  $stmt = mysqli_prepare($conn,
    "INSERT INTO hewan (nama_hewan, jenis_hewan, umur, keterangan) VALUES (?, ?, ?, ?)"
  );
  mysqli_stmt_bind_param($stmt, "ssss", $nama, $jenis, $umur, $ket);
  mysqli_stmt_execute($stmt);

  header("Location: index.php?msg=Data berhasil ditambahkan");
  exit;
}
?>
