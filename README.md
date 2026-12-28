# استودیو رواق (Ravagh Architecture) — وب‌سایت معماری و طراحی داخلی

وب‌سایت معرفی و رزرو مشاوره‌ی **استودیو معماری و طراحی داخلی رواق** (راست‌به‌چپ فارسی)، ساخته‌شده با **Laravel 13** و **SQLite** همراه با پنل مدیریت کامل. صفحه‌ی اصلی دقیقاً بر اساس قالب HTML اولیه طراحی شده است، اما تمام متن‌ها، تصاویر، پروژه‌ها، خدمات، روایت‌های کارفرمایان، مطالب مجله و پرسش‌های متداول از دیتابیس خوانده می‌شوند و از پنل مدیریت قابل ویرایش‌اند.

## امکانات

### وب‌سایت
- **صفحه‌ی اصلی داینامیک و مطابق قالب**: هدر با منوی کامل و منوی موبایل، بخش هیرو با آندرلاین دست‌نویس، نوار متحرک (Marquee)، مراحل پنج‌گانه‌ی استودیو (اسلایدر)، درباره ما با کارت‌های تجربه و آمار، خدمات (اسلایدر با کارت ویژه)، پروژه‌ها با فیلتر دسته‌بندی، روایت کارفرمایان با پخش صوتی متن، همکاران و برندها، مجله‌ی دیزاین، پرسش‌های متداول (آکاردئون)، فرم درخواست مشاوره، فوتر کامل و نوار دسترسی سریع موبایل
- **تعامل‌ها**: منوی کشویی موبایل، اسلایدرهای افقی با شمارنده و نقاط ناوبری، فیلتر پروژه‌ها، آکاردئون پرسش‌ها، خواندن خودکار روایت‌ها با موتور گفتار مرورگر، دانلود کاتالوگ متنی از روی تنظیمات سایت، دکمه‌ی ویدیو معرفی
- **فرم مشاوره با ثبت در دیتابیس**: اعتبارسنجی نام و شماره تلفن (پشتیبانی از ارقام فارسی/عربی) در سمت سرور و مرورگر، ذخیره‌ی درخواست‌ها در جدول `contact_messages` و نمایش پیام موفقیت
- **صفحات داخلی**:
  - `/projects` — گالری کامل پروژه‌ها با فیلتر دسته‌بندی
  - `/magazine` — فهرست تمام مطالب مجله
  - `/magazine/{id}` — صفحه‌ی کامل مطلب با مطالب مرتبط

### پنل مدیریت (`/admin/login`)
- طراحی اختصاصی، راست‌به‌چپ و هم‌رنگ برند رواق (سبز تیره و نارنجی) با سایدبار، نوار بالا و نمایش تعداد موارد هر بخش
- داشبورد با آمار درخواست‌های جدید/کل، پروژه‌های فعال و مطالب مجله، میان‌برهای سریع و آخرین درخواست‌ها
- مدیریت کامل درخواست‌های مشاوره: فهرست، فیلتر خوانده‌نشده‌ها، مشاهده و ثبت خوانده‌شدن، تماس مستقیم، تغییر وضعیت و حذف
- مدیریت کامل محتوا با CRUD برای: پروژه‌ها، خدمات، مراحل استودیو، ویژگی‌های درباره ما، آمار و دستاوردها، روایت کارفرمایان، مطالب مجله، همکاران و برندها، پرسش‌های متداول
- انتخاب تصویر پروژه‌ها و مطالب از میان تصاویر موجود در `public/images` با پیش‌نمایش تصویری
- تنظیمات سایت در شش گروه: اطلاعات کلی، هیرو و مراحل، درباره ما و کاتالوگ، عنوان و متن بخش‌ها، اطلاعات تماس و شبکه‌های اجتماعی، فوتر
- در عنوان‌ها می‌توانید بخش مورد تاکید را بین دو ستاره (`**متن**`) بگذارید تا با رنگ نارنجی برجسته شود

## اجرای محلی

پیش‌نیاز: PHP 8.3+، Composer، SQLite (افزونه‌ی `pdo_sqlite`).

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan serve --host=127.0.0.1 --port=8084
```

سپس `http://127.0.0.1:8084` را باز کنید.

### اطلاعات ورود پنل مدیریت (محلی)
- آدرس: `http://127.0.0.1:8084/admin/login`
- ایمیل: `admin@ravaqstudio.ir`
- رمز عبور: `Ravaq@1405Studio` (در فایل `.env` محلی به‌صورت `ADMIN_PASSWORD` ذخیره شده است)

> حساب ادمین فقط زمانی ساخته می‌شود که `ADMIN_PASSWORD` تنظیم شده و یک رمز قوی (حداقل ۱۲ کاراکتر و غیر از رمزهای رایج) باشد. در محیط واقعی حتماً رمز را عوض کنید.

## تست‌ها

```bash
php artisan test
```

تست‌ها شامل بارگذاری صفحه‌ی اصلی با محتوای داینامیک، صفحات داخلی و مطلب مجله، اعتبارسنجی و ثبت فرم مشاوره با ارقام فارسی، رد کردن رمز ضعیف ادمین، ورود و عملیات پنل مدیریت (پیام‌ها، ساخت/حذف پروژه با تصویر، تنظیمات و خروج) و ساخت یک‌باره‌ی دیتابیس موقت Vercel بدون تکرار Seed است.

## اجرای دمو روی Vercel (SQLite موقت روی `/tmp`)

پروژه برای اجرای دمو روی Vercel با ران‌تایم PHP آماده است:

- `vercel.json` با `"framework": null`، `buildCommand` و `installCommand` خالی و تابع `api/index.php` روی ران‌تایم `vercel-php@0.9.0`
- `api/index.php` و `App\Support\VercelRuntime`: سرو فایل‌های استاتیک `public/` با MIME درست، مسدود کردن فایل‌های PHP و مخفی، انتقال کش/ویوها/لاگ به `/tmp`، نشست `cookie` و کش `file`
- `App\Support\VercelDemoDatabase` و میدل‌ور `EnsureDemoDatabaseReady`: ساخت یک‌باره‌ی `/tmp/database.sqlite` با قفل `flock`، اجرای Migration و Seed به‌صورت idempotent (بدون تکرار در هر درخواست)
- این پروژه فرم آپلود فایل ندارد؛ تصاویر از `public/images` انتخاب می‌شوند، بنابراین هیچ فایل آپلودی روی فایل‌سیستم محلی ذخیره نمی‌شود
- `bootstrap/app.php`: پروکسی‌های ورسل و ریدایرکت مهمان به `admin.login`؛ `AppServiceProvider`: اجبار `https` پشت پروکسی

### تنظیمات داشبورد Vercel
در **Project Settings → Build and Development Settings**:
- **Framework Preset:** `Other`
- **Root Directory:** `./`
- **Build Command:** Override روشن و خالی
- **Install Command:** Override روشن و خالی
- **Output Directory:** Override روشن و خالی
- **Node.js Version:** `22.x`

### Environment Variables موردنیاز
- `APP_NAME` = `استودیو رواق`
- `APP_ENV` = `production`
- `APP_DEBUG` = `false`
- `APP_LOCALE` = `fa`
- `APP_URL` = آدرس پروژه در Vercel (مثل `https://your-project.vercel.app`)
- `APP_KEY` = خروجی `php artisan key:generate --show`
- `ADMIN_EMAIL` = `admin@ravaqstudio.ir` (یا ایمیل دلخواه)
- `ADMIN_PASSWORD` = یک رمز قوی دلخواه (حداقل ۱۲ کاراکتر)

ورود به پنل مدیریت دمو: مسیر `/admin/login` با همان `ADMIN_EMAIL` و `ADMIN_PASSWORD` تنظیم‌شده در Vercel. داده‌های ذخیره‌شده در حالت دمو موقت هستند و با ری‌دیپلوی یا خاموش شدن کانتینر به حالت اولیه‌ی Seed برمی‌گردند.

## ساختار مهم پروژه

- `app/Models`: `Setting`, `Step`, `Feature`, `Stat`, `Service`, `Project`, `Testimonial`, `Partner`, `Article`, `Faq`, `ContactMessage` (اسکوپ مشترک `HasSiteOrder`: فعال‌ها به ترتیب `sort_order`)
- `app/Support`: `helpers.php` (`setting`, `fa_number`, `en_num`, `hl_em`, `hero_title`, `image_url`), `VercelRuntime`, `VercelDemoDatabase`
- `app/Http/Controllers`: `HomeController` (صفحه اصلی، پروژه‌ها، مجله، مطلب)، `ContactController` و کنترلرهای `Admin`
- `config/admin.php`: تعریف منابع مدیریت محتوا (با نوع فیلد `image` برای انتخاب تصویر) و شش گروه تنظیمات
- `database/seeders/SiteContentSeeder.php`: ۸ پروژه، ۴ خدمت، ۵ مرحله، ۴ ویژگی، ۳ آمار، 4 روایت، ۱۲ برند، ۴ مطلب مجله، ۴ پرسش متداول و بیش از ۷۰ تنظیم؛ همه به‌صورت idempotent
- `resources/views`: `home.blade.php`، بخش‌ها در `partials/sections`، صفحات داخلی در `pages` و پنل مدیریت در `admin`
- `public/css/site.css`: استایل اصلی قالب (بدون تغییر)؛ `public/css/shop.css`: استایل صفحات داخلی؛ `public/js/site.js`: تعامل‌های سایت
- `public/images`: ۱۶ تصویر استخراج‌شده از قالب

---

## پیش‌نمایش تصاویر (Screenshots)

<p align="center">
  <img src="screenshots/00-ravagh-architecture-responsive-mockup.webp" alt="Responsive Mockup" width="900"><br>
  <sub>نمای کلی ریسپانسیو</sub>
</p>

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-ravagh-architecture-desktop-light-hero-section.webp" alt="Hero Section" width="420"><br>
      <sub>بخش هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-ravagh-architecture-desktop-light-about-steps.webp" alt="About and Steps" width="420"><br>
      <sub>درباره ما و مراحل</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-ravagh-architecture-desktop-light-services-section.webp" alt="Services Section" width="420"><br>
      <sub>بخش خدمات</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-ravagh-architecture-desktop-light-projects-showcase.webp" alt="Projects Showcase" width="420"><br>
      <sub>پروژه‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-ravagh-architecture-desktop-light-client-voices.webp" alt="Client Voices" width="420"><br>
      <sub>روایت کارفرمایان</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-ravagh-architecture-desktop-light-design-magazine.webp" alt="Design Magazine" width="420"><br>
      <sub>مجله دیزاین</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-ravagh-architecture-desktop-light-faq-contact-form.webp" alt="FAQ and Contact Form" width="420"><br>
      <sub>پرسش‌های متداول و فرم مشاوره</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-ravagh-architecture-desktop-light-projects-gallery.webp" alt="Projects Gallery" width="420"><br>
      <sub>گالری پروژه‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-ravagh-architecture-desktop-light-magazine-listing.webp" alt="Magazine Listing" width="420"><br>
      <sub>فهرست مجله</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-ravagh-architecture-desktop-light-magazine-article.webp" alt="Magazine Article" width="420"><br>
      <sub>مطلب مجله</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-ravagh-architecture-desktop-light-admin-login.webp" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-ravagh-architecture-desktop-light-admin-dashboard.webp" alt="Admin Dashboard" width="420"><br>
      <sub>داشبورد مدیریت</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-ravagh-architecture-desktop-light-admin-messages-inbox.webp" alt="Admin Messages Inbox" width="420"><br>
      <sub>صندوق پیام‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-ravagh-architecture-desktop-light-admin-message-detail.webp" alt="Admin Message Detail" width="420"><br>
      <sub>جزئیات پیام</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/15-ravagh-architecture-desktop-light-admin-projects-management.webp" alt="Admin Projects Management" width="420"><br>
      <sub>مدیریت پروژه‌ها</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/16-ravagh-architecture-mobile-light-hero-section.webp" alt="Mobile Light Hero Section" width="240"><br>
      <sub>light hero section</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-ravagh-architecture-mobile-light-about-steps.webp" alt="Mobile Light About Steps" width="240"><br>
      <sub>light about steps</sub>
    </td>
    <td align="center">
      <img src="screenshots/18-ravagh-architecture-mobile-light-services-section.webp" alt="Mobile Light Services Section" width="240"><br>
      <sub>light services section</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/19-ravagh-architecture-mobile-light-projects-showcase.webp" alt="Mobile Light Projects Showcase" width="240"><br>
      <sub>light projects showcase</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-ravagh-architecture-mobile-light-client-voices.webp" alt="Mobile Light Client Voices" width="240"><br>
      <sub>light client voices</sub>
    </td>
    <td align="center">
      <img src="screenshots/21-ravagh-architecture-mobile-light-design-magazine.webp" alt="Mobile Light Design Magazine" width="240"><br>
      <sub>light design magazine</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/22-ravagh-architecture-mobile-light-contact-form.webp" alt="Mobile Light Contact Form" width="240"><br>
      <sub>light contact form</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-ravagh-architecture-mobile-light-projects-gallery.webp" alt="Mobile Light Projects Gallery" width="240"><br>
      <sub>light projects gallery</sub>
    </td>
    <td align="center">
      <img src="screenshots/24-ravagh-architecture-mobile-light-magazine-listing.webp" alt="Mobile Light Magazine Listing" width="240"><br>
      <sub>light magazine listing</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/25-ravagh-architecture-mobile-light-magazine-article.webp" alt="Mobile Light Magazine Article" width="240"><br>
      <sub>light magazine article</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-ravagh-architecture-mobile-light-admin-dashboard.webp" alt="Mobile Light Admin Dashboard" width="240"><br>
      <sub>light admin dashboard</sub>
    </td>
    <td align="center">
      <img src="screenshots/27-ravagh-architecture-mobile-light-admin-messages-inbox.webp" alt="Mobile Light Admin Messages Inbox" width="240"><br>
      <sub>light admin messages inbox</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/28-ravagh-architecture-mobile-light-admin-message-detail.webp" alt="Mobile Light Admin Message Detail" width="240"><br>
      <sub>light admin message detail</sub>
    </td>
    <td align="center">
      <img src="screenshots/29-ravagh-architecture-mobile-light-admin-projects-management.webp" alt="Mobile Light Admin Projects Management" width="240"><br>
      <sub>light admin projects management</sub>
    </td>
    <td align="center">
      <img src="screenshots/30-ravagh-architecture-mobile-light-admin-settings.webp" alt="Mobile Light Admin Settings" width="240"><br>
      <sub>light admin settings</sub>
    </td>
  </tr>
</table>
