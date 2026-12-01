<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$itemID = $_POST['item_id'] ?? '';

if (empty($itemID)) {
    die("ID barang tidak ditemukan!");
}

// Mulai transaction
pg_query($conn, "BEGIN");

// Ambil ID laporan yang terkait dengan barang
$query = "
    SELECT report_id
    FROM found_report
    WHERE item_id = $1
";

$result = pg_query_params($conn, $query, [$itemID]);

if (!$result) {
    pg_query($conn, "ROLLBACK");

    $_SESSION['flash_message'] = 'Gagal mengambil data laporan terkait.';
    $_SESSION['flash_type'] = 'danger';

    die("Gagal mengambil data laporan.");
}

$report = pg_fetch_assoc($result);

// Hapus laporan jika ada
if ($report) {
    $query = "
        DELETE FROM found_report
        WHERE item_id = $1
    ";

    $result = pg_query_params($conn, $query, [$itemID]);

    if (!$result) {
        pg_query($conn, "ROLLBACK");

        $_SESSION['flash_message'] = 'Gagal menghapus laporan terkait.';
        $_SESSION['flash_type'] = 'danger';

        header("Location: index.php");
        exit;
    }
}

// Hapus barang
$query = "
    DELETE FROM item
    WHERE item_id = $1
";

$result = pg_query_params($conn, $query, [$itemID]);

if (!$result) {
    pg_query($conn, "ROLLBACK");

    $_SESSION['flash_message'] = 'Barang tidak dapat dihapus karena masih memiliki data klaim.';
    $_SESSION['flash_type'] = 'danger';

    header("Location: index.php");
    exit;
}

// Simpan perubahan
$commit = pg_query($conn, "COMMIT");

if ($commit) {
    $_SESSION['flash_message'] = 'Barang dan laporan terkait berhasil dihapus!';
    $_SESSION['flash_type'] = 'success';

    header("Location: index.php");
    exit;
} else {
    pg_query($conn, "ROLLBACK");

    $_SESSION['flash_message'] = 'Gagal menyimpan perubahan penghapusan.';
    $_SESSION['flash_type'] = 'danger';

    header("Location: index.php");
    exit;
}
?>
