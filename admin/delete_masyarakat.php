<?php require_once('../Connections/koneksi_pengaduan.php'); ?>

<?php
if (isset($_GET['nik'])) {
  $nik = $_GET['nik'];
  $hapus = "DELETE FROM masyarakat WHERE nik='$nik'";
  $hasil = mysql_query($hapus, $koneksi_pengaduan) or die(mysql_error());

  if ($hasil) {
    echo "<script>alert('Data berhasil dihapus');window.location='tampil_data_masyarakat.php';</script>";
  } else {
    echo "<script>alert('Gagal menghapus data');window.location='tampil_data_masyarakat.php';</script>";
  }
} else {
  header("Location: tampil_data_masyarakat.php");
  exit;
}
?>
