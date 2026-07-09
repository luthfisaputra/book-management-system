<?php
require_once 'koneksi.php';

$keyword = trim($_GET['q'] ?? '');
$books = [];

if ($keyword !== '') {
    $search = '%' . $keyword . '%';
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id, judul, penulis, penerbit, tahun_terbit
         FROM buku
         WHERE judul LIKE ? OR penulis LIKE ?
         ORDER BY id DESC'
    );
    mysqli_stmt_bind_param($stmt, 'ss', $search, $search);
} else {
    $stmt = mysqli_prepare(
        $koneksi,
        'SELECT id, judul, penulis, penerbit, tahun_terbit FROM buku ORDER BY id DESC'
    );
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $books[] = $row;
}

mysqli_stmt_close($stmt);

$totalBooks = 0;
$countResult = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM buku');
if ($countResult) {
    $countRow = mysqli_fetch_assoc($countResult);
    $totalBooks = (int) ($countRow['total'] ?? 0);
    mysqli_free_result($countResult);
}

$allowedAlerts = [
    'created' => ['success', 'Data buku berhasil ditambahkan.'],
    'updated' => ['success', 'Data buku berhasil diperbarui.'],
    'deleted' => ['success', 'Data buku berhasil dihapus.'],
    'not_found' => ['warning', 'Data buku tidak ditemukan.'],
    'delete_failed' => ['danger', 'Data buku gagal dihapus.'],
];

$alertKey = $_GET['status'] ?? '';
$alert = $allowedAlerts[$alertKey] ?? null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Buku</title>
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
        <?php if ($alert && !in_array($alertKey, ['created', 'updated', 'deleted'], true)): ?>
            <div class="alert alert-<?= htmlspecialchars($alert[0]) ?> alert-dismissible fade show app-alert" role="alert">
                <i class="bi bi-info-circle me-2"></i><?= htmlspecialchars($alert[1]) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <section class="dashboard-hero mb-4">
            <div class="card app-card hero-card">
                <div class="card-body p-4 p-lg-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <div class="eyebrow mb-3">
                                <i class="bi bi-stars"></i>
                                <span>Dashboard Koleksi</span>
                            </div>
                            <h1 class="display-title mb-3">Manajemen Buku</h1>
                            <p class="hero-copy mb-0">Kelola data buku, penulis, penerbit, dan tahun terbit dalam tampilan yang ringkas dan mudah dipindai.</p>
                        </div>
                        <div class="col-lg-4">
                            <div class="hero-actions">
                                <a href="tambah.php" class="btn btn-primary btn-lg">
                                    <i class="bi bi-plus-lg"></i>
                                    Tambah Buku
                                </a>
                                <div class="stat-card">
                                    <span class="stat-icon"><i class="bi bi-collection"></i></span>
                                    <span class="stat-content">
                                        <strong><?= $totalBooks ?></strong>
                                        <small>Total Buku</small>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card app-card data-card">
            <div class="card-header">
                <div>
                    <h2 class="section-title mb-1"><i class="bi bi-table me-2"></i>Daftar Buku</h2>
                    <p class="text-secondary mb-0">Menampilkan <?= count($books) ?> data<?= $keyword !== '' ? ' dari hasil pencarian' : '' ?>.</p>
                </div>
            </div>
            <div class="card-body p-4">
                <form class="row g-3 mb-4" method="get" action="index.php">
                    <div class="col-lg-9">
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="search" class="form-control" id="q" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari berdasarkan judul atau penulis">
                        </div>
                    </div>
                    <div class="col-lg-3 d-grid d-sm-flex gap-2">
                        <button type="submit" class="btn btn-outline-primary flex-fill">
                            <i class="bi bi-search"></i>
                            Cari
                        </button>
                        <?php if ($keyword !== ''): ?>
                            <a href="index.php" class="btn btn-outline-secondary flex-fill">
                                <i class="bi bi-x-lg"></i>
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if (count($books) > 0): ?>
                    <div class="table-responsive">
                        <table class="table app-table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center nomor">No</th>
                                    <th scope="col">Judul</th>
                                    <th scope="col">Penulis</th>
                                    <th scope="col">Penerbit</th>
                                    <th scope="col" class="text-center">Tahun</th>
                                    <th scope="col" class="text-center aksi">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($books as $index => $book): ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($book['judul']) ?></td>
                                        <td><?= htmlspecialchars($book['penulis']) ?></td>
                                        <td><?= htmlspecialchars($book['penerbit']) ?></td>
                                        <td class="text-center">
                                            <span class="badge year-badge"><?= htmlspecialchars($book['tahun_terbit']) ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="edit.php?id=<?= (int) $book['id'] ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit
                                                </a>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger btn-delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal"
                                                    data-id="<?= (int) $book['id'] ?>"
                                                    data-title="<?= htmlspecialchars($book['judul']) ?>">
                                                    <i class="bi bi-trash3"></i>
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-journal-x"></i></div>
                        <h3><?= $keyword !== '' ? 'Buku tidak ditemukan' : 'Belum ada buku' ?></h3>
                        <p><?= $keyword !== '' ? 'Coba gunakan kata kunci lain untuk menemukan data buku.' : 'Tambahkan buku pertama untuk mulai mengelola koleksi.' ?></p>
                        <?php if ($keyword === ''): ?>
                            <a href="tambah.php" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i>
                                Tambah Buku
                            </a>
                        <?php else: ?>
                            <a href="index.php" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Tampilkan Semua
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus
                    </h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus buku <strong id="deleteBookTitle"></strong>? Data yang sudah dihapus tidak dapat dikembalikan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="#" class="btn btn-danger" id="confirmDeleteButton">
                        <i class="bi bi-trash3"></i>
                        Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if ($alert && in_array($alertKey, ['created', 'updated', 'deleted'], true)): ?>
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div class="toast app-toast text-bg-<?= htmlspecialchars($alert[0]) ?> border-0" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="3000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($alert[1]) ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
