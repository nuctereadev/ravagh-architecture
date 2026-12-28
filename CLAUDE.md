# استودیو رواق — راهنمای پروژه برای عامل‌ها

این پروژه یک وب‌سایت شرکتی Laravel 13 + SQLite (بدون Vite در UI) برای استودیو معماری و طراحی داخلی رواق است. صفحه‌ی اصلی باید دقیقاً ظاهر قالب `02-ravagh-architecture-studio.html` را داشته باشد، اما همه‌ی محتوا از دیتابیس خوانده شود و داینامیک باشد.

## قواعد کاری این پروژه
- پاسخ به کاربر فارسی، کوتاه و ساده.
- CSS اصلی قالب در `public/css/site.css` (بدون تغییر) است؛ استایل صفحات داخلی در `public/css/shop.css`. مارک‌آپ بخش‌ها در `resources/views/partials/sections/*.blade.php` و `resources/views/home.blade.php` است.
- هر محتوای قابل تغییر باید در دیتابیس و قابل ویرایش از پنل ادمین باشد (`config/admin.php` + `ResourceController` + `SettingController`). انواع فیلد: text, textarea, number, bool, select, image, lines.
- در تنظیمات، عنوان‌ها با `**متن**` تاکید می‌شوند: `hl_em()` آن را به `<em>` و `hero_title()` به `<span class="u">` با SVG آندرلاین تبدیل می‌کند.
- تصاویر در `public/images` هستند و در پنل ادمین با فیلد `image` از میان همان فایل‌ها انتخاب می‌شوند (بدون آپلود دائمی). `image_url()` آدرس امن می‌سازد.
- اسکوپ مشترک مدل‌ها: `HasSiteOrder` (`active()` و `ordered()`).
- `en_num()` برای تبدیل ارقام فارسی/عربی در فرم‌ها؛ `fa_number()` برای نمایش اعداد فارسی.
- ریدایرکت مهمان ادمین در `bootstrap/app.php` به `admin.login` است.
- حساب ادمین فقط با `ADMIN_PASSWORD` قوی (حداقل ۱۲ کاراکتر، غیر از رمزهای رایج) ساخته می‌شود (`DatabaseSeeder::seedAdminFromEnv`). رمز پیش‌فرض ناامن نگذار.
- پس از تغییرات: `php artisan test` و در صورت تغییر دیتابیس `php artisan migrate:fresh --seed --force` برای تمیز ماندن داده‌ها.
- فایل موقت در پروژه نگذار؛ اسکریپت‌های موقت را بعد از کار پاک کن.
- اگر کاربر خواست به گیت‌هاب پوش شود: `.env`، `vendor`، `database/*.sqlite` و `storage` نباید در گیت باشند. اسکرین‌شات‌ها را از پوشه‌ی `FINE` کنار قالب (بدون فایل `*mockup*` و زیپ) در `screenshots/` کپی و در `README.md` نمایش بده. بدون درخواست کاربر پوش نکن.

## Vercel (دمو با SQLite موقت روی `/tmp`)
- `vercel.json`: `framework: null`، `buildCommand` و `installCommand` خالی، تابع `api/index.php` روی `vercel-php@0.9.0`، مسیر `/(.*)` به `/api/index.php`.
- `package.json` دارای `engines.node: 22.x`. `.vercelignore` فایل‌های غیرلازم را حذف می‌کند.
- `api/index.php` + `App\Support\VercelRuntime`: سرو استاتیک‌های `public/`، مسدودسازی `.php`/فایل‌های مخفی، انتقال storage/cache/views به `/tmp`، نشست cookie، کش file، لاگ stderr.
- `App\Support\VercelDemoDatabase` + میدل‌ور `EnsureDemoDatabaseReady`: ساخت یک‌باره‌ی `/tmp/database.sqlite` با قفل و فایل `.ready`؛ Seederها باید idempotent باشند.
- `AppServiceProvider` پشت پروکسی ورسل `https` را اجبار می‌کند.
- تنظیمات داشبورد: Framework Preset = Other، Build/Install/Output خالی، Node 22.x. متغیرها: `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_LOCALE=fa`, `APP_URL`, `APP_KEY`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.
- تست واقعی روی `api/index.php` با `VERCEL=1` و پوشه‌ی موقت تازه انجام شود (در هارنس CLI حتماً `$_SERVER['REMOTE_ADDR']` را ست کن چون `trustProxies('*')` به آن نیاز دارد). موفقیت بیلد Vite به معنی موفقیت دیپلوی نیست.

## دستورهای پرکاربرد
```bash
PHP=/d/laragon/bin/php/php-8.3.37-Win32-vs16-x64/php.exe
$PHP /d/laragon/bin/composer/composer.phar dump-autoload -o
$PHP artisan migrate:fresh --seed --force
$PHP artisan test
$PHP artisan serve --host=127.0.0.1 --port=8084
```
