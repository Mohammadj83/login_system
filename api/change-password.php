<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config.php';
require_once '../protect.php';

// التحقق من تسجيل الدخول
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    die();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    die();
}

$currentPassword = $input['currentPassword'] ?? '';
$newPassword = $input['newPassword'] ?? '';

// التحقق من طول كلمة المرور الجديدة
if (strlen($newPassword) < 8) {
    echo json_encode([
        'success' => false,
        'message' => 'كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل'
    ]);
    die();
}

$currentUser = getCurrentUser();
$userId = $currentUser['user_id'];

// الحصول على كلمة المرور الحالية
$stmt = $mysqli->prepare('SELECT password FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// التحقق من كلمة المرور الحالية
if (!password_verify($currentPassword, $user['password'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'كلمة المرور الحالية غير صحيحة'
    ]);
    die();
}

// تحديث كلمة المرور
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

$stmt = $mysqli->prepare('UPDATE users SET password = ? WHERE id = ?');
$stmt->bind_param('si', $hashedPassword, $userId);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'تم تغيير كلمة المرور بنجاح'
    ]);
} else {
    http_response_code(500);
    handleDatabaseError($mysqli->error);
}

$stmt->close();
?>
