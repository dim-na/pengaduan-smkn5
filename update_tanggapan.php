<?php require_once('Connections/koneksi_pengaduan.php'); ?>

<?php
// Pastikan ada id_tanggapan di URL
if (isset($_GET['id_tanggapan'])) {
  $id_tanggapan = $_GET['id_tanggapan'];

  // Ambil data tanggapan dari database
  $query = "SELECT * FROM tanggapan WHERE id_tanggapan = '$id_tanggapan'";
  $result = mysql_query($query, $koneksi_pengaduan) or die(mysql_error());
  $row_tanggapan = mysql_fetch_assoc($result);
}

// Jika form disubmit
if (isset($_POST['update'])) {
  $id_tanggapan = $_POST['id_tanggapan'];
  $tanggapan_baru = $_POST['tanggapan'];

  // Update ke database
  $update = "UPDATE tanggapan 
             SET tanggapan = '$tanggapan_baru',
                 tgl_tanggapan = NOW()
             WHERE id_tanggapan = '$id_tanggapan'";
  mysql_query($update, $koneksi_pengaduan) or die(mysql_error());

  echo "<script>alert('Tanggapan berhasil diperbarui!');window.location='tampil_aduan.php';</script>";
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Update Tanggapan</title>
<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f1f5f9;
  }

  .container {
    max-width: 600px;
    margin: 50px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    padding: 30px 40px;
  }

  h2 {
    color: #004aad;
    text-align: center;
    border-bottom: 2px solid #004aad;
    padding-bottom: 10px;
    margin-bottom: 25px;
  }

  textarea {
    width: 100%;
    height: 150px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
    resize: vertical;
  }

  .btn {
    display: inline-block;
    margin-top: 15px;
    background: #004aad;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 15px;
  }

  .btn:hover {
    background: #00337a;
  }

  .btn-back {
    text-decoration: none;
    color: #004aad;
    font-weight: bold;
    display: inline-block;
    margin-top: 20px;
  }

  .btn-back:hover {
    text-decoration: underline;
  }
</style>
</head>

<body>
<div class="container">
  <h2>Update Tanggapan</h2>

  <form id="form1" name="form1" method="post" action="">
    <input type="hidden" name="id_tanggapan" value="<?php echo $row_tanggapan['id_tanggapan']; ?>" />

    <label for="tanggapan">Tanggapan:</label><br />
    <textarea name="tanggapan" id="tanggapan" required><?php echo $row_tanggapan['tanggapan']; ?></textarea><br />

    <input type="submit" name="update" value="Update Tanggapan" class="btn" />
  </form>

  <a href="tampil_aduan.php" class="btn-back">← Kembali ke Data Aduan</a>
</div>
</body>
</html>
