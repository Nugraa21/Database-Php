<?php
include 'koneksi.php';

// NOTE: Untuk produksi, password HARUS di-hash. 
// Gunakan password_hash() dan password_verify().
// Untuk POC ini kita gunakan plaintext.
$pass_super = "admin123"; 
$pass_admin = "admin123";
$pass_guru = "guru123";

// Hapus data lama (opsional, hati-hati)
$conn->query("DELETE FROM `settings`");
$conn->query("DELETE FROM `users`");

// 1. Seed Settings
$conn->query("INSERT INTO `settings` (`key`, `value`) VALUES ('center_lat', '-7.797068')");
$conn->query("INSERT INTO `settings` (`key`, `value`) VALUES ('center_lng', '110.370529')");
$conn->query("INSERT INTO `settings` (`key`, `value`) VALUES ('max_distance_m', '1000')");
echo "Settings di-seed.<br>";

// 2. Seed Users
$conn->query("INSERT INTO `users` (username, password, name, role, type, nip) VALUES 
    ('super', '$pass_super', 'Super Admin', 'super_admin', 'pns', '123456789'),
    ('admin', '$pass_admin', 'Admin Validator', 'admin', 'pns', '987654321'),
    ('guru1', '$pass_guru', 'Budi Guru', 'guru', 'pns', '111222333'),
    ('guru2', '$pass_guru', 'Ani Guruwati', 'guru', 'non_pns', NULL)
");
echo "Users di-seed.<br>";

echo "Proses seeding selesai.";

$conn->close();
?>