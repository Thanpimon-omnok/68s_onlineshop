<?php
/**
 * =================================================================================
 * ไฟล์นี้ใช้สำหรับเชื่อมต่อกับฐานข้อมูลของเว็บไซต์
 * 
 * ข้อมูลการเชื่อมต่อ:
 * - Host: localhost (สำหรับเซิร์ฟเวอร์ท้องถิ่น)
 * - Database Name: online_shop
 * - Charset: utf8mb4 (รองรับภาษาไทยและอีโมจิ)
 * =================================================================================
 */

// --- 1. การตั้งค่าการเชื่อมต่อฐานข้อมูล ---
// กรุณาแก้ไขค่าต่อไปนี้ให้ตรงกับเซิร์ฟเวอร์ของคุณ
 $host = 'localhost';
 $dbname = 'online_shop';
 $username = 'root';     // <-- แก้ไขตาม user ของฐานข้อมูลคุณ
 $password = '';         // <-- แก้ไขตาม password ของฐานข้อมูลคุณ
 $charset = 'utf8mb4';

// --- 2. สร้าง DSN (Data Source Name) ---
 $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

// --- 3. ตั้งค่าตัวเลือก (Options) สำหรับ PDO ---
 $options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // ให้ PDO แสดงข้อผิดพลาดเป็น Exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // ให้ fetch() คืนค่าเป็น array แบบ associative
    PDO::ATTR_EMULATE_PREPARES   => false,                  // ปิดการจำลอง prepared statements
];

// --- 4. ทำการเชื่อมต่อฐานข้อมูล ---
try {
    // สร้างออบเจกต์ PDO สำหรับเชื่อมต่อ
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    // หากเชื่อมต่อล้มเหลว ให้หยุดการทำงานและแสดงข้อความผิดพลาด
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

/**
 * =================================================================================
 * ตัวแปร $pdo พร้อมใช้งานแล้ว!
 * 
 * วิธีเรียกใช้งานในไฟล์อื่น:
 * require_once 'config.php';
 * 
 * จากนั้นคุณสามารถใช้ตัวแปร $pdo ในการสั่งคำสั่ง SQL ได้เลย
 * เช่น $stmt = $pdo->prepare("SELECT * FROM users");
 * =================================================================================
 */
?>