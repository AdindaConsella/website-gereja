<?php
session_start();
// Pastikan hanya admin yang sudah login yang bisa backup
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit; }

include 'koneksi.php';

// 1. Tentukan nama file hasil backup (.sql)
$nama_file = "backup_db_gereja_" . date('Y-m-d_H-i-s') . ".sql";

// 2. Mengatur header browser agar otomatis mendownload file sebagai dokumen SQL
header("Content-Type: application/octet-stream");
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=\"" . $nama_file . "\"");

// 3. Mulai proses membaca seluruh tabel (terutama tabel jemaat dan user)
$tables = array();
$result = mysqli_query($koneksi, "SHOW TABLES");
while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

$return = "-- Backup Database db_gereja\n";
$return .= "-- Generate otomatis via Sistem Informasi Gereja\n";
$return .= "-- Tanggal: " . date('d-m-Y H:i:s') . "\n\n";

// Looping untuk mengambil struktur dan isi data dari setiap tabel
foreach ($tables as $table) {
    $result = mysqli_query($koneksi, "SELECT * FROM " . $table);
    $num_fields = mysqli_num_fields($result);
    
    $return .= "DROP TABLE IF EXISTS " . $table . ";";
    $row2 = mysqli_fetch_row(mysqli_query($koneksi, "SHOW CREATE TABLE " . $table));
    $return .= "\n\n" . $row2[1] . ";\n\n";
    
    while ($row = mysqli_fetch_row($result)) {
        $return .= "INSERT INTO " . $table . " VALUES(";
        for ($j=0; $j<$num_fields; $j++) {
            $row[$j] = addslashes($row[$j]);
            $row[$j] = str_replace("\n", "\\n", $row[$j]);
            if (isset($row[$j])) { 
                $return .= '"' . $row[$j] . '"'; 
            } else { 
                $return .= '""'; 
            }
            if ($j < ($num_fields-1)) { $return .= ','; }
        }
        $return .= ");\n";
    }
    $return .= "\n\n\n";
}

// 4. Keluarkan hasil dump SQL untuk langsung didownload oleh user
echo $return;
exit;
?>