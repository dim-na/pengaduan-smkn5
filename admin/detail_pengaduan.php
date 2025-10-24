<?php require_once('../Connections/koneksi_pengaduan.php'); ?>

<?php
if (isset($_GET['id_pengaduan'])) {
  $id = $_GET['id_pengaduan'];
  $query = "SELECT * FROM pengaduan WHERE id_pengaduan='$id'";
  $result = mysql_query($query, $koneksi_pengaduan) or die(mysql_error());
  $data = mysql_fetch_assoc($result);
} else {
  echo "<script>alert('ID tidak ditemukan');window.location='tampil_data_pengaduan.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Pengaduan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-ivory flex items-center justify-center min-h-screen">

  <div class="bg-white p-6 rounded-xl shadow-md w-full max-w-3xl border border-gold/30">
    <h2 class="text-2xl font-bold mb-6 text-navy text-center">Detail Pengaduan</h2>

    <div class="grid grid-cols-2 gap-4 text-slate">
      <p><span class="font-semibold">ID Pengaduan:</span> <?php echo $data['id_pengaduan']; ?></p>
      <p><span class="font-semibold">Tanggal:</span> <?php echo $data['tgl_pengaduan']; ?></p>
      <p><span class="font-semibold">NIK:</span> <?php echo $data['nik']; ?></p>
      <p><span class="font-semibold">Status:</span> 
        <?php 
          if ($data['status'] == 'proses') echo '<span class="text-yellow-600 font-semibold">Proses</span>';
          elseif ($data['status'] == 'selesai') echo '<span class="text-green-600 font-semibold">Selesai</span>';
          else echo '<span class="text-gray-600 font-semibold">Menunggu</span>';
        ?>
      </p>
    </div>

    <div class="mt-6">
      <h3 class="font-semibold text-navy mb-2">Isi Laporan:</h3>
      <p class="bg-ivory p-4 rounded-lg border border-gold/20"><?php echo nl2br($data['isi_laporan']); ?></p>
    </div>

    <div class="mt-6">
      <h3 class="font-semibold text-navy mb-2">Foto:</h3>
      <img src="../gambar dan foto/<?php echo $data['foto']; ?>" 
           class="w-64 h-64 object-cover rounded-lg border border-gold/30 shadow-sm" alt="Foto Pengaduan">
    </div>

    <div class="mt-6 text-center">
      <a href="tampil_data_pengaduan.php" 
         class="bg-navy text-white px-4 py-2 rounded-lg hover:bg-gold transition">Kembali</a>
    </div>
  </div>

</body>
</html>
