
<?php
require_once __DIR__ . "/../config/database.php";

// Mengambil seluruh data riwayat konsultasi
$query = mysqli_query($conn, "
    SELECT *
    FROM konsultasi
    ORDER BY tanggal DESC, id DESC
");

if (!$query) {
    die("Gagal mengambil data riwayat: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Konsultasi</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #2e7d32;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .tombol-detail {
            display: inline-block;
            padding: 7px 12px;
            background-color: #2e7d32;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .tombol-detail:hover {
            background-color: #1b5e20;
        }

        .tombol-cetak {
            display: inline-block;
            padding: 10px 16px;
            background-color: #1565c0;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .tombol-cetak:hover {
            background-color: #0d47a1;
        }

        .tombol-kembali {
            display: inline-block;
            padding: 10px 16px;
            background-color: #555;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .kosong {
            text-align: center;
            padding: 20px;
        }

        .aksi {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1>Riwayat Konsultasi</h1>
    <p>Sistem Pakar Diagnosis Hama dan Penyakit Tanaman Vanili</p>
</header>

<main>

    <h2>Data Riwayat Konsultasi</h2>

    <p>
        Berikut adalah daftar pengguna yang pernah melakukan konsultasi.
    </p>

    <div class="aksi">

        <a href="cetak_riwayat.php" class="tombol-cetak">
            Cetak Seluruh Riwayat / PDF
        </a>

        <a href="index.php" class="tombol-kembali">
            Dashboard Admin
        </a>

    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pengguna</th>
            <th>Tanggal Konsultasi</th>
            <th>Hasil Diagnosis</th>
            <th>Nilai CF</th>
            <th>Detail</th>
        </tr>

        <?php if (mysqli_num_rows($query) > 0): ?>

            <?php $no = 1; ?>

            <?php while ($row = mysqli_fetch_assoc($query)): ?>

                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <?= htmlspecialchars($row['nama_pengguna']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tanggal']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['hasil_diagnosis']); ?>
                    </td>

                    <td>
                        <?= number_format(
                            (float)$row['nilai_cf'] * 100,
                            2
                        ); ?>%
                    </td>

                    <td>
                        <a
                            class="tombol-detail"
                            href="detail_riwayat.php?id=<?= (int)$row['id']; ?>"
                        >
                            Lihat Detail
                        </a>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="6" class="kosong">
                    Belum ada riwayat konsultasi.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    <br>

    <a href="../index.php">Kembali ke Beranda</a>

</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
