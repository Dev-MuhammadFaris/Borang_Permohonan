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
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                    name="nama"
                    class="form-control"
                    value="<?= oldValue('nama') ?>"
                    required>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['nama'] ?? '') ?>
                    </small>

                </div>


                <!-- NO MATRIK -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                    name="no_matrik"
                    class="form-control"
                    value="<?= oldValue('no_matrik') ?>"
                    required>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_matrik'] ?? '') ?>
                    </small>

                </div>


                <!-- NO TELEFON -->
                <div class="mb-3">

                    <label class="form-label">
                        Nombor Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                    name="no_tel"
                    class="form-control"
                    value="<?= oldValue('no_tel') ?>"
                    required>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_tel'] ?? '') ?>
                    </small>

                </div>


                <!-- TARIKH KELUAR -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Keluar <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                    name="tarikh_keluar"
                    class="form-control"
                    value="<?= oldValue('tarikh_keluar') ?>"
                    required>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tarikh_keluar'] ?? '') ?>
                    </small>

                </div>


                <!-- TARIKH MASUK -->
                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Masuk <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                    name="tarikh_masuk"
                    class="form-control"
                    value="<?= oldValue('tarikh_masuk') ?>"
                    required>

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



            </div>

        </div>

</div>

</body>
</html>