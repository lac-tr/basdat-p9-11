<?php 
$host = 'localhost'; 
$dbname = "lost_found";
$user = 'postgres'; 
$password = 'YOUR_PASSWORD';

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password"); 

if (!$conn) { 
die("Koneksi gagal: " . pg_last_error()); 
} 

// Set search_path ke lab_simple 
//pg_query($conn, "SET search_path TO lab_simple"); 
?> 
