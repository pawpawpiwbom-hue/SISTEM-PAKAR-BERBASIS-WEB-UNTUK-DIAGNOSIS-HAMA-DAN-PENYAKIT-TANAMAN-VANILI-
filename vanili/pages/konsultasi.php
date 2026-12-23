
<?php
require_once __DIR__ . "/../config/database.php";

$gejala = mysqli_query(
    $conn,
    "SELECT * FROM gejala ORDER BY kode_gejala"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Tanaman Vanili</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .form-gejala {
            margin-top: 20px;
        }

        .item-gejala {
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        select, input {
            padding: 10px;
            width: 100%;
            margin-top: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        label {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Konsultasi Tanaman Vanili</h1>
    <p>Sistem Pakar Diagnosis Hama dan Penyakit</p>
</header>

<main>

    <h2>Formulir Konsultasi</h2>

    <p>
        Silakan pilih gejala yang ditemukan pada tanaman vanili
        dan tentukan tingkat keyakinan Anda.
    </p>

    <form action="hasil.php" method="POST">

        <label>Nama Pengguna</label>

        <input
            type="text"
            name="nama_pengguna"
            placeholder="Masukkan nama Anda"
            required
        >

        <div class="form-gejala">

            <?php if (mysqli_num_rows($gejala) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($gejala)): ?>

                    <div class="item-gejala">

                        <strong>
                            <?= htmlspecialchars($row['kode_gejala']) ?>
                        </strong>

                        <p>
                            <?= htmlspecialchars($row['nama_gejala']) ?>
                        </p>

                        <label>Tingkat Keyakinan</label>

                        <select name="keyakinan[<?= $row['id'] ?>]">

                            <option value="0">Tidak memilih / Tidak yakin</option>
                            <option value="0.2">Tidak yakin (20%)</option>
                            <option value="0.4">Kurang yakin (40%)</option>
                            <option value="0.6">Cukup yakin (60%)</option>
                            <option value="0.8">Yakin (80%)</option>
                            <option value="1">Sangat yakin (100%)</option>

                        </select>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Belum ada data gejala. Silakan hubungi admin.</p>

            <?php endif; ?>

        </div>

        <button type="submit">
            Proses Diagnosis
        </button>

    </form>

    <br>

    <a href="../index.php">Kembali ke Beranda</a>

</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
