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
  //to fully log out a visitor we need to clear the session varialbles
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
	
  $logoutGoTo = "index.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
}
?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "petugas";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login_petugas.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Petugas - Layanan Pengaduan SMKN 5 Kendal</title>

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

  <!-- SIDEBAR -->
  <aside class="w-64 bg-navy text-gray-200 flex flex-col fixed h-full shadow-lg">
    <div class="p-6 flex items-center gap-3 border-b border-gold/30">
      <h1 class="text-lg font-extrabold text-gold italic tracking-wide">SKEMA</h1>
    </div>

    <nav class="flex-1 p-4 space-y-2 text-sm font-medium">
      <!-- Beranda -->
      <a href="#" onclick="loadIframe('welcome_petugas.html', this)" 
         class="flex items-center gap-3 py-2.5 px-4 rounded-lg bg-gold text-white transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
        </svg>
        Beranda
      </a>

      <!-- Data Masyarakat -->
      <a href="#" onclick="loadIframe('tampil_masyarakat.php', this)" 
         class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-4a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm0 4a4 4 0 0 1-4-4H9v4H5v-6h2V8a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v12z"/>
        </svg>
        Data Masyarakat
      </a>

      <!-- Data Pengaduan -->
      <a href="#" onclick="loadIframe('tampil_aduan.php', this)" 
         class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-gold/20 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z"/>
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

  <!-- MAIN CONTENT -->
  <div class="flex-1 ml-64 flex flex-col min-h-screen">

    <!-- HEADER -->
    <header class="w-full bg-white/90 backdrop-blur shadow-sm py-4 px-6 flex justify-between items-center z-40 fixed left-64 right-0 top-0">
      <h2 class="text-lg font-semibold text-navy">Selamat Datang, Petugas 👋</h2>
      <p class="text-sm text-slate">Panel Tindak Lanjut Pengaduan</p>
    </header>

    <!-- IFRAME SECTION -->
    <main class="flex-grow pt-20 p-6" data-aos="fade-up">
      <div class="bg-white rounded-2xl shadow-lg border border-gold/20 w-full h-[80vh] overflow-hidden">
        <iframe id="f_petugas" name="f_petugas" src="welcome_petugas.html" frameborder="0" class="w-full h-full bg-ivory"></iframe>
      </div>
    </main>
  </div>

  <script>
    function loadIframe(url, element) {
      document.getElementById('f_petugas').src = url;
      document.querySelectorAll('aside nav a').forEach(a => {
        a.classList.remove('bg-gold', 'text-white');
      });
      element.classList.add('bg-gold', 'text-white');
    }
  </script>
</body>
</html>


