<?php
require_once 'koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php?status=not_found');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'SELECT id, judul, penulis, penerbit, tahun_terbit FROM buku WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$book) {
    header('Location: index.php?status=not_found');
    exit;
}

$errors = [];
$data = [
    'judul' => $book['judul'],
    'penulis' => $book['penulis'],
    'penerbit' => $book['penerbit'],
    'tahun_terbit' => $book['tahun_terbit'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'judul' => trim($_POST['judul'] ?? ''),
        'penulis' => trim($_POST['penulis'] ?? ''),
        'penerbit' => trim($_POST['penerbit'] ?? ''),
        'tahun_terbit' => trim($_POST['tahun_terbit'] ?? ''),
    ];

    foreach ($data as $field => $value) {
        if ($value === '') {
            $errors[$field] = 'Field ini wajib diisi.';
        }
    }

    if ($data['tahun_terbit'] !== '' && !preg_match('/^\d{4}$/', $data['tahun_terbit'])) {
        $errors['tahun_terbit'] = 'Tahun terbit harus 4 digit.';
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $koneksi,
            'UPDATE buku SET judul = ?, penulis = ?, penerbit = ?, tahun_terbit = ? WHERE id = ?'
        );
        mysqli_stmt_bind_param(
            $stmt,
            'sssii',
            $data['judul'],
            $data['penulis'],
            $data['penerbit'],
            $data['tahun_terbit'],
            $id
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php?status=updated');
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Buku - Manajemen Buku</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container app-container">
            <a class="navbar-brand" href="index.php">
                <span class="brand-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
                <span>Manajemen Buku</span>
            </a>
        </div>
    </nav>

    <main class="container app-container py-4 py-lg-5">
        <div class="card app-card form-card">
            <div class="card-header">
                <a href="index.php" class="btn btn-light btn-icon mb-3" aria-label="Kembali">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h1 class="section-title mb-1"><i class="bi bi-pencil-square me-2"></i>Edit Buku</h1>
                <p class="text-secondary mb-0">Perbarui data buku yang dipilih.</p>
            </div>
            <div class="card-body p-4">
                <form method="post" action="edit.php?id=<?= (int) $id ?>" class="app-form" novalidate>
                    <?php include __DIR__ . '/partials/form-buku.php'; ?>
                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">
                            <i class="bi bi-save2"></i>
                            Simpan
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
