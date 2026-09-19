<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class AboutController extends Controller
{
    public function index()
    {
        SEOMeta::setTitle('À Propos | Abdelhay Hantiti Architecte Paysagiste Marrakech');
        SEOMeta::setDescription('Découvrez Abdelhay Hantiti, architecte paysagiste à Marrakech. Expert en conception de jardins sur mesure, espaces verts et aménagement extérieur depuis plus de 10 ans.');
        SEOMeta::setKeywords(['Abdelhay Hantiti', 'architecte paysagiste Marrakech', 'expert jardin Marrakech', 'Atelier Hantiti équipe']);
        OpenGraph::setTitle('À Propos | Abdelhay Hantiti Architecte Paysagiste Marrakech');
        OpenGraph::setDescription('Expert en conception de jardins sur mesure à Marrakech.');
        OpenGraph::setUrl(url('/a-propos'));
        OpenGraph::addProperty('type', 'website');

        $team = TeamMember::orderBy('order')->get();

        return view('public.about', compact('team'));
    }
}
