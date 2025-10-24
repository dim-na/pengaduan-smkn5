<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
session_start();

// 🔒 Cek apakah petugas sudah login
if (!isset($_SESSION['id_petugas'])) {
    echo "<script>alert('Akses ditolak! Anda belum login'); window.location='login_petugas.php';</script>";
    exit;
}

if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

// 🟢 Simpan data tanggapan
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf(
    "INSERT INTO tanggapan (id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) VALUES (%s, %s, %s, %s)",
    GetSQLValueString($_POST['id_pengaduan'], "int"),
    GetSQLValueString($_POST['tgl_tanggapan'], "date"),
    GetSQLValueString($_POST['tanggapan'], "text"),
    GetSQLValueString($_SESSION['id_petugas'], "int")
  );

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  // Setelah insert, arahkan kembali ke detail aduan
  header("Location: detail_aduan.php?id_pengaduan=" . $_POST['id_pengaduan']);
  exit;
}

// 🔹 Ambil data pengaduan berdasarkan ID
$colname_aduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_aduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_aduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_aduan, "int"));
$aduan = mysql_query($query_aduan, $koneksi_pengaduan) or die(mysql_error());
$row_aduan = mysql_fetch_assoc($aduan);
$totalRows_aduan = mysql_num_rows($aduan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Beri Tanggapan</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f7f7f7;
}
.container {
  width: 600px;
  margin: 40px auto;
  background: #fff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
  color: #333;
}
table {
  width: 100%;
}
td {
  padding: 8px;
}
input[type="text"], textarea {
  width: 100%;
  padding: 6px;
  border-radius: 6px;
  border: 1px solid #ccc;
}
button {
  background: #007bff;
  color: white;
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
button:hover {
  background: #0056b3;
}
a.kembali {
  display: inline-block;
  margin-top: 10px;
  text-decoration: none;
  color: #007bff;
}
a.kembali:hover {
  text-decoration: underline;
}
</style>
</head>

<body>
<div class="container">
  <h2>Beri Tanggapan</h2>
  <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
    <table>
      <tr>
        <td><strong>ID Pengaduan</strong></td>
        <td><input type="text" name="id_pengaduan" value="<?php echo $row_aduan['id_pengaduan']; ?>" readonly /></td>
      </tr>
      <tr>
        <td><strong>Tanggal Tanggapan</strong></td>
        <td><input type="text" name="tgl_tanggapan" value="<?php echo date('Y-m-d'); ?>" readonly /></td>
      </tr>
      <tr>
        <td valign="top"><strong>Tanggapan</strong></td>
        <td><textarea name="tanggapan" cols="50" rows="5" required></textarea></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td><button type="submit">Kirim Tanggapan</button></td>
      </tr>
    </table>
    <input type="hidden" name="MM_insert" value="form1" />
  </form>
  <a href="detail_aduan.php?id_pengaduan=<?php echo $row_aduan['id_pengaduan']; ?>" class="kembali">← Kembali</a>
</div>
</body>
</html>
<?php
mysql_free_result($aduan);
?>
