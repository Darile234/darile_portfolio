<?php

namespace Tests\Feature\Admin;

use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\CvDocument;
use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SiteManagementTest extends AdminTestCase
{
    public function test_about_me_updates_the_home_page_and_processes_the_photo(): void
    {
        $this->put('/admin/about', [
            'owner_name' => 'Darile Wilson',
            'professional_title' => 'Software Engineer',
            'hero_headline' => 'Building digital solutions.',
            'hero_subheadline' => 'Turning ideas into powerful technology.',
            'hero_intro' => 'I build reliable web applications.',
            'about_intro' => 'Hello, I am a software engineer.',
            'about_objectives' => 'Grow as an engineer.',
            'profile_photo' => UploadedFile::fake()->image('me.jpg', 2000, 3000),
        ])->assertRedirect('/admin/about');

        $photo = Setting::get('profile_photo');
        Storage::disk('public')->assertExists($photo);
        [$w, $h] = getimagesizefromstring(Storage::disk('public')->get($photo));
        $this->assertSame([1067, 1600], [$w, $h], 'Photo keeps its proportions and is downsized to 1600 px.');

        $this->get('/')
            ->assertSee('I build reliable web applications.')
            ->assertSee('Hello, I am a software engineer.')
            ->assertSee('Grow as an engineer.')
            ->assertSee('Portrait of Darile Wilson')
            ->assertSee('.webp', false);

        $this->put('/admin/about', ['owner_name' => 'Darile Wilson', 'professional_title' => 'Software Engineer', 'remove_photo' => '1']);
        $this->assertNull(Setting::get('profile_photo'));
        Storage::disk('public')->assertMissing($photo);
    }

    public function test_settings_update_contact_details_and_availability(): void
    {
        $this->put('/admin/settings', [
            'site_title' => 'Darile Wilson — Software Engineer',
            'contact_email' => 'hello@example.test',
            'contact_phone' => '+237 600 000 000',
            'availability_enabled' => '1',
            'availability_text' => 'Open to opportunities',
            'seo_description' => 'Custom description.',
        ])->assertRedirect('/admin/settings');

        $this->get('/')
            ->assertSee('hello@example.test')
            ->assertSee('tel:+237600000000', false)
            ->assertSee('Open to opportunities')
            ->assertSee('content="Custom description."', false);
    }

    public function test_settings_validation(): void
    {
        $this->put('/admin/settings', [
            'site_title' => '',
            'contact_email' => 'nope',
            'contact_phone' => '<script>',
            'availability_enabled' => '1',
            'availability_text' => '',
            'favicon' => UploadedFile::fake()->image('fav.png', 64, 32),
        ])->assertSessionHasErrors(['site_title', 'contact_email', 'contact_phone', 'availability_text', 'favicon']);
    }

    public function test_social_links_crud(): void
    {
        $this->post('/admin/social-links', ['platform' => 'github', 'url' => 'https://github.com/example'])->assertSessionHas('success');
        $link = SocialLink::firstOrFail();
        $this->get('/')->assertSee('https://github.com/example');

        $this->post('/admin/social-links', ['platform' => 'myspace', 'url' => 'javascript:alert(1)'])->assertSessionHasErrorsIn('social', ['platform', 'url']);

        $this->put("/admin/social-links/{$link->id}", ['platform' => 'github', 'url' => 'https://github.com/other', 'is_visible' => '0']);
        $this->get('/')->assertDontSee('https://github.com/other');

        $this->delete("/admin/social-links/{$link->id}");
        $this->assertDatabaseCount('social_links', 0);
    }

    public function test_messages_inbox(): void
    {
        $a = ContactMessage::create(['name' => 'Ann', 'email' => 'ann@example.test', 'subject' => 'Job offer', 'message' => 'We would like to hire you.']);
        ContactMessage::create(['name' => 'Bob', 'email' => 'bob@example.test', 'subject' => 'Question', 'message' => 'How are you?', 'read_at' => now()]);

        $this->get('/admin')->assertSee('Job offer');
        $this->get('/admin/messages?q=hire')->assertSee('Ann')->assertDontSee('Bob');
        $this->get('/admin/messages?filter=unread')->assertSee('Ann')->assertDontSee('Bob');

        $this->get("/admin/messages/{$a->id}")->assertOk()->assertSee('We would like to hire you.');
        $this->assertTrue($a->fresh()->isRead());

        $this->patch("/admin/messages/{$a->id}", ['read' => '0'])->assertRedirect('/admin/messages');
        $this->assertFalse($a->fresh()->isRead());

        $this->delete("/admin/messages/{$a->id}")->assertRedirect('/admin/messages');
        $this->assertModelMissing($a);
    }

    public function test_message_reply_links_are_prefilled(): void
    {
        Setting::put(['owner_name' => 'Darile Wilson', 'professional_title' => 'Software Engineer']);
        $m = ContactMessage::create(['name' => 'Ann', 'email' => 'ann@example.test', 'subject' => 'Job offer', 'message' => "Line one\nLine two"]);

        $this->get("/admin/messages/{$m->id}")
            ->assertOk()
            ->assertSee('https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=ann%40example.test&amp;su=Re%3A%20Job%20offer&amp;body=Hi%20Ann%2C', false)
            ->assertSee('target="_blank"', false)
            ->assertSee('href="mailto:ann@example.test?subject=Re%3A%20Job%20offer&amp;body=Hi%20Ann%2C', false)
            ->assertSee('%3E%20Line%20one%0A%3E%20Line%20two', false)
            ->assertSee('Best%20regards%2C%0ADarile%20Wilson%0ASoftware%20Engineer%0A%0A---', false)
            ->assertSee('data-copy="ann@example.test"', false);

        // A subject that is already a reply is not prefixed twice.
        $re = ContactMessage::create(['name' => 'Bob', 'email' => 'bob@example.test', 'subject' => 'Re: Hello', 'message' => 'Hi']);
        $this->get("/admin/messages/{$re->id}")->assertSee('su=Re%3A%20Hello&amp;', false)->assertDontSee('Re%3A%20Re%3A', false);
    }

    public function test_message_content_is_escaped_in_the_dashboard(): void
    {
        $m = ContactMessage::create(['name' => '<img src=x onerror=alert(1)>', 'email' => 'x@example.test', 'subject' => '<script>alert(1)</script>', 'message' => '<b>hi</b>']);

        $this->get("/admin/messages/{$m->id}")
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('&lt;b&gt;hi&lt;/b&gt;', false);
    }

    public function test_cv_upload_activate_preview_and_delete(): void
    {
        $pdf = fn (string $name) => UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

        $this->post('/admin/cv', ['cv' => $pdf('cv-2025.pdf'), 'activate' => '1'])->assertSessionHas('success');
        $first = CvDocument::firstOrFail();
        $this->assertTrue($first->is_active);
        Storage::disk('local')->assertExists($first->path);
        $this->assertStringNotContainsString('public', $first->path);

        $this->post('/admin/cv', ['cv' => $pdf('cv-2026.pdf'), 'activate' => '0']);
        $second = CvDocument::latest('id')->first();
        $this->assertFalse($second->is_active);

        $this->patch("/admin/cv/{$second->id}/activate");
        $this->assertTrue($second->fresh()->is_active);
        $this->assertFalse($first->fresh()->is_active);

        $this->get("/admin/cv/{$first->id}")->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get('/cv')->assertOk()->assertDownload('Darile-Wilson-CV.pdf');

        $this->delete("/admin/cv/{$second->id}");
        Storage::disk('local')->assertMissing($second->path);
        $this->get('/cv')->assertRedirect(route('contact.create', ['subject' => 'CV request']));
    }

    public function test_fake_pdfs_are_rejected(): void
    {
        $this->post('/admin/cv', ['cv' => UploadedFile::fake()->createWithContent('cv.pdf', 'MZ not really a pdf')])->assertSessionHasErrors('cv');
        $this->post('/admin/cv', ['cv' => UploadedFile::fake()->image('cv.jpg')])->assertSessionHasErrors('cv');

        $this->assertDatabaseCount('cv_documents', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }

    public function test_password_change(): void
    {
        $this->admin->update(['password' => 'Old!Passw0rd-1']);

        $this->put('/admin/account/password', ['current_password' => 'wrong', 'password' => 'N3w!Passw0rd-x', 'password_confirmation' => 'N3w!Passw0rd-x'])
            ->assertSessionHasErrorsIn('password', 'current_password');

        $this->put('/admin/account/password', ['current_password' => 'Old!Passw0rd-1', 'password' => 'weak', 'password_confirmation' => 'weak'])
            ->assertSessionHasErrorsIn('password', 'password');

        $this->put('/admin/account/password', ['current_password' => 'Old!Passw0rd-1', 'password' => 'N3w!Passw0rd-x', 'password_confirmation' => 'N3w!Passw0rd-x'])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('N3w!Passw0rd-x', $this->admin->fresh()->password));
        $this->assertSame('security', Activity::latest('id')->first()->action);
    }

    public function test_dashboard_shows_real_statistics_and_checklist(): void
    {
        ContactMessage::create(['name' => 'Ann', 'email' => 'ann@example.test', 'subject' => 'Unread one', 'message' => 'Hello there']);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Launch checklist')
            ->assertSee('Upload your profile photograph')
            ->assertSee('0 of 7 complete')
            ->assertSee('Unread one');
    }

    public function test_cv_can_be_replaced_and_previewed_inline_by_the_admin_only(): void
    {
        $pdf = fn (string $name) => UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

        $this->post('/admin/cv', ['cv' => $pdf('old.pdf'), 'activate' => '1']);
        $old = CvDocument::firstOrFail();

        $this->get('/admin/cv')->assertOk()->assertSee('CV Management')->assertSee('Current CV')->assertSee('old.pdf')
            ->assertSee('<iframe src="'.route('admin.cv.show', $old), false);

        $this->post('/admin/cv', ['cv' => $pdf('new.pdf'), 'activate' => '1', 'replace_previous' => '1'])
            ->assertRedirect(route('admin.cv.index'))->assertSessionHas('success');

        $this->assertModelMissing($old);
        Storage::disk('local')->assertMissing($old->path);
        $this->assertSame('new.pdf', CvDocument::current()->original_name);

        // The stored PDF may be framed by this site only; every other page still refuses framing.
        $this->get(route('admin.cv.show', CvDocument::current()))
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'");
        $this->get('/admin/cv')->assertHeader('X-Frame-Options', 'DENY');

        auth()->logout();
        $this->get(route('admin.cv.show', CvDocument::current()))->assertRedirect(route('admin.login'));
    }
}
