<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Daftar Transaksi Peminjaman</h2>
<p class="text-muted">Riwayat transaksi perpustakaan</p>

<?php
$total_transaksi = 0;
$total_dipinjam = 0;
$total_dikembalikan = 0;

// LOOP HITUNG STATISTIK
for ($i = 1; $i <= 10; $i++) {

    if ($i % 2 == 0) continue;
    if ($i == 9) break;

    $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";

    $total_transaksi++;

    if ($status == "Dipinjam") {
        $total_dipinjam++;
    } else {
        $total_dikembalikan++;
    }
}
?>

<!-- STATISTIK -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center">
            Total Transaksi<br><strong><?php echo $total_transaksi; ?></strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            Dipinjam<br><strong><?php echo $total_dipinjam; ?></strong>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center">
            Dikembalikan<br><strong><?php echo $total_dikembalikan; ?></strong>
        </div>
    </div>
</div>

<!-- TABEL -->
<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>ID</th>
    <th>Nama</th>
    <th>Buku</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Hari</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;

for ($i = 1; $i <= 10; $i++) {

    if ($i % 2 == 0) continue;
    if ($i == 9) break;

    $id = "TRX-" . str_pad($i, 4, "0", STR_PAD_LEFT);
    $nama = "Mahasiswa $i";
    $buku = "Buku Pemograman Dasar Vol. $i";

    $tgl_pinjam = date('Y-m-d', strtotime("-$i days"));
    $tgl_kembali = date('Y-m-d', strtotime("+7 days", strtotime($tgl_pinjam)));

    $hari = floor((time() - strtotime($tgl_pinjam)) / 86400);

    $status = ($i % 3 == 0) ? "Dikembalikan" : "Dipinjam";

    $warna = ($status == "Dipinjam") ? "warning" : "success";
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $id; ?></td>
    <td><?php echo $nama; ?></td>
    <td><?php echo $buku; ?></td>
    <td><?php echo $tgl_pinjam; ?></td>
    <td><?php echo $tgl_kembali; ?></td>
    <td><?php echo $hari; ?> hari</td>
    <td>
        <span class="badge bg-<?php echo $warna; ?>">
            <?php echo $status; ?>
        </span>
    </td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</body>
</html>