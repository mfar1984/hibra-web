<?php

// The main menu of hibra.org: each entry opens a panel of its pages, grouped.
return [
    [
        'title' => 'Product',
        'intro' => 'Firewall, threat prevention, filtering and connectivity in one system.',
        'groups' => [
            ['heading' => 'Product', 'links' => [
                ['title' => 'Overview', 'note' => 'What HibraOS is and who it is for', 'icon' => 'flower'],
                ['title' => 'Specifications', 'note' => 'Every function, in one table', 'icon' => 'table'],
                ['title' => 'Hardware', 'note' => 'Appliances and supported hardware', 'icon' => 'box'],
            ]],
            ['heading' => 'Security', 'links' => [
                ['title' => 'Firewall and NAT', 'note' => 'Rules by zone, user and application', 'icon' => 'shield'],
                ['title' => 'Threat Prevention', 'note' => 'IPS, antivirus, file blocking, DDoS', 'icon' => 'radar'],
                ['title' => 'Web and DNS Filtering', 'note' => 'Categories, blocklists, encrypted DNS', 'icon' => 'filter'],
                ['title' => 'VPN', 'note' => 'WireGuard, OpenVPN, IPsec', 'icon' => 'lock'],
            ]],
            ['heading' => 'Network and operations', 'links' => [
                ['title' => 'Networking', 'note' => 'Multi-WAN, VLAN, PPPoE, 4G/5G', 'icon' => 'network'],
                ['title' => 'High Availability', 'note' => 'A second unit that takes over', 'icon' => 'layers'],
                ['title' => 'Guest Portal', 'note' => 'Vouchers, accounts and limits', 'icon' => 'wifi'],
                ['title' => 'Monitoring and Reports', 'note' => 'Graphs, alerts and audit trail', 'icon' => 'chart'],
                ['title' => 'Management', 'note' => 'Web console, CLI, API, AI assistant', 'icon' => 'sliders'],
            ]],
        ],
    ],
    [
        'title' => 'Solutions',
        'intro' => 'How HibraOS fits the organisations that use it.',
        'groups' => [
            ['heading' => 'By organisation', 'links' => [
                ['title' => 'Government', 'note' => 'Ministries and agencies', 'icon' => 'landmark'],
                ['title' => 'Education', 'note' => 'Schools and universities', 'icon' => 'cap'],
                ['title' => 'Enterprise', 'note' => 'Head offices and data centres', 'icon' => 'building'],
                ['title' => 'Branch Offices', 'note' => 'Sites joined by VPN', 'icon' => 'branches'],
            ]],
        ],
    ],
    [
        'title' => 'Documentation',
        'intro' => 'Install, set up and run HibraOS, from the first start to every page of the console.',
        'card' => ['title' => 'New to HibraOS?', 'note' => 'Install and set up a unit in under an hour'],
        'groups' => [
            ['heading' => 'Start here', 'links' => [
                ['title' => 'Getting Started', 'note' => 'Requirements, USB installer, first setup', 'icon' => 'rocket'],
                ['title' => 'Activation', 'note' => 'Online, or offline by QR code or file', 'icon' => 'key'],
            ]],
            ['heading' => 'Guides', 'links' => [
                ['title' => 'Administrator Guide', 'note' => 'Every page of the web console', 'icon' => 'book'],
                ['title' => 'How-to Guides', 'note' => 'PPPoE, VPN between sites, HA', 'icon' => 'steps'],
                ['title' => 'Troubleshooting and FAQ', 'note' => 'Answers to common problems', 'icon' => 'help'],
            ]],
            ['heading' => 'Reference', 'links' => [
                ['title' => 'CLI Reference', 'note' => 'Every command, with examples', 'icon' => 'terminal'],
                ['title' => 'Release Notes', 'note' => 'What changed in each version', 'icon' => 'notes'],
            ]],
            ['heading' => 'Product literature', 'links' => [
                ['title' => 'Datasheets', 'note' => 'Specifications of each model, PDF', 'icon' => 'file'],
                ['title' => 'Brochures', 'note' => 'HibraOS in a few pages, PDF', 'icon' => 'book'],
                ['title' => 'Whitepapers', 'note' => 'How HibraOS works, in depth', 'icon' => 'notes'],
            ]],
        ],
    ],
    [
        'title' => 'Developers',
        'intro' => 'Automate and integrate HibraOS through its API, command line and standard protocols.',
        'groups' => [
            ['heading' => 'API', 'links' => [
                ['title' => 'API Overview', 'note' => 'Keys, limits and responses', 'icon' => 'code'],
                ['title' => 'API Reference', 'note' => 'Every endpoint by section', 'icon' => 'braces'],
                ['title' => 'API Changelog', 'note' => 'Changes between versions', 'icon' => 'history'],
            ]],
            ['heading' => 'Automation', 'links' => [
                ['title' => 'CLI Automation', 'note' => 'SSH, scripts and JSON output', 'icon' => 'terminal'],
                ['title' => 'Integrations', 'note' => 'Syslog, SNMP, IPFIX, webhooks', 'icon' => 'plug'],
            ]],
            ['heading' => 'Extend', 'links' => [
                ['title' => 'Plugins', 'note' => 'Build and sign a plugin', 'icon' => 'puzzle'],
            ]],
        ],
    ],
    [
        'title' => 'Download',
        'intro' => 'The HibraOS installer and its documents. Sign in to download the installer.',
        'card' => ['title' => 'HibraOS installer', 'note' => 'Sign in to download the latest ISO'],
        'groups' => [
            ['heading' => 'Installer', 'links' => [
                ['title' => 'HibraOS ISO', 'note' => 'Latest version, with SHA-256', 'icon' => 'download'],
                ['title' => 'Previous Versions', 'note' => 'Earlier releases', 'icon' => 'history'],
                ['title' => 'System Requirements', 'note' => 'What a unit needs', 'icon' => 'cpu'],
            ]],
            ['heading' => 'Documents', 'links' => [
                ['title' => 'Release Notes', 'note' => 'What changed in each version', 'icon' => 'notes'],
            ]],
        ],
    ],
    [
        'title' => 'Support',
        'intro' => 'Help from the manufacturer, licence and activation, and security notices.',
        'groups' => [
            ['heading' => 'Help', 'links' => [
                ['title' => 'Contact Support', 'note' => 'Phone, WhatsApp and email', 'icon' => 'headset'],
                ['title' => 'Warranty and RMA', 'note' => 'Repairs and replacements', 'icon' => 'tool'],
            ]],
            ['heading' => 'Licence', 'links' => [
                ['title' => 'Licence and Activation', 'note' => 'Check status, activate offline', 'icon' => 'key'],
            ]],
            ['heading' => 'Security', 'links' => [
                ['title' => 'Security Advisories', 'note' => 'Fixes and notices', 'icon' => 'alert'],
            ]],
        ],
    ],
    [
        'title' => 'Partner',
        'intro' => 'For companies that sell, install and support HibraOS.',
        'groups' => [
            ['heading' => 'Find a partner', 'links' => [
                ['title' => 'Partner Locator', 'note' => 'A partner near you', 'icon' => 'map', 'href' => '/partner/locator'],
            ]],
            ['heading' => 'Become a partner', 'links' => [
                ['title' => 'Partner Program', 'note' => 'Levels, benefits and requirements', 'icon' => 'handshake', 'href' => '/partner/program'],
                ['title' => 'Partner Application', 'note' => 'Apply to become a partner', 'icon' => 'notes', 'href' => '/partner/apply'],
            ]],
            ['heading' => 'Partners', 'links' => [
                ['title' => 'Partner Login', 'note' => 'Orders, licences and support', 'icon' => 'key', 'href' => env('PORTAL_LOGIN_URL', 'https://portal.hibra.org/sign-in')],
                ['title' => 'Marketing Kit', 'note' => 'Logos, presentations and templates', 'icon' => 'puzzle', 'href' => '/partner/kit'],
                ['title' => 'Training', 'note' => 'Courses for installers', 'icon' => 'cap', 'href' => '/partner/training'],
            ]],
        ],
    ],
    [
        'title' => 'Company',
        'intro' => 'The organisations behind HibraOS.',
        'groups' => [
            ['heading' => 'Company', 'links' => [
                ['title' => 'About', 'note' => 'Who we are', 'icon' => 'info'],
                ['title' => 'Manufacturer', 'note' => 'Ansar Technologies Sdn. Bhd.', 'icon' => 'factory'],
                ['title' => 'Developer', 'note' => 'KF Legacy Resources', 'icon' => 'code'],
            ]],
            ['heading' => 'Reach us', 'links' => [
                ['title' => 'Contact', 'note' => 'Phone, WhatsApp and email', 'icon' => 'mail'],
            ]],
        ],
    ],
];
