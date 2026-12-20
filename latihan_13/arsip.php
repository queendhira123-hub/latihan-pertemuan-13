<?php
// latihan/arsip.php  (Latihan 2 - Bonus: daftar data soft delete + tombol Pulihkan)
session_start();
require_once '../config/koneksi.php';
requireLogin();

$result = mysqli_query($conn,
    'SELECT id, name, email, deleted_at FROM users WHERE is_deleted = 1 ORDER BY deleted_at DESC');
if (!$result) { die('Query gagal: ' . mysqli_error($conn)); }
$arsip = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Pengguna - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>
    <div><a href="dataUser.php">← Data Aktif</a><a href="../auth/logout.php">Logout</a></div>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">Arsip Pengguna <span class="badge"><?= count($arsip) ?></span></h2>

        <?php if (empty($arsip)): ?>
            <p style="text-align:center;color:#888">Arsip kosong.</p>
        <?php else: ?>
        <div class="table-responsive">
        <table>
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Dihapus pada</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1; foreach ($arsip as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($a['name']) ?></td>
                    <td><?= htmlspecialchars($a['email']) ?></td>
                    <td><?= htmlspecialchars($a['deleted_at'] ?? '-') ?></td>
                    <td>
                        <a href="pulihkan.php?id=<?= (int)$a['id'] ?>" class="btn btn-warning"
                           onclick="return confirm('Pulihkan pengguna ini?')">Pulihkan</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
