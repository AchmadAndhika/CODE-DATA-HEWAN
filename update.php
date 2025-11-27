<?php
include("koneksi.php");

if (isset($_POST['update'])) {

  $id = $_POST['id'];
  $nama = $_POST['nama_hewan'];
  $jenis = $_POST['jenis_hewan'];
  $umur = $_POST['umur'];
  $ket = $_POST['keterangan'];

  $stmt = mysqli_prepare($conn,
    "UPDATE hewan SET nama_hewan=?, jenis_hewan=?, umur=?, keterangan=? WHERE id=?"
  );
  mysqli_stmt_bind_param($stmt, "ssssi", $nama, $jenis, $umur, $ket, $id);
  mysqli_stmt_execute($stmt);

  header("Location: index.php?msg=Data berhasil diperbarui");
  exit;
}
?>
