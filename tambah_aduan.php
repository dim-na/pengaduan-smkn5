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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO pengaduan (id_pengaduan, tgl_pengaduan, nik, isi_laporan, foto, status) VALUES (%s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['id_pengaduan'], "int"),
                       GetSQLValueString($_POST['tgl_pengaduan'], "date"),
                       GetSQLValueString($_POST['nik'], "text"),
                       GetSQLValueString($_POST['isi_laporan'], "text"),
                       GetSQLValueString($_FILES['foto']['name'], "text"),
                       GetSQLValueString($_POST['status'], "text"));

  $uploaddir = 'gambar dan foto/';
  $uploadfile = $uploaddir . $_FILES['foto']['name'];
  move_uploaded_file($_FILES['foto']['tmp_name'], $uploadfile);

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  $insertGoTo = "tampil_aduan_masyarakat.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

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
<html lang="id">
<head>
<meta charset="utf-8" />
<title>Tambah Aduan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fdfaf6] flex items-center justify-center min-h-screen p-6">

  <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-lg border border-gray-100">
    <h2 class="text-2xl font-semibold text-[#1E3A5F] mb-4 flex items-center gap-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 fill-[#1E3A5F]" viewBox="0 0 24 24"><path d="M3 3h18v2H3zm0 4h18v2H3zm0 4h18v2H3zm0 4h18v2H3zm0 4h18v2H3z"/></svg>
      Tambah Pengaduan Baru
    </h2>
    <p class="text-gray-600 text-sm mb-6">Silakan isi form berikut dengan lengkap untuk menyampaikan aduan Anda.</p>

    <form enctype="multipart/form-data" action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1" class="space-y-4">
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengaduan</label>
        <input type="date" name="tgl_pengaduan" required class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#1E3A5F]" />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
        <input type="text" name="nik" value="<?php echo $row_userlogin['nik']; ?>" readonly class="w-full border border-gray-200 bg-gray-50 rounded-lg p-2 text-gray-600 cursor-not-allowed" />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Laporan</label>
        <textarea name="isi_laporan" cols="50" rows="4" required class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#1E3A5F]"></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Foto (Opsional)</label>
        <input type="file" name="foto" accept="image/*" class="w-full text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#1E3A5F] file:text-white hover:file:bg-[#FFD447] hover:file:text-[#1e3a5f] transition" />
      </div>

      <input type="hidden" name="status" value="menunggu" />

      <div class="pt-3">
        <input type="submit" value="Kirim Aduan" class="w-full bg-[#1E3A5F] hover:bg-[#FFD447] hover:text-[#1E3A5F] text-white font-semibold py-2 rounded-lg transition cursor-pointer" />
      </div>

      <input type="hidden" name="id_pengaduan" value="" />
      <input type="hidden" name="MM_insert" value="form1" />
    </form>
  </div>

</body>
</html>

<?php mysql_free_result($userlogin); ?>
