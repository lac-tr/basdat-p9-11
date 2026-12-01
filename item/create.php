<?php
require_once '../config/db.php';

$pageTitle = "Tambah Barang";
$activePage = "item";

$error = "";

// Mengambil daftar kategori
$categories = pg_query($conn, "
    SELECT category_id, category_name
    FROM category
    ORDER BY category_name
");

// Proses penyimpanan data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemID = trim($_POST['item_id']);
    $itemName = trim($_POST['item_name']);
    $categoryID = $_POST['category_id'];
    $foundDate = $_POST['found_date'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if (
        empty($itemID) ||
        empty($itemName) ||
        empty($categoryID) ||
        empty($foundDate) ||
        empty($status)
    ) {
        $error = "Semua field wajib harus diisi!";
    } else {

        $query = "
            INSERT INTO item
            (item_id, item_name, found_date, description, status, category_id)
            VALUES ($1, $2, $3, $4, $5, $6)
        ";

        $result = pg_query_params($conn, $query, [
            $itemID,
            $itemName,
            $foundDate,
            $description,
            $status,
            $categoryID
        ]);

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan barang: " . pg_last_error($conn);
        }
    }
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Tambah Barang</h4>
    <p class="text-secondary">
        Masukkan informasi barang temuan baru.
    </p>
</div>

<!-- Form -->
<div class="content-card">

    <h5 class="fw-bold mb-4">Informasi Barang</h5>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label fw-semibold">
                ID Barang
            </label>
            <input type="text"
                   name="item_id"
                   class="form-control"
                   maxlength="10"
                   placeholder="Contoh: I006"
                   value="<?= htmlspecialchars($_POST['item_id'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Barang
            </label>
            <input type="text"
                   name="item_name"
                   class="form-control"
                   maxlength="100"
                   placeholder="Masukkan nama barang"
                   value="<?= htmlspecialchars($_POST['item_name'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Kategori
            </label>

            <select name="category_id" class="form-select" required>
                <option value="">Pilih kategori</option>

                <?php while ($category = pg_fetch_assoc($categories)): ?>

                    <option value="<?= htmlspecialchars($category['category_id']) ?>"
                        <?= (($_POST['category_id'] ?? '') == $category['category_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>

                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Tanggal Ditemukan
            </label>
            <input type="date"
                   name="found_date"
                   class="form-control"
                   value="<?= htmlspecialchars($_POST['found_date'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>
            <textarea name="description"
                      class="form-control"
                      rows="3"
                      placeholder="Deskripsikan barang yang ditemukan"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">
                Status Barang
            </label>

            <select name="status" class="form-select" required>
                <option value="">Pilih status</option>
                <option value="Found" <?= (($_POST['status'] ?? '') == 'Found') ? 'selected' : '' ?>>
                    Found
                </option>
                <option value="Claimed" <?= (($_POST['status'] ?? '') == 'Claimed') ? 'selected' : '' ?>>
                    Claimed
                </option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Barang
            </button>

            <a href="index.php" class="btn btn-light border">
                Batal
            </a>
        </div>

    </form>
</div>

<?php include '../layout/footer.php'; ?>
