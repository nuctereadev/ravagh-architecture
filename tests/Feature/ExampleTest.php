<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\VercelDemoDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_home_page_shows_dynamic_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('استودیو');
        $response->assertSee('رواق');
        $response->assertSee('از ایده تا اجرای');
        $response->assertSee('پنت‌هاوس نیاوران');
        $response->assertSee('طراحی و چیدمان دکوراسیون داخلی');
        $response->assertSee('راهنمای کاربردی استفاده از میکروسمنت');
        $response->assertSee('فرآیند همکاری با استودیو رواق');
        $response->assertSee('id="leadForm"', false);
        $response->assertSee('window.RAVAG', false);
    }

    public function test_inner_pages_and_article_are_dynamic(): void
    {
        $this->get(route('projects.index'))->assertOk()->assertSee('همه‌ی')->assertSee('ویلای کوهسار');
        $this->get(route('magazine.index'))->assertOk()->assertSee('مجله‌ی دیزاین')->assertSee('۵ اشتباه رایج');

        $article = Article::where('is_featured', true)->firstOrFail();
        $this->get(route('magazine.show', $article))->assertOk()->assertSee($article->title)->assertSee('مطالب');

        $article->update(['is_active' => false]);
        $this->get(route('magazine.show', $article))->assertNotFound();
    }

    public function test_contact_form_validates_and_saves_messages(): void
    {
        // short name rejected
        $this->postJson(route('contact.store'), [
            'name' => 'ع',
            'phone' => '09121234567',
        ])->assertStatus(422);

        // invalid phone rejected
        $this->postJson(route('contact.store'), [
            'name' => 'مریم رضایی',
            'phone' => '12345',
        ])->assertStatus(422);

        // Persian digits and mobile format are accepted and stored
        $this->postJson(route('contact.store'), [
            'name' => 'مریم رضایی',
            'phone' => '۰۹۱۲ ۱۲۳ ۴۵۶۷',
        ])->assertOk()->assertJsonPath('message', 'مریم رضایی عزیز، درخواست مشاوره‌ی شما ثبت شد. معماران ارشد رواق حداکثر ظرف ۲۴ ساعت کاری با شما تماس می‌گیرند.');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'مریم رضایی',
            'phone' => '۰۹۱۲ ۱۲۳ ۴۵۶۷',
        ]);
    }

    public function test_admin_seeder_rejects_weak_passwords_and_admin_panel_works(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@ravaqstudio.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'ravaq1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', '');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $strongPass = 'Rv#StudioDemo!2026';
        $this->setEnvVar('ADMIN_PASSWORD', $strongPass);
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(1, User::count());

        config(['session.driver' => 'cookie']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@ravaqstudio.ir',
            'password' => $strongPass,
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('داشبورد')->assertSee('پروژه فعال');

        $message = ContactMessage::create([
            'name' => 'سارا کریمی',
            'phone' => '09120001122',
        ]);

        $this->get(route('admin.messages.index'))->assertOk()->assertSee('سارا کریمی');
        $this->get(route('admin.messages.show', $message))->assertOk()->assertSee('سارا کریمی');
        $this->assertTrue($message->fresh()->is_read);

        // create a project with image picked from public/images
        $this->post(route('admin.resources.store', 'projects'), [
            'title' => 'پروژه آزمایشی برج',
            'category_label' => 'اداری · تهران، ۱۴۰۵',
            'category' => 'office',
            'image' => 'project-karma.jpg',
            'alt' => 'برج اداری',
            'sort_order' => 9,
            'is_active' => 1,
        ])->assertRedirect(route('admin.resources.index', 'projects'));

        $this->assertDatabaseHas('projects', ['title' => 'پروژه آزمایشی برج', 'image' => 'project-karma.jpg']);
        $this->get(route('admin.resources.create', 'projects'))->assertOk()->assertSee('project-karma.jpg');
        $this->get(route('admin.resources.index', 'projects'))->assertOk()->assertSee('پروژه آزمایشی برج');

        // update settings and see it on the public site
        $this->post(route('admin.settings.update'), [
            'site_name' => 'استودیو رواق دمو',
            'brand_main' => 'رواق دمو',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('رواق دمو');

        // delete the test project
        $project = Project::where('title', 'پروژه آزمایشی برج')->firstOrFail();
        $this->delete(route('admin.resources.destroy', ['projects', $project->id]))
            ->assertRedirect(route('admin.resources.index', 'projects'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_vercel_demo_database_initializes_once_without_duplication(): void
    {
        $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'ravagh_vercel_test_'.uniqid();
        mkdir($tmpDir, 0777, true);
        $dbPath = $tmpDir.DIRECTORY_SEPARATOR.'database.sqlite';

        $origConnection = config('database.default');
        $origPath = config('database.connections.sqlite.database');
        $origVercel = getenv('VERCEL');
        $origTmp = getenv('VERCEL_TMP_DIR');

        try {
            $this->setEnvVar('VERCEL', '1');
            $this->setEnvVar('VERCEL_TMP_DIR', $tmpDir);
            $this->setEnvVar('ADMIN_EMAIL', 'admin@ravaqstudio.ir');
            $this->setEnvVar('ADMIN_PASSWORD', 'Rv#StudioDemo!2026');

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $dbPath,
            ]);
            DB::purge('sqlite');

            VercelDemoDatabase::ensureReady();

            $this->assertFileExists($dbPath);
            $this->assertFileExists($dbPath.'.ready');
            $this->assertSame(4, Service::count());
            $this->assertSame(8, Project::count());
            $this->assertSame(4, Article::count());
            $this->assertSame(4, Faq::count());
            $this->assertSame(1, User::count());
            $settingsCount = Setting::count();
            $this->assertGreaterThan(40, $settingsCount);

            // Second call must be a no-op and seeding again must not duplicate records.
            VercelDemoDatabase::ensureReady();
            Artisan::call('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);

            $this->assertSame(4, Service::count());
            $this->assertSame(8, Project::count());
            $this->assertSame($settingsCount, Setting::count());
        } finally {
            DB::disconnect('sqlite');
            config([
                'database.default' => $origConnection,
                'database.connections.sqlite.database' => $origPath,
            ]);
            DB::purge('sqlite');

            $this->setEnvVar('VERCEL', $origVercel === false ? '' : $origVercel);
            $this->setEnvVar('VERCEL_TMP_DIR', $origTmp === false ? '' : $origTmp);

            foreach (glob($tmpDir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($tmpDir);
        }
    }

    private function setEnvVar(string $key, string $value): void
    {
        if ($value === '') {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);

            return;
        }

        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}
