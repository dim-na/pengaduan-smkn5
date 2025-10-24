<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Layanan Pengaduan - SMKN 5 Kendal</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
        AOS.init({
          duration: 900,
          once: true,
          offset: 0,
        });
      });
    </script>

    <!-- Custom Color -->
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

  <body class="bg-white text-slate font-sans">

    <!-- HEADER -->
    <header class="w-full bg-white/90 backdrop-blur shadow-sm fixed top-0 left-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl md:text-2xl font-extrabold text-gold italic tracking-wide">
          SKEMA
        </h1>
        <nav class="flex gap-6 text-slate font-medium">
          <a href="index.php" class="hover:text-gold transition">Home</a>
          <a href="login.php" class="hover:text-gold transition">Login</a>
          <a href="register.php" class="hover:text-gold transition">Registrasi</a>
        </nav>
      </div>
    </header>

    <!-- HERO SECTION -->
    <section class="pt-32 pb-24 text-center px-6 bg-gradient-to-b from-white to-ivory">
      <div class="max-w-3xl mx-auto" data-aos="fade-up">
        <h2 class="text-4xl md:text-5xl font-bold text-navy mb-6 leading-snug">
          Layanan Pengaduan Masyarakat <br />SMK Negeri 5 Kendal
        </h2>
        <p class="text-slate text-lg leading-relaxed mb-8">
          Sampaikan aspirasi, keluhan, atau laporan Anda secara mudah, cepat, dan transparan.  
          Kami hadir untuk mendengar dan menindaklanjuti setiap laporan demi kemajuan bersama.
        </p>
        <a
          href="login.php"
          class="inline-block bg-gold hover:bg-yellow-600 text-white font-semibold py-3 px-8 rounded-xl shadow-lg transition-transform transform hover:scale-105"
        >
          Buat Pengaduan
        </a>
      </div>
    </section>

    <!-- LANGKAH PENGADUAN -->
    <section class="py-20 px-6 bg-white">
      <div class="max-w-6xl mx-auto text-center mb-14" data-aos="fade-up">
        <h3 class="text-3xl font-bold text-navy mb-4">Alur Pengaduan</h3>
        <p class="text-slate max-w-2xl mx-auto">
          Ikuti langkah-langkah berikut untuk mengirimkan laporan Anda dengan mudah dan aman.
        </p>
      </div>

      <!-- CARD GRID -->
      <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Langkah 1 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20" data-aos="zoom-in">
          <div class="text-gold text-3xl font-bold mb-2">1</div>
          <h4 class="font-semibold text-navy mb-2">Registrasi Akun</h4>
          <p class="text-slate text-sm">
            Daftar untuk mendapatkan akun dan akses ke sistem pengaduan online.
          </p>
        </div>

        <!-- Langkah 2 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20" data-aos="zoom-in" data-aos-delay="100">
          <div class="text-gold text-3xl font-bold mb-2">2</div>
          <h4 class="font-semibold text-navy mb-2">Masuk ke Sistem</h4>
          <p class="text-slate text-sm">
            Login dengan akun yang sudah terdaftar untuk mulai membuat laporan.
          </p>
        </div>

        <!-- Langkah 3 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20" data-aos="zoom-in" data-aos-delay="200">
          <div class="text-gold text-3xl font-bold mb-2">3</div>
          <h4 class="font-semibold text-navy mb-2">Tulis Pengaduan</h4>
          <p class="text-slate text-sm">
            Jelaskan dengan detail masalah atau keluhan yang ingin Anda laporkan.
          </p>
        </div>
        
        <!-- Langkah 4 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20 md:col-span-3 lg:col-span-1 md:col-start-2" data-aos="zoom-in" data-aos-delay="300">
          <div class="text-gold text-3xl font-bold mb-2">4</div>
          <h4 class="font-semibold text-navy mb-2">Gunakan Bahasa Sopan</h4>
          <p class="text-slate text-sm">
            Sampaikan laporan dengan tutur kata yang baik agar proses berjalan lancar dan kondusif.
          </p>
        </div>

        <!-- Langkah 5 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20" data-aos="zoom-in" data-aos-delay="400">
          <div class="text-gold text-3xl font-bold mb-2">5</div>
          <h4 class="font-semibold text-navy mb-2">Kirim dan Pantau</h4>
          <p class="text-slate text-sm">
            Kirim laporan Anda dan pantau status tindak lanjutnya secara real-time.
          </p>
        </div>

        <!-- Langkah 6 -->
        <div class="bg-ivory rounded-2xl shadow-lg p-6 border border-gold/20 md:col-span-3 lg:col-span-1 md:col-start-2" data-aos="zoom-in" data-aos-delay="500">
          <div class="text-gold text-3xl font-bold mb-2">6</div>
          <h4 class="font-semibold text-navy mb-2">Verifikasi & Tindak Lanjut</h4>
          <p class="text-slate text-sm">
            Setelah laporan dikirim, admin akan memverifikasi keaslian dan kejelasan laporan sebelum ditindaklanjuti.
          </p>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-navy text-gray-200 py-12 mt-12">
      <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8" data-aos="fade-up">
        <div>
          <h4 class="text-lg font-semibold mb-3 text-gold">SMK Negeri 5 Kendal</h4>
          <p class="text-sm text-gray-400">
            Layanan aduan digital untuk meningkatkan kualitas layanan dan kenyamanan masyarakat sekolah.
          </p>
        </div>

        <div>
          <h4 class="text-lg font-semibold mb-3 text-gold">Navigasi</h4>
          <ul class="space-y-2 text-sm text-gray-400">
            <li><a href="index.php" class="hover:text-gold">Home</a></li>
            <li><a href="login.php" class="hover:text-gold">Login</a></li>
            <li><a href="register.php" class="hover:text-gold">Registrasi</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-lg font-semibold mb-3 text-gold">Kontak</h4>
          <p class="text-sm text-gray-400">Jl. Soekarno-Hatta No. 5, Kendal</p>
          <p class="text-sm text-gray-400">Email: info@smkn5kendal.sch.id</p>
          <p class="text-sm text-gray-400">Telp: (0294) 123456</p>
        </div>
      </div>
      <div class="text-center text-gray-500 text-sm mt-10">
        © 2025 SMK Negeri 5 Kendal. All rights reserved.
      </div>
    </footer>
  </body>
</html>
