<?php
require_once '../config/db.php';

// Memastikan permintaan menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$itemID = $_POST['item_id'] ?? '';

if (empty($itemID)) {
    die("ID barang tidak ditemukan!");
}

// Menghapus data berdasarkan ID
$query = "
    DELETE FROM item
    WHERE item_id = $1
";

$result = pg_query_params($conn, $query, [$itemID]);

if ($result) {
    header("Location: index.php");
    exit;
} else {
    die(
        "Gagal menghapus barang. "
        . htmlspecialchars(pg_last_error($conn))
        . "<br><br><a href='index.php'>Kembali ke daftar barang</a>"
    );
}
?>
