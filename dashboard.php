<?php
require_once 'protect.php';

// التحقق من تسجيل الدخول
requireLogin();

$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style-dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>لوحة التحكم</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="nav-item active" data-page="home">
                    <span class="icon">🏠</span>
                    <span>الرئيسية</span>
                </a>
                <a href="#" class="nav-item" data-page="profile">
                    <span class="icon">👤</span>
                    <span>الملف الشخصي</span>
                </a>
                <a href="#" class="nav-item" data-page="settings">
                    <span class="icon">⚙️</span>
                    <span>الإعدادات</span>
                </a>
                <a href="#" class="nav-item" data-page="logout">
                    <span class="icon">🚪</span>
                    <span>تسجيل الخروج</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="header-left">
                    <h1 id="pageTitle">مرحباً بك</h1>
                </div>
                <div class="header-right">
                    <div class="user-info">
                        <span id="userName"><?php echo htmlspecialchars($currentUser['name']); ?></span>
                        <div class="user-avatar"><?php echo substr($currentUser['name'], 0, 1); ?></div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="content-area">
                <!-- Home Page -->
                <section id="home-page" class="page active">
                    <div class="welcome-card">
                        <div class="welcome-icon">👋</div>
                        <h2>مرحباً <span id="welcomeName"><?php echo htmlspecialchars($currentUser['name']); ?></span></h2>
                        <p>أهلاً وسهلاً في لوحة التحكم الخاصة بك</p>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">📧</div>
                            <div class="stat-content">
                                <h3>البريد الإلكتروني</h3>
                                <p id="emailDisplay"><?php echo htmlspecialchars($currentUser['email']); ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">📅</div>
                            <div class="stat-content">
                                <h3>تاريخ الانضمام</h3>
                                <p id="joinDate">جاري التحميل...</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">✅</div>
                            <div class="stat-content">
                                <h3>حالة الحساب</h3>
                                <p>نشط</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-section">
                        <h3>معلومات الحساب</h3>
                        <div id="userInfoContainer" class="user-info-container">
                            جاري تحميل البيانات...
                        </div>
                    </div>
                </section>

                <!-- Profile Page -->
                <section id="profile-page" class="page">
                    <div class="profile-card">
                        <h2>الملف الشخصي</h2>
                        <form id="profileForm" class="profile-form">
                            <div class="form-group">
                                <label>الاسم الكامل</label>
                                <input type="text" id="profileName" name="name" disabled>
                            </div>

                            <div class="form-group">
                                <label>البريد الإلكتروني</label>
                                <input type="email" id="profileEmail" name="email" disabled>
                            </div>

                            <div class="form-group">
                                <label>رقم الجوال</label>
                                <input type="tel" id="profilePhone" name="phone" placeholder="أدخل رقم الجوال">
                            </div>

                            <div class="form-group">
                                <label>المدينة</label>
                                <input type="text" id="profileCity" name="city" placeholder="أدخل المدينة">
                            </div>

                            <div class="form-group">
                                <label>العنوان</label>
                                <input type="text" id="profileAddress" name="address" placeholder="أدخل العنوان">
                            </div>

                            <div class="form-group">
                                <label>نبذة عنك</label>
                                <textarea id="profileBio" name="bio" placeholder="اكتب نبذة عنك" rows="4"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                        </form>
                    </div>
                </section>

                <!-- Settings Page -->
                <section id="settings-page" class="page">
                    <div class="settings-card">
                        <h2>الإعدادات</h2>
                        
                        <div class="settings-section">
                            <h3>تغيير كلمة المرور</h3>
                            <form id="changePasswordForm" class="settings-form">
                                <div class="form-group">
                                    <label>كلمة المرور الحالية</label>
                                    <input type="password" id="currentPassword" name="currentPassword" required>
                                </div>

                                <div class="form-group">
                                    <label>كلمة المرور الجديدة</label>
                                    <input type="password" id="newPassword" name="newPassword" required>
                                </div>

                                <div class="form-group">
                                    <label>تأكيد كلمة المرور الجديدة</label>
                                    <input type="password" id="confirmNewPassword" name="confirmNewPassword" required>
                                </div>

                                <button type="submit" class="btn btn-primary">تحديث كلمة المرور</button>
                            </form>
                        </div>

                        <div class="settings-section">
                            <h3>خطر</h3>
                            <p>هذه الإجراءات لا يمكن التراجع عنها</p>
                            <button id="deleteAccountBtn" class="btn btn-danger">حذف الحساب</button>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- Message Container -->
    <div id="messageContainer" class="message-container"></div>

    <script src="script-dashboard.js"></script>
</body>
</html>
