<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

$view = $_GET['view'] ?? '';

$data = null;

function oldValue($field) {
    global $old;
    return htmlspecialchars($old[$field] ?? '');
}

if ($view == 'session') {

    $data = $_SESSION['permohonan'] ?? null;

}

elseif ($view == 'cookies') {

    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true);
    }

}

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

require 'borang.view.php';
?>

