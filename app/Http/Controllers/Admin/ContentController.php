<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FeatureModule;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ContentController extends Controller
{
    protected function requireAuth(Request $request): ?RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    /* ------------------------------------------------------------------ */
    /* Feature Modules                                                    */
    /* ------------------------------------------------------------------ */

    public function featuresIndex(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $features = FeatureModule::query()->orderBy('sort_order')->paginate(15);

        return view('admin.content.features.index', compact('features'));
    }

    public function featuresCreate(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.features.create');
    }

    public function featuresStore(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:feature_modules,slug'],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['boolean'],
        ]);

        $highlights = array_filter(array_map('trim', explode("\n", $validated['highlights'] ?? '')));

        FeatureModule::create(array_merge($validated, [
            'highlights' => $highlights,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.features.index')
            ->with('saved', 'Feature module created.');
    }

    public function featuresEdit(FeatureModule $feature): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.features.edit', compact('feature'));
    }

    public function featuresUpdate(Request $request, FeatureModule $feature): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:feature_modules,slug,' . $feature->id],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['boolean'],
        ]);

        $highlights = array_filter(array_map('trim', explode("\n", $validated['highlights'] ?? '')));

        $feature->update(array_merge($validated, [
            'highlights' => $highlights,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.features.index')
            ->with('saved', 'Feature module updated.');
    }

    public function featuresDestroy(FeatureModule $feature): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $feature->delete();

        return back()->with('saved', 'Feature module deleted.');
    }

    /* ------------------------------------------------------------------ */
    /* Pricing Plans                                                      */
    /* ------------------------------------------------------------------ */

    public function pricingIndex(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $plans = PricingPlan::query()->orderBy('sort_order')->paginate(15);

        return view('admin.content.pricing.index', compact('plans'));
    }

    public function pricingCreate(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.pricing.create');
    }

    public function pricingStore(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:pricing_plans,slug'],
            'name' => ['required', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'monthly_npr' => ['nullable', 'integer', 'min:0'],
            'annual_npr' => ['nullable', 'integer', 'min:0'],
            'student_limit' => ['nullable', 'string', 'max:100'],
            'billing_note' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'is_popular' => ['boolean'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $features = array_filter(array_map('trim', explode("\n", $validated['features'] ?? '')));

        PricingPlan::create(array_merge($validated, [
            'features' => $features,
            'is_popular' => $request->boolean('is_popular'),
            'monthly_npr' => $validated['monthly_npr'] ?? 0,
            'annual_npr' => $validated['annual_npr'] ?? 0,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.pricing.index')
            ->with('saved', 'Pricing plan created.');
    }

    public function pricingEdit(PricingPlan $plan): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.pricing.edit', compact('plan'));
    }

    public function pricingUpdate(Request $request, PricingPlan $plan): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'unique:pricing_plans,slug,' . $plan->id],
            'name' => ['required', 'string', 'max:200'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'monthly_npr' => ['nullable', 'integer', 'min:0'],
            'annual_npr' => ['nullable', 'integer', 'min:0'],
            'student_limit' => ['nullable', 'string', 'max:100'],
            'billing_note' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'is_popular' => ['boolean'],
            'cta_label' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $features = array_filter(array_map('trim', explode("\n", $validated['features'] ?? '')));

        $plan->update(array_merge($validated, [
            'features' => $features,
            'is_popular' => $request->boolean('is_popular'),
            'monthly_npr' => $validated['monthly_npr'] ?? 0,
            'annual_npr' => $validated['annual_npr'] ?? 0,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.pricing.index')
            ->with('saved', 'Pricing plan updated.');
    }

    public function pricingDestroy(PricingPlan $plan): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $plan->delete();

        return back()->with('saved', 'Pricing plan deleted.');
    }

    /* ------------------------------------------------------------------ */
    /* Testimonials                                                       */
    /* ------------------------------------------------------------------ */

    public function testimonialsIndex(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $testimonials = Testimonial::query()->orderBy('sort_order')->paginate(15);

        return view('admin.content.testimonials.index', compact('testimonials'));
    }

    public function testimonialsCreate(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.testimonials.create');
    }

    public function testimonialsStore(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'quote' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:150'],
            'author_role' => ['nullable', 'string', 'max:150'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'metric_badge' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Testimonial::create(array_merge($validated, [
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.testimonials.index')
            ->with('saved', 'Testimonial created.');
    }

    public function testimonialsEdit(Testimonial $testimonial): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.testimonials.edit', compact('testimonial'));
    }

    public function testimonialsUpdate(Request $request, Testimonial $testimonial): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'quote' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:150'],
            'author_role' => ['nullable', 'string', 'max:150'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'metric_badge' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $testimonial->update(array_merge($validated, [
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.testimonials.index')
            ->with('saved', 'Testimonial updated.');
    }

    public function testimonialsDestroy(Testimonial $testimonial): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $testimonial->delete();

        return back()->with('saved', 'Testimonial deleted.');
    }

    /* ------------------------------------------------------------------ */
    /* FAQs                                                               */
    /* ------------------------------------------------------------------ */

    public function faqsIndex(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $faqs = Faq::query()->orderBy('sort_order')->paginate(15);

        return view('admin.content.faqs.index', compact('faqs'));
    }

    public function faqsCreate(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.faqs.create');
    }

    public function faqsStore(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Faq::create(array_merge($validated, [
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.faqs.index')
            ->with('saved', 'FAQ created.');
    }

    public function faqsEdit(Faq $faq): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        return view('admin.content.faqs.edit', compact('faq'));
    }

    public function faqsUpdate(Request $request, Faq $faq): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $faq->update(array_merge($validated, [
            'sort_order' => $validated['sort_order'] ?? 0,
        ]));

        return redirect()->route('admin.content.faqs.index')
            ->with('saved', 'FAQ updated.');
    }

    public function faqsDestroy(Faq $faq): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $faq->delete();

        return back()->with('saved', 'FAQ deleted.');
    }

    /* ------------------------------------------------------------------ */
    /* Landing Page & Section Settings                                     */
    /* ------------------------------------------------------------------ */

    public function settingsEdit(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $settings = SiteSetting::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.content.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $allSettings = SiteSetting::all();
        $submitted = $request->input('settings', []);

        foreach ($allSettings as $setting) {
            if ($setting->type === 'boolean') {
                $value = array_key_exists($setting->key, $submitted) && $submitted[$setting->key] ? '1' : '0';
            } else {
                $value = (string) ($submitted[$setting->key] ?? '');
            }

            if ($setting->value !== $value) {
                $setting->update(['value' => $value]);
            }
        }

        SiteSetting::clearCache();

        return redirect()->route('admin.content.settings.edit')
            ->with('saved', 'Landing page settings updated and published.');
    }
}
