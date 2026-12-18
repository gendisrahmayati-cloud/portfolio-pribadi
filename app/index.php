
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Pribadi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Portfolio Pribadi</h1>
        <nav>
            <a href="#tentang">Tentang Saya</a>
            <a href="#keahlian">Keahlian</a>
            <a href="#kontak">Kontak</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Halo, Saya Mahasiswa Teknologi Informasi</h2>
        <p>Selamat datang di website portfolio pribadi saya.</p>
    </section>

    <section id="tentang" class="section">
        <h2>Tentang Saya</h2>
        <p>
            Saya adalah mahasiswa yang sedang belajar teknologi informasi,
            pemrograman web, dan pengembangan aplikasi.
        </p>
    </section>

    <section id="keahlian" class="section">
        <h2>Keahlian</h2>
        <div class="skills">
            <div class="skill">HTML</div>
            <div class="skill">CSS</div>
            <div class="skill">PHP</div>
            <div class="skill">Database MySQL</div>
        </div>
    </section>

    <section id="kontak" class="section">
        <h2>Hubungi Saya</h2>

        <form action="contact.php" method="POST">
            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Pesan</label>
            <textarea name="pesan" rows="5" required></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>
    </section>

    <footer>
        <p>&copy; 2026 Portfolio Pribadi</p>
    </footer>

</body>
</html>