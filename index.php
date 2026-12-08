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

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Bermalam</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

    <!-- TAJUK -->
    <div class="text-center mb-4">

        <h3>BORANG PERMOHONAN BERMALAM</h3>

        <p class="text-muted">
            Kolej Kediaman (Kamsis)
        </p>

    </div>

     <!-- TIGA BUTANG -->
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="?view=session"
        class="btn btn-primary">
            Session
        </a>

        <a href="?view=cookies"
        class="btn btn-success">
            Cookies
        </a>

        <a href="?view=mysql"
        class="btn btn-dark">
            MySQL
        </a>

    </div>