
<?php

require_once __DIR__ . "/../config/database.php";

$pesan = "";

// Mengambil daftar penyakit
$penyakit = mysqli_query(
    $conn,
    "SELECT * FROM penyakit ORDER BY kode_penyakit"
);

// Mengambil daftar gejala
$gejala = mysqli_query(
    $conn,
    "SELECT * FROM gejala ORDER BY kode_gejala"
);

// Proses menyimpan aturan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $penyakit_id = (int)($_POST["penyakit_id"] ?? 0);
    $gejala_id = (int)($_POST["gejala_id"] ?? 0);
    $mb = $_POST["nilai_mb"] ?? "";
    $md = $_POST["nilai_md"] ?? "";

    if (
        $penyakit_id > 0 &&
        $gejala_id > 0 &&
        is_numeric($mb) &&
        is_numeric($md) &&
        $mb >= 0 && $mb <= 1 &&
        $md >= 0 && $md <= 1
    ) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO aturan
            (penyakit_id, gejala_id, nilai_mb, nilai_md)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "iidd",
            $penyakit_id,
            $gejala_id,
            $mb,
            $md
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Aturan CF berhasil disimpan!";
        } else {
            $pesan = "Gagal menyimpan. Aturan mungkin sudah ada.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $pesan = "Periksa kembali pilihan dan nilai MB/MD (0 sampai 1).";
    }
}

// Mengambil daftar aturan
$sql = "
SELECT
    aturan.id,
    penyakit.kode_penyakit,
    penyakit.nama_penyakit,
    gejala.kode_gejala,
    gejala.nama_gejala,
    aturan.nilai_mb,
    aturan.nilai_md
FROM aturan
JOIN penyakit ON aturan.penyakit_id = penyakit.id
JOIN gejala ON aturan.gejala_id = gejala.id
ORDER BY aturan.id DESC
";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aturan Certainty Factor</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        table {
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th {
            background: #2e7d32;
            color: white;
        }

        td, th {
            padding: 10px;
            text-align: left;
        }

        .pesan {
            background: #e8f5e9;
            padding: 12px;
            margin: 15px 0;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<header>
    <h1>Pengelolaan Aturan Certainty Factor</h1>
</header>

<main>

    <h2>Tambah Aturan CF</h2>

    <?php if ($pesan !== ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if (
        mysqli_num_rows($penyakit) > 0 &&
        mysqli_num_rows($gejala) > 0
    ): ?>

    <form method="POST">

        <label>Pilih Penyakit</label>

        <select name="penyakit_id" required>
            <option value="">-- Pilih Penyakit --</option>

            <?php while ($p = mysqli_fetch_assoc($penyakit)): ?>
                <option value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['kode_penyakit'] . " - " . $p['nama_penyakit']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Pilih Gejala</label>

        <select name="gejala_id" required>
            <option value="">-- Pilih Gejala --</option>

            <?php while ($g = mysqli_fetch_assoc($gejala)): ?>
                <option value="<?= $g['id'] ?>">
                    <?= htmlspecialchars($g['kode_gejala'] . " - " . $g['nama_gejala']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Nilai MB (0 - 1)</label>

        <input
            type="number"
            name="nilai_mb"
            min="0"
            max="1"
            step="0.01"
            placeholder="Masukkan nilai MB"
            required
        >

        <label>Nilai MD (0 - 1)</label>

        <input
            type="number"
            name="nilai_md"
            min="0"
            max="1"
            step="0.01"
            placeholder="Masukkan nilai MD"
            required
        >

        <button type="submit">
            Simpan Aturan
        </button>

    </form>

    <?php else: ?>

        <p>Tambahkan data penyakit dan gejala terlebih dahulu.</p>

    <?php endif; ?>

    <hr>

    <h2>Daftar Aturan CF</h2>

    <table border="1" width="100%">

        <tr>
            <th>Penyakit</th>
            <th>Gejala</th>
            <th>MB</th>
            <th>MD</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

        <tr>
            <td>
                <?= htmlspecialchars($row['kode_penyakit'] . " - " . $row['nama_penyakit']) ?>
            </td>

            <td>
                <?= htmlspecialchars($row['kode_gejala'] . " - " . $row['nama_gejala']) ?>
            </td>

            <td><?= htmlspecialchars($row['nilai_mb']) ?></td>

            <td><?= htmlspecialchars($row['nilai_md']) ?></td>
        </tr>

        <?php endwhile; ?>

    </table>

    <br>

    <a href="penyakit.php">Data Penyakit</a> |
    <a href="gejala.php">Data Gejala</a> |
    <a href="../index.php">Beranda</a>

</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
