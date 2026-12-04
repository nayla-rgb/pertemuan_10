
<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['id_login'])) {
    header("Location: login.php");
    exit;
}
?>

<?php
require_once 'koneksi.php';

// =====================================
// PROSES HAPUS PRODUK
// =====================================

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM produk WHERE id_produk = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
}

// =====================================
// PAGINATION 10 PRODUK PER HALAMAN
// =====================================

$batas = 10;

$halaman = isset($_GET['halaman'])
    ? (int) $_GET['halaman']
    : 1;

if ($halaman < 1) {
    $halaman = 1;
}

$queryJumlah = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM produk"
);

$dataJumlah = mysqli_fetch_assoc($queryJumlah);

$totalProduk = (int) $dataJumlah['total'];
$totalHalaman = max(1, (int) ceil($totalProduk / $batas));

if ($halaman > $totalHalaman) {
    $halaman = $totalHalaman;
}

$mulai = ($halaman - 1) * $batas;

// =====================================
// AMBIL DATA PRODUK
// =====================================

$sql = "SELECT p.*, k.nama_kategori
        FROM produk p
        INNER JOIN kategori k
        ON p.id_kategori = k.id_kategori
        ORDER BY p.id_produk ASC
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
</head>
<body>

<h2>DATA PRODUK</h2>

<a href="tambah.php">+ Tambah Produk</a>

<br><br>
<p>
    Selamat datang, <?= e($_SESSION['username']); ?>!
    | <a href="logout.php">Logout</a>
</p>

<p>
    Halaman <?= $halaman ?> dari <?= $totalHalaman ?>
    | Total Produk: <?= $totalProduk ?>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Merek</th>
        <th>Satuan</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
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
            <?= htmlspecialchars($baris['nama_produk']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['merek']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['satuan']) ?>
        </td>

        <td>
            <?= htmlspecialchars($baris['nama_kategori']) ?>
        </td>

        <td>
            Rp <?= number_format($baris['harga'], 0, ',', '.') ?>
        </td>

        <td>
            <?= $baris['stok'] ?>
        </td>

        <td>
            <a href="edit.php?id=<?= $baris['id_produk'] ?>">
                Edit
            </a>

            |

            <a
                href="index.php?hapus=<?= $baris['id_produk'] ?>&halaman=<?= $halaman ?>"
                onclick="return confirm('Yakin ingin menghapus produk ini?')"
            >
                Hapus
            </a>
        </td>
    </tr>

    <?php
        endwhile;
    else:
    ?>

    <tr>
        <td colspan="8">Belum ada data produk.</td>
    </tr>

    <?php endif; ?>

</table>

<br>

<!-- =====================================
     TOMBOL PAGINATION
===================================== -->

<?php if ($halaman > 1): ?>

    <a href="?halaman=<?= $halaman - 1 ?>">
        Sebelumnya
    </a>

<?php endif; ?>

<?php for ($i = 1; $i <= $totalHalaman; $i++): ?>

    <?php if ($i == $halaman): ?>

        <strong>[<?= $i ?>]</strong>

    <?php else: ?>

        <a href="?halaman=<?= $i ?>">
            <?= $i ?>
        </a>

    <?php endif; ?>

<?php endfor; ?>

<?php if ($halaman < $totalHalaman): ?>

    <a href="?halaman=<?= $halaman + 1 ?>">
        Selanjutnya
    </a>

<?php endif; ?>

</body>
</html>
