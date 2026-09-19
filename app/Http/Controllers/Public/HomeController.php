<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\TeamMember;
use App\Models\Service;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class HomeController extends Controller
{
    public function index()
    {
        // ─── SEO ───────────────────────────────────────
        SEOMeta::setTitle('Entreprise de Construction & Bâtiment à Marrakech | TS Multi-Technique');
        SEOMeta::setDescription('TS Multi-Technique, entreprise de construction et de travaux techniques à Marrakech. Construction, rénovation, gros œuvre. Devis gratuit.');
        SEOMeta::setKeywords(['entreprise de construction Marrakech', 'construction villa Marrakech', 'travaux techniques Marrakech', 'TS Multi-Technique']);
        OpenGraph::setTitle('Entreprise de Construction & Bâtiment à Marrakech | TS Multi-Technique');
        OpenGraph::setDescription('Construisons ensemble votre avenir.');
        OpenGraph::setUrl(url('/'));
        OpenGraph::addProperty('type', 'website');

        // ─── Data ───────────────────────────────────────
        $services = Service::where('is_active', true)->orderBy('order')->take(8)->get();

        $featured_projects = Project::published()->featured()->with('images')->orderBy('order')->take(8)->get();
        if ($featured_projects->isEmpty()) {
            $featured_projects = Project::published()->with('images')->orderBy('order')->latest()->take(8)->get();
        }
        $latest_posts      = Post::published()->latest('published_at')->take(3)->get();
        $testimonials      = Testimonial::approved()->orderBy('order')->get();
        $team              = TeamMember::orderBy('order')->get();

        return view('public.home', compact(
            'services',
            'featured_projects',
            'latest_posts',
            'testimonials',
            'team'
        ));
    }
}
