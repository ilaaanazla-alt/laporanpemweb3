<?php
if (isset($_POST['proses'])) {

    // Ambil data dari form
    $nama      = $_POST['nama'];
    $nim       = $_POST['nim'];
    $kehadiran = $_POST['kehadiran'];
    $tugas     = $_POST['tugas'];
    $uts       = $_POST['uts'];
    $uas       = $_POST['uas'];

    // Hitung Nilai Akhir
    $nilaiAkhir = ($kehadiran * 0.10) +
                  ($tugas * 0.20) +
                  ($uts * 0.30) +
                  ($uas * 0.40);

    // Tentukan Grade
    if ($nilaiAkhir >= 85) {
        $grade = "A";
    } elseif ($nilaiAkhir >= 70) {
        $grade = "B";
    } elseif ($nilaiAkhir >= 55) {
        $grade = "C";
    } elseif ($nilaiAkhir >= 40) {
        $grade = "D";
    } else {
        $grade = "E";
    }

    // Tentukan Lulus / Tidak Lulus
    if (
        $nilaiAkhir >= 60 &&
        $kehadiran > 70 &&
        $tugas >= 40 &&
        $uts >= 40 &&
        $uas >= 40
    ) {
        $status = "LULUS";
        $warna  = "success"; // hijau
    } else {
        $status = "TIDAK LULUS";
        $warna  = "danger"; // merah
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-header {
            background-color: #007bff;
            color: white;
        }

        .form-label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5 px-5">
        <div class="card shadow-sm">
            <div class="card-header text-center">
                <h1 class="h4 mb-0">Form Penilaian Mahasiswa</h1>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Masukkan Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Agus">
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">Masukkan NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" placeholder="202332xxx">
                    </div>
                    <div class="mb-3">
                        <label for="kehadiran" class="form-label">Nilai Kehadiran (10%)</label>
                        <input type="number" class="form-control" id="kehadiran" name="kehadiran" placeholder="Untuk Lulus minimal 70%" min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="tugas" class="form-label">Nilai Tugas (20%)</label>
                        <input type="number" class="form-control" id="tugas" name="tugas" placeholder="0 - 100" min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="uts" class="form-label">Nilai UTS (30%)</label>
                        <input type="number" class="form-control" id="uts" name="uts" placeholder="0 - 100" min="0" max="100">
                    </div>
                    <div class="mb-3">
                        <label for="uas" class="form-label">Nilai UAS (40%)</label>
                        <input type="number" class="form-control" id="uas" name="uas" placeholder="0 - 100" min="0" max="100">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="proses" class="btn btn-primary">Proses</button>
                    </div>
                </form>

                <?php if (isset($_POST['proses'])): ?>
                     <div id="hasil" class="card mt-4 shadow-sm">
                         <div class="card-header bg-<?= $warna ?> text-white">
                            Hasil Penilaian
                         </div>

                         
                        <div class="card-body">
                            <p><b>Nama:</b> <?= $nama ?></p>
                            <p><b>NIM:</b> <?= $nim ?></p>
                            <p><b>Nilai Kehadiran:</b> <?= $kehadiran ?>%</p>
                            <p><b>Nilai Tugas:</b> <?= $tugas ?></p>
                            <p><b>Nilai UTS:</b> <?= $uts ?></p>
                            <p><b>Nilai UAS:</b> <?= $uas ?></p>
                            <hr>
                            <p><b>Nilai Akhir:</b> <?= number_format($nilaiAkhir, 2) ?></p>
                            <p><b>Grade:</b> <?= $grade ?></p>
                            <p><b>Status:</b> <?= $status ?></p>
                        </div>
                         
                        <div class="card-footer">
                            <button class="btn btn-<?= $warna ?> w-100">
                                Selesai
                            </button>
                        </div>
                    </div>

                
                <?php endif;?>
            </div>
        </div>
    </div>

    <script>
    const hasil = document.getElementById('hasil');
    if (hasil) {
        hasil.scrollIntoView({ behavior: 'smooth' });
    }
    </script>

</body>
</html>