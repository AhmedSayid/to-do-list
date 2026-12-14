# to-do-list

مساحة عمل عربية لتنظيم المشاريع والمهام، مبنية على Laravel 12.

- واجهة عربية RTL ومتجاوبة مع Light وDark mode.
- لوحة مشاريع وإحصائيات، وبحث وفلترة.
- مهام Kanban وقائمة، وسحب وإفلات، وصور مرفقة.
- صفحة لتعديل الاسم وكلمة المرور.

## تشغيل نسخة جديدة

يتطلب PHP 8.3 أو أحدث وComposer، مع إضافات SQLite وmbstring وfileinfo وintl.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate
php artisan storage:link
php artisan serve
```

افتح http://127.0.0.1:8000 وأنشئ حسابًا. التصميم يعمل مباشرة من public ولا يحتاج بناء Node.

نسخة Windows المجهزة محليًا: شغّل start-local.cmd وافتح http://127.0.0.1:8089. تفاصيلها في [LOCAL-SETUP.md](LOCAL-SETUP.md).

ملفات البيئة والبيانات والمرفقات الشخصية ونسخة PHP المحمولة غير مرفوعة للريبو.

## الاختبارات

```sh
php vendor/phpunit/phpunit/phpunit
```
