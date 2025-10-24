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

mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_laporan = "SELECT pengaduan.*, tanggapan.tanggapan 
FROM pengaduan 
LEFT JOIN tanggapan ON pengaduan.id_pengaduan = tanggapan.id_pengaduan 
ORDER BY pengaduan.tgl_pengaduan ASC";
$laporan = mysql_query($query_laporan, $koneksi_pengaduan) or die(mysql_error());
$row_laporan = mysql_fetch_assoc($laporan);
$totalRows_laporan = mysql_num_rows($laporan);

$colname_petugas = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_petugas = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_petugas = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_petugas, "int"));
$petugas = mysql_query($query_petugas, $koneksi_pengaduan) or die(mysql_error());
$row_petugas = mysql_fetch_assoc($petugas);
$totalRows_petugas = mysql_num_rows($petugas);
?>

<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pengaduan Masyarakat</title>
<style>
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 12pt;
        color: #333;
    }
    .container {
        width: 100%;
        max-width: 190mm;
        margin: 0 auto;
    }
    .header-table {
        width: 100%;
        border-bottom: 3px solid #000;
        margin-bottom: 20px;
    }
    .header-table td {
        vertical-align: middle;
    }
    .logo {
        width: 90px;
        height: auto;
    }
    .school-info {
        text-align: center;
    }
    .school-info h1 {
        font-size: 16pt;
        margin: 0;
    }
    .school-info p {
        font-size: 10pt;
        margin: 2px 0;
    }
    .report-title {
        text-align: center;
        font-size: 14pt;
        font-weight: bold;
        text-decoration: underline;
        margin-bottom: 25px;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 10pt;
        table-layout: fixed;
    }
    .report-table th, .report-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        vertical-align: top;
        word-wrap: break-word;
    }
    .report-table th {
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: center;
    }
    .signature-section {
        width: 100%;
        margin-top: 50px;
    }
    .signature-box {
        width: 300px;
        float: right;
        text-align: center;
    }
    .signature-box .date-line {
        margin-bottom: 70px;
    }
    .signature-box .name-line {
        font-weight: bold;
        text-decoration: underline;
    }
    .foto-laporan {
        width: 80px;
        height: auto;
    }
</style>
</head>
<body>
<div class="container">
<!-- Header -->
<table class="header-table">
    <tr>
        <!-- <td style="width: 100px;">
            <img src="gambar dan foto/logo COLORFUL.png" alt="Logo" class="logo" />
        </td> -->
        <td class="school-info">
            <h1>PEMERINTAH KABUPATEN KENDAL</h1>
            <h1>SMK NEGERI 5 KENDAL</h1>
            <p>Jalan Raya Bogosari, Kecamatan Pageruyung, Kabupaten Kendal 51361</p>
            <p>Telepon: (0294) 451581 | Email: smkn5kendal@yahoo.co.id | Website: smknlimakendal.sch.id</p>
        </td>
    </tr>
</table>

<!-- Judul -->
<h2 class="report-title">LAPORAN PENGADUAN MASYARAKAT</h2>

<!-- Tabel Laporan -->
<?php if ($totalRows_laporan > 0): ?>
<table class="report-table">
    <thead>
        <tr>
            <th style="width: 12%;">Tgl Pengaduan</th>
            <th style="width: 10%;">NIK</th>
            <th style="width: 20%;">Isi Laporan</th>
            <th style="width: 12%;">Foto</th>
            <th style="width: 20%;">Tanggapan</th>
            <th style="width: 10%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php do { ?>
        <tr>
            <td><?php echo date('d-m-Y', strtotime($row_laporan['tgl_pengaduan'])); ?></td>
            <td><?php echo $row_laporan['nik']; ?></td>
            <td><?php echo $row_laporan['isi_laporan']; ?></td>
            <td>
                <?php if (!empty($row_laporan['foto'])): ?>
                    <img src="gambar dan foto/<?php echo $row_laporan['foto']; ?>" class="foto-laporan" />
                <?php endif; ?>
            </td>
            <td><?php echo $row_laporan['tanggapan']; ?></td>
            <?php 
            $status = strtolower($row_laporan['status']);
            if ($status == 'menunggu' || $status == '') {
                echo "<td style='background-color: gray; text-align:center;'>Belum Diproses</td>";
            } elseif ($status == 'proses') {
                echo "<td style='background-color: yellow; text-align:center;'>Sedang Diproses</td>";
            } elseif ($status == 'selesai') {
                echo "<td style='background-color: green; color:white; text-align:center;'>Selesai</td>";
            } else {
                echo "<td style='text-align:center;'>$status</td>";
            }
            ?>
        </tr>
        <?php } while ($row_laporan = mysql_fetch_assoc($laporan)); ?>
    </tbody>
</table>
<?php else: ?>
    <p style="text-align:center; font-style:italic;">Tidak ada data laporan.</p>
<?php endif; ?>

<!-- Tanda Tangan -->
<div class="signature-section">
    <div class="signature-box">
        <p class="date-line">Kendal, <?php echo date('d F Y'); ?></p>
        <p class="name-line"><?php echo $row_petugas['username']; ?></p>
        <p>Petugas</p>
    </div>
</div>

</div>

<script>
    window.print();
</script>

</body>
</html>
<?php
mysql_free_result($laporan);
mysql_free_result($petugas);
?>
