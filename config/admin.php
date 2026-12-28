<?php

use App\Models\Article;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;

return [

    /*
    |--------------------------------------------------------------------------
    | Admin resources
    |--------------------------------------------------------------------------
    | Each resource gets list, create, edit and delete screens automatically.
    | Field types: text, textarea, number, bool, select, image, lines, color
    */

    'resources' => [
        'projects' => [
            'label' => 'پروژه‌ها',
            'singular' => 'پروژه',
            'icon' => '◈',
            'model' => Project::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان پروژه', 'type' => 'text', 'required' => true],
                'category_label' => ['label' => 'برچسب دسته روی کاور (مثلاً مسکونی · نیاوران، ۱۴۰۴)', 'type' => 'text'],
                'category' => ['label' => 'دسته (برای فیلتر)', 'type' => 'select', 'options' => Project::CATEGORIES],
                'image' => ['label' => 'تصویر پروژه', 'type' => 'image', 'default' => 'hero.jpg'],
                'alt' => ['label' => 'متن جایگزین تصویر (alt)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'services' => [
            'label' => 'خدمات',
            'singular' => 'خدمت',
            'icon' => '✦',
            'model' => Service::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'icon' => ['label' => 'آیکون (کاراکتر مثل ▦ یا ⬡)', 'type' => 'text'],
                'title' => ['label' => 'عنوان خدمت', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'is_hot' => ['label' => 'خدمت ویژه (کارت نارنجی)', 'type' => 'bool'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'steps' => [
            'label' => 'مراحل استودیو',
            'singular' => 'مرحله',
            'icon' => '➜',
            'model' => Step::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'icon' => ['label' => 'آیکون (کاراکتر مثل ◎ یا ✓)', 'type' => 'text'],
                'title' => ['label' => 'عنوان مرحله', 'type' => 'text', 'required' => true],
                'bg' => ['label' => 'رنگ زمینه‌ی آیکون', 'type' => 'select', 'options' => ['#eef3ef' => 'سبز روشن', '#fdf0e3' => 'نارنجی روشن']],
                'number' => ['label' => 'شماره (مثلاً ۰۱)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'features' => [
            'label' => 'ویژگی‌های درباره ما',
            'singular' => 'ویژگی',
            'icon' => '✎',
            'model' => Feature::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'icon' => ['label' => 'آیکون (کاراکتر مثل ✎ یا ❧)', 'type' => 'text'],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'توضیح کوتاه', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'stats' => [
            'label' => 'آمار و دستاوردها',
            'singular' => 'آمار',
            'icon' => '◔',
            'model' => Stat::class,
            'title_field' => 'label',
            'order' => 'sort_order',
            'fields' => [
                'value' => ['label' => 'مقدار (مثلاً ۲۱۰+)', 'type' => 'text', 'required' => true],
                'label' => ['label' => 'توضیح', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'testimonials' => [
            'label' => 'روایت کارفرمایان',
            'singular' => 'روایت',
            'icon' => '❝',
            'model' => Testimonial::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام کارفرما', 'type' => 'text', 'required' => true],
                'role' => ['label' => 'معرفی کوتاه (مثلاً مالک پنت‌هاوس نیاوران)', 'type' => 'text'],
                'initial' => ['label' => 'حرف روی دایره', 'type' => 'text'],
                'avatar_color' => ['label' => 'رنگ دایره', 'type' => 'select', 'options' => ['#2c4a3c' => 'سبز تیره', '#f27a12' => 'نارنجی', '#8a6d4b' => 'قهوه‌ای', '#54655c' => 'سبز خاکی']],
                'quote' => ['label' => 'متن روایت', 'type' => 'textarea', 'required' => true],
                'duration' => ['label' => 'مدت پیام صوتی (مثلاً 00:48)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'articles' => [
            'label' => 'مجله دیزاین',
            'singular' => 'مطلب',
            'icon' => '✎',
            'model' => Article::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان مطلب', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'دسته‌بندی (مثلاً روانشناسی فضا)', 'type' => 'text'],
                'excerpt' => ['label' => 'خلاصه‌ی کوتاه', 'type' => 'textarea'],
                'body' => ['label' => 'متن کامل مطلب (هر پاراگراف در یک خط)', 'type' => 'textarea'],
                'image' => ['label' => 'تصویر مطلب', 'type' => 'image', 'default' => 'mag-light.jpg'],
                'alt' => ['label' => 'متن جایگزین تصویر (alt)', 'type' => 'text'],
                'read_time' => ['label' => 'زمان مطالعه (مثلاً ۵ دقیقه مطالعه)', 'type' => 'text'],
                'is_featured' => ['label' => 'مطلب ویژه (کارت بزرگ صفحه اصلی)', 'type' => 'bool'],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'partners' => [
            'label' => 'همکاران و برندها',
            'singular' => 'برند',
            'icon' => '◇',
            'model' => Partner::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام برند / همکار', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'faqs' => [
            'label' => 'پرسش‌های متداول',
            'singular' => 'پرسش',
            'icon' => '؟',
            'model' => Faq::class,
            'title_field' => 'question',
            'order' => 'sort_order',
            'fields' => [
                'question' => ['label' => 'پرسش', 'type' => 'text', 'required' => true],
                'answer' => ['label' => 'پاسخ', 'type' => 'textarea', 'required' => true],
                'sort_order' => ['label' => 'ترتیب نمایش', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Settings screens
    |--------------------------------------------------------------------------
    */

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات کلی سایت',
            'icon' => '⌂',
            'fields' => [
                'site_name' => ['label' => 'نام سایت', 'type' => 'text'],
                'brand_prefix' => ['label' => 'بخش اول لوگو (استودیو)', 'type' => 'text'],
                'brand_main' => ['label' => 'بخش رنگی لوگو (رواق)', 'type' => 'text'],
                'brand_latin' => ['label' => 'زیرنویس لاتین لوگو', 'type' => 'text'],
                'logo_letter' => ['label' => 'حرف لوگو در پنل ادمین', 'type' => 'text'],
                'meta_title' => ['label' => 'عنوان صفحه در مرورگر', 'type' => 'text'],
                'meta_description' => ['label' => 'توضیح متای صفحه', 'type' => 'textarea'],
            ],
        ],
        'hero' => [
            'label' => 'بخش هیرو و مراحل',
            'icon' => '★',
            'fields' => [
                'hero_tag' => ['label' => 'برچسب بالای عنوان', 'type' => 'text'],
                'hero_title' => ['label' => 'عنوان اصلی (بخش مورد تاکید را بین ** بگذارید)', 'type' => 'text'],
                'hero_text' => ['label' => 'متن معرفی هیرو', 'type' => 'textarea'],
                'hero_cta1' => ['label' => 'دکمه‌ی اول', 'type' => 'text'],
                'hero_cta2' => ['label' => 'دکمه‌ی دوم', 'type' => 'text'],
                'hero_image' => ['label' => 'نام تصویر هیرو (از پوشه public/images)', 'type' => 'text'],
                'hero_alt' => ['label' => 'متن جایگزین تصویر هیرو (alt)', 'type' => 'text'],
                'trust_title' => ['label' => 'عنوان اعتماد (۱۸۰+ کارفرمای راضی)', 'type' => 'text'],
                'trust_sub' => ['label' => 'زیرنویس اعتماد', 'type' => 'text'],
                'trust_rating' => ['label' => 'امتیاز (۴.۹)', 'type' => 'text'],
                'trust_rating_label' => ['label' => 'توضیح امتیاز', 'type' => 'text'],
                'steps_tag' => ['label' => 'برچسب بخش مراحل', 'type' => 'text'],
                'steps_title' => ['label' => 'عنوان بخش مراحل', 'type' => 'text'],
                'marquee_items' => ['label' => 'موارد نوار متحرک (با ویرگول انگلیسی جدا کنید)', 'type' => 'text'],
            ],
        ],
        'about' => [
            'label' => 'درباره ما و کاتالوگ',
            'icon' => '◉',
            'fields' => [
                'about_tag' => ['label' => 'برچسب درباره ما', 'type' => 'text'],
                'about_title' => ['label' => 'عنوان درباره ما (تاکید بین **)', 'type' => 'text'],
                'about_text' => ['label' => 'متن درباره ما', 'type' => 'textarea'],
                'about_image' => ['label' => 'نام تصویر درباره ما', 'type' => 'text'],
                'about_image_alt' => ['label' => 'متن جایگزین تصویر (alt)', 'type' => 'text'],
                'about_chip' => ['label' => 'برچسب روی تصویر (✦ ۱۴ معمار...)', 'type' => 'text'],
                'about_exp_value' => ['label' => 'کارت تجربه — مقدار (۱۴+)', 'type' => 'text'],
                'about_exp_label' => ['label' => 'کارت تجربه — توضیح', 'type' => 'text'],
                'video_title' => ['label' => 'دکمه ویدیو — عنوان', 'type' => 'text'],
                'video_hint' => ['label' => 'دکمه ویدیو — زیرنویس', 'type' => 'text'],
                'catalog_btn' => ['label' => 'دکمه دانلود کاتالوگ', 'type' => 'text'],
                'catalog_text' => ['label' => 'متن فایل کاتالوگ (دانلودی)', 'type' => 'textarea'],
                'about_more_btn' => ['label' => 'دکمه اول درباره ما', 'type' => 'text'],
                'about_services_btn' => ['label' => 'دکمه دوم درباره ما', 'type' => 'text'],
            ],
        ],
        'sections' => [
            'label' => 'عنوان و متن بخش‌ها',
            'icon' => '▤',
            'fields' => [
                'services_title' => ['label' => 'خدمات — عنوان (تاکید بین **)', 'type' => 'text'],
                'services_text' => ['label' => 'خدمات — متن', 'type' => 'textarea'],
                'services_link' => ['label' => 'خدمات — متن لینک کارت‌ها', 'type' => 'text'],
                'projects_title' => ['label' => 'پروژه‌ها — عنوان (تاکید بین **)', 'type' => 'text'],
                'projects_text' => ['label' => 'پروژه‌ها — متن', 'type' => 'textarea'],
                'projects_more_btn' => ['label' => 'پروژه‌ها — دکمه مشاهده همه', 'type' => 'text'],
                'voices_tag' => ['label' => 'روایت‌ها — برچسب', 'type' => 'text'],
                'voices_title' => ['label' => 'روایت‌ها — عنوان (تاکید بین **)', 'type' => 'text'],
                'voices_text' => ['label' => 'روایت‌ها — متن', 'type' => 'textarea'],
                'voices_image' => ['label' => 'روایت‌ها — نام تصویر کنار بخش', 'type' => 'text'],
                'voices_image_alt' => ['label' => 'روایت‌ها — متن جایگزین تصویر', 'type' => 'text'],
                'magazine_title' => ['label' => 'مجله — عنوان (تاکید بین **)', 'type' => 'text'],
                'magazine_more_btn' => ['label' => 'مجله — دکمه مشاهده بیشتر', 'type' => 'text'],
                'magazine_read_more' => ['label' => 'مجله — متن لینک ادامه مطلب', 'type' => 'text'],
                'faq_title' => ['label' => 'پرسش‌ها — عنوان (تاکید بین **)', 'type' => 'text'],
                'faq_text' => ['label' => 'پرسش‌ها — متن', 'type' => 'textarea'],
                'form_title' => ['label' => 'فرم — عنوان', 'type' => 'text'],
                'form_text' => ['label' => 'فرم — متن', 'type' => 'textarea'],
                'form_note' => ['label' => 'فرم — یادداشت زیر فرم', 'type' => 'text'],
                'form_submit' => ['label' => 'فرم — متن دکمه ارسال', 'type' => 'text'],
                'form_name_placeholder' => ['label' => 'فرم — راهنمای نام', 'type' => 'text'],
                'form_phone_placeholder' => ['label' => 'فرم — راهنمای تلفن', 'type' => 'text'],
            ],
        ],
        'contact' => [
            'label' => 'اطلاعات تماس و شبکه‌های اجتماعی',
            'icon' => '☎',
            'fields' => [
                'phone_display' => ['label' => 'شماره برای نمایش', 'type' => 'text'],
                'phone_link' => ['label' => 'شماره برای لینک تماس (مثل 982191004567+)', 'type' => 'text'],
                'phone_hours' => ['label' => 'ساعت پاسخ‌گویی زیر شماره', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
                'address' => ['label' => 'نشانی دفتر', 'type' => 'text'],
                'work_hours_1' => ['label' => 'ساعات کاری — خط اول', 'type' => 'text'],
                'work_hours_2' => ['label' => 'ساعات کاری — خط دوم', 'type' => 'text'],
                'social_instagram' => ['label' => 'لینک اینستاگرام', 'type' => 'text'],
                'social_linkedin' => ['label' => 'لینک لینکدین', 'type' => 'text'],
                'social_telegram' => ['label' => 'لینک تلگرام', 'type' => 'text'],
                'social_whatsapp' => ['label' => 'لینک واتساپ', 'type' => 'text'],
            ],
        ],
        'footer' => [
            'label' => 'فوتر سایت',
            'icon' => '▣',
            'fields' => [
                'footer_cta_title' => ['label' => 'عنوان بزرگ فوتر (تاکید بین **)', 'type' => 'text'],
                'footer_cta_text' => ['label' => 'متن بالای فوتر', 'type' => 'textarea'],
                'footer_cta_btn' => ['label' => 'دکمه مشاوره فوتر', 'type' => 'text'],
                'footer_about' => ['label' => 'متن معرفی فوتر', 'type' => 'textarea'],
                'footer_license_1' => ['label' => 'نشان اول فوتر', 'type' => 'text'],
                'footer_license_2' => ['label' => 'نشان دوم فوتر', 'type' => 'text'],
                'copyright' => ['label' => 'متن کپی‌رایت', 'type' => 'text'],
                'footer_legal' => ['label' => 'لینک‌های پایین فوتر', 'type' => 'text'],
            ],
        ],
    ],
];
