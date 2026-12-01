<?php
require_once '../config/db.php';

$pageTitle = "Claims";
$activePage = "claim";

// Ambil seluruh data klaim
$query = "
    SELECT
        c.claim_id,
        c.claim_date,
        c.claim_method,
        c.status,
        c.pickup_date,
        u.name AS student_name,
        s.nim,
        i.item_name
    FROM claim c
    LEFT JOIN app_user u
        ON c.user_id = u.user_id
    LEFT JOIN student s
        ON c.user_id = s.user_id
    LEFT JOIN item i
        ON c.item_id = i.item_id
    ORDER BY c.claim_date DESC
";

$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . pg_last_error($conn));
}

// Pisahkan klaim yang perlu diperiksa dan yang sudah diproses
$needsReview = [];
$processedClaims = [];

while ($row = pg_fetch_assoc($result)) {
    if (
        $row['claim_method'] == 'Online' &&
        $row['status'] == 'Pending'
    ) {
        $needsReview[] = $row;
    } else {
        $processedClaims[] = $row;
    }
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Claims</h4>
    <p class="text-secondary mb-0">
        Kelola pengajuan klaim dan riwayat pengambilan barang.
    </p>
</div>

<!-- Needs Review -->
<div class="content-card mb-4">

    <div class="mb-3">
        <h5 class="fw-bold mb-1">Needs Review</h5>
        <small class="text-secondary">
            <?= count($needsReview) ?> klaim menunggu pemeriksaan Staff.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Claim ID</th>
                    <th>Mahasiswa</th>
                    <th>Barang</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($needsReview) > 0): ?>

                    <?php foreach ($needsReview as $row): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($row['claim_id']) ?>
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    <?= htmlspecialchars($row['student_name'] ?? '-') ?>
                                </span>
                                <br>
                                <small class="text-secondary">
                                    <?= htmlspecialchars($row['nim'] ?? '-') ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['item_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['claim_date']) ?>
                            </td>

                            <td>
                                <span class="badge bg-warning-subtle text-warning-emphasis">
                                    In Review
                                </span>
                            </td>

                            <td>
                                <a href="detail.php?id=<?= urlencode($row['claim_id']) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            Tidak ada klaim yang menunggu pemeriksaan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<!-- Processed Claims -->
<div class="content-card">

    <div class="mb-3">
        <h5 class="fw-bold mb-1">Processed Claims</h5>
        <small class="text-secondary">
            <?= count($processedClaims) ?> klaim telah diproses.
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Claim ID</th>
                    <th>Mahasiswa</th>
                    <th>Barang</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal Pengambilan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($processedClaims) > 0): ?>

                    <?php foreach ($processedClaims as $row): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($row['claim_id']) ?>
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    <?= htmlspecialchars($row['student_name'] ?? '-') ?>
                                </span>
                                <br>
                                <small class="text-secondary">
                                    <?= htmlspecialchars($row['nim'] ?? '-') ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['item_name'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['claim_method']) ?>
                            </td>

                            <td>
                                <?php if ($row['status'] == 'Approved'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        Approved
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis">
                                        Rejected
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['pickup_date'] ?? '-') ?>
                            </td>

                            <td>
                                <a href="detail.php?id=<?= urlencode($row['claim_id']) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            Belum ada klaim yang diproses.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>

<?php include '../layout/footer.php'; ?>
