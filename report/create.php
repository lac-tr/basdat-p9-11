<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

$pageTitle = "Tambah Laporan";
$activePage = "report";

$error = "";

// Ambil daftar kategori
$categories = pg_query($conn, "
    SELECT category_id, category_name
    FROM category
    ORDER BY category_name
");

// Ambil daftar lokasi
$locations = pg_query($conn, "
    SELECT location_id, location_name, building
    FROM location
    ORDER BY location_name
");

// Ambil daftar staff
$staffs = pg_query($conn, "
    SELECT staff_id, user_id
    FROM staff
    ORDER BY staff_id
");

if (!$categories || !$locations || !$staffs) {
    die("Gagal mengambil data referensi: " . pg_last_error($conn));
}

// Proses tambah barang dan laporan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Informasi barang
    $itemID = trim($_POST['item_id']);
    $itemName = trim($_POST['item_name']);
    $categoryID = $_POST['category_id'];
    $foundDate = $_POST['found_date'];
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    // Informasi laporan
    $reportID = trim($_POST['report_id']);
    $finderName = trim($_POST['finder_name']);
    $reportDate = $_POST['report_date'];
    $foundLocation = trim($_POST['found_location']);
    $locationID = $_POST['location_id'];
    $staffID = $_POST['staff_id'];

    // Validasi
    if (
        empty($itemID) ||
        empty($itemName) ||
        empty($categoryID) ||
        empty($foundDate) ||
        empty($status) ||
        empty($reportID) ||
        empty($finderName) ||
        empty($reportDate) ||
        empty($foundLocation) ||
        empty($locationID) ||
        empty($staffID)
    ) {
        $error = "Semua field wajib harus diisi!";
    } else {

        // Mulai transaksi
        $begin = pg_query($conn, "BEGIN");

        if (!$begin) {
            $error = "Gagal memulai transaksi: " . pg_last_error($conn);
        } else {

            // 1. Simpan informasi barang
            $itemQuery = "
                INSERT INTO item
                (
                    item_id,
                    item_name,
                    found_date,
                    description,
                    status,
                    category_id
                )
                VALUES ($1, $2, $3, $4, $5, $6)
            ";

            $itemResult = pg_query_params($conn, $itemQuery, [
                $itemID,
                $itemName,
                $foundDate,
                $description,
                $status,
                $categoryID
            ]);

            if (!$itemResult) {

                $error = "Gagal menambahkan barang: " . pg_last_error($conn);
                pg_query($conn, "ROLLBACK");

            } else {

                // 2. Simpan informasi laporan
                $reportQuery = "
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

                $reportResult = pg_query_params($conn, $reportQuery, [
                    $reportID,
                    $finderName,
                    $reportDate,
                    $foundLocation,
                    $locationID,
                    $staffID,
                    $itemID
                ]);

                if (!$reportResult) {

                    $error = "Gagal menambahkan laporan: " . pg_last_error($conn);
                    pg_query($conn, "ROLLBACK");

                } else {

                    // 3. Simpan transaksi
                    $commit = pg_query($conn, "COMMIT");

                    if ($commit) {
                        $_SESSION['flash_message'] = 'Barang dan laporan penemuan berhasil ditambahkan!';
                        $_SESSION['flash_type'] = 'success';
                        
                        header("Location: index.php");
                        exit;
                    } else {
                        $error = "Gagal menyimpan transaksi: " . pg_last_error($conn);
                        pg_query($conn, "ROLLBACK");
                    }
                }
            }
        }
    }
}

include '../layout/header.php';
?>

<!-- Page Heading -->
<div class="mb-4">
    <h4 class="fw-bold">Tambah Laporan Penemuan</h4>
    <p class="text-secondary">
        Masukkan informasi barang temuan beserta laporan penemuannya.
    </p>
</div>

<div class="content-card">

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- A. INFORMASI BARANG -->
        <h5 class="fw-bold mb-4">A. Informasi Barang</h5>

        <!-- Item ID -->
        <div class="mb-3">
            <label class="form-label fw-semibold">ID Barang</label>
            <input type="text"
                   name="item_id"
                   class="form-control"
                   maxlength="10"
                   placeholder="Contoh: I009"
                   value="<?= htmlspecialchars($_POST['item_id'] ?? '') ?>"
                   required>
        </div>

        <!-- Item Name -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Barang</label>
            <input type="text"
                   name="item_name"
                   class="form-control"
                   maxlength="100"
                   placeholder="Masukkan nama barang"
                   value="<?= htmlspecialchars($_POST['item_name'] ?? '') ?>"
                   required>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="category_id" class="form-select" required>
                <option value="">Pilih kategori</option>

                <?php while ($category = pg_fetch_assoc($categories)): ?>
                    <option
                        value="<?= htmlspecialchars($category['category_id']) ?>"
                        <?= (($_POST['category_id'] ?? '') == $category['category_id']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <!-- Found Date -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Ditemukan</label>
            <input type="date"
                   name="found_date"
                   class="form-control"
                   value="<?= htmlspecialchars($_POST['found_date'] ?? '') ?>"
                   required>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description"
                      class="form-control"
                      rows="3"
                      placeholder="Deskripsikan barang yang ditemukan"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="form-label fw-semibold">Status Barang</label>
            <select name="status" class="form-select" required>
                <option value="">Pilih status</option>

                <option value="Found"
                    <?= (($_POST['status'] ?? 'Found') == 'Found') ? 'selected' : '' ?>>
                    Found
                </option>

                <option value="Claimed"
                    <?= (($_POST['status'] ?? '') == 'Claimed') ? 'selected' : '' ?>>
                    Claimed
                </option>
            </select>
        </div>

        <hr class="my-4">

        <!-- B. INFORMASI LAPORAN -->
        <h5 class="fw-bold mb-4">B. Informasi Laporan Penemuan</h5>

        <!-- Report ID -->
        <div class="mb-3">
            <label class="form-label fw-semibold">ID Laporan</label>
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
            <label class="form-label fw-semibold">Nama Penemu</label>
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
            <label class="form-label fw-semibold">Tanggal Laporan</label>
            <input type="date"
                   name="report_date"
                   class="form-control"
                   value="<?= htmlspecialchars($_POST['report_date'] ?? date('Y-m-d')) ?>"
                   required>
        </div>

        <!-- Found Location -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Lokasi Penemuan</label>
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
            <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
            <select name="location_id" class="form-select" required>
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
        <div class="mb-4">
            <label class="form-label fw-semibold">Petugas</label>
            <select name="staff_id" class="form-select" required>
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