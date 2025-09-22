<?php
$hasil = null;
$angka1 = "";
$angka2 = "";
$op = "";

if (isset($_POST['hitung'])) {
    $angka1 = (float) $_POST['angka1'];
    $angka2 = (float) $_POST['angka2'];
    $op = $_POST['operasi'];

    switch ($op) {
        case 'tambah':
            $hasil = $angka1 + $angka2;
            break;
        case 'kurang':
            $hasil = $angka1 - $angka2;
            break;
        case 'kali':
            $hasil = $angka1 * $angka2;
            break;
        case 'bagi':
            $hasil = ($angka2 != 0) ? $angka1 / $angka2 : "Error: Tidak bisa dibagi 0";
            break;
        default:
            $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Switch</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-info text-white text-center rounded-top-4">
                    <h3>Kalkulator Switch</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Angka Pertama</label>
                            <input type="number" step="any" name="angka1" class="form-control" 
                                   value="<?= htmlspecialchars($angka1) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Angka Kedua</label>
                            <input type="number" step="any" name="angka2" class="form-control" 
                                   value="<?= htmlspecialchars($angka2) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Operasi</label>
                            <select name="operasi" class="form-select">
                                <option value="tambah" <?= $op=="tambah"?"selected":"" ?>>Tambah (+)</option>
                                <option value="kurang" <?= $op=="kurang"?"selected":"" ?>>Kurang (-)</option>
                                <option value="kali"   <?= $op=="kali"?"selected":"" ?>>Kali (×)</option>
                                <option value="bagi"   <?= $op=="bagi"?"selected":"" ?>>Bagi (÷)</option>
                            </select>
                        </div>
                        <button type="submit" name="hitung" class="btn btn-primary w-100">Hitung</button>
                    </form>
                </div>
                <?php if ($hasil !== null): ?>
                    <div class="card-footer bg-light text-center rounded-bottom-4">
                        <h5 class="text-dark">Hasil: <span class="text-info"><?= $hasil ?></span></h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
