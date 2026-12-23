
<?php
require_once __DIR__ . "/../config/database.php";

// Ambil ID konsultasi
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
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data konsultasi tidak ditemukan.");
}

// Ambil gejala konsultasi
$stmt = mysqli_prepare(
    $conn,
    "SELECT g.kode_gejala, g.nama_gejala, d.nilai_user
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
    <title>Laporan Diagnosis Vanili</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #222;
        }

        h1, h2 {
            text-align: center;
        }

        .informasi {
            margin-top: 30px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #e8f5e9;
        }

        .tombol {
            padding: 10px 20px;
            background: #287a45;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        @media print {
            .tombol {
                display: none;
            }

            body {
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

<h1>LAPORAN HASIL DIAGNOSIS</h1>
<h2>Sistem Pakar Tanaman Vanili</h2>

<hr>

<div class="informasi">

    <p>
        <strong>Nama Pengguna:</strong>
        <?= htmlspecialchars($data['nama_pengguna']) ?>
    </p>

    <p>
        <strong>Tanggal Konsultasi:</strong>
        <?= htmlspecialchars($data['tanggal']) ?>
    </p>

    <p>
        <strong>Hasil Diagnosis:</strong>
        <?= htmlspecialchars($data['hasil_diagnosis']) ?>
    </p>

    <p>
        <strong>Nilai Certainty Factor:</strong>
        <?= number_format((float)$data['nilai_cf'] * 100, 2) ?>%
    </p>

</div>

<h3>Gejala yang Dipilih</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Gejala</th>
            <th>Nama Gejala</th>
            <th>Tingkat Keyakinan</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>

        <?php while ($row = mysqli_fetch_assoc($gejala)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kode_gejala']) ?></td>
                <td><?= htmlspecialchars($row['nama_gejala']) ?></td>
                <td>
                    <?= number_format((float)$row['nilai_user'] * 100, 0) ?>%
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<br><br>

<button class="tombol" onclick="window.print()">
    Cetak Laporan
</button>

</body>
</html>
