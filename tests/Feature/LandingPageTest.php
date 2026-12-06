<?php

namespace Tests\Feature;

use App\Models\DemoRequest;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\LandingSeeder;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_seeded_mysql_content(): void
    {
        $this->seed(LandingSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SMS Academy');
        $response->assertSee('Admissions & Student Records');
        $response->assertSee('School Managed Cloud');
        $response->assertSee('Apex Model Secondary School');
    }

    public function test_demo_request_persists_to_database(): void
    {
        $this->seed(LandingSeeder::class);

        $response = $this->postJson('/demo-request', [
            'full_name' => 'Sita Sharma',
            'email' => 'sita@apexschool.edu.np',
            'phone' => '9841000000',
            'school_name' => 'Everest Public Academy',
            'province' => 'Bagmati Province',
            'student_count_range' => '300 - 800',
            'interested_plan' => 'Institution Managed',
            'message' => 'Need BS/AD calendar and fee ledger walkthrough.',
        ]);

        $response->assertStatus(201)->assertJson(['ok' => true]);

        $this->assertDatabaseHas('demo_requests', [
            'email' => 'sita@apexschool.edu.np',
            'school_name' => 'Everest Public Academy',
            'status' => 'new',
        ]);

        $this->get('/leads')
            ->assertRedirect('/admin/leads');
    }

    public function test_newsletter_subscription_handles_duplicates(): void
    {
        $first = $this->postJson('/newsletter', ['email' => 'Principal@School.edu.np']);
        $first->assertStatus(200)->assertJson([
            'ok' => true,
            'already_subscribed' => false,
        ]);

        $second = $this->postJson('/newsletter', ['email' => 'principal@school.edu.np']);
        $second->assertStatus(200)->assertJson([
            'ok' => true,
            'already_subscribed' => true,
        ]);

        $this->assertSame(1, NewsletterSubscriber::count());
    }

    public function test_health_endpoint_reports_database_connected(): void
    {
        $this->seed(LandingSeeder::class);

        $this->getJson('/health')
            ->assertStatus(200)
            ->assertJson([
                'database_connected' => true,
                'modules_count' => 6,
            ]);
    }

    public function test_admin_settings_control_landing_page_copy_and_visibility(): void
    {
        $this->seed(LandingSeeder::class);
        $this->seed(SiteSettingSeeder::class);

        $this->get('/admin/content/settings')
            ->assertRedirect('/admin/login');

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@smsacademy.test',
            'password' => bcrypt('secret123'),
        ]);

        $this->actingAs($admin)
            ->get('/admin/content/settings')
            ->assertStatus(200)
            ->assertSee('Landing Page & Section Settings');

        $payload = SiteSetting::pluck('value', 'key')->all();
        $payload['brand_name'] = 'Himalaya Vidya Mandir';
        $payload['hero_title_highlight'] = 'registers.';
        $payload['show_faq_section'] = '0';
        unset($payload['show_faq_section']); // unchecked checkbox in HTML form

        $this->actingAs($admin)
            ->put('/admin/content/settings', ['settings' => $payload])
            ->assertRedirect('/admin/content/settings');

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Himalaya Vidya Mandir');
        $response->assertSee('registers.');
        $response->assertDontSee('id="faq"', false);
    }

    public function test_all_public_and_admin_pages_render_without_errors(): void
    {
        $this->seed(LandingSeeder::class);
        $this->seed(SiteSettingSeeder::class);

        foreach (['/', '/features', '/nepal', '/pricing', '/testimonials', '/faq', '/demo', '/admin/login'] as $publicUrl) {
            $this->get($publicUrl)->assertStatus(200);
        }

        $admin = User::create([
            'name' => 'Portal Admin',
            'email' => 'portal@smsacademy.test',
            'password' => bcrypt('secret123'),
        ]);

        foreach ([
            '/admin',
            '/admin/leads',
            '/admin/subscribers',
            '/admin/content/settings',
            '/admin/content/features',
            '/admin/content/pricing',
            '/admin/content/testimonials',
            '/admin/content/faqs',
        ] as $adminUrl) {
            $this->actingAs($admin)->get($adminUrl)->assertStatus(200);
        }
    }
}
