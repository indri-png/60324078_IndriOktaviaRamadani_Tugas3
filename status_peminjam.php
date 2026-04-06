<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Status Peminjaman Anggota</h2>
    <p class="text-muted">Data anggota perpustakaan</p>

<?php
$nama_anggota = "Mark Lee";
$total_pinjaman = 1;
$buku_terlambat = 1;
$hari_keterlambatan = 5;


// ================= HITUNG DENDA =================
$denda = $buku_terlambat * $hari_keterlambatan * 1000;

// maksimal denda
if ($denda > 50000) {
    $denda = 50000;
}


// ================= CEK STATUS PINJAM =================
if ($buku_terlambat > 0) {
    $status = "Tidak boleh pinjam (ada keterlambatan)";
} elseif ($total_pinjaman >= 3) {
    $status = "Tidak boleh pinjam (maksimal 3 buku)";
} else {
    $status = "Boleh pinjam";
}


// ================= LEVEL MEMBER (SWITCH) =================
switch (true) {
    case ($total_pinjaman <= 5):
        $level = "Bronze";
        break;
    case ($total_pinjaman <= 15):
        $level = "Silver";
        break;
    default:
        $level = "Gold";
}
?>

<!-- ================= OUTPUT ================= -->
<div class="card mt-3 p-3">

    <p><strong>Nama Anggota:</strong> <?php echo $nama_anggota; ?></p>
    <p><strong>Total Pinjaman:</strong> <?php echo $total_pinjaman; ?></p>
    <p><strong>Level Member:</strong> <?php echo $level; ?></p>
    <p><strong>Status:</strong> <?php echo $status; ?></p>

    <?php if ($buku_terlambat > 0): ?>
        <div class="alert alert-danger">
            ⚠️ Ada keterlambatan!<br>
            Denda: Rp <?php echo number_format($denda, 0, ',', '.'); ?>
        </div>
    <?php endif; ?>

</div>

</div>
</body>
</html>