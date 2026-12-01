<?php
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
        die("Gagal menghapus laporan terkait.");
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

    die(
        "Gagal menghapus barang. Barang mungkin masih memiliki data klaim."
        . "<br><br><a href='index.php'>Kembali ke daftar barang</a>"
    );
}

// Simpan perubahan
pg_query($conn, "COMMIT");

header("Location: index.php");
exit;
?>
