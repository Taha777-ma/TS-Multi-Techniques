<?php

namespace App\Helpers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;

class Seo
{
    public static function home(): void
    {
        SEOMeta::setTitle('Entreprise de Construction & Rénovation à Marrakech | TS Multi-Technique');
        SEOMeta::setDescription('TS Multi-Technique, entreprise de construction et de travaux techniques à Marrakech. Qualité, fiabilité et expertise pour tous vos projets.');

        OpenGraph::setTitle('Entreprise de Construction & Rénovation à Marrakech | TS Multi-Technique');
        OpenGraph::setDescription('Construisons ensemble votre avenir.');
        OpenGraph::setUrl(url('/'));

        TwitterCard::setTitle('Entreprise de Construction & Rénovation à Marrakech | TS Multi-Technique');
        TwitterCard::setDescription('Construisons ensemble votre avenir.');
    }
}
