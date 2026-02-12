<?php
session_start(); 

$paketwisata = [
    ["Bali", 1000000, "bali.jpg"],
    ["Lombok", 700000, "lombok.jpg"],
    ["Raja Ampat", 800000, "raja.jpg"]
];

// Inisialisasi session untuk menyimpan pemesanan
if (!isset($_SESSION['pesanan'])) {
    $_SESSION['pesanan'] = [];
}

// Ambil data form
$nama    = $_POST['nama'] ?? '';
$nik     = $_POST['nik'] ?? '';
$pilihWisata = $_POST['wisata'] ?? 0;
$hargaDasar = $paketwisata[$pilihWisata][1] ?? 0;
$tanggal = $_POST['tanggal'] ?? '';
$jumlahPeserta = $_POST['peserta'] ?? '';
$jenisPaket = $_POST['jenispaket'] ?? 'Reguler';
$dokumentasi = isset($_POST['dokumentasi']) ? 500000 : 0;
$asuransi    = isset($_POST['asuransi']) ? 300000 : 0;
$antarjemput = isset($_POST['antarjemput']) ? 400000 : 0;

$jumlahInt = (int)$jumlahPeserta;
$subtotal = $diskon = $total = 0;
$error = '';

// Tombol Hitung

if (isset($_POST['hitung'])) {
    if ($jumlahInt <= 0) {
        $error = "Jumlah peserta harus lebih dari 0.";
    } elseif (!is_numeric($nik) || strlen($nik) != 16) {
        $error = "NIK harus 16 digit angka.";
    } else {
        $subtotal = $hargaDasar * $jumlahInt;
        $diskon = ($jumlahInt > 5) ? $subtotal * 0.1 : 0;
        $total = $subtotal - $diskon + $dokumentasi + $asuransi + $antarjemput;
    }
}

// Tombol Simpan
if (isset($_POST['simpan'])) {
    if ($jumlahInt <= 0) {
        $error = "Jumlah peserta harus lebih dari 0.";
    } elseif (!is_numeric($nik) || strlen($nik) != 16) {
        $error = "NIK harus 16 digit angka.";
    } else {
        $subtotal = $hargaDasar * $jumlahInt;
        $diskon = ($jumlahInt > 5) ? $subtotal * 0.1 : 0;
        $total = $subtotal - $diskon + $dokumentasi + $asuransi + $antarjemput;

        // Simpan data ke session
        $_SESSION['pesanan'][] = [
            'nama' => $nama,
            'nik' => $nik,
            'wisata' => $paketwisata[$pilihWisata][0],
            'jenisPaket' => $jenisPaket,
            'tanggal' => $tanggal,
            'peserta' => $jumlahInt,
            'dokumentasi' => $dokumentasi,
            'asuransi' => $asuransi,
            'antarjemput' => $antarjemput,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total
        ];

        // Kosongkan form setelah simpan
        $nama = $nik = $tanggal = $jumlahPeserta = '';
        $jenisPaket = 'Reguler';
        $dokumentasi = $asuransi = $antarjemput = 0;
        $subtotal = $diskon = $total = 0;
    }
}

// =====================
// Tombol Cancel
// =====================
if (isset($_POST['cancel'])) {
    $nama = $nik = $tanggal = $jumlahPeserta = '';
    $jenisPaket = 'Reguler';
    $dokumentasi = $asuransi = $antarjemput = 0;
    $subtotal = $diskon = $total = 0;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Form Pemesanan Paket Wisata</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header text-center fw-bold">
            Form Pemesanan Paket Wisata
        </div>
        <div class="card-body">

        <?php if ($error != '') { ?>
        <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="post">

            <!-- Nama -->
            <input type="text" class="form-control mb-3" 
                   name="nama" placeholder="Nama Pemesan" 
                   value="<?= $nama ?>" required>

            <!-- NIK -->
            <input type="text" class="form-control mb-3" 
                   name="nik" maxlength="16"
                   placeholder="Nomor Identitas (16 Digit)" 
                   value="<?= $nik ?>" required>

            <!-- Pilihan Paket Wisata -->
            <select class="form-select mb-3" name="wisata">
                <?php foreach ($paketwisata as $index => $paket) { ?>
                    <option value="<?= $index ?>" <?= ($index==$pilihWisata)?'selected':'' ?>>
                        <?= $paket[0] ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Jenis Paket -->
            <select class="form-select mb-3" name="jenispaket">
                <?php foreach (['Reguler','Premium','VIP'] as $jenis) { ?>
                    <option value="<?= $jenis ?>" <?= ($jenis==$jenisPaket)?'selected':'' ?>>
                        <?= $jenis ?>
                    </option>
                <?php } ?>
            </select>

            <!-- Tanggal Keberangkatan -->
            <input type="date" class="form-control mb-3" 
                   name="tanggal" value="<?= $tanggal ?>" required>

            <!-- Jumlah Peserta -->
            <input type="number" class="form-control mb-3" 
                   name="peserta" placeholder="Jumlah Peserta" 
                   value="<?= $jumlahPeserta ?>" min="0" required>

            <!-- Dokumentasi -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" 
                       name="dokumentasi" <?= ($dokumentasi>0)?'checked':'' ?>>
                <label class="form-check-label">Dokumentasi (Rp 500.000)</label>
            </div>

            <!-- Asuransi -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" 
                       name="asuransi" <?= ($asuransi>0)?'checked':'' ?>>
                <label class="form-check-label">Asuransi (Rp 300.000)</label>
            </div>

            <!-- Antar Jemput -->
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" 
                       name="antarjemput" <?= ($antarjemput>0)?'checked':'' ?>>
                <label class="form-check-label">Antar Jemput (Rp 400.000)</label>
            </div>

            <!-- Hasil Perhitungan -->
            <?php if ((isset($_POST['hitung']) || isset($_POST['simpan'])) && $error=='') { ?>
                <div>Subtotal : <strong>Rp <?= number_format($subtotal,0,',','.') ?></strong></div>
                <div>Diskon : <strong class="text-danger">Rp <?= number_format($diskon,0,',','.') ?></strong></div>
                <div>Dokumentasi : <strong>Rp <?= number_format($dokumentasi,0,',','.') ?></strong></div>
                <div>Asuransi : <strong>Rp <?= number_format($asuransi,0,',','.') ?></strong></div>
                <div>Antar Jemput : <strong>Rp <?= number_format($antarjemput,0,',','.') ?></strong></div>
                <div>Total Bayar : <strong class="text-success">Rp <?= number_format($total,0,',','.') ?></strong></div>
            <?php } ?>

            <!-- Tombol -->
            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary flex-fill" name="hitung">Hitung Total</button>
                <button class="btn btn-success flex-fill" name="simpan">Simpan</button>
                <button class="btn btn-secondary flex-fill" name="cancel">Cancel</button>
            </div>

        </form>
        </div>
    </div>

    <!-- Daftar Pemesanan -->
    <?php if (!empty($_SESSION['pesanan'])) { ?>
    <div class="mt-5">
        <h5>Daftar Pemesanan</h5>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Wisata</th>
                    <th>Jenis Paket</th>
                    <th>Tanggal</th>
                    <th>Peserta</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>Tambahan</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($_SESSION['pesanan'] as $p) { ?>
                <tr>
                    <td><?= $p['nama'] ?></td>
                    <td><?= $p['nik'] ?></td>
                    <td><?= $p['wisata'] ?></td>
                    <td><?= $p['jenisPaket'] ?></td>
                    <td><?= $p['tanggal'] ?></td>
                    <td><?= $p['peserta'] ?></td>
                    <td>Rp <?= number_format($p['subtotal'],0,',','.') ?></td>
                    <td>Rp <?= number_format($p['diskon'],0,',','.') ?></td>
                    <td>
                        Rp <?= number_format($p['dokumentasi'],0,',','.') ?>, 
                        Rp <?= number_format($p['asuransi'],0,',','.') ?>, 
                        Rp <?= number_format($p['antarjemput'],0,',','.') ?>
                    </td>
                    <td>Rp <?= number_format($p['total'],0,',','.') ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>

</div>
</body>
</html>
