<?php
require_once 'includes/config.php';
$pageTitle = 'Daftar Lapangan - FutsalKu';

$lapangan = $conn->query("SELECT * FROM lapangan ORDER BY status ASC, nama_lapangan ASC");
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="mb-4">
        <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Pilih Lapangan</div>
        <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Daftar Lapangan Futsal</h2>
    </div>

    <div class="row g-4">
        <?php while ($l = $lapangan->fetch_assoc()): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div style="background: linear-gradient(135deg, <?= $l['status']==='tersedia' ? '#dcfce7, #bbf7d0' : '#fee2e2, #fecaca' ?>); height:160px; display:flex; align-items:center; justify-content:center; border-radius:14px 14px 0 0; font-size:3.5rem;">⚽</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="mb-0" style="font-weight:700;"><?= htmlspecialchars($l['nama_lapangan']) ?></h5>
                        <span class="badge-status badge-<?= $l['status'] ?>"><?= $l['status'] === 'tersedia' ? 'Tersedia' : 'Maintenance' ?></span>
                    </div>
                    <div class="mb-2" style="font-size:.85rem; color:var(--teks-soft);">
                        <i class="bi bi-grid-3x3-gap me-1"></i><?= htmlspecialchars($l['jenis_lapangan']) ?>
                    </div>
                    <p style="font-size:.88rem; color:var(--teks-soft); min-height:42px;"><?= htmlspecialchars($l['deskripsi'] ?? 'Lapangan futsal berkualitas.') ?></p>
                    <hr style="border-color:var(--border);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span style="font-size:1.25rem; font-weight:800; color:var(--hijau);"><?= formatRupiah($l['harga_per_jam']) ?></span>
                            <span style="font-size:.8rem; color:var(--teks-soft);">/jam</span>
                        </div>
                        <?php if ($l['status'] === 'tersedia'): ?>
                            <?php if (isLoggedIn()): ?>
                            <a href="booking.php?id_lapangan=<?= $l['id_lapangan'] ?>" class="btn btn-hijau btn-sm">Booking</a>
                            <?php else: ?>
                            <a href="login.php" class="btn btn-outline-hijau btn-sm">Login dulu</a>
                            <?php endif; ?>
                        <?php else: ?>
                        <button class="btn btn-sm btn-secondary" disabled>Tidak Tersedia</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
