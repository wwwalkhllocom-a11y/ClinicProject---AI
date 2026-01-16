دليل تشغيل مشروع ClinicProject - AI
=================================

ملخص
-----
هذا الملف يشرح خطوات تشغيل المشروع محليًا على Windows (PowerShell). يغطي: متطلبات النظام، تثبيت الاعتماديات، إعداد `.env`، إعداد قاعدة البيانات (SQLite وMySQL)، تشغيل المهاجرات والـ seeders/ factories، تشغيل واجهة Vite وخادم Laravel، وحل المشاكل الشائعة.

المتطلبات
---------
- PHP >= 8.2 (مع `pdo`, `pdo_sqlite` أو `pdo_mysql`, `mbstring`, `openssl`)
- Composer
- Node.js (v18+) و npm
- (اختياري) MySQL أو SQLite

خطوات سريعة (نسخ/لصق في PowerShell)
----------------------------------
```powershell
cd "C:\Users\Abdulrahman\Downloads\Telegram Desktop\ClinicProject - AI"
# تثبيت اعتمادات PHP
composer install

# تثبيت اعتمادات JS
npm install

# إعداد .env ومفتاح التطبيق
Copy-Item -Path .env.example -Destination .env -Force
php artisan key:generate

# (اختياري/مستحسن) استخدام SQLite للتطوير المحلي
New-Item -ItemType File -Path "database\database.sqlite" -Force
# اضبط DB_CONNECTION=sqlite في ملف .env أو اتركه افتراضيًا

# تشغيل المهاجرات والـ seeders
php artisan migrate --seed

# تشغيل بيئة التطوير (افتح نافذة واحدة أو اثنتين)
composer run dev
# أو
# نافذة 1:
# php artisan serve
# نافذة 2:
# npm run dev
```

تفصيل الخطوات
-------------
1) التحقق من الإصدارات
```powershell
php -v
node -v
npm -v
composer -V
```

2) تثبيت الاعتماديات
- من جذر المشروع:
```powershell
composer install
npm install
```

3) إعداد ملف البيئة
```powershell
Copy-Item -Path .env.example -Destination .env -Force
php artisan key:generate
```
ثم افتح `.env` وعدّل إعدادات قاعدة البيانات وأي مفاتيح API (مثل OpenAI) عند الحاجة.

4) قاعدة البيانات
- خيار SQLite (أسهل):
```powershell
New-Item -ItemType File -Path "database\database.sqlite" -Force
# ثم في .env:
# DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite
```
- خيار MySQL: املأ القيم التالية في `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

5) تشغيل المهاجرات والبيانات الوهمية (Seeders / Factories)
```powershell
php artisan migrate --seed
# أو لإعادة البناء من الصفر:
php artisan migrate:fresh --seed
```
ملاحظة: المشروع تم تحديثه لعدم استخدام fullText index عند استخدام SQLite.

6) تشغيل الخوادم (تطوير)
- طريقة موحدة (تشغيل كل الخدمات معًا):
```powershell
composer run dev
```
- أو يدوياً في نافذتين:
نافذة 1:
```powershell
php artisan serve
```
نافذة 2:
```powershell
npm run dev
```
افتح المتصفح على: `http://127.0.0.1:8000`

7) الحساب التجريبي
- تم إنشاء مستخدم تجريبي في Seeder:
  - البريد: `Abdulrahman@example.com`
  - كلمة المرور: `123456789`

أوامر مفيدة إضافية
-------------------
- إعادة تشغيل المهاجرات مع مسح البيانات:
```powershell
php artisan migrate:fresh --seed
```
- تشغيل queue worker (إن لزم):
```powershell
php artisan queue:work
```
- تشغيل الاختبارات:
```powershell
php artisan test
# أو
vendor\bin\pest
```

حلول لمشاكل شائعة
------------------
- خطأ: "composer: The term 'composer' is not recognized" → ثبت Composer أو استخدم `php composer.phar` بعد تنزيله.
- خطأ عند `php artisan migrate` بخصوص fullText index مع SQLite → عدّل ملف الـ migration لإزالة `fullText` أو استخدم MySQL.
- أخطاء صلاحيات على ملف `database/database.sqlite` → تحقق من أن الملف قابل للكتابة.
- أخطاء npm / Vite → شغّل `npm install` ثم `npm run dev` وتحقق من رسائل الخطأ في الطرفية.

نشر الإنتاج (موجز)
-------------------
- ضبط `.env` لإعدادات الإنتاج (قاعدة بيانات، مفاتيح، إعدادات البريد).
- تثبيت الاعتماديات في الخادم:
```bash
composer install --optimize-autoloader --no-dev
npm run build
```
- تنفيذ المهاجرات:
```bash
php artisan migrate --force
```
- وضع التخزين وملفات التخزين المؤقت:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

ملاحظات ختامية
--------------
- أي تغييرات في الـ migrations أو في schema قد تتطلب تعديل الـ factories أو seeders.
- إن واجهت أي خطأ أثناء تنفيذ أي خطوة، انسخ رسالة الخطأ وأرسلها هنا وسأساعدك في حلها خطوة بخطوة.

ملف الدليل هذا أنشأته تلقائيًا في: `RUNNING.md`
