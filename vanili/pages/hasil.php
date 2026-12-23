
<?php
require_once __DIR__ . "/../config/database.php";

// Pastikan halaman dibuka melalui formulir POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: konsultasi.php");
    exit;
}

// Ambil dan validasi nama pengguna
$nama = trim($_POST["nama_pengguna"] ?? "");

if ($nama === "") {
    die("Nama pengguna wajib diisi.");
}

// Ambil tingkat keyakinan
$keyakinan = $_POST["keyakinan"] ?? [];

if (!is_array($keyakinan)) {
    die("Data konsultasi tidak valid.");
}

// Ambil aturan dari database
$sql = "
    SELECT
        aturan.penyakit_id,
        aturan.gejala_id,
        aturan.nilai_mb,
        aturan.nilai_md,
        penyakit.kode_penyakit,
        penyakit.nama_penyakit,
        penyakit.deskripsi,
        penyakit.solusi
    FROM aturan
    JOIN penyakit ON aturan.penyakit_id = penyakit.id
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil aturan: " . mysqli_error($conn));
}

// Hitung CF untuk setiap penyakit
$hasil = [];
$gejala_dipilih = [];

foreach ($keyakinan as $gejala_id => $nilai_user) {
    $gejala_id = filter_var($gejala_id, FILTER_VALIDATE_INT);
    $nilai_user = filter_var($nilai_user, FILTER_VALIDATE_FLOAT);

    if ($gejala_id === false || $nilai_user === false ||
        $nilai_user < 0 || $nilai_user > 1) {
        continue;
    }

    if ($nilai_user > 0) {
        $gejala_dipilih[$gejala_id] = $nilai_user;
    }
}

// Pastikan pengguna memilih minimal satu gejala
if (empty($gejala_dipilih)) {
    die("
        <h2>Gejala belum dipilih</h2>
        <p>Silakan pilih minimal satu gejala tanaman vanili.</p>
        <a href='konsultasi.php'>Kembali ke konsultasi</a>
    ");
}

// Proses setiap aturan
while ($aturan = mysqli_fetch_assoc($query)) {
    $penyakit_id = (int) $aturan["penyakit_id"];
    $gejala_id = (int) $aturan["gejala_id"];

    // Lewati aturan jika gejala tidak dipilih
    if (!isset($gejala_dipilih[$gejala_id])) {
        continue;
    }

    $mb = (float) $aturan["nilai_mb"];
    $md = (float) $aturan["nilai_md"];
    $cf_user = $gejala_dipilih[$gejala_id];

    // CF pakar = MB - MD
    $cf_pakar = $mb - $md;

    // CF gejala = CF pakar x CF pengguna
    $cf_gejala = $cf_pakar * $cf_user;

    if (!isset($hasil[$penyakit_id])) {
        $hasil[$penyakit_id] = [
            "kode" => $aturan["kode_penyakit"],
            "nama" => $aturan["nama_penyakit"],
            "deskripsi" => $aturan["deskripsi"],
            "solusi" => $aturan["solusi"],
            "cf" => $cf_gejala
        ];
    } else {
        $cf_lama = $hasil[$penyakit_id]["cf"];
        $cf_baru = $cf_gejala;

        // Kombinasi CF jika keduanya positif
        if ($cf_lama >= 0 && $cf_baru >= 0) {
            $cf_gabungan = $cf_lama +
                ($cf_baru * (1 - $cf_lama));
        }
        // Kombinasi CF jika keduanya negatif
        elseif ($cf_lama < 0 && $cf_baru < 0) {
            $cf_gabungan = $cf_lama +
                ($cf_baru * (1 + $cf_lama));
        }
        // Kombinasi CF jika tandanya berbeda
        else {
            $penyebut = 1 - min(
                abs($cf_lama),
                abs($cf_baru)
            );

            if ($penyebut == 0) {
                $cf_gabungan = 0;
            } else {
                $cf_gabungan = ($cf_lama + $cf_baru) /
                    $penyebut;
            }
        }

        $hasil[$penyakit_id]["cf"] = $cf_gabungan;
    }
}

// Urutkan hasil dari nilai CF tertinggi
uasort($hasil, function ($a, $b) {
    return $b["cf"] <=> $a["cf"];
});

// Tentukan hasil diagnosis
$diagnosis = null;

foreach ($hasil as $item) {
    if ($diagnosis === null || $item["cf"] > $diagnosis["cf"]) {
        $diagnosis = $item;
    }
}

// Simpan hasil konsultasi
$hasil_nama = $diagnosis !== null
    ? $diagnosis["nama"]
    : "Belum dapat ditentukan";

$nilai_cf = $diagnosis !== null
    ? $diagnosis["cf"]
    : 0;

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO konsultasi
    (nama_pengguna, tanggal, hasil_diagnosis, nilai_cf)
    VALUES (?, NOW(), ?, ?)"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssd",
    $nama,
    $hasil_nama,
    $nilai_cf
);

if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menyimpan konsultasi.");
}

$konsultasi_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

// Simpan gejala yang dipilih pengguna
$stmt_detail = mysqli_prepare(
    $conn,
    "INSERT INTO detail_konsultasi
    (konsultasi_id, gejala_id, nilai_user)
    VALUES (?, ?, ?)"
);

foreach ($gejala_dipilih as $gejala_id => $nilai_user) {
    mysqli_stmt_bind_param(
        $stmt_detail,
        "iid",
        $konsultasi_id,
        $gejala_id,
        $nilai_user
    );

    mysqli_stmt_execute($stmt_detail);
}

mysqli_stmt_close($stmt_detail);

// Nilai persentase untuk tampilan
$persentase = $nilai_cf * 100;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosis Vanili</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .hasil-box {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-top: 20px;
        }

        .nilai-cf {
            font-size: 28px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <h1>Hasil Diagnosis Tanaman Vanili</h1>
    <p>Sistem Pakar Metode Certainty Factor</p>
</header>

<main>
    <h2>Hasil Konsultasi</h2>

    <p>Nama pengguna:
        <strong><?= htmlspecialchars($nama) ?></strong>
    </p>

    <?php if ($diagnosis !== null && $diagnosis["cf"] > 0): ?>

        <div class="hasil-box">
            <h3>Hasil Diagnosis</h3>

            <p>Kode penyakit:
                <strong><?= htmlspecialchars($diagnosis["kode"]) ?></strong>
            </p>

            <p>Nama penyakit:
                <strong><?= htmlspecialchars($diagnosis["nama"]) ?></strong>
            </p>

            <p>Nilai Certainty Factor:</p>
            <div class="nilai-cf">
                <?= number_format($persentase, 2) ?>%
            </div>

            <h3>Deskripsi</h3>
            <p><?= nl2br(htmlspecialchars($diagnosis["deskripsi"])) ?></p>

            <h3>Solusi</h3>
            <p><?= nl2br(htmlspecialchars($diagnosis["solusi"])) ?></p>
        </div>

        <h3>Perbandingan Hasil Penyakit</h3>
        <?php foreach ($hasil as $item): ?>
            <p>
                <?= htmlspecialchars($item["nama"]) ?>:
                <?= number_format($item["cf"] * 100, 2) ?>%
            </p>
        <?php endforeach; ?>

    <?php else: ?>

        <div class="hasil-box">
            <h3>Diagnosis Belum Dapat Ditentukan</h3>
            <p>
                Belum ada gejala dan aturan yang menghasilkan
                nilai CF positif. Silakan periksa kembali pilihan
                gejala atau konsultasikan dengan pakar tanaman vanili.
            </p>
        </div>

    <?php endif; ?>

    <br>
    <a href="konsultasi.php">Konsultasi Kembali</a>
    <br><br>
    <a href="../index.php">Kembali ke Beranda</a>
</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
