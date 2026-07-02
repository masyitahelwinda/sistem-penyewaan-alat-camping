<?php require_once 'config/functions.php'; ?>
<?php $title = 'Tentang Kami'; ob_start(); ?>

<section class="section">
    <div class="section-title">
        <h2>Tentang CampGear</h2>
        <p>Kenali kami lebih dekat</p>
    </div>
    <div class="about-section">
        <h2>Siapa Kami?</h2>
        <p>CampGear adalah platform penyewaan alat camping terpercaya yang berdiri sejak 2020. Kami menyediakan berbagai macam perlengkapan camping berkualitas dengan harga yang terjangkau. Mulai dari tenda, matras, alat masak, hingga paket camping lengkap untuk berbagai kebutuhan petualangan Anda.</p>

        <h2>Visi Kami</h2>
        <p>Menjadi penyedia jasa penyewaan alat camping terdepan di Indonesia yang membantu setiap orang menikmati keindahan alam tanpa perlu khawatir tentang perlengkapan.</p>

        <h2>Misi Kami</h2>
        <p>Menyediakan perlengkapan camping berkualitas tinggi, memberikan pelayanan terbaik dengan proses penyewaan yang mudah dan cepat, serta mendukung gaya hidup aktif dan kecintaan terhadap alam.</p>

        <div class="features-list">
            <div class="feature-item">
                <i class="fas fa-tent"></i>
                <h4>Alat Lengkap</h4>
                <p>Ribuan alat camping tersedia</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-handshake"></i>
                <h4>Terpercaya</h4>
                <p>Sudah dipercaya 1000+ penyewa</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <h4>Bersih & Higienis</h4>
                <p>Alat disterilkan setiap selesai sewa</p>
            </div>
        </div>

        <h2>Kontak Kami</h2>
        <p>
            <i class="fas fa-map-marker-alt" style="color:var(--accent);"></i> Jl. HR Soebrantas No 40, Pekanbaru<br>
            <i class="fas fa-phone" style="color:var(--accent);"></i> +62 895-2880-8558 <br>
            <i class="fas fa-envelope" style="color:var(--accent);"></i> technopreneurship@usti.ac.id
        </p>
    </div>
</section>

<?php $content = ob_get_clean(); include 'layout/user.php'; ?>
