# to-do-list

مساحة عمل عربية لتنظيم المشاريع والمهام، مبنية على Laravel 12.

- واجهة عربية RTL ومتجاوبة مع Light وDark mode.
- لوحة مشاريع وإحصائيات، وبحث وفلترة.
- مهام Kanban وقائمة، وسحب وإفلات، وصور مرفقة.
- صفحة لتعديل الاسم وكلمة المرور.
- ملاحظات اختيارية للمهام مع عرض التفاصيل وتعديلها، وتصميم Glass Blur يدعم الوضعين.
- خط Cairo عربي محفوظ محليًا، وترتيب المشاريع من الداشبورد والسايدبار بالسحب أو السهمين، مع حفظ موحد لكل حساب.
- إدارة المستخدمين للأدمن من `/admin/users`: الاسم والإيميل وكلمة المرور، مع حساب عادي ومساحة مشاريع منفصلة لكل مستخدم جديد.
- تجديد رمز CSRF قبل نماذج الدخول والتسجيل والخروج حتى تعمل الصفحات المفتوحة من قبل بعد انتهاء الجلسة أو تغيّرها في تبويب آخر. صفحات الجلسة لا تُخزّن في الكاش، وحماية CSRF تبقى مفعّلة.

## إعدادات الإنتاج

على الدومين الحالي: `APP_NAME="توتو كوتي"` و`APP_URL=https://to-do.motogate-eg.com` داخل `.env` غير المرفوع.
اسم كوكي الجلسة ثابت عبر `SESSION_COOKIE=toto-koty-session` ولا يتغير عند تعديل اسم الموقع.
مجلد المشروع الفعلي `/home/elhawy/web/to-do.motogate-eg.com/public_html`؛ DocumentRoot يشير إلى `public` داخله.

بعد تحديث الكود، شغّل `php artisan migrate --force` و`php artisan storage:link` و`php artisan optimize`.
على إعداد Nginx الحالي، يحتاج مجلد `storage` إلى صلاحية العبور للمستخدم الذي يقدّم الصور؛ الصلاحية `751` تسمح بالعبور دون عرض قائمة محتوياته. رابط `public/storage` يشير إلى `storage/app/public`، والمرفقات العامة فقط تُحفظ هناك.

قاعدة SQLite تحتاج أيضًا أن يكون **مجلد** `database` مملوكًا لمستخدم PHP (`elhawy`) وقابلًا للكتابة، وليس ملف القاعدة وحده، لإنشاء ملفات المعاملات. بعد فك أرشيف تحديث بصلاحية root شغّل `sudo bash tools/fix-runtime-permissions.sh`؛ يحافظ على صلاحيات المجلد `750` وملف القاعدة `600` ويصلح صلاحية عبور الصور دون فتح بقية الملفات.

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
