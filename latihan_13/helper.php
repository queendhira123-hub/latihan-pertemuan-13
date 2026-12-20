<?php
// latihan/_helper.php - fungsi bantu untuk Latihan 4 (Pembatasan Hak Akses)

/**
 * Hentikan proses dan tampilkan halaman "Akses ditolak" (HTTP 403).
 */
function tolakAkses($pesan = 'Anda hanya boleh mengubah atau menghapus data milik Anda sendiri.')
{
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Akses Ditolak</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>
    <body>
    <div class="form-card" style="text-align:center">
        <h2 style="color:#dc3545">Akses ditolak</h2>
        <div class="alert alert-error" style="margin-top:15px"><?= htmlspecialchars($pesan) ?></div>
        <a href="dataUser.php" class="btn btn-primary">← Kembali ke Daftar</a>
    </div>
    </body>
    </html>
    <?php
    exit;
}

/** True jika $id adalah ID user yang sedang login. */
function milikSendiri($id)
{
    return (int)$id === (int)($_SESSION['user_id'] ?? 0);
}
