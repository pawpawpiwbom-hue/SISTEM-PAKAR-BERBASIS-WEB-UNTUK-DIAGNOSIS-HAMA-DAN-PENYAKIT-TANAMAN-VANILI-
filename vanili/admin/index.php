
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Pakar Vanili</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .dashboard {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .menu-card h3 {
            color: #287a43;
            margin-top: 0;
        }

        .menu-card p {
            color: #666;
        }
    </style>
</head>

<body>

<header>
    <h1>Dashboard Admin</h1>
    <p>Sistem Pakar Diagnosis Hama dan Penyakit Tanaman Vanili</p>
</header>

<main class="dashboard">

    <h2>Selamat Datang, Admin!</h2>

    <p>
        Silakan pilih menu untuk mengelola aplikasi.
    </p>

    <div class="menu-grid">

        <a href="penyakit.php" class="menu-card">
            <h3>Data Penyakit</h3>
            <p>Kelola data penyakit tanaman vanili.</p>
        </a>

        <a href="gejala.php" class="menu-card">
            <h3>Data Gejala</h3>
            <p>Kelola daftar gejala tanaman vanili.</p>
        </a>

        <a href="aturan.php" class="menu-card">
            <h3>Aturan Certainty Factor</h3>
            <p>Kelola nilai MB dan MD setiap aturan.</p>
        </a>

        <a href="riwayat.php" class="menu-card">
            <h3>Riwayat Konsultasi</h3>
            <p>Lihat seluruh riwayat diagnosis pengguna.</p>
        </a>

        <a href="../pages/konsultasi.php" class="menu-card">
            <h3>Konsultasi</h3>
            <p>Buka halaman konsultasi diagnosis.</p>
        </a>

        <a href="../index.php" class="menu-card">
            <h3>Beranda</h3>
            <p>Kembali ke halaman utama aplikasi.</p>
        </a>

    </div>

</main>

<footer>
    <p>Sistem Pakar Diagnosis Tanaman Vanili</p>
</footer>

</body>
</html>
