<?php require_once('../Connections/koneksi_pengaduan.php'); ?>

<?php
if (isset($_GET['nik'])) {
  $nik = $_GET['nik'];
  $query = "SELECT * FROM masyarakat WHERE nik='$nik'";
  $result = mysql_query($query, $koneksi_pengaduan) or die(mysql_error());
  $data = mysql_fetch_assoc($result);
}

// Proses update data
if (isset($_POST['update'])) {
  $nik       = $_POST['nik'];
  $nama      = $_POST['nama'];
  $username  = $_POST['username'];
  $password  = $_POST['password'];
  $telp      = $_POST['telp'];

  $update = "UPDATE masyarakat SET 
              nama='$nama', 
              username='$username', 
              password='$password', 
              telp='$telp' 
            WHERE nik='$nik'";
  
  $hasil = mysql_query($update, $koneksi_pengaduan) or die(mysql_error());

  if ($hasil) {
    echo "<script>alert('Data berhasil diperbarui');window.location='tampil_data_masyarakat.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Masyarakat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-ivory flex items-center justify-center min-h-screen">
  <form method="POST" class="bg-white p-6 rounded-xl shadow-md w-full max-w-md border border-gold/30">
    <h2 class="text-2xl font-bold mb-4 text-navy text-center">Edit Data Masyarakat</h2>

    <input type="hidden" name="nik" value="<?php echo $data['nik']; ?>">

    <label class="block mb-2 text-sm font-medium text-slate">Nama</label>
    <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required
           class="w-full mb-3 p-2 border rounded-md">

    <label class="block mb-2 text-sm font-medium text-slate">Username</label>
    <input type="text" name="username" value="<?php echo $data['username']; ?>" required
           class="w-full mb-3 p-2 border rounded-md">

    <label class="block mb-2 text-sm font-medium text-slate">Password</label>
    <input type="text" name="password" value="<?php echo $data['password']; ?>" required
           class="w-full mb-3 p-2 border rounded-md">

    <label class="block mb-2 text-sm font-medium text-slate">Telepon</label>
    <input type="text" name="telp" value="<?php echo $data['telp']; ?>" required
           class="w-full mb-5 p-2 border rounded-md">

    <button type="submit" name="update"
            class="bg-gold text-black px-4 py-2 rounded-md hover:bg-yellow-600 w-full">
      Update Data
    </button>
  </form>
</body>
</html>
