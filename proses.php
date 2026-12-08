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

// 2. SIMPAN DATA SEMENTARA

$data = [
    'nama' => $nama,
    'no_matrik' => $no_matrik,
    'no_tel' => $no_tel,
    'tarikh_keluar' => $tarikh_keluar,
    'tarikh_masuk' => $tarikh_masuk
];

// 3. VALIDATION INPUT

$errors = [];

// Semak nama
if ($nama == '') {
    $errors['nama'] = 'Sila masukkan nama penuh.';
}

// Semak nombor matrik
if ($no_matrik == '') {
    $errors['no_matrik'] = 'Sila masukkan nombor matrik.';
}

// Semak nombor telefon
if ($no_tel == '') {

    $errors['no_tel'] = 'Sila masukkan nombor telefon.';

} elseif (!preg_match('/^[0-9]+$/', $no_tel)) {

    $errors['no_tel'] = 'Nombor telefon mestilah angka sahaja.';

} elseif (strlen($no_tel) < 10 || strlen($no_tel) > 12) {

    $errors['no_tel'] = 'Nombor telefon mestilah 10 hingga 12 digit.';

}

// Semak tarikh keluar
if ($tarikh_keluar == '') {
    $errors['tarikh_keluar'] = 'Sila pilih tarikh keluar.';
}

// Semak tarikh masuk
if ($tarikh_masuk == '') {
    $errors['tarikh_masuk'] = 'Sila pilih tarikh masuk.';
}


// Semak kesahihan tarikh
if ($tarikh_keluar != '' && $tarikh_masuk != '') {

    $keluar = DateTime::createFromFormat('!Y-m-d', $tarikh_keluar);
    $masuk = DateTime::createFromFormat('!Y-m-d', $tarikh_masuk);

    if (!$keluar || $keluar->format('Y-m-d') != $tarikh_keluar) {

        $errors['tarikh_keluar'] = 'Tarikh keluar tidak sah.';

    }

    if (!$masuk || $masuk->format('Y-m-d') != $tarikh_masuk) {

        $errors['tarikh_masuk'] = 'Tarikh masuk tidak sah.';

    }

    if ($keluar && $masuk && $masuk <= $keluar) {

        $errors['tarikh_masuk'] =
        'Tarikh masuk mestilah selepas tarikh keluar.';

    }

}

// 4. JIKA ADA ERROR

if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = $data;

    header("Location: index.php");

    exit();

}

// 5. SIMPAN DATA KE SESSION

$_SESSION['permohonan'] = $data;

// 6. SIMPAN DATA KE COOKIES

setcookie(
    'permohonan',
    json_encode($data),
    time() + 60,
    '/'
);

// 7. SAMBUNGAN MYSQL

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "kamsis_db"
);

// Semak sambungan
if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

// 8. INSERT DAN UPDATE DATA

$sql = "INSERT INTO permohonan
        (id, nama, no_matrik, no_tel, tarikh_keluar, tarikh_masuk)

        VALUES (1, ?, ?, ?, ?, ?)

        ON DUPLICATE KEY UPDATE

        nama = VALUES(nama),
        no_matrik = VALUES(no_matrik),
        no_tel = VALUES(no_tel),
        tarikh_keluar = VALUES(tarikh_keluar),
        tarikh_masuk = VALUES(tarikh_masuk)";


// Sediakan statement
$stmt = $conn->prepare($sql);

// Masukkan data
$stmt->bind_param(
    "sssss",
    $nama,
    $no_matrik,
    $no_tel,
    $tarikh_keluar,
    $tarikh_masuk
);


// Jalankan query
if ($stmt->execute()) {

    // Berjaya simpan data
    header("Location: index.php");

    exit();

} else {

    die("Gagal menyimpan data: " . $stmt->error);

}


// Tutup sambungan
$stmt->close();
$conn->close();

?>

<!--Siap FASA 1-->