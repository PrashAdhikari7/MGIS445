<?php
// Database configuration
$host = 'studb-2.scb.rit.edu';
$db   = '2255_MGIS445_01';
$user = 'pa8672';
$pass = 'ceyyldsw8788CFDJ';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p>✅ Database Connection Successful!</p>";
} catch (PDOException $e) {
    echo "<p>❌ Connection failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    $pdo = null;
}
?>