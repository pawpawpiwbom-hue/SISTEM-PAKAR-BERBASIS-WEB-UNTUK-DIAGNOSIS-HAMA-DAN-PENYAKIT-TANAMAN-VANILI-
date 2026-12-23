<?php
require_once __DIR__ . "/../config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID konsultasi tidak valid.");
}

// Ambil data konsultasi
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM konsultasi WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$konsultasi = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$konsultasi) {
    die("Data konsultasi tidak ditemukan.");
}

// Ambil gejala yang dipilih
$stmt = mysqli_prepare(
    $conn,
    "SELECT g.kode_gejala, g.nama_gejala,
            d.nilai_user
     FROM detail_konsultasi d
     JOIN gejala g ON d.gejala_id = g.id
     WHERE d.konsultasi_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$gejala = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Riwayat Konsultasi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<header>
    <h1>Detail Riwayat Konsultasi</h1>
    <p>Sistem Pakar Tanaman Vanili</p>
</header>

<main>

    <h2>Informasi Konsultasi</h2>

    <p>Nama pengguna:
        <strong><?= htmlspecialchars($konsultasi['nama_pengguna']) ?></strong>
    </p>

    <p>Tanggal:
        <?= htmlspecialchars($konsultasi['tanggal']) ?>
    </p>

    <p>Hasil diagnosis:
        <strong><?= htmlspecialchars($konsultasi['hasil_diagnosis']) ?></strong>
    </p>

    <p>Nilai CF:
        <strong>
            <?= number_format(
                (float)$konsultasi['nilai_cf'] * 100, 2
            ) ?>%
        </strong>
    </p>

    <h2>Gejala yang Dipilih</h2>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th>Kode Gejala</th>
            <th>Nama Gejala</th>
            <th>Keyakinan Pengguna</th>
        </tr>

        <?php if (mysqli_num_rows($gejala) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($gejala)): ?>

                <tr>
                    <td><?= htmlspecialchars($row['kode_gejala']) ?></td>
                    <td><?= htmlspecialchars($row['nama_gejala']) ?></td>
                    <td>
                        <?= number_format(
                            (float)$row['nilai_user'] * 100, 0
                        ) ?>%
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="3">Tidak ada gejala tersimpan.</td>
            </tr>

        <?php endif; ?>
    </table>

    <br>

    <a href="riwayat.php">Kembali ke Riwayat</a>

</main>

</body>
</html>