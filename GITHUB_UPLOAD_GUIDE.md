# تعليمات رفع المشروع على GitHub

## المتطلبات الأساسية ✅

تأكد من تثبيت:
1. **Git** - [رابط التحميل](https://git-scm.com/download/win)
2. **حساب GitHub** - [https://github.com](https://github.com)

## خطوات الرفع 📤

### الخطوة 1️⃣: تثبيت Git

1. اذهب إلى https://git-scm.com/download/win
2. حمّل الإصدار المناسب (64-bit)
3. قم بتثبيت Git واتبع التعليمات الافتراضية
4. أعد تشغيل الـ Command Prompt أو PowerShell

### الخطوة 2️⃣: تكوين Git

افتح PowerShell وأدخل الأوامر التالية:

```powershell
git config --global user.name "اسمك على GitHub"
git config --global user.email "بريدك@gmail.com"
```

**مثال:**
```powershell
git config --global user.name "Ahmed Mohammed"
git config --global user.email "ahmed@gmail.com"
```

### الخطوة 3️⃣: إنشاء مستودع على GitHub

1. اذهب إلى https://github.com/new
2. ملأ البيانات:
   - **Repository name**: `login_system`
   - **Description**: "نظام تسجيل دخول متقدم مع MySQL Dashboard"
   - **Visibility**: اختر "Public" أو "Private"
3. لا تختر "Initialize this repository with a README" (نحن لدينا واحد بالفعل)
4. انقر على "Create repository"

### الخطوة 4️⃣: رفع المشروع

انسخ الأوامر التي ستظهر لك على الشاشة. يجب أن تكون مشابهة لهذا:

```powershell
cd "C:\Users\m.abualarayes\login_system"

git init
git add .
git commit -m "Initial commit: Login system with MySQL and Dashboard"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/login_system.git
git push -u origin main
```

**ملاحظة:** استبدل `YOUR_USERNAME` باسم حسابك على GitHub

### الخطوة 5️⃣: التحقق

1. اذهب إلى https://github.com/YOUR_USERNAME/login_system
2. تأكد من أن جميع الملفات مرفوعة ✅

## الأوامر المهمة 🔧

```powershell
# عرض حالة المشروع
git status

# إضافة ملفات محددة
git add filename

# إضافة جميع الملفات
git add .

# حفظ التغييرات
git commit -m "رسالة التحديث"

# رفع التغييرات
git push

# سحب التحديثات
git pull

# عرض السجل
git log
```

## استكشاف الأخطاء 🐛

### خطأ: "Authentication failed"
**الحل:**
1. استخدم Personal Access Token بدلاً من كلمة المرور:
   - اذهب إلى Settings → Developer settings → Personal access tokens
   - أنشئ token جديد مع صلاحيات repo
   - استخدم هذا الـ token كبيانات دخول

### خطأ: 'git' is not recognized
**الحل:**
- أعد تثبيت Git من جديد
- اختر "Git from command line and also from 3rd-party software" أثناء التثبيت

### خطأ: "could not read Username"
**الحل:**
```powershell
git config --global user.email "بريدك@gmail.com"
git config --global user.name "اسمك"
```

## نصائح مهمة 💡

✅ قم بـ commit متكرر مع رسائل واضحة  
✅ استخدم `git pull` قبل العمل على تحديثات جديدة  
✅ لا تضع ملفات حساسة (كلمات مرور، مفاتيح API)  
✅ استخدم ملف `.gitignore` لاستبعاد الملفات غير الضرورية  

## المزيد من المعلومات 📚

- [توثيق Git الرسمي](https://git-scm.com/doc)
- [GitHub Hello World Guide](https://guides.github.com/activities/hello-world/)
- [GitHub Desktop](https://desktop.github.com/) - واجهة رسومية سهلة

---

**بعد الرفع، يمكنك مشاركة رابط المشروع مع الآخرين!**
