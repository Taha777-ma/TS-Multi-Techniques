<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class ServiceController extends Controller
{
    public function index()
    {
        $title = 'Services de Construction & Bâtiment à Marrakech | TS Multi-Techniques';
        $description = 'Découvrez les services de TS Multi-Techniques à Marrakech : gros œuvre, second œuvre, étanchéité, rénovation, coordination de projet et conception.';

        SEOMeta::setTitle($title, false);
        SEOMeta::setDescription($description);

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(url('/services'));
        OpenGraph::addProperty('type', 'website');

        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('public.services', compact('services'));
    }

    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $title = $service->title . ' | TS Multi-Techniques Marrakech';
        $description = $service->description ?: 'Découvrez les services de TS Multi-Techniques à Marrakech dans le domaine de la construction et du bâtiment.';

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(url('/services/' . $service->slug));
        OpenGraph::addProperty('type', 'article');

        if ($service->image) {
            OpenGraph::addImage(asset('storage/' . $service->image));
        }

        return view('public.service-detail', compact('service'));
    }
}
