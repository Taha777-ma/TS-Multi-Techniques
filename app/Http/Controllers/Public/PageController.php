<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\Contact;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class PageController extends Controller
{
    public function about()
    {
        SEOMeta::setTitle('À Propos | TS Multi-Technique — Construction à Marrakech');
        SEOMeta::setDescription('Découvrez TS Multi-Technique, entreprise de construction et de travaux techniques à Marrakech. Notre équipe, notre expertise et notre engagement qualité.');
        SEOMeta::setKeywords(['à propos TS Multi-Technique', 'entreprise construction Marrakech', 'équipe construction Marrakech']);
        OpenGraph::setTitle('À Propos | TS Multi-Technique');
        OpenGraph::setDescription('Découvrez notre équipe et notre expertise en construction à Marrakech.');
        OpenGraph::setUrl(url('/a-propos'));
        OpenGraph::addProperty('type', 'website');

        $team = TeamMember::orderBy('order')->get();
        return view('public.about', compact('team'));
    }

    public function contact()
    {
        SEOMeta::setTitle('Contact | TS Multi-Technique — Devis Gratuit Marrakech');
        SEOMeta::setDescription('Contactez TS Multi-Technique pour votre projet de construction ou rénovation à Marrakech. Devis gratuit et réponse sous 24h.');
        SEOMeta::setKeywords(['contact TS Multi-Technique', 'devis construction Marrakech', 'entreprise construction contact']);
        OpenGraph::setTitle('Contact | TS Multi-Technique');
        OpenGraph::setDescription('Contactez-nous pour un devis gratuit et personnalisé.');
        OpenGraph::setUrl(url('/contact'));
        OpenGraph::addProperty('type', 'website');

        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        Contact::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        return back()->with('success', 'Votre message a bien été envoyé ! Nous vous répondrons dans les 24h.');
    }
}
