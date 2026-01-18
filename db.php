<?php
date_default_timezone_set('Asia/Bangkok'); // <--- เพิ่มบรรทัดนี้ครับ (ตั้งเวลาเป็นประเทศไทย)

$host = 'localhost';
$dbname = 'online_store_db';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่ได้: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
