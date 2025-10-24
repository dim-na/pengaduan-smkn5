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
$query_Rpengaduan = "SELECT * FROM pengaduan";
$Rpengaduan = mysql_query($query_Rpengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_Rpengaduan = mysql_fetch_assoc($Rpengaduan);
$totalRows_Rpengaduan = mysql_num_rows($Rpengaduan);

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
<title>Data Pengaduan</title>
<link href="https://cdn.tailwindcss.com" rel="stylesheet">
<style>
  body {
    background-color: #fdfaf6;
    font-family: 'Segoe UI', sans-serif;
    color: #333;
    padding: 20px;
  }

  h2 {
    color: #1E3A5F;
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
  }

  .btn {
    background-color: #1E3A5F;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
  }

  .btn:hover {
    background-color: #ffd447;
    color: #1E3A5F;
  }

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #ffffff;
    border: 1px solid #ddd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }

  th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
    vertical-align: middle;
    font-size: 14px;
  }

  th {
    background: #1E3A5F;
    color: #fff;
    text-align: center;
  }

  tr:nth-child(even) {
    background: #f5f9ff;
  }

  tr:hover {
    background: #e3f2fd;
  }

  img {
    border-radius: 6px;
    max-width: 100px;
    box-shadow: 0 0 4px rgba(0,0,0,0.2);
  }

   /* Badge Status */
  .badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    color: white;
    text-align: center;
  }
  .status-menunggu { background-color: #f59e0b; } /* kuning */
  .status-proses { background-color: #3b82f6; }   /* biru */
  .status-selesai { background-color: #16a34a; }  /* hijau */

 
  .actions {
    position: relative;
    text-align: center;
  }

  .btn-detail {
    background: #16a34a;
    color: #fff;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    margin-right: 4px;
    transition: background 0.2s;
  }
  .btn-detail:hover { background: #15803d; }

  .btn-verval {
    background: #1E3A5F;
    color: white;
    border: none;
    padding: 6px 10px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 13px;
    transition: background 0.2s;
  }
  .btn-verval:hover { background: #1E3A5F; }

  .verval-menu {
    display: none;
    position: absolute;
    background: white;
    border: 1px solid #ddd;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    top: 35px;
    right: 0;
    min-width: 130px;
    z-index: 9999;
  }

  .verval-menu a {
    display: block;
    padding: 8px 12px;
    color: #1E3A5F;
    font-size: 13px;
    text-decoration: none;
    transition: background 0.2s;
  }

  .verval-menu a:hover {
    background: #e3f2fd;
  }



</style>
</head>

<body>
  <div class="flex items-center justify-between">
    <h2>Data Pengaduan</h2>
    <div class="flex gap-2">
      <a href="tambah_aduan.php?nik=<?php echo $row_Rpengaduan['nik']; ?>" target="f_masyarakat" class="btn">+ Tambah Aduan</a>
      <a href="cetak_laporan.php?id_petugas=<?php echo $row_petugas['id_petugas']; ?>" target="_blank" class="btn bg-yellow-400 text-blue-900 hover:bg-blue-800 hover:text-yellow-400">Cetak Laporan</a>
    </div>
  </div>

  <table>
    <tr>
      <th>ID Pengaduan</th>
      <th>Tanggal</th>
      <th>NIK</th>
      <th>Isi Laporan</th>
      <th>Foto</th>
      <th>Status</th>
      <th>Aksi</th>
    </tr>
    <?php do { 
      $status = strtolower($row_Rpengaduan['status']);
      $status_class = 'status-menunggu'; // default
      if ($status == 'proses') $status_class = 'status-proses';
      elseif ($status == 'selesai') $status_class = 'status-selesai';
      elseif ($status == 'ditolak') $status_class = 'status-ditolak';
    ?>
      <tr>
        <td><?php echo $row_Rpengaduan['id_pengaduan']; ?></td>
        <td><?php echo $row_Rpengaduan['tgl_pengaduan']; ?></td>
        <td><?php echo $row_Rpengaduan['nik']; ?></td>
        <td><?php echo $row_Rpengaduan['isi_laporan']; ?></td>
        <td><img src="gambar dan foto/<?php echo $row_Rpengaduan['foto']; ?>" alt="Foto"></td>
        <td><span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($row_Rpengaduan['status']); ?></span></td>
        <td class="actions">
  <a href="detail_aduan.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>" class="btn-detail">Detail</a>
  <button class="btn-verval">Verval ▼</button>
  <div class="verval-menu">
    <a href="verval_aduan.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>&status=menunggu">Menunggu</a>
    <a href="verval_aduan.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>&status=proses">Proses</a>
    <a href="verval_aduan.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>&status=selesai">Selesai</a>
  </div>
</td>

      </tr>
    <?php } while ($row_Rpengaduan = mysql_fetch_assoc($Rpengaduan)); ?>
  </table>

<script>
document.querySelectorAll('.btn-verval').forEach(btn => {
  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const menu = btn.nextElementSibling;
    
    // Tutup semua dropdown lain
    document.querySelectorAll('.verval-menu').forEach(m => {
      if (m !== menu) m.style.display = 'none';
    });
    
    // Toggle menu aktif
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';

    // Cek posisi agar tidak keluar layar
    const rect = menu.getBoundingClientRect();
    if (rect.bottom > window.innerHeight) {
      menu.style.top = 'auto';
      menu.style.bottom = '35px';
    } else {
      menu.style.top = '35px';
      menu.style.bottom = 'auto';
    }
  });
});

// Klik di luar → tutup semua menu
document.addEventListener('click', () => {
  document.querySelectorAll('.verval-menu').forEach(m => m.style.display = 'none');
});
</script>



</body>
</html>


<?php
mysql_free_result($Rpengaduan);

mysql_free_result($petugas);
?>
