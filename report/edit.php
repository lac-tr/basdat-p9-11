<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

$pageTitle = "Edit Laporan";
$activePage = "report";

$error = "";

// Ambil ID laporan
$reportID = $_GET['id'] ?? $_POST['report_id'] ?? '';

if (empty($reportID)) {
    die("ID laporan tidak ditemukan!");
}

// Ambil data laporan
$query = "
    SELECT *
    FROM found_report
    WHERE report_id = $1
";

$result = pg_query_params($conn, $query, [$reportID]);

if (!$result || pg_num_rows($result) == 0) {
    die("Data laporan tidak ditemukan!");
}

$report = pg_fetch_assoc($result);

// Ambil data lokasi
$locations = pg_query($conn, "
    SELECT location_id, location_name, building
    FROM location
    ORDER BY location_name
");

// Ambil data staff
$staffs = pg_query($conn, "
    SELECT staff_id, user_id
    FROM staff
    ORDER BY staff_id
");

// Ambil barang yang belum punya laporan, (include yang lagi diedit)
$items = pg_query_params($conn, "
    SELECT i.item_id, i.item_name
    FROM item i
    WHERE NOT EXISTS (
        SELECT 1
        FROM found_report fr
        WHERE fr.item_id = i.item_id
          AND fr.report_id <> $1
    )
    ORDER BY i.item_name
", [$reportID]);

if (!$locations || !$staffs || !$items) {
    die("Gagal mengambil data referensi: " . pg_last_error($conn));
}

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $finderName = trim($_POST['finder_name']);
    $reportDate = $_POST['report_date'];
    $foundLocation = trim($_POST['found_location']);
    $locationID = $_POST['location_id'];
    $staffID = $_POST['staff_id'];
    $itemID = $_POST['item_id'];

    if (
        empty($finderName) ||
        empty($reportDate) ||
        empty($foundLocation) ||
        empty($locationID) ||
        empty($staffID) ||
        empty($itemID)
    ) {
        $error = "Semua field wajib harus diisi!";
    } else {

        $updateQuery = "
            UPDATE found_report
            SET finder_name = $1,
                report_date = $2,
                found_location = $3,
                location_id = $4,
                staff_id = $5,
                item_id = $6
            WHERE report_id = $7
        ";

        $updateResult = pg_query_params($conn, $updateQuery, [
            $finderName,
            $reportDate,
            $foundLocation,
            $locationID,
            $staffID,
            $itemID,
            $reportID
        ]);

        if ($updateResult) {
            $_SESSION['flash_message'] = 'Laporan berhasil diperbarui!';
            $_SESSION['flash_type'] = 'success';
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui laporan: " . pg_last_error($conn);
        }
    }

    // Mempertahankan input jika validasi gagal
    $report['finder_name'] = $finderName;
    $report['report_date'] = $reportDate;
    $report['found_location'] = $foundLocation;
    $report['location_id'] = $locationID;
    $report['staff_id'] = $staffID;
    $report['item_id'] = $itemID;
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Edit Laporan</h4>
    <p class="text-secondary">
        Perbarui informasi laporan barang temuan.
    </p>
</div>

<!-- Form -->
<div class="content-card">

    <h5 class="fw-bold mb-4">Informasi Laporan</h5>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- Report ID -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                ID Laporan
            </label>

            <input type="text"
                   class="form-control"
                   value="<?= htmlspecialchars($report['report_id']) ?>"
                   readonly>

            <input type="hidden"
                   name="report_id"
                   value="<?= htmlspecialchars($report['report_id']) ?>">
        </div>

        <!-- Finder Name -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nama Penemu
            </label>

            <input type="text"
                   name="finder_name"
                   class="form-control"
                   maxlength="100"
                   value="<?= htmlspecialchars($report['finder_name']) ?>"
                   required>
        </div>

        <!-- Report Date -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Tanggal Laporan
            </label>

            <input type="date"
                   name="report_date"
                   class="form-control"
                   value="<?= htmlspecialchars($report['report_date']) ?>"
                   required>
        </div>

        <!-- Found Location -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Detail Lokasi Penemuan
            </label>

            <input type="text"
                   name="found_location"
                   class="form-control"
                   maxlength="150"
                   value="<?= htmlspecialchars($report['found_location']) ?>"
                   required>
        </div>

        <!-- Location -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Lokasi Kampus
            </label>

            <select name="location_id"
                    class="form-select"
                    required>

                <?php while ($location = pg_fetch_assoc($locations)): ?>

                    <option
                        value="<?= htmlspecialchars($location['location_id']) ?>"
                        <?= ($report['location_id'] == $location['location_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($location['location_name']) ?>
                        - <?= htmlspecialchars($location['building']) ?>

                    </option>

                <?php endwhile; ?>

            </select>
        </div>

        <!-- Staff -->
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Petugas
            </label>

            <select name="staff_id"
                    class="form-select"
                    required>

                <?php while ($staff = pg_fetch_assoc($staffs)): ?>

                    <option
                        value="<?= htmlspecialchars($staff['staff_id']) ?>"
                        <?= ($report['staff_id'] == $staff['staff_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($staff['staff_id']) ?>
                        (<?= htmlspecialchars($staff['user_id']) ?>)

                    </option>

                <?php endwhile; ?>

            </select>
        </div>

        <!-- Item -->
        <div class="mb-4">
            <label class="form-label fw-semibold">
                Barang
            </label>

            <select name="item_id"
                    class="form-select"
                    required>

                <?php while ($item = pg_fetch_assoc($items)): ?>

                    <option
                        value="<?= htmlspecialchars($item['item_id']) ?>"
                        <?= ($report['item_id'] == $item['item_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($item['item_name']) ?>
                        (<?= htmlspecialchars($item['item_id']) ?>)

                    </option>

                <?php endwhile; ?>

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
