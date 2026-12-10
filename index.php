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

// 1. PAPAR DATA SESSION
if ($view == 'session') {

    $data = $_SESSION['permohonan'] ?? null;

}

// 2. PAPAR DATA COOKIES
elseif ($view == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true);
    }

}

// 3. PAPAR DATA MYSQL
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
        $data = $result->fetch_assoc();
    }

    $conn->close();

}

//Connect dgn borang.view.php
require 'borang.view.php';
?>


<!--Siap FASA 1-->