<?php
require_once('Connections/koneksi_pengaduan.php');
$id = $_GET['id_pengaduan'];
$status = $_GET['status'];

// Update status di database
mysql_query("UPDATE pengaduan SET status='$status' WHERE id_pengaduan='$id'") or die(mysql_error());

// Kembali ke halaman sebelumnya
header("Location: tampil_aduan.php");
exit;
?>
