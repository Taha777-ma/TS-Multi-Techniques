<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class ContactController extends Controller
{
    public function index()
    {
        SEOMeta::setTitle('Contactez Atelier Hantiti | Architecte Paysagiste Marrakech');
        SEOMeta::setDescription('Contactez Atelier Hantiti pour vos projets d\'aménagement paysager à Marrakech. Devis gratuit. Zenith Business Center, Marrakech.');
        SEOMeta::setKeywords(['contact architecte paysagiste Marrakech', 'devis jardin Marrakech', 'Atelier Hantiti contact']);
        OpenGraph::setTitle('Contactez Atelier Hantiti | Architecte Paysagiste Marrakech');
        OpenGraph::setDescription('Demandez un devis gratuit pour votre projet paysager à Marrakech.');
        OpenGraph::setUrl(url('/contact'));
        OpenGraph::addProperty('type', 'website');

        return view('public.contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        Contact::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        return back()->with('success', 'Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.');
    }
}
