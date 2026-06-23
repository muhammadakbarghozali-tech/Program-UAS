<?php
require_once 'includes/config.php';
$pageTitle = 'FutsalKu - Booking Lapangan Futsal';

$sql = "SELECT * FROM lapangan WHERE status = 'tersedia' LIMIT 3";
$lapangan = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>

<!-- HERO -->
<section style="background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #22c55e 100%); color:#fff; padding: 80px 0 60px;">
    <div class="container text-center">
        <div style="display:inline-block; background:rgba(255,255,255,.15); padding:6px 18px; border-radius:99px; font-size:.85rem; font-weight:600; margin-bottom:16px; letter-spacing:.5px;">
            BOOKING ONLINE 24 JAM
        </div>
        <h1 style="font-size:2.8rem; font-weight:800; line-height:1.15; letter-spacing:-1px; margin-bottom:16px;">
            Lapangan Futsal Terbaik,<br>Booking Semudah Klik!
        </h1>
        <p style="opacity:.85; font-size:1.1rem; max-width:480px; margin:0 auto 32px;">
            Pilih lapangan, tentukan jadwal, dan bayar — semua bisa dari genggaman tangan.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="lapangan.php" class="btn btn-light fw-700 px-4 py-2" style="font-weight:700; color: #15803d; border-radius:8px;">Lihat Lapangan</a>
            <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn px-4 py-2" style="border:2px solid #fff; color:#fff; font-weight:600; border-radius:8px;">Daftar Sekarang</a>
            <?php else: ?>
            <a href="booking.php" class="btn px-4 py-2" style="border:2px solid #fff; color:#fff; font-weight:600; border-radius:8px;">Booking Sekarang</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- STATS -->
<section style="background:#fff; border-bottom: 1px solid var(--border);">
    <div class="container py-4">
        <div class="row text-center g-3">
            <?php
            $totalLapangan = $conn->query("SELECT COUNT(*) as c FROM lapangan WHERE status='tersedia'")->fetch_assoc()['c'];
            $totalBooking = $conn->query("SELECT COUNT(*) as c FROM booking")->fetch_assoc()['c'];
            $totalUser = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='pelanggan'")->fetch_assoc()['c'];
            ?>
            <div class="col-4">
                <div style="font-size:2rem; font-weight:800; color:var(--hijau);"><?= $totalLapangan ?></div>
                <div style="font-size:.85rem; color:var(--teks-soft); font-weight:500;">Lapangan Tersedia</div>
            </div>
            <div class="col-4">
                <div style="font-size:2rem; font-weight:800; color:var(--hijau);"><?= $totalBooking ?>+</div>
                <div style="font-size:.85rem; color:var(--teks-soft); font-weight:500;">Total Booking</div>
            </div>
            <div class="col-4">
                <div style="font-size:2rem; font-weight:800; color:var(--hijau);"><?= $totalUser ?>+</div>
                <div style="font-size:.85rem; color:var(--teks-soft); font-weight:500;">Pelanggan</div>
            </div>
        </div>
    </div>
</section>

<!-- LAPANGAN -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Pilihan Lapangan</div>
                <h2 style="font-weight:800; font-size:1.6rem; letter-spacing:-.5px; margin:0;">Lapangan Tersedia</h2>
            </div>
            <a href="lapangan.php" class="btn btn-outline-hijau btn-sm">Lihat Semua</a>
        </div>
        <div class="row g-4">
            <?php while ($l = $lapangan->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div style="background: linear-gradient(135deg, #dcfce7, #bbf7d0); height:140px; display:flex; align-items:center; justify-content:center; border-radius:14px 14px 0 0; font-size:3rem;">⚽</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="mb-0 fw-700" style="font-weight:700;"><?= htmlspecialchars($l['nama_lapangan']) ?></h5>
                            <span class="badge-status badge-tersedia"><?= $l['status'] ?></span>
                        </div>
                        <div style="font-size:.85rem; color:var(--teks-soft); margin-bottom:8px;">
                            <i class="bi bi-grid-3x3-gap"></i> <?= htmlspecialchars($l['jenis_lapangan']) ?>
                        </div>
                        <p style="font-size:.88rem; color:var(--teks-soft);"><?= htmlspecialchars($l['deskripsi'] ?? '-') ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span style="font-size:1.2rem; font-weight:800; color:var(--hijau);"><?= formatRupiah($l['harga_per_jam']) ?></span>
                                <span style="font-size:.8rem; color:var(--teks-soft);">/jam</span>
                            </div>
                            <a href="booking.php?id_lapangan=<?= $l['id_lapangan'] ?>" class="btn btn-hijau btn-sm">Booking</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- CARA BOOKING -->
<section style="background:#fff; padding: 60px 0;">
    <div class="container">
        <div class="text-center mb-5">
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Mudah & Cepat</div>
            <h2 style="font-weight:800; font-size:1.6rem; letter-spacing:-.5px;">Cara Booking Lapangan</h2>
        </div>
        <div class="row g-4 text-center">
            <?php $steps = [
                ['icon'=>'person-plus', 'judul'=>'Daftar Akun', 'ket'=>'Buat akun gratis dengan email dan password.'],
                ['icon'=>'search', 'judul'=>'Pilih Lapangan', 'ket'=>'Lihat daftar lapangan dan pilih yang sesuai.'],
                ['icon'=>'calendar-check', 'judul'=>'Pilih Jadwal', 'ket'=>'Tentukan tanggal, jam mulai dan jam selesai.'],
                ['icon'=>'credit-card', 'judul'=>'Bayar & Konfirmasi', 'ket'=>'Lakukan pembayaran dan tunggu konfirmasi admin.'],
            ];
            foreach ($steps as $i => $s): ?>
            <div class="col-6 col-md-3">
                <div style="width:56px;height:56px;background:var(--hijau-muda);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.4rem;color:var(--hijau);">
                    <i class="bi bi-<?= $s['icon'] ?>"></i>
                </div>
                <div style="font-size:.72rem;font-weight:700;color:var(--hijau);letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;">LANGKAH <?= $i+1 ?></div>
                <div style="font-weight:700; margin-bottom:4px;"><?= $s['judul'] ?></div>
                <div style="font-size:.85rem; color:var(--teks-soft);"><?= $s['ket'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
