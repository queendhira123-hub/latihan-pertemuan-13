<?php
// latihan/edit.php
// Latihan 1 : ganti password (opsional)
// Latihan 3 : validasi panjang nama & alamat (server-side + client-side)
// Latihan 4 : hanya boleh mengedit data milik sendiri
session_start();
require_once '../config/koneksi.php';
require_once '_helper.php';
requireLogin();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dataUser.php'); exit; }

// ── Latihan 4: bandingkan $_SESSION['user_id'] dengan $id yang diminta ──
if (!milikSendiri($id)) {
    tolakAkses('Anda tidak boleh mengedit data pengguna lain.');
}

// Ambil data lama (hanya yang belum di-soft delete)
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$user) { header('Location: dataUser.php?msg=not_found'); exit; }

$error   = '';
$name    = $user['name'];
$email   = $user['email'];
$address = $user['address'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('Permintaan tidak valid! Token CSRF tidak cocok.');
    }

    $name         = trim($_POST['name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    // ── Validasi (Latihan 3) ──
    if ($name === '' || $email === '' || $address === '') {
        $error = 'Semua field wajib diisi!';
    } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
        $error = 'Nama harus 3 sampai 100 karakter!';
    } elseif (mb_strlen($address) < 10) {
        $error = 'Alamat minimal 10 karakter!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif ($new_password !== '' && strlen($new_password) < 6) {
        // ── Latihan 1: password baru minimal 6 karakter ──
        $error = 'Password baru minimal 6 karakter!';
    } else {
        $cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
        mysqli_stmt_bind_param($cek, 'si', $email, $id);
        mysqli_stmt_execute($cek);
        $dupe = mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0;
        mysqli_stmt_close($cek);

        if ($dupe) {
            $error = 'Email sudah digunakan oleh pengguna lain!';
        } else {
            if ($new_password !== '') {
                // Password diganti (di-hash dulu)
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name=?, email=?, address=?, password=? WHERE id=?');
                mysqli_stmt_bind_param($updt, 'ssssi', $name, $email, $address, $hash, $id);
            } else {
                // Password lama tidak berubah
                $updt = mysqli_prepare($conn,
                    'UPDATE users SET name=?, email=?, address=? WHERE id=?');
                mysqli_stmt_bind_param($updt, 'sssi', $name, $email, $address, $id);
            }

            if (mysqli_stmt_execute($updt)) {
                mysqli_stmt_close($updt);
                $_SESSION['user_name'] = $name;
                header('Location: dataUser.php?msg=updated');
                exit;
            }
            $error = 'Gagal memperbarui data: ' . mysqli_error($conn);
            mysqli_stmt_close($updt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - <?= htmlspecialchars($user['name']) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>
    <div><a href="dataUser.php">← Kembali</a><a href="../auth/logout.php">Logout</a></div>
</nav>

<div class="form-card">
    <h2>Edit Data Pengguna</h2>
    <p style="text-align:center;color:#666;font-size:13px;margin-bottom:20px">
        ID Pengguna: <strong>#<?= (int)$user['id'] ?></strong>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="edit.php?id=<?= (int)$user['id'] ?>" method="POST" onsubmit="return validasiEditLatihan()">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="form-group">
            <label for="name">Nama Lengkap (3–100 karakter)</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
        </div>
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="form-group">
            <label for="address">Alamat Lengkap (min. 10 karakter)</label>
            <textarea id="address" name="address" rows="3"><?= htmlspecialchars($address) ?></textarea>
        </div>
        <div class="form-group">
            <label for="new_password">Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" id="new_password" name="new_password"
                   placeholder="Isi jika ingin mengganti password">
        </div>

        <div style="display:flex;gap:10px;margin-top:10px">
            <button type="submit" class="btn btn-primary" style="flex:1">Simpan Perubahan</button>
            <a href="dataUser.php" class="btn" style="flex:1;text-align:center;background:#6c757d;color:white">Batal</a>
        </div>
    </form>
</div>

<script src="../assets/js/script.js"></script>
<script>
// Latihan 3 (client-side): validasi panjang nama, alamat, dan password baru
function validasiEditLatihan() {
    const nama   = document.getElementById('name').value.trim();
    const email  = document.getElementById('email').value.trim();
    const alamat = document.getElementById('address').value.trim();
    const pass   = document.getElementById('new_password').value;

    if (nama.length < 3 || nama.length > 100) {
        alert('Nama harus 3 sampai 100 karakter!');
        document.getElementById('name').focus();
        return false;
    }
    if (!validEmail(email)) {                // fungsi dari script.js
        alert('Format email tidak valid!');
        document.getElementById('email').focus();
        return false;
    }
    if (alamat.length < 10) {
        alert('Alamat minimal 10 karakter!');
        document.getElementById('address').focus();
        return false;
    }
    if (pass !== '' && pass.length < 6) {    // Latihan 1
        alert('Password baru minimal 6 karakter!');
        document.getElementById('new_password').focus();
        return false;
    }
    return true;
}
</script>
</body>
</html>
