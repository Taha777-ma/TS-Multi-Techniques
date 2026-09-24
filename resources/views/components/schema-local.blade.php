@php
    $siteName = \App\Models\Setting::get('site_name') ?: 'TS Multi-Techniques';
    $siteDescription = \App\Models\Setting::get('site_description') ?: 'TS Multi-Techniques est une entreprise de construction et bâtiment à Marrakech spécialisée en gros œuvre, second œuvre, étanchéité, rénovation et suivi de chantier.';
    $email = \App\Models\Setting::get('site_email') ?: 'ts.multitechniques@gmail.com';
    $phone = \App\Models\Setting::get('site_phone');
    $whatsapp = \App\Models\Setting::get('site_whatsapp') ?: '0771272879';
    $address = \App\Models\Setting::get('site_address') ?: '84 BD MOHAMED ZERKTOUNI RESIDENCE ALICE 1er ETAGE BUREAU N°18 GUELIZ';

    $instagram = \App\Models\Setting::get('instagram') ?: 'https://www.instagram.com/ts.multitechniques/';

    $facebook = \App\Models\Setting::get('facebook') ?: 'https://www.facebook.com/profile.php?id=61594150618247';

    $sameAs = array_values(array_filter([$instagram, $facebook]));

    $schemaData = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'GeneralContractor',
        'name' => $siteName,
        'url' => url('/'),
        'logo' => asset('images/logo-web-ice.svg'),
        'description' => $siteDescription,
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Marrakech, Maroc',
        ],
        'email' => $email ?: null,
        'telephone' => $phone ?: ($whatsapp ? '+212' . ltrim(preg_replace('/\D+/', '', $whatsapp), '0') : null),
        'address' => $address ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
            'addressLocality' => 'Marrakech',
            'addressCountry' => 'MA',
        ] : null,
        'sameAs' => !empty($sameAs) ? $sameAs : null,
    ]);
@endphp

<script type="application/ld+json">
{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
