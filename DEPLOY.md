# رفع «منبّهي» على Laravel Cloud

## 1) إنشاء التطبيق
1. ادخل إلى https://cloud.laravel.com وسجّل الدخول بحساب GitHub.
2. اضغط **New application** واختر مستودع `reminders-app` والفرع `main`.
3. اختر المنطقة الأقرب (مثل Frankfurt).

## 2) قاعدة البيانات
نظام ملفات Laravel Cloud مؤقت، فلا تستخدم SQLite هناك.
- من صفحة البيئة (Environment) اضغط **Add database** واختر **Laravel Serverless Postgres** أو **MySQL**.
- يضبط Laravel Cloud متغيرات `DB_*` تلقائيًا عند ربطها.

## 3) متغيرات البيئة (Settings ← Environment variables)
```
APP_NAME="منبّهي"
APP_LOCALE=ar

ADMIN_EMAIL=بريد-المدير
ADMIN_PASSWORD=كلمة-مرور-قوية-جديدة

MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=بريدك@gmail.com
MAIL_PASSWORD=App-Password-من-جوجل
MAIL_FROM_ADDRESS=بريدك@gmail.com
MAIL_FROM_NAME="منبّهي"
```
> استخدم كلمة مرور جديدة للمدير، لا التي على جهازك.

## 4) أوامر النشر (Settings ← Deploy commands)
```
php artisan migrate --force
php artisan db:seed --class=DemoUserSeeder --force
```

## 5) تشغيل الـ Scheduler (لإيميلات التنبيه)
من إعدادات الـ App compute فعّل **Scheduler**. بدونه لن تُرسل الإيميلات.

## 6) النشر
اضغط **Deploy**. بعد انتهائه افتح الرابط `*.laravel.cloud` وسجّل الدخول بحساب المدير.

كل `git push` إلى `main` بعد ذلك يُعيد النشر تلقائيًا.
