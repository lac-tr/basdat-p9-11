<?php
require_once '../config/db.php';

// Memastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$reportID = $_POST['report_id'] ?? '';

if (empty($reportID)) {
    die("ID laporan tidak ditemukan!");
}

// Menghapus laporan berdasarkan ID
$query = "
    DELETE FROM found_report
    WHERE report_id = $1
";

$result = pg_query_params($conn, $query, [$reportID]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die(
        "Gagal menghapus laporan: "
        . htmlspecialchars(pg_last_error($conn))
        . "<br><br><a href='index.php'>Kembali</a>"
    );
}
?>
