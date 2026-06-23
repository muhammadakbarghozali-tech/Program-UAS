<?php
require_once 'includes/config.php';
$pageTitle = 'Daftar - FutsalKu';

if (isLoggedIn()) { header("Location: /futsal/index.php"); exit(); }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        $error = 'Password dan konfirmasi tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $cek = $conn->prepare("SELECT id_user FROM users WHERE email = ?");
        $cek->bind_param("s", $email);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (nama, email, no_hp, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $email, $no_hp, $hash);
            if ($stmt->execute()) {
                $success = 'Akun berhasil dibuat! <a href="login.php">Login sekarang</a>';
            } else {
                $error = 'Gagal membuat akun, coba lagi.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width:480px;">
    <div class="text-center mb-4">
        <div style="font-size:2.5rem;">⚽</div>
        <h2 style="font-weight:800; letter-spacing:-.5px;">Buat Akun Baru</h2>
        <p style="color:var(--teks-soft);">Sudah punya akun? <a href="login.php" style="color:var(--hijau); font-weight:600;">Login di sini</a></p>
    </div>
    <div class="card p-4">
        <?php if ($error): ?>
        <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="alert alert-success py-2"><i class="bi bi-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama kamu" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">No. HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;">Konfirmasi Password</label>
                <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
            </div>
            <button type="submit" class="btn btn-hijau w-100 py-2" style="font-weight:700; border-radius:8px;">Daftar Sekarang</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
