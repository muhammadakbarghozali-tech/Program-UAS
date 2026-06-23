<?php
require_once 'includes/config.php';
$pageTitle = 'Edit Profil - FutsalKu';
requireLogin();

$id_user = $_SESSION['id_user'];
$msg = '';
$error = '';

// Ambil data user
$user = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
$user->bind_param("i", $id_user);
$user->execute();
$data = $user->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];

    if ($aksi === 'profil') {
        $nama = trim($_POST['nama']);
        $email = trim($_POST['email']);
        $no_hp = trim($_POST['no_hp']);

        // Cek email duplikat
        $cek = $conn->prepare("SELECT id_user FROM users WHERE email = ? AND id_user != ?");
        $cek->bind_param("si", $email, $id_user);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'Email sudah dipakai akun lain.';
        } else {
            $stmt = $conn->prepare("UPDATE users SET nama=?, email=?, no_hp=? WHERE id_user=?");
            $stmt->bind_param("sssi", $nama, $email, $no_hp, $id_user);
            $stmt->execute();
            $_SESSION['nama'] = $nama;
            $_SESSION['email'] = $email;
            $msg = 'Profil berhasil diperbarui!';
            $data['nama'] = $nama;
            $data['email'] = $email;
            $data['no_hp'] = $no_hp;
        }
    } elseif ($aksi === 'password') {
        $password_lama = $_POST['password_lama'];
        $password_baru = $_POST['password_baru'];
        $konfirmasi = $_POST['konfirmasi'];

        if (!password_verify($password_lama, $data['password'])) {
            $error = 'Password lama tidak sesuai.';
        } elseif (strlen($password_baru) < 6) {
            $error = 'Password baru minimal 6 karakter.';
        } elseif ($password_baru !== $konfirmasi) {
            $error = 'Konfirmasi password tidak cocok.';
        } else {
            $hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id_user=?");
            $stmt->bind_param("si", $hash, $id_user);
            $stmt->execute();
            $msg = 'Password berhasil diubah!';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width:560px;">
    <div class="mb-4">
        <div style="font-size:.8rem; font-weight:700; color:var(--hijau); letter-spacing:1px; text-transform:uppercase;">Akun Saya</div>
        <h2 style="font-weight:800; font-size:1.8rem; letter-spacing:-.5px;">Edit Profil</h2>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?= $msg ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>

    <!-- FORM PROFIL -->
    <div class="card p-4 mb-4">
        <div style="font-weight:700; margin-bottom:16px;"><i class="bi bi-person-circle me-2" style="color:var(--hijau);"></i>Data Profil</div>
        <form method="POST">
            <input type="hidden" name="aksi" value="profil">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Email</label>
                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($data['email']) ?>">
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;">No. HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>">
            </div>
            <div class="mb-3" style="background:var(--abu); border-radius:8px; padding:10px 14px; font-size:.85rem;">
                <span style="color:var(--teks-soft);">Role:</span>
                <strong style="color:var(--hijau); margin-left:6px;"><?= ucfirst($data['role']) ?></strong>
            </div>
            <button type="submit" class="btn btn-hijau w-100 py-2" style="font-weight:700; border-radius:8px;">Simpan Perubahan</button>
        </form>
    </div>

    <!-- FORM GANTI PASSWORD -->
    <div class="card p-4">
        <div style="font-weight:700; margin-bottom:16px;"><i class="bi bi-shield-lock me-2" style="color:var(--hijau);"></i>Ganti Password</div>
        <form method="POST">
            <input type="hidden" name="aksi" value="password">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Password Lama</label>
                <input type="password" name="password_lama" class="form-control" required placeholder="Masukkan password lama">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Password Baru</label>
                <input type="password" name="password_baru" class="form-control" required placeholder="Min. 6 karakter">
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi" class="form-control" required placeholder="Ulangi password baru">
            </div>
            <button type="submit" class="btn btn-outline-hijau w-100 py-2" style="font-weight:700; border-radius:8px;">Ganti Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
