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

$email = sanitizeInput($input['email'] ?? '');
$password = $input['password'] ?? '';
$rememberMe = $input['rememberMe'] ?? false;

// التحقق من صحة البيانات
$errors = [];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'البريد الإلكتروني غير صحيح';
}

if (strlen($password) < 6) {
    $errors['password'] = 'كلمة المرور غير صحيحة';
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

// البحث عن المستخدم
$stmt = $mysqli->prepare('SELECT id, name, email, password FROM users WHERE email = ?');
if (!$stmt) {
    handleDatabaseError($mysqli->error);
}

$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
        'errors' => ['email' => 'المستخدم غير موجود']
    ]);
    die();
}

$user = $result->fetch_assoc();
$stmt->close();

// التحقق من كلمة المرور
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة',
        'errors' => ['password' => 'كلمة المرور غير صحيحة']
    ]);
    die();
}

// تعيين الجلسة
$_SESSION['user_id'] = $user['id'];
$_SESSION['email'] = $user['email'];
$_SESSION['name'] = $user['name'];

// تعيين رمز CSRF
generateCsrfToken();

// إذا كان "تذكرني" مختار، سنستخدم cookie
if ($rememberMe) {
    setcookie('remember_email', $email, time() + (30 * 24 * 60 * 60), '/', '', false, true);
}

echo json_encode([
    'success' => true,
    'message' => 'تم تسجيل الدخول بنجاح',
    'user' => [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email']
    ],
    'csrf_token' => $_SESSION['csrf_token'],
    'redirect' => 'dashboard.php'
]);
?>
