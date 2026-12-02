<?php
require_once '../config/db.php';

$pageTitle = "Barang Temuan";

// Ambil daftar kategori untuk filter
$categories = pg_query($conn, "
    SELECT category_id, category_name
    FROM category
    ORDER BY category_name
");

if (!$categories) {
    die("Gagal mengambil kategori: " . pg_last_error($conn));
}

// Ambil kategori yang dipilih
$selectedCategory = $_GET['category_id'] ?? '';

// Ambil data item + category + lokasi penemuan
$query = "
    SELECT
        i.item_id,
        i.item_name,
        i.found_date,
        i.description,
        i.status,
        c.category_name,
        fr.found_location
    FROM item i
    LEFT JOIN category c
        ON i.category_id = c.category_id
    LEFT JOIN found_report fr
        ON i.item_id = fr.item_id
";

if (!empty($selectedCategory)) {
    $query .= " WHERE i.category_id = $1";
}

$query .= " ORDER BY i.found_date DESC";

if (!empty($selectedCategory)) {
    $result = pg_query_params($conn, $query, [$selectedCategory]);
} else {
    $result = pg_query($conn, $query);
}

if (!$result) {
    die("Gagal mengambil data: " . pg_last_error($conn));
}

$activePage = 'item';

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Barang Temuan</h4>
        <p class="text-secondary mb-0">
            Kelola seluruh data barang yang ditemukan di lingkungan IPB.
        </p>
    </div>
</div>

<!-- Item Table -->
<div class="content-card">


    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Barang</h5>
            <small class="text-secondary">
                Total <?= pg_num_rows($result) ?> barang terdaftar.
            </small>
        </div>

        <form method="GET" class="d-flex align-items-center gap-2">
            <select name="category_id"
                    class="form-select"
                    onchange="this.form.submit()">

                <option value="">Semua Kategori</option>

                <?php while ($category = pg_fetch_assoc($categories)): ?>
                    <option
                        value="<?= htmlspecialchars($category['category_id']) ?>"
                        <?= ($selectedCategory == $category['category_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($category['category_name']) ?>

                    </option>
                <?php endwhile; ?>
            </select>
        </form>
        
    </div>


    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Tanggal Ditemukan</th>
                    <th>Lokasi Ditemukan</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (pg_num_rows($result) > 0): ?>

                    <?php while ($row = pg_fetch_assoc($result)): ?>

                        <?php
                        $statusClass = match ($row['status']) {
                            'Found' => 'success',
                            'Claimed' => 'warning',
                            'Returned' => 'primary',
                            'Disposed' => 'secondary',
                            default => 'info'
                        };
                        ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($row['item_id']) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= htmlspecialchars($row['item_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['category_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['found_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['found_location'] ?? '-') ?>
                            </td>
                            
                            <td>
                                <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['description'] ?? '-') ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= urlencode($row['item_id']) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="delete.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($row['item_id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            <?= !empty($selectedCategory)
                                ? 'Tidak ada barang dalam kategori ini.'
                                : 'Belum ada data barang.' ?>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
