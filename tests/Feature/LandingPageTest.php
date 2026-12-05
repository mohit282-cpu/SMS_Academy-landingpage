<?php

namespace Tests\Feature;

use App\Models\DemoRequest;
use App\Models\NewsletterSubscriber;
use Database\Seeders\LandingSeeder;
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
        $response->assertSee('Student Lifecycle & Bulk Promotions');
        $response->assertSee('Institution Managed');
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
            ->assertStatus(200)
            ->assertSee('Everest Public Academy');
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
}
