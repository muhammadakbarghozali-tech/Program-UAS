<?php
require_once 'includes/config.php';
$pageTitle = 'Riwayat Booking - FutsalKu';
requireLogin();

$id_user = $_SESSION['id_user'];
$riwayat = $conn->prepare("
    SELECT b.*, l.nama_lapangan, l.jenis_lapangan, p.status_bayar, p.metode_bayar
    FROM booking b
    JOIN lapangan l ON b.id_lapangan = l.id_lapangan
    LEFT JOIN pembayaran p ON b.id_booking = p.id_booking
    WHERE b.id_user = ?
    ORDER BY b.created_at DESC
");
$riwayat->bind_param("i", $id_user);
$riwayat->execute();
$result = $riwayat->get_result();

$label = [
    'pending'    => ['class' => 'badge-pending',    'text' => 'Menunggu'],
    'disetujui'  => ['class' => 'badge-disetujui',  'text' => 'Disetujui'],
    'selesai'    => ['class' => 'badge-selesai',     'text' => 'Selesai'],
    'dibatalkan' => ['class' => 'badge-dibatalkan',  'text' => 'Dibatalkan'],
];
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Akun Saya</div>
            <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Riwayat Booking</h2>
        </div>
        <a href="booking.php" class="btn btn-hijau"><i class="bi bi-plus-lg"></i> Booking Baru</a>
    </div>

    <?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Booking berhasil dibuat! Tunggu konfirmasi dari admin.</div>
    <?php endif; ?>

    <?php if ($result->num_rows === 0): ?>
    <div class="card text-center py-5">
        <div style="font-size:3rem; margin-bottom:12px;">📋</div>
        <h5 style="font-weight:700;">Belum ada booking</h5>
        <p style="color:var(--teks-soft);">Yuk, pesan lapangan sekarang!</p>
        <a href="booking.php" class="btn btn-hijau mx-auto" style="width:fit-content;">Booking Sekarang</a>
    </div>
    <?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php while ($r = $result->fetch_assoc()): ?>
        <div class="card p-3">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div style="width:50px; height:50px; background:var(--hijau-muda); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem;">⚽</div>
                </div>
                <div class="col">
                    <div style="font-weight:700;"><?= htmlspecialchars($r['nama_lapangan']) ?></div>
                    <div style="font-size:.83rem; color:var(--teks-soft);">
                        <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($r['tanggal'])) ?>
                        &nbsp;·&nbsp;
                        <i class="bi bi-clock"></i> <?= substr($r['jam_mulai'],0,5) ?> – <?= substr($r['jam_selesai'],0,5) ?>
                        &nbsp;·&nbsp;
                        <?= htmlspecialchars($r['jenis_lapangan']) ?>
                    </div>
                </div>
                <div class="col-auto text-end">
                    <div style="font-weight:800; color:var(--hijau);"><?= formatRupiah($r['total_harga']) ?></div>
                    <span class="badge-status <?= $label[$r['status']]['class'] ?>"><?= $label[$r['status']]['text'] ?></span>
                    <?php if ($r['status_bayar']): ?>
                    <br><span style="font-size:.75rem; color:var(--teks-soft);">Bayar: <?= $r['status_bayar'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
