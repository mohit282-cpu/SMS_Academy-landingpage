<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Brand & Footer
            ['group' => 'Brand & Footer', 'key' => 'brand_name', 'label' => 'Brand Name', 'type' => 'text', 'value' => 'SMS Academy', 'sort_order' => 1],
            ['group' => 'Brand & Footer', 'key' => 'brand_tagline', 'label' => 'Brand Subtitle', 'type' => 'text', 'value' => 'School Management Software', 'sort_order' => 2],
            ['group' => 'Brand & Footer', 'key' => 'brand_mark', 'label' => 'Brand Monogram (1–2 chars)', 'type' => 'text', 'value' => 'S', 'sort_order' => 3],
            ['group' => 'Brand & Footer', 'key' => 'nav_cta_label', 'label' => 'Navbar Primary Button Text', 'type' => 'text', 'value' => 'Book a Demo', 'sort_order' => 4],
            ['group' => 'Brand & Footer', 'key' => 'footer_tagline', 'label' => 'Footer Description', 'type' => 'textarea', 'value' => 'Admissions, daily attendance, fee billing, marksheets, and parent updates connected in one place.', 'sort_order' => 5],
            ['group' => 'Brand & Footer', 'key' => 'footer_note', 'label' => 'Footer Bottom Note', 'type' => 'text', 'value' => 'Built for Nepali Schools & Colleges • Bikram Sambat (BS) & AD Ready', 'sort_order' => 6],

            // Hero Section
            ['group' => 'Hero', 'key' => 'hero_eyebrow', 'label' => 'Hero Eyebrow Pill', 'type' => 'text', 'value' => 'Built for Nepali Schools · Dual BS & AD', 'sort_order' => 10],
            ['group' => 'Hero', 'key' => 'hero_title_prefix', 'label' => 'Hero Headline (Before Highlight)', 'type' => 'text', 'value' => 'Run your whole school without chasing', 'sort_order' => 11],
            ['group' => 'Hero', 'key' => 'hero_title_highlight', 'label' => 'Hero Highlighted Word (Underlined)', 'type' => 'text', 'value' => 'spreadsheets.', 'sort_order' => 12],
            ['group' => 'Hero', 'key' => 'hero_subtitle', 'label' => 'Hero Subtitle', 'type' => 'textarea', 'value' => 'Admissions, daily attendance, fee billing, exam report cards, library loans, and parent updates stay connected in one place—so your staff never enters the same student details twice.', 'sort_order' => 13],
            ['group' => 'Hero', 'key' => 'hero_primary_cta', 'label' => 'Hero Primary Button Text', 'type' => 'text', 'value' => 'Book a Free Demo', 'sort_order' => 14],
            ['group' => 'Hero', 'key' => 'hero_secondary_cta', 'label' => 'Hero Secondary Button Text', 'type' => 'text', 'value' => 'See Inside the Software', 'sort_order' => 15],
            ['group' => 'Hero', 'key' => 'hero_stat_1_val', 'label' => 'Stat 1 Value', 'type' => 'text', 'value' => '7 Roles', 'sort_order' => 16],
            ['group' => 'Hero', 'key' => 'hero_stat_1_lbl', 'label' => 'Stat 1 Label', 'type' => 'text', 'value' => 'Principal, Staff, Parents & Students', 'sort_order' => 17],
            ['group' => 'Hero', 'key' => 'hero_stat_2_val', 'label' => 'Stat 2 Value', 'type' => 'text', 'value' => 'BS & AD', 'sort_order' => 18],
            ['group' => 'Hero', 'key' => 'hero_stat_2_lbl', 'label' => 'Stat 2 Label', 'type' => 'text', 'value' => 'Nepali & English dates synced', 'sort_order' => 19],
            ['group' => 'Hero', 'key' => 'hero_stat_3_val', 'label' => 'Stat 3 Value', 'type' => 'text', 'value' => '753 Palikas', 'sort_order' => 20],
            ['group' => 'Hero', 'key' => 'hero_stat_3_lbl', 'label' => 'Stat 3 Label', 'type' => 'text', 'value' => 'Nepal provinces & wards built in', 'sort_order' => 21],

            // Section Visibility Toggles
            ['group' => 'Section Visibility', 'key' => 'show_marquee', 'label' => 'Show Marquee Ticker', 'type' => 'boolean', 'value' => '1', 'sort_order' => 30],
            ['group' => 'Section Visibility', 'key' => 'show_tour_section', 'label' => 'Show Lifecycle & Interactive Tour', 'type' => 'boolean', 'value' => '1', 'sort_order' => 31],
            ['group' => 'Section Visibility', 'key' => 'show_mobile_gallery', 'label' => 'Show Mobile Screens Gallery', 'type' => 'boolean', 'value' => '1', 'sort_order' => 32],
            ['group' => 'Section Visibility', 'key' => 'show_people_section', 'label' => 'Show Campus People Stories', 'type' => 'boolean', 'value' => '1', 'sort_order' => 33],
            ['group' => 'Section Visibility', 'key' => 'show_features_section', 'label' => 'Show Feature Modules Grid', 'type' => 'boolean', 'value' => '1', 'sort_order' => 34],
            ['group' => 'Section Visibility', 'key' => 'show_rbac_section', 'label' => 'Show Roles & Nepal Section', 'type' => 'boolean', 'value' => '1', 'sort_order' => 35],
            ['group' => 'Section Visibility', 'key' => 'show_stories_section', 'label' => 'Show School Testimonials', 'type' => 'boolean', 'value' => '1', 'sort_order' => 36],
            ['group' => 'Section Visibility', 'key' => 'show_pricing_section', 'label' => 'Show Pricing Plans', 'type' => 'boolean', 'value' => '1', 'sort_order' => 37],
            ['group' => 'Section Visibility', 'key' => 'show_faq_section', 'label' => 'Show FAQ Section', 'type' => 'boolean', 'value' => '1', 'sort_order' => 38],
            ['group' => 'Section Visibility', 'key' => 'show_demo_section', 'label' => 'Show Demo Booking Section', 'type' => 'boolean', 'value' => '1', 'sort_order' => 39],

            // Section Headings & Marquee
            ['group' => 'Section Copy', 'key' => 'marquee_items', 'label' => 'Marquee Items (one per line)', 'type' => 'textarea', 'value' => "One-Tap Daily Attendance (BS & AD)\nError-Free Fee Billing & Dual-Dated Receipts\nCDC Letter Grading, 4.0 GPA & Marksheets\nSibling-Linked Parent Portal\nLibrary Book Loans & Overdue Fines\nBus Routes, Hostel Beds & Visitor Logs\n7 Provinces • 77 Districts • 753 Palikas\nInstallable Mobile App (No App Store Needed)", 'sort_order' => 50],
            ['group' => 'Section Copy', 'key' => 'tour_heading', 'label' => 'Lifecycle & Tour Heading', 'type' => 'text', 'value' => 'From first admission to graduation—every school task connects automatically.', 'sort_order' => 51],
            ['group' => 'Section Copy', 'key' => 'tour_subheading', 'label' => 'Lifecycle & Tour Subheading', 'type' => 'textarea', 'value' => 'When your front desk admits a student once, their class roster, attendance register, fee ledger, library card, and parent portal are ready right away.', 'sort_order' => 52],
            ['group' => 'Section Copy', 'key' => 'mobile_heading', 'label' => 'Mobile Gallery Heading', 'type' => 'text', 'value' => 'Teachers, accountants, and parents can use it right from their phones.', 'sort_order' => 53],
            ['group' => 'Section Copy', 'key' => 'mobile_subheading', 'label' => 'Mobile Gallery Subheading', 'type' => 'textarea', 'value' => 'Every mobile screen includes the floating Liquid Glass navigation bar at the bottom so daily roll call, fee checks, and report cards feel natural with one thumb.', 'sort_order' => 54],
            ['group' => 'Section Copy', 'key' => 'people_heading', 'label' => 'Campus People Heading', 'type' => 'text', 'value' => 'Software that respects the people who run your school.', 'sort_order' => 55],
            ['group' => 'Section Copy', 'key' => 'people_subheading', 'label' => 'Campus People Subheading', 'type' => 'textarea', 'value' => 'Technology shouldn’t add extra clicks to a busy morning. Here is what a calmer school day looks like for every person on campus.', 'sort_order' => 56],
            ['group' => 'Section Copy', 'key' => 'features_heading', 'label' => 'Features Heading', 'type' => 'text', 'value' => 'Everything your campus needs in one calm workspace.', 'sort_order' => 57],
            ['group' => 'Section Copy', 'key' => 'features_subheading', 'label' => 'Features Subheading', 'type' => 'textarea', 'value' => 'Filter by department to see how SMS Academy supports your academic team, fee counter, library, and families.', 'sort_order' => 58],
            ['group' => 'Section Copy', 'key' => 'rbac_heading', 'label' => 'Roles & Nepal Heading', 'type' => 'text', 'value' => 'Everyone sees what they need—and nothing they shouldn’t.', 'sort_order' => 59],
            ['group' => 'Section Copy', 'key' => 'rbac_subheading', 'label' => 'Roles & Nepal Subheading', 'type' => 'textarea', 'value' => 'Teachers only see their assigned classes, parents only see their own children, and fee records stay strictly within the accounts desk.', 'sort_order' => 60],
            ['group' => 'Section Copy', 'key' => 'stories_heading', 'label' => 'Testimonials Heading', 'type' => 'text', 'value' => 'Heard from principals and coordinators using it every day.', 'sort_order' => 61],
            ['group' => 'Section Copy', 'key' => 'stories_subheading', 'label' => 'Testimonials Subheading', 'type' => 'textarea', 'value' => 'Real stories from school teams who traded late-night spreadsheet checks for calmer evenings.', 'sort_order' => 62],
            ['group' => 'Section Copy', 'key' => 'pricing_heading', 'label' => 'Pricing Heading', 'type' => 'text', 'value' => 'Host it on your own school server, or let our team manage it for you.', 'sort_order' => 63],
            ['group' => 'Section Copy', 'key' => 'pricing_subheading', 'label' => 'Pricing Subheading', 'type' => 'textarea', 'value' => 'Choose the option that fits your school’s size and IT comfort level.', 'sort_order' => 64],
            ['group' => 'Section Copy', 'key' => 'faq_heading', 'label' => 'FAQ Heading', 'type' => 'text', 'value' => 'The questions schools usually ask before getting started.', 'sort_order' => 65],
            ['group' => 'Section Copy', 'key' => 'faq_subheading', 'label' => 'FAQ Subheading', 'type' => 'text', 'value' => 'Clear, honest answers—no call required.', 'sort_order' => 66],
            ['group' => 'Section Copy', 'key' => 'demo_heading', 'label' => 'Demo Section Heading', 'type' => 'text', 'value' => 'See SMS Academy running with your own school’s timetable and fee structure.', 'sort_order' => 67],
            ['group' => 'Section Copy', 'key' => 'demo_subheading', 'label' => 'Demo Section Subheading', 'type' => 'textarea', 'value' => 'Tell us a little about your school, and we’ll set up a calm 20-minute walkthrough showing admissions, BS/AD attendance, report cards, and fee receipts.', 'sort_order' => 68],
            ['group' => 'Section Copy', 'key' => 'demo_form_title', 'label' => 'Demo Form Card Title', 'type' => 'text', 'value' => 'Let’s walk through it together', 'sort_order' => 69],
            ['group' => 'Section Copy', 'key' => 'demo_form_subtitle', 'label' => 'Demo Form Card Subtitle', 'type' => 'text', 'value' => 'No sales pressure—we’ll prepare a friendly walkthrough for your team.', 'sort_order' => 70],
        ];

        foreach ($items as $item) {
            SiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }

        SiteSetting::clearCache();
    }
}
