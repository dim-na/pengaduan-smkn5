<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
  function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") {
    if (PHP_VERSION < 6) {
      $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
    }

    $theValue = function_exists("mysql_real_escape_string") ? 
      mysql_real_escape_string($theValue) : 
      mysql_escape_string($theValue);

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

// Mulai session
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['user'])) {
  $loginUsername = $_POST['user'];
  $password = $_POST['pass'];
  $MM_redirectLoginFailed = "login_petugas.php";

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  
  // ✅ Ambil id_petugas juga
  $LoginRS__query = sprintf(
    "SELECT id_petugas, username, password, level FROM petugas WHERE username=%s AND password=%s",
    GetSQLValueString($loginUsername, "text"),
    GetSQLValueString($password, "text")
  );

  $LoginRS = mysql_query($LoginRS__query, $koneksi_pengaduan) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  if ($loginFoundUser) {
    $id_petugas = mysql_result($LoginRS, 0, 'id_petugas');
    $level = mysql_result($LoginRS, 0, 'level');

    if (PHP_VERSION >= 5.1) { session_regenerate_id(true); } else { session_regenerate_id(); }

    // ✅ Simpan semua data penting ke session
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $level;
    $_SESSION['id_petugas'] = $id_petugas;
    $_SESSION['username']   = $loginUsername;
    $_SESSION['level']      = $level;

    // ✅ Redirect otomatis sesuai level
    if ($level == 'admin') {
      $MM_redirectLoginSuccess = "index_admin.php";
    } elseif ($level == 'petugas') {
      $MM_redirectLoginSuccess = "index_petugas.php";
    } else {
      $MM_redirectLoginSuccess = "index.php";
    }

    header("Location: " . $MM_redirectLoginSuccess);
    exit;
  } else {
    header("Location: " . $MM_redirectLoginFailed);
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Petugas - Layanan Pengaduan SMKN 5 Kendal</title>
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

   <style>
      html {
  overflow-y: scroll;
}
    </style>

  </head>

  <body class="bg-ivory text-slate font-sans min-h-screen flex flex-col">

<!-- HEADER -->
<header class="w-full bg-white/90 backdrop-blur shadow-sm fixed top-0 left-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl md:text-2xl font-extrabold text-gold italic tracking-wide">
      SKEMA
    </h1>
    <nav class="flex gap-6 text-slate font-medium">
      <a href="index.php" class="hover:text-gold transition">Home</a>
    </nav>
  </div>
</header>

<!-- LOGIN CONTAINER -->
<main class="flex-grow flex items-center justify-center pt-28 pb-16 px-4">
  <div class="bg-white rounded-2xl shadow-lg border border-gold/20 w-full max-w-md p-8" data-aos="zoom-in">
    <h2 class="text-center text-2xl font-bold text-navy mb-8">Login Petugas / Admin</h2>

    <form action="<?php echo $loginFormAction; ?>" method="POST" class="space-y-5">
      <div>
        <label for="user" class="block font-medium text-slate mb-1">Username</label>
        <input
          type="text"
          id="user"
          name="user"
          required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan username"
        />
      </div>

      <div>
        <label for="pass" class="block font-medium text-slate mb-1">Password</label>
        <input
          type="password"
          id="pass"
          name="pass"
          required
          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gold focus:outline-none"
          placeholder="Masukkan password"
        />
      </div>

      <div class="pt-2 text-center">
        <button
          type="submit"
          name="submit"
          class="bg-gold text-white font-semibold py-2.5 px-8 rounded-xl shadow-md hover:bg-yellow-600 transition-transform transform hover:scale-105"
        >
          LOGIN
        </button>
        <button
          type="reset"
          name="reset"
          class="ml-3 bg-gray-200 text-slate font-semibold py-2.5 px-6 rounded-xl hover:bg-gray-300 transition"
        >
          RESET
        </button>
      </div>
    </form>

    <div class="text-center mt-6 text-sm text-slate">
      <p>
        Bukan petugas?
        <a href="login.php" class="text-gold font-medium hover:underline">Login Pengguna</a>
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



