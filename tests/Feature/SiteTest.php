<?php

namespace Tests\Feature;

use App\Admin\Registry;
use App\Models\Download;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\School;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\ContentUpdate;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::forgetLoaded();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('uploads');
        Storage::fake('installers');
    }

    private function admin(string $role = 'owner'): User
    {
        return User::create(['name' => 'Test', 'email' => $role.'@example.com', 'password' => 'long-password-1', 'role' => $role, 'is_active' => true]);
    }

    public function test_every_public_page_opens(): void
    {
        foreach (['/', '/features', '/apps', '/schools', '/news', '/contact', '/sitemap.xml', '/p/about', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Product::live()->get() as $p) {
            $this->get("/apps/$p->slug")->assertOk()->assertSee($p->name);
        }
        foreach (School::all() as $s) {
            $this->get("/schools/$s->slug")->assertOk()->assertSee($s->name);
        }
        $this->get('/pricing')->assertNotFound();
        $this->get('/p/privacy')->assertNotFound();
        $this->get('/nothing')->assertNotFound()->assertSee('This page is not here');
    }

    public function test_every_admin_page_opens_and_needs_sign_in(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/manage/schools', ['name' => 'X'])->assertRedirect('/admin/login');
        $this->actingAs($this->admin());
        Lead::create(['name' => 'Ada', 'phone' => '08030000000']);
        foreach (['/admin', '/admin/settings', '/admin/password', '/admin/enquiries', '/admin/enquiries/1', '/admin/enquiries/export'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (Registry::all() as $key => $type) {
            $this->get("/admin/manage/$key?q=a&show=live")->assertOk();
            $this->get("/admin/manage/$key")->assertOk();
            $this->get("/admin/manage/$key/new")->assertOk();
            if ($id = $type['model']::value('id')) {
                $this->get("/admin/manage/$key/$id")->assertOk();
            }
        }
        $this->get('/admin/manage/secrets')->assertNotFound();
    }

    public function test_login(): void
    {
        $user = $this->admin();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $user->update(['is_active' => false]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'long-password-1'])->assertSessionHasErrors('email');
        $user->update(['is_active' => true]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'long-password-1'])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $user->update(['is_active' => false]);
        auth()->forgetGuards(); // the next request loads the user again
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_editors_cannot_manage_admins_or_settings(): void
    {
        $this->actingAs($this->admin('editor'));
        $this->get('/admin/manage/users')->assertForbidden();
        $this->post('/admin/manage/users', ['name' => 'x'])->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        $this->get('/admin/manage/schools')->assertOk();
    }

    public function test_the_last_owner_is_kept(): void
    {
        $owner = $this->admin();
        $this->actingAs($owner);
        $this->delete("/admin/manage/users/$owner->id")->assertSessionHasErrors('role');
        $this->patch("/admin/manage/users/$owner->id")->assertSessionHasErrors('role');
        $this->put("/admin/manage/users/$owner->id", ['name' => 'T', 'email' => $owner->email, 'role' => 'editor', 'is_active' => 1])->assertSessionHasErrors('role');
        $this->assertTrue($owner->fresh()->isOwner());
    }

    public function test_testimonial_waits_for_approval(): void
    {
        $school = School::first();
        $url = "/share/$school->share_token";
        $this->get($url)->assertOk();
        $this->get('/share/wrong')->assertNotFound();
        $form = ['person' => 'Mrs Bello', 'role' => 'Principal', 'quote' => 'Report cards now take one afternoon.', 'rating' => 5];
        $this->post($url, $form)->assertSessionHasErrors('consent');
        $this->post($url, $form + ['consent' => 1, 'photo' => UploadedFile::fake()->image('me.jpg')])->assertSessionHas('sent');
        $t = Testimonial::sole();
        $this->assertFalse($t->is_published);
        Storage::disk('uploads')->assertExists($t->photo);
        $this->get('/')->assertDontSee('one afternoon');

        $this->actingAs($this->admin())->patch("/admin/manage/testimonials/$t->id");
        $this->get('/')->assertSee('one afternoon');
        $this->get('/schools')->assertSee('one afternoon');
        $this->get("/schools/$school->slug")->assertSee('one afternoon');

        $school->update(['is_published' => false]);
        $this->get('/')->assertDontSee('one afternoon');
        $this->delete("/admin/manage/schools/$school->id");
        Storage::disk('uploads')->assertMissing($t->photo);
        $this->assertSame(0, Testimonial::count());
    }

    public function test_enquiry_is_saved_even_when_mail_fails(): void
    {
        Setting::put('notify_email', 'boss@example.com');
        Mail::shouldReceive('raw')->once()->andThrow(new \RuntimeException('no mail server'));
        $this->post('/contact', ['kind' => 'demo', 'name' => 'Ada', 'phone' => '0803 000 0000'])->assertSessionHasErrors('school');
        $this->post('/contact', ['kind' => 'demo', 'name' => 'Ada', 'phone' => '0803 000 0000', 'school' => '=HYPERLINK("x")'])->assertSessionHas('sent');
        $this->assertSame('new', Lead::sole()->fresh()->status);
        $this->post('/contact', ['website' => 'spam', 'name' => 'Bot']);
        $this->assertSame(1, Lead::count());

        $csv = $this->actingAs($this->admin())->get('/admin/enquiries/export')->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->put('/admin/enquiries/'.Lead::value('id'), ['status' => 'won', 'notes' => 'ok'])->assertSessionHas('ok');
    }

    public function test_admin_can_add_a_school_and_change_its_logo(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/manage/schools', ['name' => 'Kabba', 'portal_url' => 'javascript:alert(1)'])->assertSessionHasErrors('portal_url');
        $this->post('/admin/manage/schools', ['name' => 'CSS Kabba', 'is_published' => 1, 'logo' => UploadedFile::fake()->image('a.png')])->assertSessionHas('ok');
        $s = School::latest('id')->first();
        $this->assertSame('css-kabba-2', $s->slug);
        $old = $s->logo;
        $this->put("/admin/manage/schools/$s->id", ['name' => 'CSS Kabba', 'logo' => UploadedFile::fake()->image('b.png')])->assertSessionHas('ok');
        Storage::disk('uploads')->assertMissing($old);
        Storage::disk('uploads')->assertExists($s->fresh()->logo);
        $this->put("/admin/manage/schools/$s->id", ['name' => 'CSS Kabba', 'logo' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('logo');
        $this->get("/schools/$s->slug")->assertNotFound(); // saved without "Show on the website"
    }

    public function test_downloads(): void
    {
        $this->actingAs($this->admin());
        $p = Product::where('kind', 'mobile')->first();
        $base = ['product_id' => $p->id, 'platform' => 'android', 'version' => '1.0.1', 'is_published' => 1];
        $this->post('/admin/manage/downloads', $base)->assertSessionHasErrors('url');
        $this->post('/admin/manage/downloads', $base + ['file' => UploadedFile::fake()->create('bad.php', 5)])->assertSessionHasErrors('file');
        $this->post('/admin/manage/downloads', $base + ['file' => UploadedFile::fake()->create('Vite Schools.apk', 50)])->assertSessionHas('ok');
        $d = Download::sole();
        $this->get("/download/$d->id")->assertOk()->assertDownload('Vite Schools.apk');
        $this->assertSame(1, (int) $d->fresh()->hits);
        $this->put("/admin/manage/downloads/$d->id", $base + ['remove_file' => 1, 'url' => 'https://example.com/a.apk'])->assertSessionHas('ok');
        $this->get("/download/$d->id")->assertRedirect('https://example.com/a.apk');
        $this->get("/apps/$p->slug")->assertSee('Get it for Android')->assertSee('Version 1.0.1');
        $d->update(['is_published' => false]);
        $this->get("/download/$d->id")->assertNotFound();
    }

    public function test_apps_and_schools_show_the_new_editions(): void
    {
        $this->get('/apps')->assertSee('Viteschool Classic')->assertSee('Viteschool X')->assertSee('Vite Schools v2')->assertSee('In testing')->assertSee('Ask to try it')->assertDontSee('Console');
        $this->get('/schools/css-kabba')->assertSee('Vite Schools v2')->assertSee('Viteschool X');
        $this->get('/schools/topclass-college')->assertSee('Vite Schools v1')->assertSee('Viteschool Classic');
        $this->get('/apps/viteschool-x')->assertSee('CSS Kabba')->assertDontSee('Topclass');
        $this->get('/apps/viteschool-console')->assertNotFound();
        $this->get('/features')->assertSee('Online admissions')->assertSee('Exam timetables');
        $this->assertSame(0, Product::where('name', 'like', '%(%')->count());

        $x = Product::where('slug', 'viteschool-x')->first();
        $d = Download::create(['product_id' => $x->id, 'platform' => 'windows', 'url' => 'https://example.com/x.exe']);
        $this->get("/download/$d->id")->assertRedirect();
        $x->update(['status' => 'soon']);
        $this->get("/download/$d->id")->assertNotFound();
        $this->get('/apps/viteschool-x')->assertSee('Coming soon')->assertDontSee('Get it for Windows');
    }

    public function test_content_update_runs_once_and_keeps_edits(): void
    {
        $this->assertFalse(ContentUpdate::run());
        $f = \App\Models\Feature::where('title', 'Timetables')->first();
        $f->update(['body' => 'My own words']);
        Product::where('name', 'Viteschool X')->delete();
        Setting::put('content_version', '1');
        $this->assertTrue(ContentUpdate::run());
        $this->assertSame('My own words', $f->fresh()->body);
        $this->assertSame(1, Product::where('name', 'Viteschool X')->count());
        $this->assertSame(1, \App\Models\Feature::where('title', 'Online admissions')->count());
    }

    public function test_a_later_update_does_not_repeat_earlier_ones(): void
    {
        Product::where('name', 'Viteschool X')->delete();
        \App\Models\Feature::where('title', 'Graduates gallery')->delete();
        Setting::put('content_version', '2');
        $this->assertTrue(ContentUpdate::run());
        $this->assertSame(0, Product::where('name', 'Viteschool X')->count());
        $this->get('/features')->assertSee('Graduates gallery');
    }

    public function test_terms_draft_is_added_hidden_and_keeps_edits(): void
    {
        $terms = \App\Models\Page::where('slug', 'terms')->first();
        $this->assertFalse($terms->is_published);
        $this->get('/p/terms')->assertNotFound();

        $terms->update(['body' => 'Our own terms', 'is_published' => true]);
        \App\Models\Feature::where('title', 'Graduates gallery')->delete();
        Setting::put('content_version', '3');
        $this->assertTrue(ContentUpdate::run());
        $this->get('/p/terms')->assertOk()->assertSee('Our own terms');
        $this->assertSame(0, \App\Models\Feature::where('title', 'Graduates gallery')->count());
    }

    public function test_school_logos_and_details_show_and_keep_edits(): void
    {
        foreach (['/', '/schools', '/schools/css-kabba'] as $url) {
            $this->get($url)->assertOk()->assertSee('seed/schools/css-kabba.png')->assertSee('Knowledge and virtue');
        }
        $this->get('/schools/css-kabba')->assertSee('Claret Avenue')->assertSee('tel:08039257337')->assertSee('Other schools');

        $school = \App\Models\School::where('slug', 'css-kabba')->first();
        $school->update(['motto' => 'Our own motto', 'phone' => null]);
        Setting::put('content_version', '4');
        $this->assertTrue(ContentUpdate::run());
        $this->assertSame('Our own motto', $school->fresh()->motto);
        $this->assertSame('08039257337', $school->fresh()->phone);
    }

    /** What the console answers with. $change replaces parts of each school. */
    private function consoleAnswers(array $schools, int $status = 200): void
    {
        Setting::put('console_url', 'https://console.test.ng');
        \Illuminate\Support\Facades\Http::swap(new \Illuminate\Http\Client\Factory);
        \Illuminate\Support\Facades\Http::preventStrayRequests();
        \Illuminate\Support\Facades\Http::fake([
            'console.test.ng/api/public/schools' => \Illuminate\Support\Facades\Http::response(['ok' => $status === 200, 'schools' => $schools], $status),
            '*/logo.png' => \Illuminate\Support\Facades\Http::response(file_get_contents(public_path('favicon.png'))),
            '*/fake.png' => \Illuminate\Support\Facades\Http::response('<?php echo 1;'),
        ]);
    }

    public function test_schools_come_from_the_console(): void
    {
        Storage::fake('uploads');
        $before = \App\Models\School::count();
        $kabba = \App\Models\School::where('slug', 'css-kabba')->first();
        $seedLogo = $kabba->logo;

        // Nothing set up in the console yet: the website's own schools stay
        $this->consoleAnswers([]);
        $this->artisan('schools:refresh')->assertSuccessful();
        $this->get('/schools')->assertSee('CSS Kabba')->assertSee('Topclass College')->assertSee('Trinity');

        $this->consoleAnswers([
            ['id' => '7', 'name' => 'Claret Secondary School, Kabba', 'type' => 'csskabba', 'motto' => null, 'town' => '', 'website' => 'http://csskabba.ng', 'portal' => 'https://PORTAL.csskabba.ng/', 'logo' => 'https://portal.csskabba.ng/logo.png'],
            ['id' => '9', 'name' => 'New Star <b>College</b>', 'type' => 'topclass', 'town' => 'Akure', 'phone' => '0800 000 0001, 0800 000 0002', 'email' => 'not an email', 'website' => 'javascript:alert(1)', 'portal' => 'https://portal.newstar.ng', 'logo' => 'https://portal.newstar.ng/logo.png'],
        ]);
        $this->artisan('schools:refresh')->assertSuccessful();

        // The same school, renamed, with the details the console left empty still there
        $kabba->refresh();
        $this->assertSame(['7', 'Claret Secondary School, Kabba', 'css-kabba', 'Knowledge and virtue', $seedLogo], [$kabba->console_id, $kabba->name, $kabba->slug, $kabba->motto, $kabba->logo]);
        $this->assertSame('http://csskabba.ng', $kabba->website_url);
        $this->assertSame($before + 1, \App\Models\School::count());

        // A new one, with its apps and a copied logo, and nothing unsafe
        $new = \App\Models\School::where('console_id', '9')->first();
        $this->assertSame('vite-schools-v1', $new->product->slug);
        $this->assertSame('viteschool-classic', $new->desktopProduct->slug);
        $this->assertNull($new->email);
        $this->assertNull($new->website_url);
        Storage::disk('uploads')->assertExists($new->logo);
        $this->get('/schools')->assertSee('Claret Secondary School, Kabba')->assertSee('New Star &lt;b&gt;', false)->assertDontSee('Topclass College')->assertDontSee('Trinity');
        $this->get('/')->assertDontSee('Trinity');
        $this->get('/schools/trinity-comprehensive-international-school')->assertNotFound();

        $this->get('/schools/'.$new->slug)->assertSee('tel:08000000001"', false)->assertSee('tel:08000000002"', false);

        // Again: nothing is added twice
        $this->artisan('schools:refresh')->assertSuccessful();
        $this->assertSame($before + 1, \App\Models\School::count());

        // Removed from the console and added again: a new id, but the same school
        $this->consoleAnswers([['id' => 'again1', 'name' => 'New Star', 'portal' => 'https://portal.newstar.ng']]);
        $this->artisan('schools:refresh')->assertSuccessful();
        $this->assertSame('again1', $new->fresh()->console_id);

        // Switched off in the console: hidden, not deleted
        $this->consoleAnswers([]);
        $this->artisan('schools:refresh')->assertSuccessful();
        $this->get('/schools')->assertDontSee('New Star')->assertDontSee('Claret Secondary')->assertDontSee('Topclass College');
        $this->get('/schools/css-kabba')->assertNotFound();
        $this->assertSame($before + 1, \App\Models\School::count());

        // Registered later: back, with what the website knew about it
        $this->consoleAnswers([['id' => '12', 'name' => 'Topclass College', 'portal' => 'https://portal.topclasscollege.ng']]);
        $this->artisan('schools:refresh')->assertSuccessful();
        $this->get('/schools')->assertSee('Topclass College')->assertSee('Developing the total child');

        // No console address: the website shows its own schools again
        Setting::put('console_url', null);
        $this->get('/schools')->assertSee('Trinity');
    }

    public function test_the_website_keeps_its_schools_when_the_console_fails(): void
    {
        $good = ['id' => '7', 'name' => 'CSS Kabba', 'portal' => 'https://portal.csskabba.ng'];
        $this->consoleAnswers([$good]);
        $this->artisan('schools:refresh')->assertSuccessful();
        $was = \App\Models\School::orderBy('id')->get()->toArray();

        foreach ([[[], 500], [[], 404], [[['name' => 'No id']], 200], [[['id' => '1', 'name' => 'A'], ['name' => 'B']], 200], [[$good, $good], 200]] as [$schools, $status]) {
            $this->consoleAnswers($schools, $status);
            $this->artisan('schools:refresh')->assertFailed();
            $this->assertSame($was, \App\Models\School::orderBy('id')->get()->toArray());
            $this->get('/schools')->assertOk()->assertSee('CSS Kabba');
        }
        $this->actingAs($this->admin())->from('/admin/manage/schools')->post('/admin/schools/refresh')->assertSessionHas('bad');
        $this->get('/admin/manage/schools')->assertOk()->assertSee('The last try did not work');
        $this->consoleAnswers([$good]);
        $this->post('/admin/schools/refresh')->assertSessionHas('ok');
        $this->get('/admin/manage/schools')->assertDontSee('The last try did not work');
        $this->get('/admin/manage/schools/'.\App\Models\School::where('console_id', '7')->value('id'))->assertSee('This school comes from the console');
    }

    public function test_console_logos_are_checked_before_they_are_kept(): void
    {
        Storage::fake('uploads');
        $school = fn ($logo) => [['id' => '9', 'name' => 'New Star', 'portal' => 'https://portal.newstar.ng', 'logo' => $logo]];
        foreach (['https://elsewhere.ng/logo.png', 'https://portal.newstar.ng/fake.png', 'http://portal.newstar.ng/logo.png'] as $logo) {
            $this->consoleAnswers($school($logo));
            $this->artisan('schools:refresh')->assertSuccessful();
            $this->assertNull(\App\Models\School::where('console_id', '9')->value('logo'));
        }
        $this->assertSame([], Storage::disk('uploads')->allFiles());
        $this->consoleAnswers($school('https://portal.newstar.ng/logo.png'));
        $this->artisan('schools:refresh')->assertSuccessful();
        $first = \App\Models\School::where('console_id', '9')->value('logo');
        $this->consoleAnswers($school('https://portal.newstar.ng/2/logo.png'));
        $this->artisan('schools:refresh')->assertSuccessful();
        Storage::disk('uploads')->assertMissing($first);
        $this->assertCount(1, Storage::disk('uploads')->allFiles());
    }

    public function test_role_pages_help_and_information_pages(): void
    {
        foreach (array_keys(\App\Support\Roles::all()) as $who) {
            $this->assertArrayHasKey($who, \App\Models\Feature::AUDIENCES);
            $this->get("/for/$who")->assertOk()->assertSee('What you can use')->assertSee('How to do it');
        }
        $this->get('/for/nobody')->assertNotFound();
        foreach (['offline-exams', 'getting-started', 'data-safety', 'editions', 'help'] as $p) {
            $this->get("/$p")->assertOk();
            $this->get('/sitemap.xml')->assertSee("/$p<", false);
        }
        $this->assertSame(10, \App\Models\Guide::count());
        foreach (\App\Models\Guide::all() as $g) {
            $this->assertSame([], array_diff($g->audiences, array_keys(\App\Models\Feature::AUDIENCES)));
            $this->get("/help/$g->slug")->assertOk()->assertSee($g->title)->assertSee('<ol>', false);
        }
        $g = \App\Models\Guide::first();
        $g->update(['title' => 'Ours now', 'is_published' => false]);
        $this->get("/help/$g->slug")->assertNotFound();
        $this->get('/help')->assertDontSee('Ours now');

        // Running the update again keeps the edit, and leaves an emptied console address empty
        Setting::put('content_version', '6');
        Setting::put('console_url', null);
        \App\Support\ContentUpdate::run();
        $this->assertSame('Ours now', $g->fresh()->title);
        $this->assertSame(10, \App\Models\Guide::count());
        $this->assertEmpty(Setting::read('console_url'));

        $this->actingAs($this->admin())->post('/admin/manage/guides', ['title' => 'Print a slip', 'audiences' => ['teachers'], 'body' => '1. Press <b>print</b>', 'is_published' => 1])->assertSessionHasNoErrors();
        $this->get('/help/print-a-slip')->assertOk()->assertDontSee('<b>print</b>', false);
    }

    public function test_console_link_is_only_in_the_admin_menu(): void
    {
        $this->actingAs($this->admin())->post('/admin/settings', ['console_url' => 'https://console.example.com'])->assertSessionHas('ok');
        $this->get('/admin')->assertSee('https://console.example.com');
        $this->get('/')->assertDontSee('console.example.com');
    }

    public function test_news_dates_and_safe_text(): void
    {
        Post::create(['title' => 'Later', 'body' => 'x', 'is_published' => true, 'published_on' => today()->addDay()]);
        $this->get('/news/later')->assertNotFound();
        Post::create(['title' => 'Now', 'body' => "<script>alert(1)</script>\n\n**bold** [x](javascript:alert(1))", 'is_published' => true, 'published_on' => today()]);
        $this->get('/news/now')->assertOk()->assertSee('<strong>bold</strong>', false)->assertDontSee('alert(1)</script>', false)->assertDontSee('javascript:', false);
        Page::where('slug', 'privacy')->update(['is_published' => true]);
        $this->get('/')->assertSee('Privacy policy')->assertSee('News');
    }

    public function test_settings_show_on_the_site(): void
    {
        $this->actingAs($this->admin())->post('/admin/settings', ['whatsapp' => '+234 801 234 5678', 'hero_title' => 'A <b>new</b> headline', 'phone' => ''])->assertSessionHas('ok');
        $this->get('/')->assertSee('https://wa.me/2348012345678')->assertSee('A <b>new</b> headline')->assertDontSee('905 752');
    }
}
