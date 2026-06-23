<?php
require_once 'includes/config.php';
$pageTitle = 'Booking - FutsalKu';
requireLogin();

$error = '';
$success = '';
$id_lapangan_default = isset($_GET['id_lapangan']) ? (int)$_GET['id_lapangan'] : 0;

$lapangan_list = $conn->query("SELECT * FROM lapangan WHERE status = 'tersedia' ORDER BY nama_lapangan");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_lapangan = (int)$_POST['id_lapangan'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    // Validasi jam
    if ($jam_selesai <= $jam_mulai) {
        $error = 'Jam selesai harus lebih dari jam mulai.';
    } elseif (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
        $error = 'Tanggal tidak boleh di masa lalu.';
    } else {
        // Cek jadwal bentrok
        $cek = $conn->prepare("SELECT id_booking FROM booking WHERE id_lapangan = ? AND tanggal = ? AND status != 'dibatalkan' AND ((jam_mulai < ? AND jam_selesai > ?) OR (jam_mulai < ? AND jam_selesai > ?) OR (jam_mulai >= ? AND jam_selesai <= ?))");
        $cek->bind_param("isssssss", $id_lapangan, $tanggal, $jam_selesai, $jam_mulai, $jam_selesai, $jam_mulai, $jam_mulai, $jam_selesai);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'Jadwal sudah dipesan orang lain. Pilih waktu lain.';
        } else {
            // Hitung total harga
            $lap = $conn->prepare("SELECT harga_per_jam FROM lapangan WHERE id_lapangan = ?");
            $lap->bind_param("i", $id_lapangan);
            $lap->execute();
            $harga_per_jam = $lap->get_result()->fetch_assoc()['harga_per_jam'];

            $durasi = (strtotime($jam_selesai) - strtotime($jam_mulai)) / 3600;
            $total = $harga_per_jam * $durasi;

            $id_user = $_SESSION['id_user'];
            $stmt = $conn->prepare("INSERT INTO booking (id_user, id_lapangan, tanggal, jam_mulai, jam_selesai, total_harga) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssi", $id_user, $id_lapangan, $tanggal, $jam_mulai, $jam_selesai, $total);
            if ($stmt->execute()) {
                $id_booking_baru = $conn->insert_id;
                header("Location: /futsal/riwayat.php?sukses=1");
                exit();
            } else {
                $error = 'Gagal menyimpan booking. Coba lagi.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width:580px;">
    <div class="mb-4">
        <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Form Booking</div>
        <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Pesan Lapangan</h2>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= $error ?></div>
    <?php endif; ?>

    <div class="card p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Pilih Lapangan</label>
                <select name="id_lapangan" id="id_lapangan" class="form-select" required onchange="updateHarga()">
                    <option value="">-- Pilih Lapangan --</option>
                    <?php
                    $lapangan_list->data_seek(0);
                    while ($l = $lapangan_list->fetch_assoc()):
                    ?>
                    <option value="<?= $l['id_lapangan'] ?>" data-harga="<?= $l['harga_per_jam'] ?>"
                        <?= ($id_lapangan_default == $l['id_lapangan'] || (isset($_POST['id_lapangan']) && $_POST['id_lapangan'] == $l['id_lapangan'])) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l['nama_lapangan']) ?> — <?= formatRupiah($l['harga_per_jam']) ?>/jam
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['tanggal'] ?? '') ?>">
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label" style="font-weight:600;">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required value="<?= htmlspecialchars($_POST['jam_mulai'] ?? '08:00') ?>" onchange="hitungTotal()">
                </div>
                <div class="col-6">
                    <label class="form-label" style="font-weight:600;">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required value="<?= htmlspecialchars($_POST['jam_selesai'] ?? '09:00') ?>" onchange="hitungTotal()">
                </div>
            </div>

            <!-- Preview total -->
            <div id="preview-total" style="background:var(--hijau-muda); border-radius:10px; padding:14px 16px; margin-bottom:20px; display:none;">
                <div style="font-size:.85rem; color:var(--teks-soft);">Estimasi Total Bayar</div>
                <div id="total-harga" style="font-size:1.5rem; font-weight:800; color:var(--hijau);"></div>
                <div id="durasi-info" style="font-size:.8rem; color:var(--teks-soft);"></div>
            </div>

            <div style="font-size:.82rem; color:var(--teks-soft); margin-bottom:16px;">
                <i class="bi bi-info-circle"></i> Booking akan dikonfirmasi oleh admin. Jam operasional: 08.00 – 22.00 WIB.
            </div>
            <button type="submit" class="btn btn-hijau w-100 py-2" style="font-weight:700; border-radius:8px;">
                <i class="bi bi-calendar-check me-1"></i> Konfirmasi Booking
            </button>
        </form>
    </div>
</div>

<script>
function formatRupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
}
function hitungTotal() {
    const sel = document.getElementById('id_lapangan');
    const opt = sel.options[sel.selectedIndex];
    const harga = parseInt(opt?.dataset?.harga || 0);
    const mulai = document.getElementById('jam_mulai').value;
    const selesai = document.getElementById('jam_selesai').value;
    const preview = document.getElementById('preview-total');

    if (!harga || !mulai || !selesai) { preview.style.display='none'; return; }

    const [jm, mm] = mulai.split(':').map(Number);
    const [js, ms] = selesai.split(':').map(Number);
    const durasi = (js * 60 + ms - jm * 60 - mm) / 60;

    if (durasi <= 0) { preview.style.display='none'; return; }

    const total = harga * durasi;
    document.getElementById('total-harga').textContent = formatRupiah(total);
    document.getElementById('durasi-info').textContent = durasi + ' jam × ' + formatRupiah(harga) + '/jam';
    preview.style.display = 'block';
}
function updateHarga() { hitungTotal(); }
window.onload = function() { hitungTotal(); };
</script>

<?php include 'includes/footer.php'; ?>
