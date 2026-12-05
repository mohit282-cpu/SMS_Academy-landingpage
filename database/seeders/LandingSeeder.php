<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FeatureModule;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LandingSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedFeatures();
        $this->seedPricing();
        $this->seedTestimonials();
        $this->seedFaqs();
        $this->seedAdminUser();
    }

    private function seedFeatures(): void
    {
        $modules = [
            [
                'slug' => 'academic-lifecycle',
                'category' => 'Academic',
                'title' => 'Student Lifecycle & Bulk Promotions',
                'subtitle' => 'From Admission Inquiry to Alumni Archive',
                'description' => 'Manage multi-term sessions with automated ADM_No generation, class/section rosters, sibling-linked parent portals, and end-of-year class promotion or graduation rollovers.',
                'highlights' => [
                    'Configurable ADM_No admission numbering & dual BS/AD DOB',
                    'Unified parent portal linking multiple siblings',
                    'One-click bulk promotion, retention, or alumni archive',
                    'Homework, daily diary, lesson plans & e-learning quizzes',
                ],
                'icon' => 'academic',
                'badge' => 'Core Engine',
                'sort_order' => 1,
            ],
            [
                'slug' => 'exams-cdc-grading',
                'category' => 'Academic',
                'title' => 'Exams, Continuous Assessment & CDC Grading',
                'subtitle' => '4.0 GPA, CDC Letter Grades & Scratch PINs',
                'description' => 'Run 1st CA, Mid-Term, 2nd CA, and Final Examinations with spreadsheet-speed batch mark entry, broadsheet tabulation, and watermarked PDF marksheets.',
                'highlights' => [
                    'Nepal CDC letter grading (A+ to E) & 4.0 GPA scales',
                    'Class-wide broadsheet tabulation for faculty moderation',
                    'Marksheet Scratch-Card PIN verification for parents',
                    'Exam routine builder & printable admit cards',
                ],
                'icon' => 'exams',
                'badge' => 'CDC Compliant',
                'sort_order' => 2,
            ],
            [
                'slug' => 'idempotent-billing',
                'category' => 'Finance',
                'title' => 'Idempotent Fee Billing & Financial Ledger',
                'subtitle' => 'MySQL InnoDB Row-Level Transaction Locks',
                'description' => 'Eliminate duplicate billing and race conditions. Generate term or monthly invoices in NPR, track partial payments, and issue dual-dated thermal or A4 PDF receipts.',
                'highlights' => [
                    'MySQL lockForUpdate() + client idempotency keys',
                    'Partial payments, concessions & reversal audit trail',
                    'Dual-dated (BS & AD) watermarked PDF receipts',
                    'Integrated general ledger, payroll & payslip generation',
                ],
                'icon' => 'finance',
                'badge' => 'InnoDB Lock',
                'sort_order' => 3,
            ],
            [
                'slug' => 'nepal-localization',
                'category' => 'Localization',
                'title' => 'Dual BS/AD Calendar & Nepal Governance',
                'subtitle' => '7 Provinces • 77 Districts • 753 Palikas',
                'description' => 'Built natively for Nepali institutions with algorithmic Bikram Sambat ↔ Gregorian conversion, cascading Palika/Ward addressing, and IEMIS/SEE data export.',
                'highlights' => [
                    'Real-time Bikram Sambat (BS) & AD datepicker & FullCalendar',
                    'Pre-seeded 7 Provinces, 77 Districts & 753 Local Levels',
                    'Bilingual English & Devanagari certificate support',
                    'Nepal IEMIS profile, curriculum & SEE candidate JSON export',
                ],
                'icon' => 'calendar',
                'badge' => 'Dual BS / AD',
                'sort_order' => 4,
            ],
            [
                'slug' => 'library-campus-ops',
                'category' => 'Operations',
                'title' => 'Library, Transport, Hostel & Campus Ops',
                'subtitle' => 'Unified Physical Campus Administration',
                'description' => 'Track ISBN book inventory with online reservations and automated daily overdue fines, alongside bus route attendance, hostel beds, visitor logs, and canteen records.',
                'highlights' => [
                    'ISBN book registry, online requests & automatic overdue fines',
                    'Bus route assignment & daily transport attendance',
                    'Hostel dormitory room/bed allocation & lunch logs',
                    'Visitor gate pass check-in/out & inventory tracking',
                ],
                'icon' => 'library',
                'badge' => 'Full Campus',
                'sort_order' => 5,
            ],
            [
                'slug' => 'security-pwa-push',
                'category' => 'Security & PWA',
                'title' => 'Enterprise RBAC, Audit Trail & Offline PWA',
                'subtitle' => '7 Isolated Roles & VAPID Web Push',
                'description' => 'Strict 7-role authorization gates, anti-SSRF Web Push validation, private no-store cache headers, and an installable Progressive Web App with a mobile touch dock.',
                'highlights' => [
                    '7 isolated roles from Super Admin to Student & Parent',
                    'Anti-SSRF PushEndpointValidator & RFC8292 VAPID push',
                    'Installable PWA with offline service worker & 44px touch dock',
                    'Zero-demo clean installer via php artisan sms:install',
                ],
                'icon' => 'security',
                'badge' => 'PWA + RBAC',
                'sort_order' => 6,
            ],
        ];

        foreach ($modules as $module) {
            FeatureModule::updateOrCreate(
                ['slug' => $module['slug']],
                array_merge($module, ['is_featured' => true])
            );
        }
    }

    private function seedPricing(): void
    {
        $plans = [
            [
                'slug' => 'community-self-hosted',
                'name' => 'Self-Hosted Core',
                'tagline' => 'Open-source MIT foundation for tech-enabled schools',
                'monthly_npr' => 0,
                'annual_npr' => 0,
                'student_limit' => 'Unlimited Students',
                'billing_note' => 'MIT Licensed • Deploy on your own LAMP/LEMP server',
                'features' => [
                    'Full Laravel 8 + PHP 8.2 + MySQL 8.0 codebase',
                    '7-Role RBAC & php artisan sms:install clean setup',
                    'Dual BS/AD Calendar & 753 Palika cascade',
                    'Idempotent Fee Ledger & PDF Receipts',
                    'PWA Offline Shell & VAPID Web Push',
                ],
                'is_popular' => false,
                'cta_label' => 'Clone on GitHub',
                'sort_order' => 1,
            ],
            [
                'slug' => 'institution-managed',
                'name' => 'Institution Managed',
                'tagline' => 'Turnkey cloud hosting, backups & priority onboarding',
                'monthly_npr' => 6500,
                'annual_npr' => 5200,
                'student_limit' => 'Up to 1,500 Students',
                'billing_note' => 'Billed annually in NPR • Includes SSL & daily MySQL snapshots',
                'features' => [
                    'Everything in Self-Hosted Core',
                    'Managed NVMe cloud hosting + automated daily backups',
                    'Custom school domain, crest & bilingual marksheet templates',
                    'Dedicated data migration from Excel / legacy software',
                    'Priority phone & WhatsApp support for staff',
                ],
                'is_popular' => true,
                'cta_label' => 'Book Managed Demo',
                'sort_order' => 2,
            ],
            [
                'slug' => 'multi-campus-enterprise',
                'name' => 'Multi-Campus Enterprise',
                'tagline' => 'Dedicated infrastructure for school networks & colleges',
                'monthly_npr' => 14500,
                'annual_npr' => 11900,
                'student_limit' => 'Unlimited Campuses & Students',
                'billing_note' => 'Custom SLA • Dedicated MySQL InnoDB cluster',
                'features' => [
                    'Isolated dedicated server & database cluster',
                    'Centralized audit log streaming & custom IEMIS exports',
                    'Custom payment gateway & SMS provider integrations',
                    'On-site faculty & accountant training workshops',
                    '24/7 SLA with dedicated solutions engineer',
                ],
                'is_popular' => false,
                'cta_label' => 'Contact Sales',
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            PricingPlan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }

    private function seedTestimonials(): void
    {
        $items = [
            [
                'quote' => 'Switching from spreadsheets to SMS Academy cut our term billing reconciliation from four days to twenty minutes. The MySQL row-level locking completely stopped duplicate receipt issues.',
                'author_name' => 'Ramesh Adhikari',
                'author_role' => 'Principal',
                'school_name' => 'Apex Model Secondary School',
                'location' => 'Birendranagar, Karnali Province',
                'metric_badge' => '1,450+ Students',
                'sort_order' => 1,
            ],
            [
                'quote' => 'Having Bikram Sambat and Gregorian dates synchronized across admissions, attendance, and exam broadsheets saved our academic office countless hours every single term.',
                'author_name' => 'Sunita Shrestha',
                'author_role' => 'Academic Coordinator',
                'school_name' => 'Himalayan Valley Academy',
                'location' => 'Lalitpur, Bagmati Province',
                'metric_badge' => 'Dual BS/AD Native',
                'sort_order' => 2,
            ],
            [
                'quote' => 'Parents love checking marksheets with scratch-card PINs and receiving instant PWA push notifications on their phones without installing a heavy app from an app store.',
                'author_name' => 'Bikash Gurung',
                'author_role' => 'IT & Operations Lead',
                'school_name' => 'Gandaki Public Boarding School',
                'location' => 'Pokhara, Gandaki Province',
                'metric_badge' => '98% Parent Adoption',
                'sort_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::updateOrCreate(
                ['school_name' => $item['school_name']],
                $item
            );
        }
    }

    private function seedFaqs(): void
    {
        $faqs = [
            [
                'question' => 'What technology stack powers SMS Academy?',
                'answer' => 'SMS Academy is built on PHP 8.2+ (strict typing), Laravel MVC, and MySQL 8.0 / MariaDB with ACID InnoDB transactions. It uses Blade templates, DomPDF for watermarked receipts/marksheets, and native Web Push (RFC 8292) for PWA notifications.',
                'category' => 'Architecture',
                'sort_order' => 1,
            ],
            [
                'question' => 'How does the Bikram Sambat (BS) dual-calendar engine work?',
                'answer' => 'An algorithmic converter translates dates between Bikram Sambat (BS) and Gregorian (AD) across admissions, attendance, fee due dates, holidays, and official PDF receipts—supporting both English and Devanagari labels.',
                'category' => 'Localization',
                'sort_order' => 2,
            ],
            [
                'question' => 'How are fee payments protected against double-charging?',
                'answer' => 'Every payment endpoint opens a MySQL InnoDB transaction with row-level locking (lockForUpdate) and validates a client idempotency key, returning a 409 Conflict or cached receipt if a duplicate submission occurs.',
                'category' => 'Finance',
                'sort_order' => 3,
            ],
            [
                'question' => 'Can we deploy SMS Academy with zero demo data for a new school?',
                'answer' => 'Yes. Running php artisan sms:install validates your MySQL connection, applies migrations, seeds only official Nepal reference data (7 Provinces, 77 Districts, 753 Palikas), and interactively provisions your Super Admin account.',
                'category' => 'Deployment',
                'sort_order' => 4,
            ],
            [
                'question' => 'Does it work on mobile devices without Play Store or App Store downloads?',
                'answer' => 'Yes. SMS Academy ships as an installable Progressive Web App (PWA) with an offline service worker, a 44px WCAG-compliant mobile bottom touch dock, and VAPID Web Push notifications.',
                'category' => 'PWA & Mobile',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }

    private function seedAdminUser(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smsacademy.edu.np'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
