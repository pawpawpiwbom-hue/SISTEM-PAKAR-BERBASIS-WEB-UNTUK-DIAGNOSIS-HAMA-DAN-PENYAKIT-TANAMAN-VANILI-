<?php

require_once __DIR__ . "/../config/database.php";

if (!isset($conn)) {
    die("Variabel koneksi database tidak ditemukan!");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode = trim($_POST["kode_penyakit"] ?? "");
    $nama = trim($_POST["nama_penyakit"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $solusi = trim($_POST["solusi"] ?? "");

    if ($kode !== "" && $nama !== "") {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO penyakit
            (kode_penyakit, nama_penyakit, deskripsi, solusi)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt, "ssss",
            $kode, $nama, $deskripsi, $solusi
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Data penyakit berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menyimpan. Periksa kode penyakit.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan = "Kode dan nama penyakit wajib diisi.";
    }
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM penyakit ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penyakit Vanili</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Pengelolaan Data Penyakit Vanili</h1>
</header>

<main>
    <h2>Tambah Data Penyakit</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">
        <p>Kode Penyakit</p>
        <input type="text" name="kode_penyakit"
               placeholder="Contoh: P01" required>

        <p>Nama Penyakit</p>
        <input type="text" name="nama_penyakit"
               placeholder="Nama penyakit" required>

        <p>Deskripsi</p>
        <textarea name="deskripsi"
                  placeholder="Deskripsi penyakit"></textarea>

        <p>Solusi Penanganan</p>
        <textarea name="solusi"
                  placeholder="Solusi penanganan"></textarea>

        <br><br>
        <button type="submit">Simpan Penyakit</button>
    </form>

    <hr>

    <h2>Daftar Penyakit</h2>

    <table border="1" cellpadding="10" width="100%">
        <tr>
            <th>Kode</th>
            <th>Nama Penyakit</th>
            <th>Deskripsi</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($row['kode_penyakit']) ?></td>
            <td><?= htmlspecialchars($row['nama_penyakit']) ?></td>
            <td><?= htmlspecialchars($row['deskripsi'] ?? '') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="../index.php">Kembali ke Beranda</a>
</main>

</body>
</html>
