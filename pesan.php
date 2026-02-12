<?php
// =======================
// DATA PAKET WISATA
// =======================
$paketwisata = [
    ["Bali", 1000000, "bali.jpg"],
    ["Lombok", 700000, "lombok.jpg"],
    ["Raja Ampat", 800000, "raja.jpg"]
];
$id =$_GET['id'] ??'';
$pilwisata = $_POST['ps'] ?? 0;
$harga     = $paketwisata[$pilwisata][1];

$nama    = $_POST['nama'] ?? '';
$nik     = $_POST['nik'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$durasi  = $_POST['durasi'] ?? '';
$dokumentasi   = isset($_POST['dokumentasi']) ? 500000 : 0;
$asuransi   = isset($_POST['asuransi']) ? 300000 : 0;
$Antarjemput   = isset($_POST['antarjemput']) ? 400000 : 0;

$durasiInt = (int)$durasi;

// =======================
// INISIALISASI
// =======================
$subtotal = 0;
$diskon   = 0;
$total    = 0;
$error    = '';

// =======================
// TOMBOL CANCEL
// =======================
if (isset($_POST['cancel'])) {
    $nama = '';
    $nik = '';
    $tanggal = '';
    $durasi = '';
    $dokumentasi = 0;
    $asuransi =0;
    $Antarjemput =0;
    $subtotal = 0;
    $diskon = 0;
    $total = 0;
}

// =======================
// TOMBOL HITUNG
// =======================
if (isset($_POST['hitung'])) {

    if ($durasiInt <= 0) {
        $error = "Durasi harus lebih dari 0 hari.";
    } elseif (strlen($nik) != 16 || !is_numeric($nik)) {
        $error = "NIK harus 16 digit angka.";
    } else {

        $subtotal = $harga * $durasiInt;

        if ($durasiInt > 5) {
            $diskon = $subtotal * 0.1;
        }

        $total = $subtotal - $diskon + $dokumentasi + $asuransi + $Antarjemput;
    }
}

// =======================
// TOMBOL SIMPAN
// =======================
if (isset($_POST['simpan'])) {
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Form Paket Wisata</title>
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

    <!-- Pilihan Paket -->
    <select class="form-select mb-3" name="ps" onchange="this.form.submit()">
        <?php foreach ($paketwisata as $i => $wisata) { ?>
            <option value="<?= $i ?>" <?= ($i==$pilwisata)?'selected':'' ?>>
                <?= $wisata[0] ?>
            </option>
        <?php } ?>
    </select>

    <!-- Harga -->
    <input type="text" class="form-control mb-3" 
           value="Rp <?= number_format($harga,0,',','.') ?>" readonly>

    <!-- Tanggal -->
    <input type="date" class="form-control mb-3" 
           name="tanggal" value="<?= $tanggal ?>" required>

    <!-- Durasi -->
    <input type="number" class="form-control mb-3" 
           name="durasi" placeholder="Durasi (Hari)" 
           value="<?= $durasi ?>" required>

    <!-- Dokumetasi -->
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" 
               name="dokumentasi"<?= ($dokumentasi>0)?'checked':'' ?>>
        <label class="form-check-label">
            Dokumentasi (500.000)
        </label>
    </div>
<!--Asuransi -->
     <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" 
         name="asuransi"<?= ($asuransi > 0)?'checked':'' ?>>
        <label class="form-check-label">
            Asuransi (Rp 300.000)
        </label>
    </div>
<!--AntarJemput -->
     <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" 
         name="antarjemput"<?= ($Antarjemput > 0)?'checked':'' ?>>
        <label class="form-check-label">
            AntarJemput (Rp 400.000)
        </label>
    </div>
    <!-- HASIL -->
    <?php if (isset($_POST['hitung']) && $error=='') { ?>
        <hr>
        <div>Subtotal : <strong>Rp <?= number_format($subtotal,0,',','.') ?></strong></div>
        <div>Diskon (10% jika > 5 hari) : 
            <strong class="text-danger">
                Rp <?= number_format($diskon,0,',','.') ?>
            </strong>
        </div>
        <div>Dokumentasi : <strong>Rp <?= number_format($dokumentasi,0,',','.') ?></strong></div>
        <div>Asuransi : <strong>Rp <?= number_format($asuransi,0,',','.') ?></strong></div>
        <div>AntarJemput : <strong>Rp <?= number_format($Antarjemput,0,',','.') ?></strong></div>
        <hr>
        <div>Total Bayar : 
            <strong class="text-success">
                Rp <?= number_format($total,0,',','.') ?>
            </strong>
        </div>
    <?php } ?>

    <!-- Tombol -->
    <div class="d-flex gap-2 mt-3">
        <button class="btn btn-primary flex-fill" name="hitung">
            Hitung Total
        </button>
        <button class="btn btn-success flex-fill" name="simpan">
            Simpan
        </button>
        <button class="btn btn-secondary flex-fill" name="cancel">
            Cancel
        </button>
    </div>

</form>

</div>
</div>
</div>

</body>
</html>
