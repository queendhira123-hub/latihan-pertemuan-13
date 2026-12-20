<?php
// latihan/dataUser.php
// Latihan 2 : hanya tampilkan user dengan is_deleted = 0 + link ke arsip
// Latihan 4 : tombol Edit/Hapus hanya muncul pada baris milik sendiri
session_start();
require_once '../config/koneksi.php';
require_once '_helper.php';
requireLogin();

$msg = $_GET['msg'] ?? '';
$notif = $notifType = '';
switch ($msg) {
    case 'deleted':   $notif = 'Data berhasil dihapus.';    $notifType = 'success'; break;
    case 'updated':   $notif = 'Data berhasil diperbarui.'; $notifType = 'success'; break;
    case 'restored':  $notif = 'Data berhasil dipulihkan.'; $notifType = 'success'; break;
    case 'not_found': $notif = 'Data tidak ditemukan.';     $notifType = 'error';   break;
    case 'error':     $notif = 'Terjadi kesalahan sistem.'; $notifType = 'error';   break;
}

$result = mysqli_query($conn, 'SELECT * FROM users WHERE is_deleted = 0 ORDER BY id DESC');
if (!$result) { die('Query gagal: ' . mysqli_error($conn)); }
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users (Latihan) - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="arsip.php">Arsip</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">
            Daftar Pengguna Aktif <span class="badge"><?= count($users) ?></span>
        </h2>

        <?php if ($notif): ?>
            <div class="alert alert-<?= $notifType ?>"><?= htmlspecialchars($notif) ?></div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <p style="text-align:center;color:#888">Belum ada data pengguna.</p>
        <?php else: ?>
        <div class="table-responsive">
        <table>
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; foreach ($users as $user): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($user['name']) ?>
                        <?php if (milikSendiri($user['id'])): ?><span class="badge">Anda</span><?php endif; ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['address']) ?></td>
                    <td>
                        <a href="../users/detail.php?id=<?= $user['id'] ?>" class="btn btn-primary"
                           style="font-size:12px;padding:5px 10px">Detail</a>
                        <?php if (milikSendiri($user['id'])): ?>
                            <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-success"
                               style="font-size:12px;padding:5px 10px;margin-left:5px">Edit</a>
                            <a href="javascript:void(0)" onclick="konfirmasiNonaktif(<?= $user['id'] ?>)"
                               class="btn btn-danger" style="margin-left:5px">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/script.js"></script>
<script>
// hapus.php versi latihan ada di folder yang sama
function konfirmasiNonaktif(id) {
    if (confirm('Yakin ingin menghapus akun Anda?\nAkun akan diarsipkan dan Anda akan logout.')) {
        window.location.href = 'hapus.php?id=' + id;
    }
}
</script>
</body>
</html>
