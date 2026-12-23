
<?php
require_once __DIR__ . "/../config/database.php";

// Mengambil seluruh riwayat konsultasi
$sql = "SELECT * FROM konsultasi ORDER BY id DESC";
$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil riwayat: " . mysqli_error($conn));
}

function aman($data) {
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Riwayat Konsultasi Vanili</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 5px;
        }

        .data-konsultasi {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #e8f2e8;
        }

        .tombol {
            display: inline-block;
            padding: 10px 18px;
            background: #287a43;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .kembali {
            background: #555;
        }

        .kosong {
            text-align: center;
            padding: 25px;
        }

        @media print {
            body {
                margin: 15px;
            }

            .tombol {
                display: none;
            }

            .data-konsultasi {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>LAPORAN RIWAYAT KONSULTASI</h1>
    <h3>Sistem Pakar Diagnosis Hama dan Penyakit Tanaman Vanili</h3>
    <p>Metode Certainty Factor (CF)</p>
</div>

<a href="riwayat.php" class="tombol kembali">
    Kembali ke Riwayat
</a>

<button onclick="window.print()" class="tombol">
    Cetak / Simpan PDF
</button>

<h3>Daftar Riwayat Konsultasi</h3>

<p>
    Tanggal laporan:
    <?= date("d-m-Y H:i:s") ?>
</p>

<?php if (mysqli_num_rows($query) > 0): ?>

    <?php $nomor = 1; ?>

    <?php while ($row = mysqli_fetch_assoc($query)): ?>

        <div class="data-konsultasi">

            <h3>Konsultasi <?= $nomor++ ?></h3>

            <table>
                <tr>
                    <th width="35%">ID Konsultasi</th>
                    <td><?= aman($row['id']) ?></td>
                </tr>

                <tr>
                    <th>Nama Pengguna</th>
                    <td><?= aman($row['nama_pengguna']) ?></td>
                </tr>

                <tr>
                    <th>Tanggal Konsultasi</th>
                    <td><?= aman($row['tanggal']) ?></td>
                </tr>

                <tr>
                    <th>Hasil Diagnosis</th>
                    <td><?= aman($row['hasil_diagnosis']) ?></td>
                </tr>

                <tr>
                    <th>Nilai CF</th>
                    <td>
                        <?= number_format(
                            (float)$row['nilai_cf'] * 100,
                            2
                        ) ?>%
                    </td>
                </tr>
            </table>

            <h4>Gejala yang Dipilih</h4>

            <?php
            $id_konsultasi = (int)$row['id'];

            $sql_gejala = "
                SELECT
                    g.kode_gejala,
                    g.nama_gejala,
                    d.nilai_user
                FROM detail_konsultasi d
                JOIN gejala g ON d.gejala_id = g.id
                WHERE d.konsultasi_id = $id_konsultasi
            ";

            $query_gejala = mysqli_query($conn, $sql_gejala);
            ?>

            <?php if ($query_gejala && mysqli_num_rows($query_gejala) > 0): ?>

                <table>
                    <tr>
                        <th>No.</th>
                        <th>Kode Gejala</th>
                        <th>Nama Gejala</th>
                        <th>Keyakinan Pengguna</th>
                    </tr>

                    <?php $no = 1; ?>

                    <?php while ($g = mysqli_fetch_assoc($query_gejala)): ?>

                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= aman($g['kode_gejala']) ?></td>
                            <td><?= aman($g['nama_gejala']) ?></td>
                            <td>
                                <?= number_format(
                                    (float)$g['nilai_user'] * 100,
                                    0
                                ) ?>%
                            </td>
                        </tr>

                    <?php endwhile; ?>

                </table>

            <?php else: ?>

                <p>Tidak ada detail gejala.</p>

            <?php endif; ?>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="kosong">
        <h3>Belum Ada Riwayat Konsultasi</h3>
        <p>Data konsultasi belum tersedia.</p>
    </div>

<?php endif; ?>

</body>
</html>
