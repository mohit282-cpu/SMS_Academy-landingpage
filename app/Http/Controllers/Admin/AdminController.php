<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    protected function requireAuth(Request $request): ?RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    public function showLogin(): View
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($validated, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'The provided credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('welcome_back', 'Welcome back, ' . Auth::user()->name . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('logged_out', 'You have been signed out of the admin console.');
    }

    public function dashboard(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $stats = [
            'demo_requests' => DemoRequest::count(),
            'new_leads' => DemoRequest::where('status', 'new')->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'contacted_leads' => DemoRequest::where('status', 'contacted')->count(),
        ];

        $recentLeads = DemoRequest::query()->latest()->take(10)->get();
        $recentSubscribers = NewsletterSubscriber::query()->latest('subscribed_at')->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentLeads', 'recentSubscribers'));
    }

    public function leads(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $demoRequests = DemoRequest::query()->latest()->paginate(20);

        return view('admin.leads', compact('demoRequests'));
    }

    public function updateLeadStatus(Request $request, DemoRequest $demoRequest): RedirectResponse
    {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,scheduled'],
        ]);

        $demoRequest->update(['status' => $validated['status']]);

        return back()->with('status_updated', "Lead #{$demoRequest->id} marked as {$validated['status']}.");
    }

    public function subscribers(): View|RedirectResponse
    {
        if ($redirect = $this->requireAuth(request())) {
            return $redirect;
        }

        $subscribers = NewsletterSubscriber::query()->latest('subscribed_at')->paginate(50);

        return view('admin.subscribers', compact('subscribers'));
    }
}
