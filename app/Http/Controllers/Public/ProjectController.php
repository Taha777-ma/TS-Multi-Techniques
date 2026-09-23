<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Category;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        SEOMeta::setTitle('Nos Projets de Construction à Marrakech | TS Multi-Technique');
        SEOMeta::setDescription('Découvrez les réalisations de TS Multi-Technique : villas, immeubles, rénovations à Marrakech. Portfolio de projets de construction sur mesure.');
        SEOMeta::setKeywords(['projets construction Marrakech', 'villas Marrakech', 'réalisations entreprise construction', 'portfolio TS Multi-Technique']);
        OpenGraph::setTitle('Nos Projets de Construction à Marrakech | TS Multi-Technique');
        OpenGraph::setDescription('Découvrez les réalisations de TS Multi-Technique à Marrakech.');
        OpenGraph::setUrl(url('/projets'));
        OpenGraph::addProperty('type', 'website');

        $query = Project::published()->with(['category', 'images'])->orderBy('order');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $projects   = $query->paginate(9)->withQueryString();
        $categories = Category::where('type', 'projet')->get();

        return view('public.projects', compact('projects', 'categories'));
    }

    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->where('status', 'published')
            ->with(['images', 'category'])
            ->firstOrFail();

        SEOMeta::setTitle($project->title . ' | TS Multi-Technique Marrakech');
        SEOMeta::setDescription($project->excerpt ?? 'Découvrez ce projet de construction réalisé par TS Multi-Technique à Marrakech.');
        SEOMeta::setKeywords([$project->title, 'projet construction Marrakech', 'TS Multi-Technique']);
        OpenGraph::setTitle($project->title . ' | TS Multi-Technique');
        OpenGraph::setDescription($project->excerpt ?? 'Projet de construction à Marrakech.');
        OpenGraph::setUrl(url('/projets/' . $project->slug));
        OpenGraph::addProperty('type', 'article');

        if ($project->cover_image) {
            OpenGraph::addImage(asset('storage/' . $project->cover_image));
        } elseif ($coverPath = $project->resolvedCoverPath()) {
            OpenGraph::addImage(asset('storage/' . $coverPath));
        }

        $related = Project::published()
            ->with(['images', 'category'])
            ->where('id', '!=', $project->id)
            ->take(3)->get();

        return view('public.project-detail', compact('project', 'related'));
    }
}