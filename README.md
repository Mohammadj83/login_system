# نظام تسجيل الدخول مع قاعدة بيانات MySQL

نظام متكامل لتسجيل الدخول والتسجيل مع لوحة تحكم شاملة، مرتبط بقاعدة بيانات MySQL.

## المميزات 🎉

✅ تسجيل حساب جديد   
✅ تسجيل دخول آمن   
✅ لوحة تحكم شاملة   
✅ تحديث الملف الشخصي   
✅ تغيير كلمة المرور   
✅ حذف الحساب   
✅ تشفير كلمات المرور بـ Bcrypt   
✅ واجهة ثنائية اللغة (عربي/إنجليزي)   
✅ تصميم responsive   
✅ جلسات آمنة   

## متطلبات التشغيل 💻

- PHP 7.0 أو أحدث
- MySQL 5.7 أو أحدث
- خادم ويب (Apache أو Nginx)

## خطوات التثبيت 🚀

### 1. إنشاء قاعدة البيانات

```bash
mysql -u root -p < database.sql
```

أو من خلال phpMyAdmin:
1. افتح phpMyAdmin
2. انسخ محتوى ملف `database.sql`
3. الصقه في نافذة SQL وتنفيذ الاستعلام

### 2. تعديل ملف الاتصال

افتح ملف `config.php` وعدّل البيانات التالية:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'login_system');
```

### 3. نسخ الملفات

انسخ جميع الملفات إلى مجلد المشروع على الخادم:

```
/your-project/
├── config.php
├── protect.php
├── database.sql
├── index.html
├── login.html
├── register.html
├── dashboard.php
├── style.css
├── style-dashboard.css
├── script-login.js
├── script-register.js
├── script-dashboard.js
└── api/
    ├── login.php
    ├── register.php
    ├── logout.php
    ├── me.php
    ├── update-profile.php
    ├── change-password.php
    └── delete-account.php
```

## الاستخدام 📖

### الصفحة الرئيسية
```
http://localhost/your-project/
```

### التسجيل
```
http://localhost/your-project/register.html
```

### تسجيل الدخول
```
http://localhost/your-project/login.html
```

### لوحة التحكم
```
http://localhost/your-project/dashboard.php
```

## هيكل قاعدة البيانات 🗄️

### جدول Users
| الحقل | النوع | الوصف |
|------|-------|-------|
| id | INT | معرّف فريد للمستخدم |
| name | VARCHAR(100) | اسم المستخدم |
| email | VARCHAR(100) | البريد الإلكتروني |
| password | VARCHAR(255) | كلمة المرور المشّفرة |
| created_at | TIMESTAMP | تاريخ الإنشاء |
| updated_at | TIMESTAMP | تاريخ التحديث |

### جدول User Profiles
| الحقل | النوع | الوصف |
|------|-------|-------|
| id | INT | معرّف فريد |
| user_id | INT | معرّف المستخدم |
| phone | VARCHAR(20) | رقم الجوال |
| address | VARCHAR(255) | العنوان |
| city | VARCHAR(100) | المدينة |
| bio | TEXT | نبذة شخصية |
| avatar | VARCHAR(255) | صورة الملف الشخصي |
| created_at | TIMESTAMP | تاريخ الإنشاء |
| updated_at | TIMESTAMP | تاريخ التحديث |

## API و Endpoints 🔌

### POST `/api/register.php`
إنشاء حساب جديد

**المتغيرات:**
```json
{
  "name": "أحمد محمد",
  "email": "ahmed@example.com",
  "password": "SecurePassword123",
  "confirmPassword": "SecurePassword123"
}
```

### POST `/api/login.php`
تسجيل الدخول

**المتغيرات:**
```json
{
  "email": "ahmed@example.com",
  "password": "SecurePassword123",
  "rememberMe": true
}
```

### GET `/api/me.php`
الحصول على بيانات المستخدم الحالي (يتطلب جلسة نشطة)

### POST `/api/logout.php`
تسجيل الخروج

### POST `/api/update-profile.php`
تحديث الملف الشخصي

**المتغيرات:**
```json
{
  "phone": "+966512345678",
  "address": "الرياض",
  "city": "المملكة العربية السعودية",
  "bio": "نبذة شخصية"
}
```

### POST `/api/change-password.php`
تغيير كلمة المرور

**المتغيرات:**
```json
{
  "currentPassword": "OldPassword123",
  "newPassword": "NewPassword123"
}
```

### POST `/api/delete-account.php`
حذف الحساب

**المتغيرات:**
```json
{
  "password": "password123"
}
```

## أمان النظام 🔒

- ✅ تشفير كلمات المرور بـ Bcrypt (PASSWORD_BCRYPT)
- ✅ التحقق من صحة البيانات على الخادم والعميل
- ✅ جلسات آمنة باستخدام Session
- ✅ حماية CSRF (يمكن إضافتها إذا لزم الأمر)
- ✅ استخدام Prepared Statements لمنع SQL Injection
- ✅ تعطيل عرض كلمات المرور في النتائج

## استكشاف الأخطاء 🐛

### خطأ "الاتصال بقاعدة البيانات"
- تأكد من تشغيل خادم MySQL
- تحقق من بيانات الاتصال في `config.php`
- تأكد من إنشاء قاعدة البيانات

### خطأ "رسالة خطأ JSON"
- تأكد من أن ملفات PHP موجودة في المجلد `api`
- تحقق من صلاحيات الملفات
- تأكد من تشغيل خادم PHP

### المستخدم لا يستطيع تسجيل الدخول
- تأكد من صحة البريد وكلمة المرور
- تحقق من وجود المستخدم في قاعدة البيانات
- امسح cookies وحاول مجدداً

## التطوير المستقبلي 🔮

- [ ] إضافة مصادقة Two-Factor (2FA)
- [ ] إضافة تحديثات البريد الإلكتروني
- [ ] إضافة صور ملف شخصي
- [ ] إضافة سجل النشاط
- [ ] إضافة إشعارات
- [ ] إضافة نظام الأدوار (Roles)

## الترخيص 📄

هذا المشروع متاح للاستخدام الحر.

## التواصل 📧

للمزيد من المساعدة والدعم، يرجى التواصل معنا.

---

تم إنشاء هذا النظام بكل ❤️
