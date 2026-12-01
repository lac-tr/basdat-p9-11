<?php
require_once '../config/db.php';

$pageTitle = "Tambah Laporan";
$activePage = "report";

$error = "";

// Mengambil daftar lokasi
$locations = pg_query($conn, "
    SELECT location_id, location_name, building
    FROM location
    ORDER BY location_name
");

// Mengambil daftar staff
$staffs = pg_query($conn, "
    SELECT staff_id, user_id
    FROM staff
    ORDER BY staff_id
");

// Mengambil barang yang belum memiliki laporan
$items = pg_query($conn, "
    SELECT i.item_id, i.item_name
    FROM item i
    WHERE NOT EXISTS (
        SELECT 1
        FROM found_report fr
        WHERE fr.item_id = i.item_id
    )
    ORDER BY i.item_name
");

if (!$locations || !$staffs || !$items) {
    die("Gagal mengambil data referensi: " . pg_last_error($conn));
}

// Proses penyimpanan laporan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reportID = trim($_POST['report_id']);
    $finderName = trim($_POST['finder_name']);
    $reportDate = $_POST['report_date'];
    $foundLocation = trim($_POST['found_location']);
    $locationID = $_POST['location_id'];
    $staffID = $_POST['staff_id'];
    $itemID = $_POST['item_id'];

    if (
        empty($reportID) ||
        empty($finderName) ||
        empty($reportDate) ||
        empty($foundLocation) ||
        empty($locationID) ||
        empty($staffID) ||
        empty($itemID)
    ) {
        $error = "Semua field wajib harus diisi!";
    } else {

        $query = "
            INSERT INTO found_report
            (
                report_id,
                finder_name,
                report_date,
                found_location,
                location_id,
                staff_id,
                item_id
            )
            VALUES ($1, $2, $3, $4, $5, $6, $7)
        ";

        $result = pg_query_params($conn, $query, [
            $reportID,
            $finderName,
            $reportDate,
            $foundLocation,
            $locationID,
            $staffID,
            $itemID
        ]);

        if ($result) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menambahkan laporan: " . pg_last_error($conn);
        }
    }
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Tambah Laporan</h4>
    <p class="text-secondary">
        Masukkan informasi laporan barang temuan.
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
                   name="report_id"
                   class="form-control"
                   maxlength="10"
                   placeholder="Contoh: R006"
                   value="<?= htmlspecialchars($_POST['report_id'] ?? '') ?>"
                   required>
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
                   placeholder="Masukkan nama penemu"
                   value="<?= htmlspecialchars($_POST['finder_name'] ?? '') ?>"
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
                   value="<?= htmlspecialchars($_POST['report_date'] ?? date('Y-m-d')) ?>"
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
                   placeholder="Contoh: Depan ruang kelas"
                   value="<?= htmlspecialchars($_POST['found_location'] ?? '') ?>"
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

                <option value="">Pilih lokasi</option>

                <?php while ($location = pg_fetch_assoc($locations)): ?>

                    <option
                        value="<?= htmlspecialchars($location['location_id']) ?>"
                        <?= (($_POST['location_id'] ?? '') == $location['location_id']) ? 'selected' : '' ?>>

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

                <option value="">Pilih petugas</option>

                <?php while ($staff = pg_fetch_assoc($staffs)): ?>

                    <option
                        value="<?= htmlspecialchars($staff['staff_id']) ?>"
                        <?= (($_POST['staff_id'] ?? '') == $staff['staff_id']) ? 'selected' : '' ?>>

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

                <option value="">Pilih barang</option>

                <?php while ($item = pg_fetch_assoc($items)): ?>

                    <option
                        value="<?= htmlspecialchars($item['item_id']) ?>"
                        <?= (($_POST['item_id'] ?? '') == $item['item_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($item['item_name']) ?>
                        (<?= htmlspecialchars($item['item_id']) ?>)

                    </option>

                <?php endwhile; ?>

            </select>
        </div>

        <!-- Buttons -->
        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Laporan
            </button>

            <a href="index.php" class="btn btn-light border">
                Batal
            </a>

        </div>

    </form>
</div>

<?php include '../layout/footer.php'; ?>
