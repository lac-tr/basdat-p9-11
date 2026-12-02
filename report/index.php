<?php
require_once '../config/db.php';

$pageTitle = "Laporan Penemuan";
$activePage = "report";

// Ambil data laporan + other informasi
$query = "
    SELECT
        fr.report_id,
        fr.finder_name,
        fr.report_date,
        fr.found_location,
        l.location_name AS storage_location,
        l.building AS storage_building,
        l.floor AS storage_floor,
        u.name AS staff_name,
        fr.item_id,
        i.item_name
    FROM found_report fr
    LEFT JOIN location l
        ON fr.location_id = l.location_id
    LEFT JOIN item i
        ON fr.item_id = i.item_id
    LEFT JOIN staff s
        ON fr.staff_id = s.staff_id
    LEFT JOIN app_user u
        ON s.user_id = u.user_id
    ORDER BY fr.report_date DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . pg_last_error($conn));
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold">Laporan Penemuan</h4>
        <p class="text-secondary mb-0">
            Kelola seluruh laporan barang temuan di lingkungan IPB.
        </p>
    </div>

    <a href="create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Laporan
    </a>
</div>

<!-- Report Table -->
<div class="content-card">

    <div class="mb-3">
        <h5 class="fw-bold mb-1">Daftar Laporan</h5>
        <small class="text-secondary">
            Total <?= pg_num_rows($result) ?> laporan terdaftar.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>ID Laporan</th>
                    <th>Nama Penemu</th>
                    <th>Barang</th>
                    <th>Tanggal</th>
                    <th>Lokasi Ditemukan</th>
                    <th>Lokasi Penyimpanan</th>
                    <th>Petugas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (pg_num_rows($result) > 0): ?>

                    <?php while ($row = pg_fetch_assoc($result)): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($row['report_id']) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= htmlspecialchars($row['finder_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['item_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['report_date']) ?>
                            </td>

                            <!-- Lokasi Ditemukan -->
                            <td>
                                <?= htmlspecialchars($row['found_location']) ?>
                            </td>

                            <!-- Lokasi Penyimpanan -->
                            <td>
                                <?= htmlspecialchars($row['storage_location'] ?? '-') ?>
                                <br>
                                <small class="text-secondary">
                                    <?= htmlspecialchars($row['storage_building'] ?? '-') ?>
                                    <?php if ($row['storage_floor'] !== null): ?>
                                        - Lantai <?= htmlspecialchars($row['storage_floor']) ?>
                                    <?php endif; ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['staff_name'] ?? '-') ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= urlencode($row['report_id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="delete.php" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                                    <input type="hidden" name="report_id" value="<?= htmlspecialchars($row['report_id']) ?>">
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
                            Belum ada laporan penemuan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<?php include '../layout/footer.php'; ?>
