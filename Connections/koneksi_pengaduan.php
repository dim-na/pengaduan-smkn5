<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_koneksi_pengaduan = "localhost";
$database_koneksi_pengaduan = "pengaduan";
$username_koneksi_pengaduan = "root";
$password_koneksi_pengaduan = "";
$koneksi_pengaduan = mysql_pconnect($hostname_koneksi_pengaduan, $username_koneksi_pengaduan, $password_koneksi_pengaduan) or trigger_error(mysql_error(),E_USER_ERROR); 
?>