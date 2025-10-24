<?php require_once('../Connections/koneksi_pengaduan.php'); ?>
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
$query_Recordset1 = "SELECT * FROM petugas";
$Recordset1 = mysql_query($query_Recordset1, $koneksi_pengaduan) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin - Layanan Pengaduan SMKN 5 Kendal</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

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
    document.addEventListener("DOMContentLoaded", function () {
      AOS.init({ duration: 800, once: true });
    });
  </script>
</head>

<body class="bg-ivory text-slate font-sans min-h-screen flex">

<?php
  $page = basename($_SERVER['PHP_SELF']); // Ambil nama file aktif, misal: tampil_data_petugas.php
?>
<!-- MAIN CONTENT -->
<main class="flex-1 p-10 bg-ivory min-h-screen flex justify-center">
  <div class="max-w-5xl w-full mx-auto bg-white rounded-2xl shadow-lg border border-gold/20 p-6">
    <div class="flex items-center justify-between border-b-2 border-gold pb-3 mb-6">
      <h2 class="text-2xl font-bold text-navy flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gold" fill="none" viewBox="0 0 24 24"
          stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M5.121 17.804A13.937 13.937 0 0 1 12 15c2.666 0 5.165.784 7.293 2.135A8.001 8.001 0 0 0 12 4a8 8 0 0 0-6.879 13.804z" />
        </svg>
        Data Petugas
      </h2>
      <a href="tambah_petugas.php"
        class="bg-gold text-white font-medium px-4 py-2 rounded-lg shadow hover:bg-yellow-600 transition">
        + Tambah Petugas
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gold/20 rounded-lg overflow-hidden text-sm">
        <thead class="bg-navy text-white">
          <tr>
            <th class="py-3 px-4 text-left font-semibold">ID Petugas</th>
            <th class="py-3 px-4 text-left font-semibold">Nama Petugas</th>
            <th class="py-3 px-4 text-left font-semibold">Username</th>
            <th class="py-3 px-4 text-left font-semibold">Password</th>
            <th class="py-3 px-4 text-left font-semibold">Telepon</th>
            <th class="py-3 px-4 text-left font-semibold">Level</th>
            <th class="py-3 px-4 text-center font-semibold" colspan="2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gold/10">
          <?php do { ?>
          <tr class="odd:bg-white even:bg-ivory hover:bg-gold/10 transition duration-200 ease-in-out">
            <td class="py-2 px-4"><?php echo $row_Recordset1['id_petugas']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['nama_petugas']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['username']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['password']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['telp']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['level']; ?></td>
            <td class="py-2 px-4 text-center">
              <a href="edit_data_petugas.php?id_petugas=<?php echo $row_Recordset1['id_petugas']; ?>"
                class="text-navy font-semibold hover:text-gold transition">Edit</a>
            </td>
            <td class="py-2 px-4 text-center">
              <a href="delete_petugas.php?id_petugas=<?php echo $row_Recordset1['id_petugas']; ?>"
                class="text-red-600 font-semibold hover:text-red-800 transition">Delete</a>
            </td>
          </tr>
          <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

</body>
</html>
<?php
mysql_free_result($Recordset1);
?>
