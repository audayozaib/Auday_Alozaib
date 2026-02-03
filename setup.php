<?php
// ===================================================================
// هذي الصفحة لانشاء جداول قاعدة البيانات بعد الانشاء يجب حذفها لكي لا يتم التلاعب بالموقع الخاص بك من خلالها 
// ===================================================================

// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config/database.php';

 $sql = "
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

try {

    $pdo->exec($sql);
    
    // عرض رسالة نجاح
    echo "<h1>نجاح!</h1>";
    echo "<p>تم إنشاء جدول 'users' بنجاح في قاعدة البيانات.</p>";
    echo "<p><strong>مهم جداً:</strong> قم بحذف هذا الملف (setup.php) من مشروعك فوراً.</p>";

} catch (PDOException $e) {
    // في حالة حدوث خطأ، عرض رسالة مفصلة
    die("<h1>خطأ!</h1><p>فشل إنشاء الجدول: " . $e->getMessage() . "</p>");
}
?>
