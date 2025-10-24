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
$query_Recordset1 = "SELECT * FROM pengaduan";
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
<!-- SIDEBAR -->
<aside class="w-64 bg-navy text-gray-200 flex flex-col fixed h-full shadow-lg">
  <div class="p-6 flex items-center gap-3 border-b border-gold/30">
    <h1 class="text-lg font-extrabold text-gold italic tracking-wide">SKEMA ADMIN</h1>
  </div>

  <nav class="flex-1 p-4 space-y-2 text-sm font-medium">
    <!-- Beranda -->
    <a href="../index_admin.php"
      class="flex items-center gap-3 py-2.5 px-4 rounded-lg transition
      <?php echo ($page == 'index_admin.php') ? 'bg-gold text-white' : 'hover:bg-gold/20'; ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
      </svg>
      Beranda
    </a>

    <!-- Data Petugas -->
    <a href="tampil_data_petugas.php"
      class="flex items-center gap-3 py-2.5 px-4 rounded-lg transition
      <?php echo ($page == 'tampil_data_petugas.php') ? 'bg-gold text-white' : 'hover:bg-gold/20'; ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5.121 17.804A13.937 13.937 0 0 1 12 15c2.666 0 5.165.784 7.293 2.135A8.001 8.001 0 0 0 12 4a8 8 0 0 0-6.879 13.804z" />
      </svg>
      Data Petugas
    </a>

    <!-- Data Masyarakat -->
    <a href="tampil_data_masyarakat.php"
      class="flex items-center gap-3 py-2.5 px-4 rounded-lg transition
      <?php echo ($page == 'tampil_data_masyarakat.php') ? 'bg-gold text-white' : 'hover:bg-gold/20'; ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 20h5V4H2v16h5m10-4a2 2 0 1 0 0-4 2 2 0 0 0 0 4z" />
      </svg>
      Data Masyarakat
    </a>

    <!-- Data Pengaduan -->
    <a href="tampil_data_pengaduan.php"
      class="flex items-center gap-3 py-2.5 px-4 rounded-lg transition
      <?php echo ($page == 'tampil_data_pengaduan.php') ? 'bg-gold text-white' : 'hover:bg-gold/20'; ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m2 8H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z" />
      </svg>
      Data Pengaduan
    </a>
  </nav>

  <div class="p-4 border-t border-gold/30">
    <a href="logout.php"
      class="block py-2.5 px-4 rounded-lg bg-red-500 text-white text-center hover:bg-red-600 transition">
      Logout
    </a>
  </div>
</aside>

 <!-- HEADER -->
<header class="w-full bg-white/90 backdrop-blur shadow-sm py-4 px-6 flex justify-between items-center z-40 fixed left-64 right-0 top-0">
  <h2 class="text-lg font-semibold text-navy">Selamat Datang, Admin 👋</h2>
  <p class="text-sm text-slate">Panel Pengelolaan Sistem Pengaduan</p>
</header>


<!-- MAIN CONTENT -->
<main class="flex-1 ml-64 p-10 mt-14 bg-ivory min-h-screen">
  <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg border border-gold/20 p-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-gold pb-3 mb-6">
      <h2 class="text-2xl font-bold text-navy flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gold" fill="none" viewBox="0 0 24 24"
          stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 17v-2h6v2m-7-6h8m4 6a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
        </svg>
        Data Pengaduan
      </h2>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gold/20 rounded-lg overflow-hidden text-sm">
        <thead class="bg-navy text-white">
          <tr>
            <th class="py-3 px-4 text-left font-semibold">ID Pengaduan</th>
            <th class="py-3 px-4 text-left font-semibold">Tanggal</th>
            <th class="py-3 px-4 text-left font-semibold">NIK</th>
            <th class="py-3 px-4 text-left font-semibold">Isi Laporan</th>
            <th class="py-3 px-4 text-left font-semibold">Foto</th>
            <th class="py-3 px-4 text-left font-semibold">Status</th>
            <th class="py-3 px-4 text-center font-semibold" colspan="2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gold/10">
          <?php do { ?>
          <tr class="odd:bg-white even:bg-ivory hover:bg-gold/10 transition duration-200 ease-in-out align-top">
            <td class="py-2 px-4"><?php echo $row_Recordset1['id_pengaduan']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['tgl_pengaduan']; ?></td>
            <td class="py-2 px-4"><?php echo $row_Recordset1['nik']; ?></td>
            <td class="py-2 px-4 max-w-xs truncate"><?php echo $row_Recordset1['isi_laporan']; ?></td>
            <td class="py-2 px-4">
              <img src="../gambar dan foto/<?php echo $row_Recordset1['foto']; ?>" alt="Foto Pengaduan"
                class="w-20 h-20 object-cover rounded-lg border border-gold/20 shadow-sm">
            </td>
            <td class="py-2 px-4">
              <?php if ($row_Recordset1['status'] == 'proses') { ?>
                <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-1 rounded">Proses</span>
              <?php } elseif ($row_Recordset1['status'] == 'selesai') { ?>
                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded">Selesai</span>
              <?php } else { ?>
                <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-1 rounded">Menunggu</span>
              <?php } ?>
            </td>
            <td class="py-2 px-4 text-center">
              <a href="detail_pengaduan.php?id_pengaduan=<?php echo $row_Recordset1['id_pengaduan']; ?>"
                class="text-navy font-semibold hover:text-gold transition">Detail</a>
            </td>
            <td class="py-2 px-4 text-center">
              <a href="verval_pengaduan.php?id_pengaduan=<?php echo $row_Recordset1['id_pengaduan']; ?>"
                class="text-green-600 font-semibold hover:text-green-800 transition">Verval</a>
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
