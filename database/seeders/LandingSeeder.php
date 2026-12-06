<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FeatureModule;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class LandingSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedFeatures();
        $this->seedPricing();
        $this->seedTestimonials();
        $this->seedFaqs();
    }

    private function seedFeatures(): void
    {
        $modules = [
            [
                'slug' => 'academic-lifecycle',
                'category' => 'Academic',
                'title' => 'Admissions & Student Records',
                'subtitle' => 'From first inquiry to graduation',
                'description' => 'Keep every student profile, admission number, class/section roster, and sibling-linked parent login in one place—and promote entire classes at year-end.',
                'highlights' => [
                    'Automatic admission numbers & BS/AD birth dates',
                    'Multiple siblings linked under one parent account',
                    'One-click year-end class promotion & alumni archive',
                    'Homework, daily diary & class lesson plans',
                ],
                'icon' => 'academic',
                'badge' => 'Admissions',
                'sort_order' => 1,
            ],
            [
                'slug' => 'exams-cdc-grading',
                'category' => 'Academic',
                'title' => 'Exams, Grading & Report Cards',
                'subtitle' => '4.0 GPA, CDC Grades & Scratch PINs',
                'description' => 'Run term assessments and final exams with fast mark entry, class-wide broadsheets, and printable report cards protected by student Scratch PINs.',
                'highlights' => [
                    'Nepal CDC letter grading (A+ to E) & 4.0 GPA',
                    'Class-wide broadsheet tables for teacher review',
                    'Scratch-Card PINs so only parents view results',
                    'Exam routines & printable hall admit cards',
                ],
                'icon' => 'exams',
                'badge' => 'CDC Ready',
                'sort_order' => 2,
            ],
            [
                'slug' => 'idempotent-billing',
                'category' => 'Finance',
                'title' => 'Fee Counter & Payment Receipts',
                'subtitle' => 'Clear NPR billing with zero duplicate entries',
                'description' => 'Set up tuition, bus, and hostel fees by class, issue monthly invoices in NPR, track partial payments, and print dual-dated BS/AD receipts.',
                'highlights' => [
                    'Built-in guard prevents accidental double-charging',
                    'Partial payments, fee waivers & clear balances',
                    'Printable dual-dated (BS & AD) PDF receipts',
                    'Staff salary payroll & monthly payslips',
                ],
                'icon' => 'finance',
                'badge' => 'Accounts',
                'sort_order' => 3,
            ],
            [
                'slug' => 'nepal-localization',
                'category' => 'Localization',
                'title' => 'Dual BS/AD Calendar & Nepal Addresses',
                'subtitle' => '7 Provinces • 77 Districts • 753 Palikas',
                'description' => 'Built specifically for Nepali schools with automatic Bikram Sambat & English date sync, full Palika/Ward addresses, and IEMIS/SEE readiness.',
                'highlights' => [
                    'Nepali (BS) & English (AD) datepicker everywhere',
                    'All 7 Provinces, 77 Districts & 753 Palikas included',
                    'Bilingual English & Devanagari certificates',
                    'Nepal IEMIS school profile & SEE candidate lists',
                ],
                'icon' => 'calendar',
                'badge' => 'Dual BS / AD',
                'sort_order' => 4,
            ],
            [
                'slug' => 'library-campus-ops',
                'category' => 'Operations',
                'title' => 'Library, Transport & Hostel',
                'subtitle' => 'Everyday campus operations together',
                'description' => 'Manage library book loans and automatic overdue fines, school bus routes, hostel room beds, canteen logs, and front-gate visitor records.',
                'highlights' => [
                    'Book catalog, online requests & overdue fines',
                    'School bus routes & daily transport attendance',
                    'Hostel room & bed allocation with lunch logs',
                    'Gate visitor check-in/out & campus inventory',
                ],
                'icon' => 'library',
                'badge' => 'Campus Ops',
                'sort_order' => 5,
            ],
            [
                'slug' => 'security-pwa-push',
                'category' => 'Mobile & Access',
                'title' => '7 School Roles & Mobile App Experience',
                'subtitle' => 'Private boundaries & instant phone alerts',
                'description' => 'Every person sees only their own work—from Principal to Parent—with an installable mobile app experience and instant school notice alerts.',
                'highlights' => [
                    '7 separate portals from Principal to Parent',
                    'Sensitive student & fee pages stay private on shared PCs',
                    'Installable on phones & tablets with no app store needed',
                    'Starts completely clean with zero leftover test data',
                ],
                'icon' => 'security',
                'badge' => '7 Portals',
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
                'name' => 'Self-Hosted School Edition',
                'tagline' => 'Free open-source edition for schools with their own IT team',
                'monthly_npr' => 0,
                'annual_npr' => 0,
                'student_limit' => 'Unlimited Students',
                'billing_note' => 'Install on your own school server or cloud',
                'features' => [
                    'All 7 portals (Principal, Admin, Teacher, Accountant, Librarian, Student, Parent)',
                    'Dual BS/AD calendar & all 753 Nepal Palikas',
                    'Fee billing, dual-dated PDF receipts & payroll',
                    'Exams, CDC grading, marksheets & library loans',
                    'Installable mobile app & notice alerts',
                ],
                'is_popular' => false,
                'cta_label' => 'View Source on GitHub',
                'sort_order' => 1,
            ],
            [
                'slug' => 'institution-managed',
                'name' => 'School Managed Cloud',
                'tagline' => 'We handle hosting, daily backups, SSL & staff onboarding',
                'monthly_npr' => 6500,
                'annual_npr' => 5200,
                'student_limit' => 'Up to 1,500 Students',
                'billing_note' => 'Billed annually in NPR • Includes daily automatic backups',
                'features' => [
                    'Everything in Self-Hosted School Edition',
                    'Fast cloud hosting with automatic daily backups',
                    'Your school domain, logo & custom report card header',
                    'Guided import of your existing Excel student lists',
                    'Priority phone & WhatsApp support for your staff',
                ],
                'is_popular' => true,
                'cta_label' => 'Book Managed Demo',
                'sort_order' => 2,
            ],
            [
                'slug' => 'multi-campus-enterprise',
                'name' => 'Multi-Campus Network',
                'tagline' => 'Dedicated setup for large schools & multi-branch colleges',
                'monthly_npr' => 14500,
                'annual_npr' => 11900,
                'student_limit' => 'Unlimited Campuses & Students',
                'billing_note' => 'Dedicated server & priority support',
                'features' => [
                    'Dedicated private server for your school group',
                    'Central oversight & custom IEMIS / SEE reports',
                    'Custom SMS & online payment gateway setup',
                    'On-site training for teachers & accounts staff',
                    'Dedicated support engineer for your team',
                ],
                'is_popular' => false,
                'cta_label' => 'Talk to Our Team',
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
                'quote' => 'Moving from spreadsheets to SMS Academy cut our term fee reconciliation from four days to twenty minutes, and stopped duplicate receipt mistakes.',
                'author_name' => 'Ramesh Adhikari',
                'author_role' => 'Principal',
                'school_name' => 'Apex Model Secondary School',
                'location' => 'Birendranagar, Karnali Province',
                'metric_badge' => 'Fee Counter',
                'sort_order' => 1,
            ],
            [
                'quote' => 'Having Bikram Sambat and English dates together across admissions, daily attendance, and exam broadsheets saves our academic office hours every week.',
                'author_name' => 'Sunita Shrestha',
                'author_role' => 'Academic Coordinator',
                'school_name' => 'Himalayan Valley Academy',
                'location' => 'Lalitpur, Bagmati Province',
                'metric_badge' => 'Dual BS/AD',
                'sort_order' => 2,
            ],
            [
                'quote' => 'Parents love checking report cards with scratch-card PINs and getting instant school notices right on their phones without installing a heavy app.',
                'author_name' => 'Bikash Gurung',
                'author_role' => 'School Operations Lead',
                'school_name' => 'Gandaki Public Boarding School',
                'location' => 'Pokhara, Gandaki Province',
                'metric_badge' => 'Parent Portal',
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
                'question' => 'Does it work with Nepali Bikram Sambat (BS) and English (AD) dates?',
                'answer' => 'Yes. Every admission, daily attendance register, holiday calendar, exam schedule, and fee receipt supports both Bikram Sambat (BS) and English (AD) dates automatically.',
                'category' => 'Localization',
                'sort_order' => 1,
            ],
            [
                'question' => 'How does it prevent duplicate fee payments or receipt mistakes?',
                'answer' => 'When your accountant records a payment, the system locks that invoice during saving so accidental double-clicks or two tabs open at once can never charge a student twice.',
                'category' => 'Finance',
                'sort_order' => 2,
            ],
            [
                'question' => 'Can teachers, parents, and students use it on their phones?',
                'answer' => 'Yes. It adapts to mobile screens with a dedicated mobile navigation bar, and can be pinned to any Android or iPhone home screen without needing the Play Store or App Store.',
                'category' => 'Mobile',
                'sort_order' => 3,
            ],
            [
                'question' => 'When our school starts, will there be fake test students inside?',
                'answer' => 'No. Every new school setup starts completely clean with your own school name, logo, active BS session, and administrator login—zero sample students or dummy fee records.',
                'category' => 'Onboarding',
                'sort_order' => 4,
            ],
            [
                'question' => 'Can we control what teachers, accountants, and parents are allowed to see?',
                'answer' => 'Yes. Each of the 7 school roles has its own boundary: teachers only see their assigned classes, parents only see their own children, and fee records stay within the accounts desk.',
                'category' => 'Access',
                'sort_order' => 5,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}
