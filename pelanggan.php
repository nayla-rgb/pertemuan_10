
<?php
require_once 'koneksi.php';

// Jumlah pelanggan per halaman
$batas = 10;

$halaman = isset($_GET['halaman'])
    ? (int) $_GET['halaman']
    : 1;

if ($halaman < 1) {
    $halaman = 1;
}

// Hitung jumlah pelanggan
$queryJumlah = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM pelanggan"
);

$dataJumlah = mysqli_fetch_assoc($queryJumlah);
$totalPelanggan = (int) $dataJumlah['total'];

$totalHalaman = max(1, (int) ceil($totalPelanggan / $batas));

if ($halaman > $totalHalaman) {
    $halaman = $totalHalaman;
}

$mulai = ($halaman - 1) * $batas;

// Ambil data pelanggan dan barang yang dibeli
$sql = "SELECT
            p.id_pelanggan,
            p.nama_pelanggan,
            p.alamat,
            p.no_handphone,
            j.jenis,
            GROUP_CONCAT(
                CONCAT(pr.nama_produk, ' (', b.jumlah, ' buah)')
                SEPARATOR ', '
            ) AS barang_dibeli
        FROM pelanggan p
        LEFT JOIN jenis_pelanggan j
            ON p.id_jenis = j.id_jenis
        LEFT JOIN pembelian b
            ON p.id_pelanggan = b.id_pelanggan
        LEFT JOIN produk pr
            ON b.id_produk = pr.id_produk
        GROUP BY
            p.id_pelanggan,
            p.nama_pelanggan,
            p.alamat,
            p.no_handphone,
            j.jenis
        ORDER BY p.id_pelanggan ASC
        LIMIT $mulai, $batas";

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
</head>
<body>

<h2>DATA PELANGGAN</h2>

<a href="tambah_pelanggan.php">+ Tambah Pelanggan</a>

<br><br>

<p>
    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>
    | Total Pelanggan: <?= $totalPelanggan ?>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Pelanggan</th>
        <th>Jenis Pelanggan</th>
        <th>Alamat</th>
        <th>No. Handphone</th>
        <th>Barang yang Dibeli</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = $mulai + 1;

    if (mysqli_num_rows($query) > 0):
        while ($baris = mysqli_fetch_assoc($query)):
    ?>

    <tr>
        <td><?= $no++ ?></td>

        <td>
            <?= htmlspecialchars($baris['nama_pelanggan']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['jenis'] ?? '-') ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['alamat']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['no_handphone']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['barang_dibeli'] ?? 'Belum ada pembelian') ?>
        </td>

        <td>
            <a href="pelanggan.php?edit=<?= $baris['id_pelanggan'] ?>&halaman=<?= $halaman ?>">
        Edit
    </a>
</td>
    </tr>

    <?php
        endwhile;
    else:
    ?>

    <tr>
        <td colspan="7">Belum ada data pelanggan.</td>
    </tr>

    <?php endif; ?>

</table>

<br>

<!-- Navigasi halaman -->

<?php if ($halaman > 1): ?>
    <a href="?halaman=<?= $halaman - 1 ?>">Sebelumnya</a>
<?php endif; ?>

<?php for ($i = 1; $i <= $totalHalaman; $i++): ?>

    <?php if ($i == $halaman): ?>
        <strong>[<?= $i ?>]</strong>
    <?php else: ?>
        <a href="?halaman=<?= $i ?>"><?= $i ?></a>
    <?php endif; ?>

<?php endfor; ?>

<?php if ($halaman < $totalHalaman): ?>
    <a href="?halaman=<?= $halaman + 1 ?>">Selanjutnya</a>
<?php endif; ?>

</body>
</html>
