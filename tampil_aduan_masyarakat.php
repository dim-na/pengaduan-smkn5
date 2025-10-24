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

$colname_aduan = "-1";
if (isset($_GET['nik'])) {
  $colname_aduan = $_GET['nik'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_aduan = sprintf("SELECT * FROM pengaduan WHERE nik = %s", GetSQLValueString($colname_aduan, "text"));
$aduan = mysql_query($query_aduan, $koneksi_pengaduan) or die(mysql_error());
$row_aduan = mysql_fetch_assoc($aduan);
$totalRows_aduan = mysql_num_rows($aduan);

$colname_userlogin = "-1";
if (isset($_GET['nik'])) {
  $colname_userlogin = $_GET['nik'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_userlogin = sprintf("SELECT * FROM masyarakat WHERE nik = %s", GetSQLValueString($colname_userlogin, "text"));
$userlogin = mysql_query($query_userlogin, $koneksi_pengaduan) or die(mysql_error());
$row_userlogin = mysql_fetch_assoc($userlogin);
$totalRows_userlogin = mysql_num_rows($userlogin);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Data Pengaduan</title>
<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #fdfaf6;
    margin: 20px;
    color: #333;
  }

  h2 {
    color: #1E3A5F;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  h2 svg {
    width: 28px;
    height: 28px;
    fill: #1E3A5F;
  }

  .no-data {
    padding: 20px;
    background: #FFF8E1;
    border: 1px solid #FFE082;
    border-radius: 8px;
    color: #795548;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  }

  .btn {
    display: inline-block;
    padding: 10px 18px;
    background-color: #1E3A5F; 
    color: white;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
  }

  .btn:hover {
    background-color: #FFD447;
    color: #1E3A5F;
    transform: translateY(-2px);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  }

  table th, table td {
    border-bottom: 1px solid #eee;
    padding: 12px;
    text-align: left;
    font-size: 14px;
  }

  table th {
    background: #1E3A5F;
    color: #fff;
    text-align: center;
  }

  table tr:nth-child(even) {
    background: #f9fbff;
  }

  table tr:hover {
    background: #e3f2fd;
    transition: 0.2s;
  }

  img {
    border-radius: 5px;
    max-width: 100px;
    height: auto;
    box-shadow: 0 0 5px rgba(0,0,0,0.15);
  }

  .footer-btn {
    margin-top: 15px;
    text-align: right;
  }
</style>
</head>

<body>
  <h2>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2C6.486 2 2 6.486 2 12c0 5.514 4.486 10 10 10a9.932 9.932 0 0 0 6.363-2.364l3.305.656-.656-3.305A9.932 9.932 0 0 0 22 12c0-5.514-4.486-10-10-10zm4.293 13.707-4.293-4.293V7h2v3.586l3.707 3.707-1.414 1.414z"/></svg>
    Data Pengaduan Masyarakat
  </h2>

  <?php if ($totalRows_aduan == 0) { ?>
    <p class="no-data">
      Maaf, Anda belum pernah mengirimkan aduan.<br><br>
      <a href="tambah_aduan.php?nik=<?php echo $row_userlogin['nik']; ?>" target="f_masyarakat" class="btn">+ Buat Aduan Baru</a>
    </p>
  <?php } ?>

  <?php if ($totalRows_aduan > 0) { ?>
    <table>
      <tr>
        <th>ID Pengaduan</th>
        <th>Tanggal</th>
        <th>NIK</th>
        <th>Isi Laporan</th>
        <th>Foto</th>
        <th>Status</th>
      </tr>
      <?php do { ?>
        <tr>
          <td><?php echo $row_aduan['id_pengaduan']; ?></td>
          <td><?php echo $row_aduan['tgl_pengaduan']; ?></td>
          <td><?php echo $row_aduan['nik']; ?></td>
          <td><?php echo $row_aduan['isi_laporan']; ?></td>
          <td><img src="gambar dan foto/<?php echo $row_aduan['foto']; ?>" alt="foto aduan" /></td>
          <td><?php echo $row_aduan['status']; ?></td>
        </tr>
      <?php } while ($row_aduan = mysql_fetch_assoc($aduan)); ?>
    </table>

    <div class="footer-btn">
      <a href="tambah_aduan.php?nik=<?php echo $row_userlogin['nik']; ?>" target="f_masyarakat" class="btn">+ Tambah Aduan</a>
    </div>
  <?php } ?>
</body>
</html>



<?php
mysql_free_result($aduan);

mysql_free_result($userlogin);
?>
