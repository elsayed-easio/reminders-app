<div dir="rtl">

# ⏰ منبّهي

تطبيق ويب عربي لتنظيم المواعيد والتذكيرات الشخصية: مواعيد الطبيب، وأوقات الدواء، والاجتماعات، ومواعيد العمل. يضيف المستخدم ما يهمّه، فيصله تنبيه قبل الموعد بالمدة التي يختارها، عبر إشعار في المتصفح ورسالة على البريد الإلكتروني.

مبني بإطار **Laravel 12** و **PHP 8.3**، بواجهة عربية كاملة من اليمين إلى اليسار.

![الصفحة الرئيسية](docs/screenshots/home.jpg)

## المزايا

- **حسابات مستقلة:** تسجيل دخول وإنشاء حساب، ولكل مستخدم تذكيراته الخاصة التي لا يراها غيره.
- **خمسة أنواع للتذكير:** موعد، وعلاج، واجتماع، وعمل، وأخرى، لكلٍّ منها أيقونة ولون.
- **تنبيه مسبق مرن:** في وقت الموعد، أو قبله بدقائق أو ساعات أو أيام.
- **إشعارات المتصفح:** تظهر عند حلول وقت التنبيه دون تكرار.
- **تنبيه بالبريد الإلكتروني:** عبر مُجدوِل Laravel (Scheduler)، يُرسَل مرة واحدة لصاحب التذكير.
- **لوحة إدارة:** إحصاءات، وإدارة المستخدمين، وترقيتهم إلى مديرين أو حذفهم.
- **واجهة متجاوبة:** تعمل على الحاسوب والهاتف، وتدعم الوضع الداكن تلقائيًا.
- **رسائل عربية فصحى:** حتى رسائل أخطاء الإدخال.

## لقطات الشاشة

| تسجيل الدخول | لوحة الإدارة |
|---|---|
| ![تسجيل الدخول](docs/screenshots/login.jpg) | ![لوحة الإدارة](docs/screenshots/admin.jpg) |

| الوضع الداكن | على الهاتف |
|---|---|
| ![الوضع الداكن](docs/screenshots/home-dark.jpg) | <img src="docs/screenshots/mobile.jpg" width="260" alt="على الهاتف"> |

## التقنيات

- Laravel 12 و PHP 8.3
- Blade و CSS خالص، دون أي إطار واجهة أمامية
- SQLite محليًا، ويعمل مع MySQL و PostgreSQL
- Laravel Scheduler و Mail للتنبيه بالبريد
- Web Notifications API لإشعارات المتصفح

## الأمان

- كلمات المرور مُشفّرة، والجلسات تُجدَّد عند الدخول.
- كل الطلبات محمية من هجمات CSRF.
- لا يستطيع المستخدم الوصول إلى تذكيرات غيره ولا حذفها.
- صلاحية المدير لا تُمنح عبر نموذج التسجيل، ولا يستطيع المدير حذف حسابه أو إلغاء صلاحيته بنفسه.
- بيانات حساب المدير تُقرأ من ملف `.env`، ولا تُكتب في الكود.

## التشغيل محليًا

المتطلبات: PHP 8.2 أو أحدث، و Composer.

```bash
git clone https://github.com/elsayed-easio/reminders-app.git
cd reminders-app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

ثم افتح `http://127.0.0.1:8000` وأنشئ حسابًا.

**حساب مدير (اختياري):** اضبط `ADMIN_EMAIL` و `ADMIN_PASSWORD` في `.env`، ثم نفّذ:

```bash
php artisan db:seed --class=DemoUserSeeder
```

**تنبيهات البريد (اختياري):** اضبط إعدادات `MAIL_*` في `.env`، وشغّل المُجدوِل في نافذة منفصلة:

```bash
php artisan schedule:work
```

## الملفات الأساسية

| الملف | الوظيفة |
|---|---|
| `app/Http/Controllers/ReminderController.php` | إضافة التذكيرات وحذفها وجلب المستحق منها |
| `app/Http/Controllers/AuthController.php` | الدخول والتسجيل والخروج |
| `app/Http/Controllers/AdminController.php` | لوحة الإدارة |
| `routes/console.php` | مهمة إرسال تنبيهات البريد كل دقيقة |
| `resources/views/` | الصفحات |
| `public/css/app.css` | التصميم |

</div>

---

## English summary

**Monabbihi** is an Arabic (RTL) reminders web app built with **Laravel 12**. Users add appointments, medicine times, meetings and work deadlines, then get notified ahead of time via **browser notifications** and **email** (Laravel Scheduler).

Features: per-user accounts, five reminder types, flexible lead time, admin panel (stats, promote/delete users), responsive design with automatic dark mode, and Arabic validation messages.

Run locally: `composer install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate`, `php artisan serve`.
