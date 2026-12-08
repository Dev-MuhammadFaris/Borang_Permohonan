<?php
session_start();

// Pastikan borang dihantar menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// 1. AMBIL DATA DARIPADA BORANG

$nama = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_tel = trim($_POST['no_tel'] ?? '');
$tarikh_keluar = $_POST['tarikh_keluar'] ?? '';
$tarikh_masuk = $_POST['tarikh_masuk'] ?? '';
