<?php
session_start();

// Ambil mesej error dan data lama
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

// Tentukan butang yang ditekan
$view = $_GET['view'] ?? '';

$data = null;

// Fungsi untuk mendapatkan data lama
function oldValue($field) {
    global $old;
    return htmlspecialchars($old[$field] ?? '');
}