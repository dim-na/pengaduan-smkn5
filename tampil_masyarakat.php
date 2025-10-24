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
$query_masyarakat = "SELECT * FROM masyarakat";
$masyarakat = mysql_query($query_masyarakat, $koneksi_pengaduan) or die(mysql_error());
$row_masyarakat = mysql_fetch_assoc($masyarakat);
$totalRows_masyarakat = mysql_num_rows($masyarakat);mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_masyarakat = "SELECT * FROM masyarakat";
$masyarakat = mysql_query($query_masyarakat, $koneksi_pengaduan) or die(mysql_error());
$row_masyarakat = mysql_fetch_assoc($masyarakat);
$totalRows_masyarakat = mysql_num_rows($masyarakat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Data Masyarakat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ivory: "#F9F7F3",
            navy: "#1E3A5F",
            gold: "#C9A646",
            slate: "#4B5563",
          },
        },
      },
    };
  </script>
</head>

<body class="bg-ivory text-slate font-sans p-8">
  <div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg border border-gold/20 p-6">
    <h2 class="text-2xl font-bold text-navy mb-4 border-b-2 border-gold pb-2">Data Masyarakat</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gold/20 rounded-lg overflow-hidden">
        <thead class="bg-navy text-white">
          <tr>
            <th class="py-3 px-4 text-left text-sm font-semibold">NIK</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Nama</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Username</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Password</th>
            <th class="py-3 px-4 text-left text-sm font-semibold">Telepon</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gold/10">
          <?php do { ?>
          <tr class="hover:bg-gold/10 transition">
            <td class="py-2 px-4"><?php echo $row_masyarakat['nik']; ?></td>
            <td class="py-2 px-4"><?php echo $row_masyarakat['nama']; ?></td>
            <td class="py-2 px-4"><?php echo $row_masyarakat['username']; ?></td>
            <td class="py-2 px-4"><?php echo $row_masyarakat['password']; ?></td>
            <td class="py-2 px-4"><?php echo $row_masyarakat['telp']; ?></td>
          </tr>
          <?php } while ($row_masyarakat = mysql_fetch_assoc($masyarakat)); ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

<?php
mysql_free_result($masyarakat);
?>
