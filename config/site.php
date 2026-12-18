<?php

// Who makes and develops HibraOS, as shown on the site.
return [
    'manufacturer' => [
        'name' => 'Ansar Technologies Sdn. Bhd.',
        'registration' => '940482-W / 201101012342',
        'address' => [
            'B2-1-34, Tingkat 1, Jalan Pinggiran 1/3',
            'Taman Pinggiran Putra, 43300 Seri Kembangan',
            'Selangor, Malaysia',
        ],
        'phone' => '03-8959 0530',
        'phone_link' => '+60389590530',
        'whatsapp' => '+60 11-6344 0530',
        'whatsapp_link' => 'https://wa.me/601163440530',
        'email' => 'support@hibra.org',
    ],
    'developer' => [
        'name' => 'KF Legacy Resources',
        'address' => [
            'Suite 33-01, 33rd Floor, Menara Keck Seng',
            '203 Jalan Bukit Bintang, 55100 Kuala Lumpur',
            'Branch: Sibu, Sarawak',
        ],
        'email' => 'support@kflegacyresources.com',
    ],
    // The HibraOS addresses shown on the site.
    'emails' => [
        'partner' => 'partner@hibra.org',
        'support' => 'support@hibra.org',
        'sales' => 'sales@hibra.org',
        'marketing' => 'marketing@hibra.org',
    ],
    // Where partners and customers sign in to the portal.
    'portal_login' => env('PORTAL_LOGIN_URL', 'https://portal.hibra.org/sign-in'),
    'legal' => [
        'Privacy Policy',
        'Terms of Use',
        'End User Licence Agreement',
        'Open Source Licences',
    ],
];
