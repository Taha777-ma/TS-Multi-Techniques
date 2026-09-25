<?php
/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults'       => [
            'title'        => 'TS Multi-Techniques | Construction & Bâtiment à Marrakech',
            'titleBefore'  => false,
            'description'  => 'TS Multi-Techniques est une entreprise de construction à Marrakech spécialisée en gros œuvre, second œuvre, étanchéité, rénovation et suivi de chantier.',
            'separator'    => ' - ',
            'keywords'     => [],
            'canonical'    => false,
            'robots'       => false,
        ],
        'webmaster_tags' => [
            'google'    => null,
            'bing'      => null,
            'alexa'     => null,
            'pinterest' => null,
            'yandex'    => null,
            'norton'    => null,
        ],
        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title'       => 'TS Multi-Techniques | Construction & Bâtiment à Marrakech',
            'description' => 'TS Multi-Techniques est une entreprise de construction à Marrakech spécialisée en gros œuvre, second œuvre, étanchéité, rénovation et suivi de chantier.',
            'url'         => false,
            'type'        => false,
            'site_name'   => 'TS Multi-Techniques',
            'images'      => [],
        ],
    ],
    'twitter' => [
        'defaults' => [],
    ],
    'json-ld' => [
        'defaults' => [
            'title'       => 'TS Multi-Techniques | Construction & Bâtiment à Marrakech',
            'description' => 'TS Multi-Techniques est une entreprise de construction à Marrakech spécialisée en gros œuvre, second œuvre, étanchéité, rénovation et suivi de chantier.',
            'url'         => false,
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];
