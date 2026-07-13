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
            'title'        => "Daadigital", // set false to total remove
            'titleBefore'  => false, // Put defaults.title before page title, like 'Daadigital - Dashboard'
            'description'  => 'WEBSITE TEMPLATES, MOBILE TEMPLATES, PLUGINS, AND DIGITAL GOODS MARKETPLACE. Daadigital is the best place to buy and sell digital products.', // set false to total remove
            'separator'    => ' - ',
            'keywords'     => [
                'Buy and Sell Software',
                'PHP Scripts Marketplace',
                'WordPress Themes',
                'Website Templates',
                'Digital Products Marketplace',
                'Code Marketplace',
                'Sell Web Scripts',
                'Buy PHP Scripts',
                'Web Development Resources',
                'HTML Templates',
                'eCommerce Themes',
                'CMS Plugins',
                'Web App Templates',
                'Mobile App Templates',
                'UI/UX Design Templates',
                'CodeCanyon Alternatives',
                'Envato Alternatives',
                'Digital Downloads',
                'SaaS Templates',
                'Software Licensing'
            ],
            'canonical'    => false, // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'robots'       => 'all', // Set to 'all', 'none' or any combination of index/noindex and follow/nofollow
        ],
        /*
         * Webmaster tags are always added.
         */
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
            'title'       => 'Daadigital', // set false to total remove
            'description' => 'WEBSITE TEMPLATES, MOBILE TEMPLATES, PLUGINS, AND DIGITAL GOODS MARKETPLACE. Daadigital is the best place to buy and sell digital products.', // set false to total remove
            'url'         => 'https://daadigital.com/', // Set null for using Url::current(), set false to total remove
            'type'        => 'website',
            'site_name'   => 'Daadigital',
            'images'      => [],
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            'card'        => 'summary_large_image',
            'site'        => '@Daadigital',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title'       => 'Daadigital', // set false to total remove
            'description' => 'WEBSITE TEMPLATES, MOBILE TEMPLATES, PLUGINS, AND DIGITAL GOODS MARKETPLACE. Daadigital is the best place to buy and sell digital products.', // set false to total remove
            'url'         => 'https://daadigital.com/', // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];
