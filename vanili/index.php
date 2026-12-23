
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pakar Diagnosis Tanaman Vanili</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f8f3;
            color: #263b2b;
            line-height: 1.7;
        }

        /* NAVBAR */
        header {
            background: #1b5e20;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        nav {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #c8e6c9;
        }

        /* HERO */
        .hero {
            min-height: 470px;
            padding: 85px 8%;
            display: flex;
            align-items: center;
            background:
                linear-gradient(
                    90deg,
                    rgba(15, 55, 25, 0.96),
                    rgba(27, 94, 32, 0.82)
                ),
                radial-gradient(
                    circle at 80% 30%,
                    #81c784,
                    #1b5e20
                );
            color: white;
        }

        .hero-content {
            max-width: 750px;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 15px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .hero h1 {
            font-size: 42px;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 30px;
            color: #e8f5e9;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background: #a5d6a7;
            color: #17451e;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: white;
            transform: translateY(-2px);
        }

        /* INFORMASI */
        .informasi {
            padding: 65px 8%;
            text-align: center;
        }

        .judul-section {
            font-size: 29px;
            color: #1b5e20;
            margin-bottom: 12px;
        }

        .deskripsi-section {
            max-width: 700px;
            margin: 0 auto 35px;
            color: #666;
        }

        /* KARTU FITUR */
        .fitur-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .fitur {
            background: white;
            padding: 30px 22px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            transition: 0.3s;
        }

        .fitur:hover {
            transform: translateY(-5px);
        }

        .ikon {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .fitur h3 {
            color: #2e7d32;
            margin-bottom: 12px;
        }

        .fitur p {
            color: #666;
            font-size: 14px;
        }

        /* CARA KERJA */
        .cara-kerja {
            background: #e8f5e9;
            padding: 60px 8%;
            text-align: center;
        }

        .langkah-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 35px;
        }

        .langkah {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .nomor {
            width: 45px;
            height: 45px;
            background: #2e7d32;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            font-size: 20px;
            font-weight: bold;
        }

        /* AJAKAN */
        .ajakan {
            padding: 55px 8%;
            text-align: center;
            background: white;
        }

        .ajakan h2 {
            color: #1b5e20;
            margin-bottom: 12px;
        }

        .ajakan p {
            margin-bottom: 25px;
            color: #666;
        }

        .ajakan .btn {
            background: #2e7d32;
            color: white;
        }

        /* FOOTER */
        footer {
            background: #17451e;
            color: white;
            text-align: center;
            padding: 23px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {

            header {
                flex-direction: column;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 17px;
            }

            .hero {
                padding: 65px 7%;
                min-height: 400px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .fitur-container,
            .langkah-container {
                grid-template-columns: 1fr;
            }

            .judul-section {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header>

    <div class="logo">
        🌿 Sistem Pakar Vanili
    </div>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="pages/konsultasi.php">Konsultasi</a>
        <a href="#informasi">Informasi</a>
    </nav>

</header>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-label">
            Sistem Pakar Pertanian
        </span>

        <h1>
            Sistem Pakar Diagnosis Hama dan Penyakit Tanaman Vanili
        </h1>

        <p>
            Kenali kemungkinan hama dan penyakit pada tanaman
            vanili berdasarkan gejala yang ditemukan.
            Sistem ini menggunakan metode Certainty Factor
            untuk membantu proses diagnosis dan memberikan
            informasi solusi penanganan.
        </p>

        <a href="pages/konsultasi.php" class="btn">
            Mulai Konsultasi →
        </a>

    </div>

</section>

<!-- INFORMASI FITUR -->
<section class="informasi" id="informasi">

    <h2 class="judul-section">
        Fitur Sistem Pakar
    </h2>

    <p class="deskripsi-section">
        Aplikasi ini menyediakan beberapa fitur untuk
        membantu mengenali gangguan pada tanaman vanili.
    </p>

    <div class="fitur-container">

        <div class="fitur">

            <div class="ikon">🌱</div>

            <h3>Konsultasi Gejala</h3>

            <p>
                Pengguna dapat memilih gejala yang ditemukan
                pada tanaman vanili dan menentukan tingkat
                keyakinannya.
            </p>

        </div>

        <div class="fitur">

            <div class="ikon">🔍</div>

            <h3>Diagnosis Penyakit</h3>

            <p>
                Sistem melakukan perhitungan menggunakan
                metode Certainty Factor untuk menentukan
                kemungkinan diagnosis.
            </p>

        </div>

        <div class="fitur">

            <div class="ikon">📋</div>

            <h3>Solusi Penanganan</h3>

            <p>
                Pengguna dapat melihat deskripsi penyakit
                serta solusi penanganan berdasarkan hasil
                diagnosis sistem.
            </p>

        </div>

    </div>

</section>

<!-- CARA KERJA -->
<section class="cara-kerja">

    <h2 class="judul-section">
        Bagaimana Cara Menggunakan Sistem?
    </h2>

    <p class="deskripsi-section">
        Ikuti tiga langkah sederhana untuk melakukan
        diagnosis tanaman vanili.
    </p>

    <div class="langkah-container">

        <div class="langkah">

            <div class="nomor">1</div>

            <h3>Pilih Gejala</h3>

            <p>
                Pilih gejala yang ditemukan pada tanaman vanili.
            </p>

        </div>

        <div class="langkah">

            <div class="nomor">2</div>

            <h3>Tentukan Keyakinan</h3>

            <p>
                Tentukan tingkat keyakinan terhadap setiap
                gejala yang dipilih.
            </p>

        </div>

        <div class="langkah">

            <div class="nomor">3</div>

            <h3>Lihat Hasil Diagnosis</h3>

            <p>
                Sistem menampilkan hasil diagnosis,
                nilai CF, dan solusi penanganan.
            </p>

        </div>

    </div>

</section>

<!-- AJAKAN KONSULTASI -->
<section class="ajakan">

    <h2>Mulai Diagnosis Tanaman Vanili Anda</h2>

    <p>
        Silakan lakukan konsultasi untuk mengetahui
        kemungkinan gangguan pada tanaman vanili.
    </p>

    <a href="pages/konsultasi.php" class="btn">
        Konsultasi Sekarang
    </a>

</section>

<!-- FOOTER -->
<footer>

    <p>
        Sistem Pakar Diagnosis Hama dan Penyakit Tanaman Vanili
    </p>

    <p>
        Metode Certainty Factor &copy; 2026
    </p>

</footer>

</body>
</html>
