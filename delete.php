<?php
include("koneksi.php");

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "DELETE FROM hewan WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: index.php?msg=Data berhasil dihapus");
exit;
?>
