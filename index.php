<?php
require_once 'config/db.php';

$pageTitle = "Dashboard";

// Menghitung jumlah data
function getCount($conn, $query) {
    $result = pg_query($conn, $query);

    if (!$result) {
        return 0;
    }

    return (int) pg_fetch_result($result, 0, 0);
}

$totalItems = getCount($conn,
    "SELECT COUNT(*) FROM item"
);

$totalFound = getCount($conn,
    "SELECT COUNT(*) FROM item WHERE status = 'Found'"
);

$totalClaimed = getCount($conn,
    "SELECT COUNT(*) FROM item WHERE status = 'Claimed'"
);

$totalReports = getCount($conn,
    "SELECT COUNT(*) FROM found_report"
);

// Ambil lima barang terbaru
$recentItems = pg_query($conn, "
    SELECT
        i.item_id,
        i.item_name,
        c.category_name,
        i.found_date,
        i.status
    FROM item i
    LEFT JOIN category c
        ON i.category_id = c.category_id
    ORDER BY i.found_date DESC
    LIMIT 5
");

if (!$recentItems) {
    die("Gagal mengambil data barang: " . pg_last_error($conn));
}

$activePage = 'dashboard';

include 'layout/header.php';
?>

<!-- Welcome -->
<div class="mb-4">
    <h4 class="fw-bold">Welcome Back, Admin!</h4>
    <p class="text-secondary">
        Berikut ringkasan informasi Lost & Found IPB.
    </p>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-subtle text-primary mb-3">
                <i class="bi bi-box-seam"></i>
            </div>
            <p class="text-secondary mb-1">Total Barang</p>
            <h3 class="fw-bold"><?= $totalItems ?></h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning-subtle text-warning mb-3">
                <i class="bi bi-clipboard-data"></i>
            </div>
            <p class="text-secondary mb-1">Total Laporan</p>
            <h3 class="fw-bold"><?= $totalReports ?></h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-success-subtle text-success mb-3">
                <i class="bi bi-check-circle"></i>
            </div>
            <p class="text-secondary mb-1">Total Barang Ditemukan</p>
            <h3 class="fw-bold"><?= $totalFound ?></h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-info-subtle text-info mb-3">
                <i class="bi bi-box2-heart"></i>
            </div>
            <p class="text-secondary mb-1">Total Barang Diklaim</p>
            <h3 class="fw-bold"><?= $totalClaimed ?></h3>
        </div>
    </div>

</div>

<!-- Recent Items -->
<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Barang Terbaru</h5>
            <small class="text-secondary">
                Lima barang terakhir yang tercatat.
            </small>
        </div>

        <a href="report/create.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Laporan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Tanggal Ditemukan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (pg_num_rows($recentItems) > 0): ?>

                    <?php while ($row = pg_fetch_assoc($recentItems)): ?>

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
                            <td><?= htmlspecialchars($row['item_id']) ?></td>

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
                                <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">
                            Belum ada data barang.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>

        </table>
        
    </div>        
        <div class="text-end mt-3">
        <a href="item/index.php" class="text-decoration-none text-primary fw-semibold">
            Lihat Semua Barang <i class="bi bi-arrow-right"></i>
        </a>
    </div>

</div>

<?php include 'layout/footer.php'; ?>
