<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$reportID = $_POST['report_id'] ?? '';

if (empty($reportID)) {
    die("ID laporan tidak ditemukan!");
}

// Mulai transaction
pg_query($conn, "BEGIN");

// Ambil item_id berdasarkan report_id
$query = "
    SELECT item_id
    FROM found_report
    WHERE report_id = $1
";

$result = pg_query_params($conn, $query, [$reportID]);

if (!$result || pg_num_rows($result) == 0) {
    pg_query($conn, "ROLLBACK");
    
    $_SESSION['flash_message'] = 'Laporan tidak ditemukan.';
    $_SESSION['flash_type'] = 'danger';
    
    die("Laporan tidak ditemukan!");
}

$itemID = pg_fetch_result($result, 0, 'item_id');

// Hapus laporan
$query = "
    DELETE FROM found_report
    WHERE report_id = $1
";

$result = pg_query_params($conn, $query, [$reportID]);

if (!$result) {
    pg_query($conn, "ROLLBACK");
    die(
        "Gagal menghapus laporan: "
        . htmlspecialchars(pg_last_error($conn))
        . "<br><br><a href='index.php'>Kembali</a>"
    );
}

// Hapus barang yang terhubung
$query = "
    DELETE FROM item
    WHERE item_id = $1
";

$result = pg_query_params($conn, $query, [$itemID]);

if (!$result) {
    pg_query($conn, "ROLLBACK");

    $_SESSION['flash_message'] = 'Laporan tidak dapat dihapus karena barang masih memiliki data klaim.';
    $_SESSION['flash_type'] = 'danger';

    header("Location: index.php");
    exit;
}

// Jika semuanya berhasil
$commit = pg_query($conn, "COMMIT");

if ($commit) {
    $_SESSION['flash_message'] = 'Laporan dan barang terkait berhasil dihapus!';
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
