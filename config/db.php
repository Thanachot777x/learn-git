<?php

require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/notifications.php';

// คำนวณหา BASE_URL อัตโนมัติ (รองรับทั้งโฮสต์จริงที่มี symlink และรันในโฟลเดอร์ย่อย)
if (!defined('BASE_URL')) {
    $raw_dir    = dirname(__DIR__);
    $raw_root   = $_SERVER['DOCUMENT_ROOT'] ?? '';
    $script_dir = str_replace('\\', '/', realpath($raw_dir) ?: $raw_dir);
    $doc_root   = $raw_root !== '' ? rtrim(str_replace('\\', '/', realpath($raw_root) ?: $raw_root), '/') : '';
    if ($doc_root !== '' && strpos($script_dir, $doc_root) === 0) {
        $base_path = substr($script_dir, strlen($doc_root));
    } else {
        $base_path = '';
    }
    define('BASE_URL', rtrim($base_path, '/'));
}

// ตรวจสอบสภาพแวดล้อม
$server_name = $_SERVER['SERVER_NAME'] ?? '';

$is_local = (
    $server_name === '' ||
    $server_name === 'localhost' ||
    $server_name === '127.0.0.1' ||
    $server_name === '::1' ||
    preg_match('/^192\.168\.\d{1,3}\.\d{1,3}$/', $server_name) ||
    preg_match('/^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $server_name) ||
    preg_match('/^172\.(1[6-9]|2\d|3[0-1])\.\d{1,3}\.\d{1,3}$/', $server_name) ||
    preg_match('/\.ngrok-free\.(app|dev)$/', $server_name) ||
    preg_match('/\.ngrok\.io$/', $server_name)
);

if ($is_local) {
    // ตั้งค่าสำหรับเครื่อง
    // ใช้ Environment 
  
    $host     = getenv('DB_HOST') ?: "127.0.0.1";
    $dbname   = getenv('DB_NAME') ?: "it_support";
    $username = getenv('DB_USER') ?: "root";
    $password = getenv('DB_PASS') ?: "";
} else {
    // ----------------------------------------------------
    // ตั้งค่าสำหรับบน  (InfinityFree / Web Server)
  
    // ----------------------------------------------------
    $host     = getenv('DB_HOST') ?: "sql211.infinityfree.com";
    $dbname   = getenv('DB_NAME') ?: "if0_42458402_it_supportdb";
    $username = getenv('DB_USER') ?: "if0_42458402";
    $password = getenv('DB_PASS') ?: ""; 
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ตรวจสอบและสร้างตาราง notifications หากยังไม่มี
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `notifications` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `user_id` int(11) NOT NULL,
          `ticket_id` int(11) DEFAULT NULL,
          `title` varchar(200) NOT NULL,
          `message` text NOT NULL,
          `link` varchar(255) DEFAULT NULL,
          `is_read` tinyint(1) NOT NULL DEFAULT 0,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `user_id` (`user_id`),
          KEY `is_read` (`is_read`),
          CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ");
} catch (PDOException $e) {
    if ($is_local) {
        // หากเป็น Localhost แล้วยังไม่มีฐานข้อมูล ให้ระบบสร้าง DB และนำเข้า schema ให้อัตโนมัติทันที
        try {
            $pdo_init = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
            $pdo_init->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // เช็คว่าตารางยังไม่ได้ถูกสร้างหรือไม่
            $table_check = $pdo->query("SHOW TABLES LIKE 'users'")->fetch();
            if (!$table_check) {
                $sql_file = __DIR__ . '/../database/schema.sql';
                if (file_exists($sql_file)) {
                    $sql = file_get_contents($sql_file);
                    $pdo->exec($sql);
                }
            }
        } catch (PDOException $ex) {
            die("เชื่อมต่อและสร้างฐานข้อมูลไม่สำเร็จ: " . $ex->getMessage() . "<br><small>กรุณาเปิดบริการ MySQL ใน XAMPP Control Panel</small>");
        }
    } else {
        die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $e->getMessage());
    }
}
