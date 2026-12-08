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

    <!-- BORANG PERMOHONAN -->
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                Maklumat Pemohon
            </h5>

        </div>


        <div class="card-body">

            <form action="proses.php" method="POST">

                <!-- NAMA -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Penuh
                    </label>

                    <input type="text"
                    name="nama"
                    class="form-control"
                    value="<?= oldValue('nama') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['nama'] ?? '') ?>
                    </small>

                </div>


                <!-- NO MATRIK -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Matrik
                    </label>

                    <input type="text"
                    name="no_matrik"
                    class="form-control"
                    value="<?= oldValue('no_matrik') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_matrik'] ?? '') ?>
                    </small>

                </div>


                <!-- NO TELEFON -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon
                    </label>

                    <input type="text"
                    name="no_tel"
                    class="form-control"
                    value="<?= oldValue('no_tel') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_tel'] ?? '') ?>
                    </small>

                </div>


                <!-- TARIKH KELUAR -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Keluar
                    </label>

                    <input type="date"
                    name="tarikh_keluar"
                    class="form-control"
                    value="<?= oldValue('tarikh_keluar') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tarikh_keluar'] ?? '') ?>
                    </small>

                </div>


                <!-- TARIKH MASUK -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Masuk
                    </label>

                    <input type="date"
                    name="tarikh_masuk"
                    class="form-control"
                    value="<?= oldValue('tarikh_masuk') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tarikh_masuk'] ?? '') ?>
                    </small>

                </div>


                <!-- BUTTON SUBMIT -->
                <button type="submit"
                name="submit"
                class="btn btn-primary w-100">

                    Submit

                </button>

            </form>

        </div>

    </div>

    <!-- PAPARAN DATA -->
    <?php if ($view != ''): ?>

        <div class="card shadow-sm mt-4">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    Paparan Data <?= htmlspecialchars(ucfirst($view)) ?>
                </h5>

            </div>


            <div class="card-body">

                <?php if ($data && is_array($data)): ?>

                    <?php foreach ($data as $key => $value): ?>

                        <div class="mb-2">

                            <strong>
                                <?= htmlspecialchars($key) ?>:
                            </strong>

                            <?= htmlspecialchars((string)$value) ?>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="text-danger mb-0">
                        Tiada data dijumpai.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    <?php endif; ?>


</div>

</body>
</html>

//Siap FASA 1