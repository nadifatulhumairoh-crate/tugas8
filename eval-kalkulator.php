<?php
$hasil = null;
$ekspresi = "";

if (isset($_POST['hitung'])) {
    $ekspresi = $_POST['ekspresi'];

    // Cek agar hanya boleh angka, operator, dan titik
    if (preg_match('/^[0-9+\-*/(). ]+$/', $ekspresi)) {
        try {
            // Gunakan eval untuk menghitung
            eval('$hasil = ' . $ekspresi . ';');
        } catch (Throwable $e) {
            $hasil = "Error: Ekspresi tidak valid!";
        }
    } else {
        $hasil = "Error: Ekspresi mengandung karakter ilegal!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Eval</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center rounded-top-4">
                    <h3>Kalkulator Eval</h3>
                </div>
                <div class="card-body p-4">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Masukkan Ekspresi</label>
                            <input type="text" name="ekspresi" class="form-control" 
                                   placeholder="Contoh: 10+5*2/4" 
                                   value="<?= htmlspecialchars($ekspresi) ?>" required>
                        </div>
                        <button type="submit" name="hitung" class="btn btn-primary w-100">Hitung</button>
                    </form>
                </div>
                <?php if ($hasil !== null): ?>
                    <div class="card-footer bg-light text-center rounded-bottom-4">
                        <h5 class="text-dark">Hasil: <span class="text-success"><?= $hasil ?></span></h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
