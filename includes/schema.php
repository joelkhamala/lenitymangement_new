<?php
/**
 * schema.org structured data (JSON-LD) for a page.
 */
declare(strict_types=1);

defined('LENITY') || exit;

function page_schema(array $page): array
{
    $home = site_url('/');
    $orgId = $home . '#organization';
    $siteId = $home . '#website';
    $url = site_url($page['path']);
    $email = (string) config('mail.to');
    [$imgW, $imgH] = image_size($page['image']);

    $graph = [];

    if ($page['id'] === 'home') {
        $graph[] = [
            '@type' => 'Organization',
            '@id' => $orgId,
            'name' => 'Lenity Management',
            'alternateName' => 'Lenity Management Services',
            'url' => $home,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => site_url('/assets/lenity-logo.png'),
                'width' => 300,
                'height' => 102,
            ],
            'email' => $email,
            'description' => $page['description'],
            'areaServed' => 'Worldwide',
            'knowsAbout' => [
                'Association management',
                'Homeowners association management',
                'Corporate governance',
                'Nonprofit administration',
                'Financial administration',
                'Member engagement',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => $email,
                'areaServed' => 'Worldwide',
                'availableLanguage' => 'English',
            ],
        ];
        $graph[] = [
            '@type' => 'WebSite',
            '@id' => $siteId,
            'url' => $home,
            'name' => 'Lenity Management',
            'publisher' => ['@id' => $orgId],
            'inLanguage' => 'en',
        ];
    }

    $webPage = [
        '@type' => $page['schema_type'] ?? 'WebPage',
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $page['title'],
        'description' => $page['description'],
        'isPartOf' => ['@id' => $siteId],
        'about' => ['@id' => $orgId],
        'inLanguage' => 'en',
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => site_url($page['image']),
            'width' => $imgW,
            'height' => $imgH,
        ],
    ];

    if (!empty($page['breadcrumb'])) {
        $webPage['breadcrumb'] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $page['breadcrumb'], 'item' => $url],
            ],
        ];
    }
    $graph[] = $webPage;

    foreach ($page['services'] ?? [] as $i => [$name, $description]) {
        $graph[] = [
            '@type' => 'Service',
            '@id' => $url . '#service-' . ($i + 1),
            'name' => $name,
            'description' => $description,
            'serviceType' => $name,
            'provider' => ['@id' => $orgId],
            'areaServed' => 'Worldwide',
        ];
    }

    return ['@context' => 'https://schema.org', '@graph' => $graph];
}

/** JSON-LD safe to embed inside a <script> element. */
function page_schema_json(array $page): string
{
    return json_encode(
        page_schema($page),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR
    );
}
