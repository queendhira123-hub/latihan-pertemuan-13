<?php
// latihan/hapus.php
// Latihan 2 : SOFT DELETE (UPDATE is_deleted = 1, bukan DELETE)
// Latihan 4 : hanya boleh menghapus data milik sendiri
session_start();
require_once '../config/koneksi.php';
require_once '_helper.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dataUser.php?msg=error'); exit; }

// ── Latihan 4: hak akses ──
if (!milikSendiri($id)) {
    tolakAkses('Anda tidak boleh menghapus data pengguna lain.');
}

// Cek data ada & belum terhapus
$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? AND is_deleted = 0 LIMIT 1');
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$ada = mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0;
mysqli_stmt_close($cek);

if (!$ada) { header('Location: dataUser.php?msg=not_found'); exit; }

// ── Latihan 2: soft delete ──
$stmt = mysqli_prepare($conn, 'UPDATE users SET is_deleted = 1, deleted_at = NOW() WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    // Karena yang dihapus adalah akun sendiri, akhiri sesi dan kembali ke login
    $_SESSION = [];
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}
mysqli_stmt_close($stmt);
header('Location: dataUser.php?msg=error');
exit;
