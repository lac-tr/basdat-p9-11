<!-- <?php
require_once 'config/db.php';

echo "Koneksi database berhasil!";
?> -->


<?php
require_once 'config/db.php';

// Mengecek database aktif
$result = pg_query($conn, "
    SELECT current_database() AS database_name,
           current_schema() AS schema_name
");

$data = pg_fetch_assoc($result);

echo "<h3>Informasi Database</h3>";
echo "Database: " . $data['database_name'] . "<br>";
echo "Schema: " . $data['schema_name'] . "<br>";

// Menampilkan seluruh tabel
$result = pg_query($conn, "
    SELECT table_schema, table_name
    FROM information_schema.tables
    WHERE table_type = 'BASE TABLE'
      AND table_schema NOT IN ('pg_catalog', 'information_schema')
    ORDER BY table_schema, table_name
");

echo "<h3>Daftar Tabel</h3>";

while ($row = pg_fetch_assoc($result)) {
    echo $row['table_schema'] . "." . $row['table_name'] . "<br>";
}
?>
