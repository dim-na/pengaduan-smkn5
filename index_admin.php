<?php
//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
  
  header("Location: index.php");
  exit;
}

// hak akses
$MM_authorizedUsers = "admin";
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) {
  $isValid = False;
  if (!empty($UserName)) {
    $arrUsers = Explode(",", $strUsers);
    $arrGroups = Explode(",", $strGroups);
    if (in_array($UserName, $arrUsers)) $isValid = true;
    if (in_array($UserGroup, $arrGroups)) $isValid = true;
    if (($strUsers == "") && false) $isValid = true;
  }
  return $isValid;
}

$MM_restrictGoTo = "index_petugas.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  header("Location: ". $MM_restrictGoTo);
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin - Layanan Pengaduan SMKN 5 Kendal</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", () => AOS.init({ duration: 800, once: false }));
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

<body class="bg-ivory text-slate font-sans min-h-screen flex">

  <!-- SIDEBAR -->
  <aside class="w-64 bg-navy text-gray-200 flex flex-col fixed h-full shadow-lg">
    <div class="p-6 flex items-center gap-3 border-b border-gold/30">
      <h1 class="text-lg font-extrabold text-gold italic tracking-wide">SKEMA ADMIN</h1>
    </div>

<nav class="flex-1 p-4 space-y-2 text-sm font-medium">
  <!-- Beranda -->
  <a href="welcome_admin.html" target="contentFrame"
     class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
    </svg>
    Beranda
  </a>

  <!-- Data Petugas -->
  <a href="admin/tampil_data_petugas.php" target="contentFrame"
     class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0 1 12 15c2.666 0 5.165.784 7.293 2.135A8.001 8.001 0 0 0 12 4a8 8 0 0 0-6.879 13.804z" />
    </svg>
    Data Petugas
  </a>

  <!-- Data Masyarakat -->
  <a href="admin/tampil_data_masyarakat.php" target="contentFrame"
     class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-4a2 2 0 1 0 0-4 2 2 0 0 0 0 4z" />
    </svg>
    Data Masyarakat
  </a>

  <!-- Data Pengaduan -->
  <a href="tampil_aduan.php" target="contentFrame"
     class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z" />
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

  <!-- KONTEN UTAMA -->
  <div class="flex-1 ml-64 flex flex-col min-h-screen">
    <!-- HEADER FIXED -->
    <header class="w-full bg-white/90 backdrop-blur shadow-sm py-4 px-6 flex justify-between items-center fixed left-64 right-0 top-0 z-40">
      <h2 class="text-lg font-semibold text-navy">Selamat Datang, Admin 👋</h2>
      <p class="text-sm text-slate">Panel Pengelolaan Sistem Pengaduan</p>
    </header>

    <!-- IFRAME UTAMA -->
    <main class="flex-grow pt-20">
      <iframe 
        name="contentFrame" 
        src="welcome_admin.html" 
        class="w-full h-[calc(100vh-80px)] border-none">
      </iframe>
    </main>
  </div>

</body>
</html>
