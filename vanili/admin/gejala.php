
<?php

require_once __DIR__ . "/../config/database.php";

$pesan = "";

// Proses menyimpan data gejala
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kode = trim($_POST["kode_gejala"] ?? "");
    $nama = trim($_POST["nama_gejala"] ?? "");

    if ($kode !== "" && $nama !== "") {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO gejala (kode_gejala, nama_gejala)
             VALUES (?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $kode,
            $nama
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data gejala berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menyimpan gejala. Periksa kode gejala.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $pesan = "Kode dan nama gejala wajib diisi.";
    }
}

// Mengambil data gejala
$result = mysqli_query(
    $conn,
    "SELECT * FROM gejala ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Gejala Tanaman Vanili</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        table {
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #2e7d32;
            color: white;
        }

        td, th {
            padding: 12px;
            text-align: left;
        }

        .pesan {
            padding: 12px;
            background: #e8f5e9;
            margin: 15px 0;
            border-radius: 6px;
        }
    </style>

</head>

<body>

<header>
    <h1>Pengelolaan Data Gejala Vanili</h1>
</header>

<main>

    <h2>Tambah Data Gejala</h2>

    <?php if ($pesan !== ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Kode Gejala</label>

        <input
            type="text"
            name="kode_gejala"
            placeholder="Contoh: G01"
            required
        >

        <label>Nama Gejala</label>

        <input
            type="text"
            name="nama_gejala"
            placeholder="Masukkan nama gejala tanaman vanili"
            required
        >

        <button type="submit">
            Simpan Gejala
        </button>

    </form>

    <hr>

    <h2>Daftar Gejala</h2>

    <table border="1" width="100%">

        <tr>
            <th>No.</th>
            <th>Kode Gejala</th>
            <th>Nama Gejala</th>
        </tr>

        <?php
        $no = 1;

        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?= htmlspecialchars($row["kode_gejala"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($row["nama_gejala"]) ?>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

    <br>

    <a href="penyakit.php">Kelola Penyakit</a>

    <br><br>

    <a href="../index.php">Kembali ke Beranda</a>

</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
