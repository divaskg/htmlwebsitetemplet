<?php

declare(strict_types=1);

/*
 * Main navigation. "Products" is rendered as the mega menu (8 categories) and is not listed here.
 * Pages without a route yet are built in Phase 2 and later.
 */
return [
    'main' => [
        ['label' => 'About us', 'path' => '/about-us'],
        ['label' => 'Industries', 'path' => '/industries'],
        ['label' => 'Benefits', 'path' => '/benefits'],
        ['label' => 'Downloads', 'path' => '/downloads'],
        ['label' => 'Service', 'path' => '/service'],
        ['label' => 'Blog', 'path' => '/blog'],
        ['label' => 'Contact us', 'path' => '/contact-us'],
    ],
    'legal' => [
        ['label' => 'Privacy policy', 'path' => '/privacy-policy'],
        ['label' => 'Terms of use', 'path' => '/terms-of-use'],
        ['label' => 'Warranty terms', 'path' => '/warranty-terms'],
    ],
];
