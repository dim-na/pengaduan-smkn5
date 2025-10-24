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
  $insertSQL = sprintf("INSERT INTO masyarakat (nik, nama, username, password, telp) VALUES (%s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['nik'], "text"),
                       GetSQLValueString($_POST['nama'], "text"),
                       GetSQLValueString($_POST['username'], "text"),
                       GetSQLValueString($_POST['password'], "text"),
                       GetSQLValueString($_POST['telp'], "text"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  $insertGoTo = "login.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaduan Masyarakat</title>
<!DOCTYPE html>

<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrasi - Layanan Pengaduan SMKN 5 Kendal</title>

```
<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<!-- Custom Theme -->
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

<script>
  document.addEventListener("DOMContentLoaded", function () {
    AOS.init({
      duration: 800,
      once: true,
    });
  });
</script>
```

  </head>

  <body class="bg-ivory text-slate font-sans min-h-screen flex flex-col">

```
<!-- HEADER -->
<header class="w-full bg-white/90 backdrop-blur shadow-sm fixed top-0 left-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl md:text-2xl font-extrabold text-gold italic tracking-wide">
      SKEMA
    </h1>
    <nav class="flex gap-6 text-slate font-medium">
      <a href="index.php" class="hover:text-gold transition">Home</a>
      <a href="login.php" class="hover:text-gold transition">Login</a>
      <a href="register.php" class="text-gold font-semibold border-b-2 border-gold">Registrasi</a>
    </nav>
  </div>
</header>

<!-- REGISTER CONTAINER -->
<main class="flex-grow flex items-center justify-center pt-28 pb-16 px-4">
  <div class="bg-white rounded-2xl shadow-lg border border-gold/20 w-full max-w-md p-8" data-aos="zoom-in">
    <h2 class="text-center text-2xl font-bold text-navy mb-8">Form Registrasi Pengguna</h2>

    <form method="post" name="form1" action="<?php echo $editFormAction; ?>" class="space-y-5">
      <div>
        <label for="nik" class="block font-medium text-slate mb-1">NIK</label>
        <input type="text" name="nik" id="nik" required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan NIK">
      </div>

      <div>
        <label for="nama" class="block font-medium text-slate mb-1">Nama Lengkap</label>
        <input type="text" name="nama" id="nama" required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan nama lengkap">
      </div>

      <div>
        <label for="username" class="block font-medium text-slate mb-1">Username</label>
        <input type="text" name="username" id="username" required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan username">
      </div>

      <div>
        <label for="password" class="block font-medium text-slate mb-1">Password</label>
        <input type="password" name="password" id="password" required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan password">
      </div>

      <div>
        <label for="telp" class="block font-medium text-slate mb-1">Nomor Telepon</label>
        <input type="text" name="telp" id="telp" required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan nomor telepon">
      </div>

      <div class="pt-2 text-center">
        <button type="submit" class="bg-gold text-white font-semibold py-2.5 px-8 rounded-xl shadow-md hover:bg-yellow-600 transition-transform transform hover:scale-105">
          DAFTAR
        </button>
        <button type="reset" class="ml-3 bg-gray-200 text-slate font-semibold py-2.5 px-6 rounded-xl hover:bg-gray-300 transition">
          RESET
        </button>
      </div>

      <input type="hidden" name="MM_insert" value="form1">
    </form>

    <div class="text-center mt-6 text-sm text-slate">
      <p>
        Sudah punya akun?
        <a href="login.php" class="text-gold font-medium hover:underline">Login di sini</a>
      </p>
    </div>
  </div>
</main>

<!-- FOOTER -->
<footer class="bg-navy text-gray-200 py-10">
  <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm" data-aos="fade-up">
    <div>
      <h4 class="text-lg font-semibold mb-3 text-gold">SMK Negeri 5 Kendal</h4>
      <p class="text-gray-400">
        Layanan aduan digital untuk meningkatkan kualitas layanan dan kenyamanan masyarakat sekolah.
      </p>
    </div>

    <div>
      <h4 class="text-lg font-semibold mb-3 text-gold">Navigasi</h4>
      <ul class="space-y-2 text-gray-400">
        <li><a href="index.php" class="hover:text-gold">Home</a></li>
        <li><a href="login.php" class="hover:text-gold">Login</a></li>
        <li><a href="register.php" class="hover:text-gold">Registrasi</a></li>
      </ul>
    </div>

    <div>
      <h4 class="text-lg font-semibold mb-3 text-gold">Kontak</h4>
      <p class="text-gray-400">Jl. Soekarno-Hatta No. 5, Kendal</p>
      <p class="text-gray-400">Email: info@smkn5kendal.sch.id</p>
      <p class="text-gray-400">Telp: (0294) 123456</p>
    </div>
  </div>

  <div class="text-center text-gray-500 text-xs mt-10">
    © 2025 SMK Negeri 5 Kendal. All rights reserved.
  </div>
</footer>
  </body>
</html>
