<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../config.php';
require_once '../protect.php';

// التحقق من تسجيل الدخول
requireLogin();

$currentUser = getCurrentUser();

// الحصول على بيانات المستخدم من قاعدة البيانات
$stmt = $mysqli->prepare('SELECT u.*, 
                                  COALESCE(p.phone, "") as phone,
                                  COALESCE(p.address, "") as address,
                                  COALESCE(p.city, "") as city,
                                  COALESCE(p.bio, "") as bio,
                                  COALESCE(p.avatar, "") as avatar
                           FROM users u 
                           LEFT JOIN user_profiles p ON u.id = p.user_id 
                           WHERE u.id = ?');
if (!$stmt) {
    handleDatabaseError($mysqli->error);
}

$stmt->bind_param('i', $currentUser['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'المستخدم غير موجود']);
    die();
}

// إزالة كلمة المرور من النتيجة
unset($user['password']);

echo json_encode([
    'success' => true,
    'user' => $user
]);
?>
