<?php
require_once 'koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php?status=not_found');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM buku WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$deletedRows = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($deletedRows > 0) {
    header('Location: index.php?status=deleted');
} else {
    header('Location: index.php?status=delete_failed');
}
exit;
?>
