<?php
require_once '../config/db.php';

$pageTitle = "Detail Claim";
$activePage = "claim";

// Validasi ID klaim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$claimID = $_GET['id'];

// Ambil informasi klaim, mahasiswa, dan barang
$query = "
    SELECT
        c.claim_id,
        c.claim_date,
        c.claim_method,
        c.status,
        c.evidence_photo,
        c.evidence_description,
        c.pickup_date,

        u.user_id,
        u.name AS student_name,
        u.email_address,
        u.phone_number,

        s.nim,

        i.item_id,
        i.item_name,
        i.found_date,
        i.description AS item_description,
        i.status AS item_status,

        cat.category_name

    FROM claim c
    LEFT JOIN app_user u
        ON c.user_id = u.user_id
    LEFT JOIN student s
        ON c.user_id = s.user_id
    LEFT JOIN item i
        ON c.item_id = i.item_id
    LEFT JOIN category cat
        ON i.category_id = cat.category_id

    WHERE c.claim_id = $1
";

$result = pg_query_params($conn, $query, [$claimID]);

if (!$result) {
    die("Gagal mengambil data: " . pg_last_error($conn));
}

if (pg_num_rows($result) == 0) {
    die("Data klaim tidak ditemukan.");
}

$claim = pg_fetch_assoc($result);

// Ambil riwayat pemeriksaan untuk klaim Online
$reviewHistory = [];

if ($claim['claim_method'] == 'Online') {

    $reviewQuery = "
        SELECT
            review_id,
            review_date,
            result,
            staff_id
        FROM claim_review
        WHERE claim_id = $1
        ORDER BY review_date ASC, review_id ASC
    ";

    $reviewResult = pg_query_params(
        $conn,
        $reviewQuery,
        [$claimID]
    );

    if (!$reviewResult) {
        die("Gagal mengambil riwayat: " . pg_last_error($conn));
    }

    while ($review = pg_fetch_assoc($reviewResult)) {
        $reviewHistory[] = $review;
    }
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <a href="index.php" class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Claims
    </a>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Claim</h4>
            <p class="text-secondary mb-0">
                Informasi lengkap pengajuan klaim barang.
            </p>
        </div>

        <?php if ($claim['status'] == 'Pending'): ?>
            <span class="badge bg-warning-subtle text-warning-emphasis fs-6">
                <?= $claim['claim_method'] == 'Online' ? 'In Review' : 'Pending' ?>
            </span>
        <?php elseif ($claim['status'] == 'Approved'): ?>
            <span class="badge bg-success-subtle text-success-emphasis fs-6">
                Approved
            </span>
        <?php else: ?>
            <span class="badge bg-danger-subtle text-danger-emphasis fs-6">
                Rejected
            </span>
        <?php endif; ?>
    </div>
</div>

<!-- Claim Information -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Claim Information</h5>

    <div class="row g-3">
        <div class="col-md-4">
            <small class="text-secondary">Claim ID</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['claim_id']) ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Claim Date</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['claim_date']) ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Claim Method</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['claim_method']) ?>
            </div>
        </div>
    </div>

</div>

<!-- Student Information -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Student Information</h5>

    <div class="row g-3">

        <div class="col-md-6">
            <small class="text-secondary">Nama Mahasiswa</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['student_name'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-6">
            <small class="text-secondary">NIM</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['nim'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-6">
            <small class="text-secondary">Email</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['email_address'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-6">
            <small class="text-secondary">Nomor Telepon</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['phone_number'] ?? '-') ?>
            </div>
        </div>

    </div>
</div>

<!-- Claimed Item -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Claimed Item</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <small class="text-secondary">Item ID</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['item_id'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Nama Barang</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['item_name'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Kategori</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['category_name'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Tanggal Ditemukan</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['found_date'] ?? '-') ?>
            </div>
        </div>

        <div class="col-md-4">
            <small class="text-secondary">Status Barang</small>
            <div class="fw-semibold">
                <?= htmlspecialchars($claim['item_status'] ?? '-') ?>
            </div>
        </div>

        <div class="col-12">
            <small class="text-secondary">Deskripsi Barang</small>
            <div>
                <?= htmlspecialchars($claim['item_description'] ?? '-') ?>
            </div>
        </div>

    </div>
</div>

<?php if ($claim['claim_method'] == 'Online'): ?>

    <!-- Ownership Evidence -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">Ownership Evidence</h5>

        <div class="mb-3">
            <small class="text-secondary d-block mb-2">
                Evidence Photo
            </small>

            <?php if (!empty($claim['evidence_photo'])): ?>
                <img
                    src="<?= htmlspecialchars($claim['evidence_photo']) ?>"
                    alt="Foto bukti kepemilikan"
                    class="img-fluid rounded"
                    style="max-height: 250px;"
                >
            <?php else: ?>
                <p class="text-secondary mb-0">
                    Tidak ada foto bukti yang diunggah.
                </p>
            <?php endif; ?>
        </div>

        <div>
            <small class="text-secondary d-block mb-2">
                Evidence Description
            </small>

            <div class="p-3 bg-light rounded">
                <?= !empty($claim['evidence_description'])
                    ? nl2br(htmlspecialchars($claim['evidence_description']))
                    : 'Tidak ada deskripsi bukti.' ?>
            </div>
        </div>

    </div>

    <!-- Claim History -->
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">Claim History</h5>

        <?php if (count($reviewHistory) > 0): ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Review ID</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Staff ID</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($reviewHistory as $review): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($review['review_id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($review['review_date']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($review['staff_id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($review['result']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <p class="text-secondary mb-0">
                Belum ada riwayat pemeriksaan.
            </p>

        <?php endif; ?>

    </div>

<?php endif; ?>

<!-- Pickup Information -->
<div class="content-card mb-4">

    <h5 class="fw-bold mb-3">Pickup Information</h5>

    <small class="text-secondary">Tanggal Pengambilan</small>

    <div class="fw-semibold">
        <?= htmlspecialchars($claim['pickup_date'] ?? '-') ?>
    </div>

</div>

<?php include '../layout/footer.php'; ?>
