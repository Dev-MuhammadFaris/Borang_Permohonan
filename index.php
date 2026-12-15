<?php
session_start();

// Ambil mesej error dan data lama
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

// Tentukan paparan
$view = $_GET['view'] ?? '';

// Data untuk dimasukkan ke dalam input
$formData = $old;

// Fungsi mendapatkan nilai input
function oldValue($field) {
    global $formData;
    return htmlspecialchars($formData[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

// SESSION
if ($view == 'session') {

    $formData = $_SESSION['permohonan'] ?? [];

}

// COOKIES
elseif ($view == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $formData = json_decode($_COOKIE['permohonan'], true) ?? [];
    }

}

// MYSQL
elseif ($view == 'mysql') {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "kamsis_db"
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM permohonan WHERE id = 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $formData = $result->fetch_assoc();
    }

    $conn->close();
}

// Panggil paparan borang
require 'borang.view.php';
?>