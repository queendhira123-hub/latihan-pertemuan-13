<?php
// latihan/pulihkan.php  (Latihan 2 - Bonus: restore soft delete)
session_start();
require_once '../config/koneksi.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: arsip.php'); exit; }

$stmt = mysqli_prepare($conn,
    'UPDATE users SET is_deleted = 0, deleted_at = NULL WHERE id = ? AND is_deleted = 1');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$berhasil = mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

header('Location: dataUser.php?msg=' . ($berhasil ? 'restored' : 'not_found'));
exit;
