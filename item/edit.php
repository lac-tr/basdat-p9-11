<?php
require_once '../config/db.php';

$pageTitle = "Edit Barang";
$activePage = "item";

$error = "";

// Mengambil ID barang dari URL
$itemID = $_GET['id'] ?? $_POST['item_id'] ?? '';

if (empty($itemID)) {
    die("ID barang tidak ditemukan!");
}

// Mengambil data barang berdasarkan ID
$query = "
    SELECT *
    FROM item
    WHERE item_id = $1
";

$result = pg_query_params($conn, $query, [$itemID]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data barang tidak ditemukan!");
}

$item = pg_fetch_assoc($result);

// Mengambil daftar kategori
$categories = pg_query($conn, "
    SELECT category_id, category_name
    FROM category
    ORDER BY category_name
");

// Proses update data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemName = trim($_POST['item_name']);
    $categoryID = $_POST['category_id'];
    $foundDate = $_POST['found_date'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    if (
        empty($itemName) ||
        empty($categoryID) ||
        empty($foundDate) ||
        empty($status)
    ) {
        $error = "Semua field wajib harus diisi!";
    } else {

        $updateQuery = "
            UPDATE item
            SET item_name = $1,
                category_id = $2,
                found_date = $3,
                description = $4,
                status = $5
            WHERE item_id = $6
        ";

        $updateResult = pg_query_params($conn, $updateQuery, [
            $itemName,
            $categoryID,
            $foundDate,
            $description,
            $status,
            $itemID
        ]);

        if ($updateResult) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui barang: " . pg_last_error($conn);
        }
    }

    // Mempertahankan input jika validasi gagal
    $item['item_name'] = $itemName;
    $item['category_id'] = $categoryID;
    $item['found_date'] = $foundDate;
    $item['description'] = $description;
    $item['status'] = $status;
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Edit Barang</h4>
    <p class="text-secondary">
        Perbarui informasi barang temuan.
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

        <!-- ID Barang -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                ID Barang
            </label>

            <input type="text"
                   name="item_id"
                   class="form-control"
                   value="<?= htmlspecialchars($item['item_id']) ?>"
                   readonly>
        </div>

        <!-- Nama Barang -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Barang
            </label>

            <input type="text"
                   name="item_name"
                   class="form-control"
                   maxlength="100"
                   value="<?= htmlspecialchars($item['item_name']) ?>"
                   required>
        </div>

        <!-- Kategori -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Kategori
            </label>

            <select name="category_id"
                    class="form-select"
                    required>

                <option value="">Pilih kategori</option>

                <?php while ($category = pg_fetch_assoc($categories)): ?>

                    <option
                        value="<?= htmlspecialchars($category['category_id']) ?>"
                        <?= ($item['category_id'] == $category['category_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($category['category_name']) ?>

                    </option>

                <?php endwhile; ?>

            </select>
        </div>

        <!-- Tanggal Ditemukan -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Tanggal Ditemukan
            </label>

            <input type="date"
                   name="found_date"
                   class="form-control"
                   value="<?= htmlspecialchars($item['found_date']) ?>"
                   required>
        </div>

        <!-- Deskripsi -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea name="description"
                      class="form-control"
                      rows="3"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Status Barang
            </label>

            <select name="status"
                    class="form-select"
                    required>

                <option value="Found"
                    <?= ($item['status'] == 'Found') ? 'selected' : '' ?>>
                    Found
                </option>

                <option value="Claimed"
                    <?= ($item['status'] == 'Claimed') ? 'selected' : '' ?>>
                    Claimed
                </option>

            </select>
        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Perubahan
            </button>

            <a href="index.php" class="btn btn-light border">
                Batal
            </a>

        </div>

    </form>
</div>

<?php include '../layout/footer.php'; ?>
