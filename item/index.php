<?php
require_once '../config/db.php';

$pageTitle = "Barang Temuan";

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
    ORDER BY i.found_date DESC
";

$result = pg_query($conn, $query);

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

    <div class="mb-3">
        <h5 class="fw-bold mb-1">Daftar Barang</h5>
        <small class="text-secondary">
            Total <?= pg_num_rows($result) ?> barang terdaftar.
        </small>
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
                            Belum ada data barang.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
