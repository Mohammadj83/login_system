<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../config.php';
require_once '../protect.php';

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    die();
}

// الحصول على البيانات
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'بيانات غير صحيحة']);
    die();
}

$name = sanitizeInput($input['name'] ?? '');
$email = sanitizeInput($input['email'] ?? '');
$password = $input['password'] ?? '';
$confirmPassword = $input['confirmPassword'] ?? '';

// التحقق من صحة البيانات
$errors = [];

if (strlen($name) < 3) {
    $errors['name'] = 'الاسم يجب أن يكون 3 أحرف على الأقل';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'البريد الإلكتروني غير صحيح';
}

if (strlen($password) < 8) {
    $errors['password'] = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
}

if ($password !== $confirmPassword) {
    $errors['confirmPassword'] = 'كلمات المرور غير متطابقة';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'بيانات غير صحيحة',
        'errors' => $errors
    ]);
    die();
}

// التحقق من عدم وجود حساب بنفس البريد
$stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'هذا البريد الإلكتروني مسجل بالفعل',
        'errors' => ['email' => 'البريد مستخدم بالفعل']
    ]);
    die();
}

// تشفير كلمة المرور
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// إدراج المستخدم الجديد
$stmt = $mysqli->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
if (!$stmt) {
    handleDatabaseError($mysqli->error);
}

$stmt->bind_param('sss', $name, $email, $hashedPassword);

if ($stmt->execute()) {
    $userId = $mysqli->insert_id;
    
    // إنشاء ملف بيانات شخصية فارغ
    $stmtProfile = $mysqli->prepare('INSERT INTO user_profiles (user_id) VALUES (?)');
    $stmtProfile->bind_param('i', $userId);
    $stmtProfile->execute();
    $stmtProfile->close();
    
    echo json_encode([
        'success' => true,
        'message' => 'تم إنشاء الحساب بنجاح',
        'redirect' => 'login.html'
    ]);
} else {
    http_response_code(500);
    handleDatabaseError($mysqli->error);
}

$stmt->close();
?>
