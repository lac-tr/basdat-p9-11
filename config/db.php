<?php
require_once __DIR__ . '/db_local.php';

$host = 'localhost';
$dbname = 'lost_found';
$user = 'postgres';
$port = '5432';

$conn = pg_connect( "host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) { 
die("Koneksi gagal: " . pg_last_error()); 
} 

// Set search_path ke lab_simple 
//pg_query($conn, "SET search_path TO lab_simple"); 
?> 
