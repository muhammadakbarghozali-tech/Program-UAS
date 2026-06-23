<?php
require_once 'includes/config.php';
$pageTitle = 'Login - FutsalKu';

if (isLoggedIn()) {
    header("Location: /futsal/index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: /futsal/admin/index.php");
        } else {
            header("Location: /futsal/index.php");
        }
        exit();
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width:440px;">
    <div class="text-center mb-4">
        <div style="font-size:2.5rem;">⚽</div>
        <h2 style="font-weight:800; letter-spacing:-.5px;">Masuk ke FutsalKu</h2>
        <p style="color:var(--teks-soft);">Belum punya akun? <a href="register.php" style="color:var(--hijau); font-weight:600;">Daftar di sini</a></p>
    </div>
    <div class="card p-4">
        <?php if ($error): ?>
        <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-600" style="font-weight:600;">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label fw-600" style="font-weight:600;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-hijau w-100 py-2" style="font-weight:700; border-radius:8px;">Masuk</button>
        </form>
    </div>
    <div class="text-center mt-3" style="font-size:.82rem; color:var(--teks-soft);">
        Akun admin default: <strong>admin@futsalku.com</strong> / <strong>password</strong>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
