<?php
/**
 * ملف مثال لإعدادات البيئة
 * انسخ هذا الملف إلى config.php وعدّل القيم حسب احتياجاتك
 */

// بيانات الاتصال بقاعدة البيانات
define('DB_HOST', 'localhost');      // اسم مضيف قاعدة البيانات
define('DB_USER', 'root');           // اسم المستخدم
define('DB_PASS', '');               // كلمة المرور (فارغة افتراضياً في localhost)
define('DB_NAME', 'login_system');   // اسم قاعدة البيانات

// المسار الأساسي للتطبيق
define('APP_URL', 'http://localhost/your-project');

// إعدادات الجلسة
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
session_start();
