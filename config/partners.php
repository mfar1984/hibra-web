<?php

// The choices on the Partner Application. The portal (hibra-backend) keeps the same keys.
return [
    'activities' => [
        'resell' => 'Resell',
        'install' => 'Install and set up',
        'support' => 'Support and maintain',
        'isp' => 'Internet provider',
        'integrator' => 'System integrator',
    ],
    'sectors' => [
        'schools' => 'Schools',
        'universities' => 'Universities',
        'government' => 'Government',
        'business' => 'Business',
        'health' => 'Health',
        'homes' => 'Homes',
    ],
    // The same activities as kinds of partner, for the Partner Locator's Type filter.
    'types' => [
        'resell' => 'Reseller',
        'install' => 'Installer',
        'support' => 'Managed services',
        'isp' => 'Internet provider',
        'integrator' => 'System integrator',
    ],
    'staff' => ['1-5' => '1–5', '6-20' => '6–20', '21-50' => '21–50', '51+' => 'More than 50'],
    // What every partner gets, shown on the Partner pages: [icon, title, text].
    'gets' => [
        ['login', 'Partner login', 'See your customers, their firewalls and their licences in one place.'],
        ['key', 'Licence keys', 'Make keys for the firewalls you sell and install.'],
        ['kit', 'Marketing Kit', 'Logos, brochures, datasheets and slides with your name on them.'],
        ['cap', 'Training', 'Courses for your installers on setting up and looking after HibraOS.'],
        ['map', 'Partner Locator', 'Once approved, customers near you can find you on hibra.org.'],
    ],
];
