<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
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

$colname_user_login = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_user_login = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_user_login, "int"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
$totalRows_user_login = mysql_num_rows($user_login);

$colname_Tanggapan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_Tanggapan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_Tanggapan = sprintf("SELECT * FROM tanggapan WHERE id_pengaduan = %s", GetSQLValueString($colname_Tanggapan, "int"));
$Tanggapan = mysql_query($query_Tanggapan, $koneksi_pengaduan) or die(mysql_error());
$row_Tanggapan = mysql_fetch_assoc($Tanggapan);
$totalRows_Tanggapan = mysql_num_rows($Tanggapan);

$colname_pengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_pengaduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_pengaduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_pengaduan, "int"));
$pengaduan = mysql_query($query_pengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_pengaduan = mysql_fetch_assoc($pengaduan);
$totalRows_pengaduan = mysql_num_rows($pengaduan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Detail Pengaduan</title>

<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f1f5f9;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 700px;
    margin: 50px auto;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    padding: 30px 40px;
  }

  h2 {
    text-align: center;
    color: #004aad;
    margin-bottom: 25px;
    border-bottom: 2px solid #004aad;
    padding-bottom: 8px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
  }

  td {
    padding: 10px 8px;
    vertical-align: top;
  }

  td:first-child {
    font-weight: 600;
    color: #333;
    width: 180px;
  }

  td:nth-child(2) {
    width: 20px;
    text-align: center;
  }

  td:last-child {
    color: #222;
  }

  .foto-box img {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #ddd;
  }

  .badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
    color: white;
  }

  .status-menunggu { background: #f59e0b; }
  .status-proses { background: #3b82f6; }
  .status-selesai { background: #16a34a; }
  .status-ditolak { background: #dc2626; }

  .btn-back {
    display: inline-block;
    background: #004aad;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    margin-top: 25px;
    transition: background 0.25s;
  }

  .btn-back:hover {
    background: #00337a;
  }

  .tanggapan-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px;
    margin-top: 8px;
  }

  .tanggapan-box strong {
    color: #004aad;
  }

  .no-tanggapan {
    color: #777;
    font-style: italic;
  }
</style>
</head>

<body>
<div class="container">
  <h2>Detail Pengaduan</h2>
  <table>
    <tr>
      <td>ID Pengaduan</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['id_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>Tanggal Pengaduan</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['tgl_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>NIK</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['nik']; ?></td>
    </tr>
    <tr>
      <td>Isi Laporan</td>
      <td>:</td>
      <td><?php echo nl2br($row_pengaduan['isi_laporan']); ?></td>
    </tr>
    <tr>
      <td>Foto</td>
      <td>:</td>
      <td class="foto-box">
        <img src="gambar dan foto/<?php echo $row_pengaduan['foto']; ?>" alt="Foto Pengaduan" />
      </td>
    </tr>
    <tr>
      <td>Tanggapan</td>
      <td>:</td>
      <td>
        <?php if ($totalRows_Tanggapan == 0) { ?>
          <p class="no-tanggapan">Belum ada tanggapan.</p>
          <a href="tambah_tanggapan.php?id_petugas=<?php echo $row_user_login['id_petugas']; ?>&id_pengaduan=<?php echo $row_pengaduan['id_pengaduan']; ?>" class="btn-back" style="background:#16a34a;">Beri Tanggapan</a>
        <?php } else { ?>
          <div class="tanggapan-box">
            <p><?php echo nl2br($row_Tanggapan['tanggapan']); ?></p>
            <p><strong>Ditanggapi pada:</strong> <?php echo $row_Tanggapan['tgl_tanggapan']; ?></p>
            <a href="update_tanggapan.php?id_tanggapan=<?php echo $row_Tanggapan['id_tanggapan']; ?>" class="btn-back" style="background:#f59e0b;">Update Tanggapan</a>
          </div>
        <?php } ?>
      </td>
    </tr>
    <tr>
      <td>Status</td>
      <td>:</td>
      <td>
        <?php
          $status = strtolower($row_pengaduan['status']);
          $status_class = 'status-menunggu';
          if ($status == 'proses') $status_class = 'status-proses';
          elseif ($status == 'selesai') $status_class = 'status-selesai';
          elseif ($status == 'ditolak') $status_class = 'status-ditolak';
        ?>
        <span class="badge <?php echo $status_class; ?>">
          <?php echo ucfirst($row_pengaduan['status']); ?>
        </span>
      </td>
    </tr>
  </table>

  <center>
    <a href="tampil_aduan.php" class="btn-back">Kembali</a>
  </center>
</div>
</body>
</html>

<?php
mysql_free_result($user_login);

mysql_free_result($Tanggapan);

mysql_free_result($pengaduan);
?>
