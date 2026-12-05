<?php

namespace App\Http\Controllers;

use App\Models\DemoRequest;
use App\Models\Faq;
use App\Models\FeatureModule;
use App\Models\NewsletterSubscriber;
use App\Models\PricingPlan;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $modules = FeatureModule::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        $featured = $modules->take(3);
        $plans = PricingPlan::query()->orderBy('sort_order')->get();
        $testimonials = Testimonial::query()->orderBy('sort_order')->get();
        $faqs = Faq::query()->orderBy('sort_order')->get();
        $rbacMatrix = $this->rbacMatrixData();
        $provinces = [
            'Koshi Province',
            'Madhesh Province',
            'Bagmati Province',
            'Gandaki Province',
            'Lumbini Province',
            'Karnali Province',
            'Sudurpashchim Province',
        ];
        $demoCount = DemoRequest::count();

        return view('landing.home', compact(
            'featured',
            'modules',
            'plans',
            'testimonials',
            'faqs',
            'rbacMatrix',
            'provinces',
            'demoCount'
        ));
    }

    public function features(): View
    {
        $modules = FeatureModule::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->get();

        $categories = $modules->pluck('category')->unique();

        return view('landing.features', compact('modules', 'categories'));
    }

    public function pricing(): View
    {
        $plans = PricingPlan::query()
            ->orderBy('sort_order')
            ->get();

        return view('landing.pricing', compact('plans'));
    }

    public function testimonials(): View
    {
        $testimonials = Testimonial::query()
            ->orderBy('sort_order')
            ->get();

        return view('landing.testimonials', compact('testimonials'));
    }

    public function faq(): View
    {
        $faqs = Faq::query()
            ->orderBy('sort_order')
            ->get();

        return view('landing.faq', compact('faqs'));
    }

    public function nepal(): View
    {
        $rbacMatrix = $this->rbacMatrixData();

        $provinces = [
            'Koshi Province',
            'Madhesh Province',
            'Bagmati Province',
            'Gandaki Province',
            'Lumbini Province',
            'Karnali Province',
            'Sudurpashchim Province',
        ];

        return view('landing.nepal', compact('rbacMatrix', 'provinces'));
    }

    public function demo(): View
    {
        $provinces = [
            'Koshi Province',
            'Madhesh Province',
            'Bagmati Province',
            'Gandaki Province',
            'Lumbini Province',
            'Karnali Province',
            'Sudurpashchim Province',
        ];

        $plans = PricingPlan::query()->orderBy('sort_order')->get();

        return view('landing.demo', compact('provinces', 'plans'));
    }

    public function storeDemoRequest(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'school_name' => ['required', 'string', 'max:180'],
            'province' => ['nullable', 'string', 'max:64'],
            'student_count_range' => ['nullable', 'string', 'max:64'],
            'interested_plan' => ['nullable', 'string', 'max:64'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $demo = DemoRequest::create(array_merge($validated, [
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Your demo request has been recorded. Our engineering team will reach out shortly.',
                'reference_id' => 'SMS-' . str_pad((string) $demo->id, 5, '0', STR_PAD_LEFT),
            ], 201);
        }

        return redirect()
            ->to(route('landing.demo'))
            ->with('demo_success', 'Demo request #' . str_pad((string) $demo->id, 5, '0', STR_PAD_LEFT) . ' saved to MySQL. We will contact you shortly.');
    }

    public function subscribeNewsletter(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'source' => ['nullable', 'string', 'max:64'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => strtolower($validated['email'])],
            [
                'source' => $validated['source'] ?? 'footer',
                'subscribed_at' => now(),
            ]
        );

        $already = ! $subscriber->wasRecentlyCreated;

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'already_subscribed' => $already,
                'message' => $already
                    ? 'You are already subscribed to SMS Academy release updates.'
                    : 'Subscribed! You will receive SMS Academy release notes and security advisories.',
            ]);
        }

        return redirect()
            ->to(route('landing.home') . '#newsletter')
            ->with('newsletter_success', $already ? 'Already subscribed to release updates.' : 'Subscribed to SMS Academy updates!');
    }

    public function leads(): View
    {
        $demoRequests = DemoRequest::query()->latest()->paginate(20);
        $subscribers = NewsletterSubscriber::query()->latest('subscribed_at')->take(50)->get();

        return view('landing.leads', compact('demoRequests', 'subscribers'));
    }

    public function updateLeadStatus(Request $request, DemoRequest $demoRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,scheduled'],
        ]);

        $demoRequest->update(['status' => $validated['status']]);

        return back()->with('status_updated', "Lead #{$demoRequest->id} marked as {$validated['status']}.");
    }

    public function health(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }

        return response()->json([
            'app' => config('app.name'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_connected' => $dbOk,
            'modules_count' => $dbOk ? FeatureModule::count() : 0,
            'demo_requests_count' => $dbOk ? DemoRequest::count() : 0,
        ], $dbOk ? 200 : 503);
    }

    public function digitalNepal(): View
    {
        return view('digital-nepal.demo');
    }

    private function rbacMatrixData(): array
    {
        return [
            'roles' => [
                ['key' => 'super_admin', 'label' => 'Super Admin', 'scope' => 'Full system, clean installer & audit trail'],
                ['key' => 'admin', 'label' => 'Admin', 'scope' => 'Admissions, classes, staff, events & notices'],
                ['key' => 'accountant', 'label' => 'Accountant', 'scope' => 'Fee structures, invoicing & idempotent receipts'],
                ['key' => 'librarian', 'label' => 'Librarian', 'scope' => 'ISBN catalog, loans, reservations & fines'],
                ['key' => 'teacher', 'label' => 'Teacher', 'scope' => 'Assigned classes, attendance, marks & materials'],
                ['key' => 'student', 'label' => 'Student', 'scope' => 'Timetable, self-invoices, PIN marksheets & library'],
                ['key' => 'parent', 'label' => 'Parent', 'scope' => 'Linked children attendance, fees & marksheets'],
            ],
            'rows' => [
                ['module' => 'System Settings & Clean Installer', 'super_admin' => 'full', 'admin' => 'none', 'accountant' => 'none', 'librarian' => 'none', 'teacher' => 'none', 'student' => 'none', 'parent' => 'none'],
                ['module' => 'Audit Logs & Security Trail', 'super_admin' => 'full', 'admin' => 'none', 'accountant' => 'none', 'librarian' => 'none', 'teacher' => 'none', 'student' => 'none', 'parent' => 'none'],
                ['module' => 'Student Admissions & Profiles', 'super_admin' => 'full', 'admin' => 'full', 'accountant' => 'read', 'librarian' => 'read', 'teacher' => 'read', 'student' => 'read', 'parent' => 'read'],
                ['module' => 'Student Daily Attendance (BS/AD)', 'super_admin' => 'full', 'admin' => 'full', 'accountant' => 'none', 'librarian' => 'none', 'teacher' => 'full', 'student' => 'read', 'parent' => 'read'],
                ['module' => 'Marks Entry & CDC Tabulation', 'super_admin' => 'full', 'admin' => 'full', 'accountant' => 'none', 'librarian' => 'none', 'teacher' => 'full', 'student' => 'read', 'parent' => 'read'],
                ['module' => 'Fee Ledger & Payment Receipts', 'super_admin' => 'full', 'admin' => 'read', 'accountant' => 'full', 'librarian' => 'none', 'teacher' => 'none', 'student' => 'read', 'parent' => 'read'],
                ['module' => 'Library Loans & Overdue Fines', 'super_admin' => 'full', 'admin' => 'read', 'accountant' => 'none', 'librarian' => 'full', 'teacher' => 'read', 'student' => 'read', 'parent' => 'none'],
                ['module' => 'Study Materials & Homework', 'super_admin' => 'full', 'admin' => 'full', 'accountant' => 'none', 'librarian' => 'none', 'teacher' => 'full', 'student' => 'read', 'parent' => 'read'],
            ],
        ];
    }
}
