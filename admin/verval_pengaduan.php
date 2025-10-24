<?php require_once('../Connections/koneksi_pengaduan.php'); ?>

<?php
if (isset($_GET['id_pengaduan'])) {
  $id = $_GET['id_pengaduan'];

  // Ambil data pengaduan
  $query = "SELECT * FROM pengaduan WHERE id_pengaduan='$id'";
  $result = mysql_query($query, $koneksi_pengaduan) or die(mysql_error());
  $data = mysql_fetch_assoc($result);
} else {
  echo "<script>alert('ID tidak ditemukan');window.location='admin/tampil_data_pengaduan.php';</script>";
  exit;
}

// Jika form disubmit
if (isset($_POST['verval'])) {
  $status = $_POST['status'];

  $update = "UPDATE pengaduan SET status='$status' WHERE id_pengaduan='$id'";
  $hasil = mysql_query($update, $koneksi_pengaduan) or die(mysql_error());

  if ($hasil) {
    echo "<script>alert('Status berhasil diperbarui');window.location='tampil_data_pengaduan.php';</script>";
  } else {
    echo "<script>alert('Gagal memperbarui status');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Verval Pengaduan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-ivory flex items-center justify-center min-h-screen">

  <form method="POST" class="bg-white p-6 rounded-xl shadow-md w-full max-w-md border border-gold/30">
    <h2 class="text-2xl font-bold mb-4 text-navy text-center">Verifikasi Pengaduan</h2>

    <p class="mb-2"><span class="font-semibold">ID Pengaduan:</span> <?php echo $data['id_pengaduan']; ?></p>
    <p class="mb-2"><span class="font-semibold">NIK:</span> <?php echo $data['nik']; ?></p>
    <p class="mb-4"><span class="font-semibold">Isi Laporan:</span> <?php echo $data['isi_laporan']; ?></p>

    <label class="block mb-2 text-sm font-medium text-slate">Ubah Status</label>
    <select name="status" class="w-full mb-4 p-2 border rounded-md">
      <option value="menunggu" <?php if($data['status']=='menunggu') echo 'selected'; ?>>Menunggu</option>
      <option value="proses" <?php if($data['status']=='proses') echo 'selected'; ?>>Proses</option>
      <option value="selesai" <?php if($data['status']=='selesai') echo 'selected'; ?>>Selesai</option>
    </select>

    <button type="submit" name="verval" 
            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 w-full">
      Simpan Perubahan
    </button>

    <div class="mt-4 text-center">
      <a href="tampil_data_pengaduan.php" class="text-slate hover:text-navy">Kembali</a>
    </div>
  </form>

</body>
</html>
