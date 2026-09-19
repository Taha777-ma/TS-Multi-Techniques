<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect();

        // Pages statiques
        $urls->push(['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly']);
        $urls->push(['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly']);
        $urls->push(['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly']);
        $urls->push(['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'weekly']);
        $urls->push(['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly']);
        $urls->push(['loc' => route('contact'), 'priority' => '0.7', 'changefreq' => 'monthly']);

        // Services
        foreach (Service::where('is_active', true)->get() as $service) {
            $urls->push([
                'loc' => route('services.show', $service->slug),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => $service->updated_at->toAtomString(),
            ]);
        }

        // Projets publiés
        foreach (Project::published()->get() as $project) {
            $urls->push([
                'loc' => route('projects.show', $project->slug),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => $project->updated_at->toAtomString(),
            ]);
        }

        // Articles de blog publiés
        foreach (Post::where('status', 'published')->get() as $post) {
            $urls->push([
                'loc' => route('blog.show', $post->slug),
                'priority' => '0.6',
                'changefreq' => 'monthly',
                'lastmod' => $post->updated_at->toAtomString(),
            ]);
        }

        $xml = view('sitemap', compact('urls'))->render();

        return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
