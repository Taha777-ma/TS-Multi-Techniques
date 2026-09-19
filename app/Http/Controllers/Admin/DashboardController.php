<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Post;
use App\Models\Contact;
use App\Models\Testimonial;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'      => Project::count(),
            'services'      => Service::count(),
            'posts'         => Post::count(),
            'contacts'      => Contact::count(),
            'unread'        => Contact::where('status', 'unread')->count(),
            'testimonials'  => Testimonial::count(),
            'pending_testimonials' => Testimonial::where('status', 'pending')->count(),
        ];

        // ── Analytics (données réelles uniquement) ──────────────
        $analytics = [
            'visitors'   => $this->getGaVisitors(),
            'pageviews'  => $this->getGaPageviews(),
            'quotes'     => Schema::hasTable('quotes') ? \App\Models\Quote::count() : null,
            'messages'   => Contact::count(),
        ];

        $latest_contacts = Contact::latest()->take(5)->get();
        $latest_projects = Project::latest()->take(4)->get();

        return view('admin.dashboard', compact('stats', 'analytics', 'latest_contacts', 'latest_projects'));
    }

    /**
     * Retourne le nombre de visiteurs via Google Analytics 4.
     * Retourne null si GA n'est pas connecté (aucune clé configurée).
     */
    private function getGaVisitors(): ?int
    {
        if (!config('services.ga4.property_id') || !config('services.ga4.credentials')) {
            return null; // GA non connecté
        }

        // TODO: intégrer google/analytics-data ici une fois GA4 connecté
        // return app(\App\Services\GoogleAnalyticsService::class)->getVisitors();

        return null;
    }

    private function getGaPageviews(): ?int
    {
        if (!config('services.ga4.property_id') || !config('services.ga4.credentials')) {
            return null;
        }

        // TODO: idem, brancher le vrai appel GA4 ici
        return null;
    }
}
