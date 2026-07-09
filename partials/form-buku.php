<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
        id="judul"
        name="judul"
        value="<?= htmlspecialchars($data['judul']) ?>"
        placeholder="Judul buku"
        required>
    <label for="judul">Judul Buku</label>
    <?php if (isset($errors['judul'])): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($errors['judul']) ?></div>
    <?php endif; ?>
</div>

<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control <?= isset($errors['penulis']) ? 'is-invalid' : '' ?>"
        id="penulis"
        name="penulis"
        value="<?= htmlspecialchars($data['penulis']) ?>"
        placeholder="Nama penulis"
        required>
    <label for="penulis">Penulis</label>
    <?php if (isset($errors['penulis'])): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($errors['penulis']) ?></div>
    <?php endif; ?>
</div>

<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control <?= isset($errors['penerbit']) ? 'is-invalid' : '' ?>"
        id="penerbit"
        name="penerbit"
        value="<?= htmlspecialchars($data['penerbit']) ?>"
        placeholder="Nama penerbit"
        required>
    <label for="penerbit">Penerbit</label>
    <?php if (isset($errors['penerbit'])): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($errors['penerbit']) ?></div>
    <?php endif; ?>
</div>

<div class="form-floating mb-3">
    <input
        type="number"
        class="form-control <?= isset($errors['tahun_terbit']) ? 'is-invalid' : '' ?>"
        id="tahun_terbit"
        name="tahun_terbit"
        value="<?= htmlspecialchars($data['tahun_terbit']) ?>"
        min="1000"
        max="9999"
        placeholder="2026"
        required>
    <label for="tahun_terbit">Tahun Terbit</label>
    <?php if (isset($errors['tahun_terbit'])): ?>
        <div class="invalid-feedback"><?= htmlspecialchars($errors['tahun_terbit']) ?></div>
    <?php endif; ?>
</div>
