<?php

/*
|--------------------------------------------------------------------------
| Portfolio content
|--------------------------------------------------------------------------
| Everything shown on the site lives here. Edit text, add or remove items,
| and the page updates. No Blade changes needed.
*/

return [

    'name'    => 'Deep Rana',
    'role'    => 'Laravel developer for CRM and ERP software',
    'tagline' => 'Business software that fits the way your team actually works.',
    'intro'   => 'I am Deep, a Laravel developer in Vadodara. I build CRM and business management systems for shops, gyms, schools, consultancies and real estate teams, taking each project from database design to a working, deployed product.',

    'seo' => [
        'title'       => 'Deep Rana | Laravel CRM & ERP Developer in Vadodara',
        'description' => 'Laravel developer building custom CRM, ERP, admin panels and REST APIs for small and medium businesses. Based in Vadodara, Gujarat, working with clients across India.',
    ],

    'contact' => [
        'email'        => env('PORTFOLIO_EMAIL', 'deeprana2150@gmail.com'),
        'phone'        => '+91 90165 20230',
        'whatsapp'     => '919016520230',   // country code + number, digits only
        'location'     => 'Vadodara, Gujarat, India',
        'linkedin'     => 'https://linkedin.com/in/deeprana',
        'github'       => 'https://github.com/mrdeep-45',
        'availability' => 'Open to new projects',
    ],

    'stats' => [
        ['value' => '2+',   'label' => 'years building production Laravel apps'],
        ['value' => '9',    'label' => 'business systems delivered'],
        ['value' => '8.83', 'label' => 'CGPA in BCA, 2nd rank in college'],
    ],

    'services' => [
        [
            'title'        => 'Custom CRM',
            'summary'      => 'Track every lead and customer in one place, so follow-ups stop slipping through the cracks.',
            'deliverables' => ['Lead and customer records', 'Follow-up reminders', 'Staff roles and permissions', 'Reports for owners'],
        ],
        [
            'title'        => 'ERP and business management',
            'summary'      => 'Replace registers and scattered spreadsheets with one system for daily operations.',
            'deliverables' => ['Billing and fee management', 'Inventory and stock', 'Staff and attendance', 'Dashboards and exports'],
        ],
        [
            'title'        => 'REST APIs and integrations',
            'summary'      => 'Connect your system to payment gateways, SMS, email, or your own mobile app.',
            'deliverables' => ['Secure token-based APIs', 'Third-party integrations', 'Clear API documentation', 'Postman collections'],
        ],
        [
            'title'        => 'Admin panels and dashboards',
            'summary'      => 'Clean back offices that your team can learn in an afternoon.',
            'deliverables' => ['Role-based access', 'Searchable, filterable tables', 'Charts and summaries', 'Responsive layouts'],
        ],
        [
            'title'        => 'Fixes and upgrades for existing apps',
            'summary'      => 'Slow page, strange bug, or a feature your current app cannot handle? I will take a look.',
            'deliverables' => ['Bug diagnosis', 'Query and performance tuning', 'New features', 'Safe deployment'],
        ],
    ],

    'skills' => [
        'Backend'   => ['PHP', 'Laravel', 'Eloquent ORM', 'MVC architecture', 'RESTful APIs'],
        'Database'  => ['MySQL', 'Schema design', 'Query optimization', 'phpMyAdmin'],
        'Frontend'  => ['JavaScript', 'jQuery', 'AJAX', 'HTML5', 'CSS3', 'Responsive UI'],
        'Tooling'   => ['Git', 'GitHub', 'GitLab', 'Postman', 'Thunder Client', 'VS Code'],
    ],

    /*
    | Best projects. Add a screenshot at public/images/projects/<name>.jpg and set
    | 'image' => 'images/projects/<name>.jpg' to show it. Edit 'modules' so they
    | match what you really built.
    */
    'projects' => [
        [
            'title'   => 'Real estate management platform',
            'industry'=> 'Real estate',
            'summary' => 'One system for property listings, enquiries and the sales team, so no lead goes cold.',
            'modules' => ['Property and unit listings', 'Lead capture and assignment', 'Follow-up tracking', 'Sales reports'],
            'stack'   => ['Laravel', 'MySQL', 'REST API'],
            'image'   => null,
        ],
        [
            'title'   => 'CRM for stores, gyms and garment shops',
            'industry'=> 'Retail and fitness',
            'summary' => 'Separate CRM systems for a general store, a gym and a garment shop, each shaped around that business.',
            'modules' => ['Customer and member records', 'Billing and renewals', 'Reminders', 'Owner dashboard'],
            'stack'   => ['Laravel', 'MySQL', 'jQuery'],
            'image'   => null,
        ],
        [
            'title'   => 'School fees management',
            'industry'=> 'Education',
            'summary' => 'Fee collection and records for schools that used to track payments on paper.',
            'modules' => ['Student records', 'Fee structure and receipts', 'Pending fee tracking', 'Collection reports'],
            'stack'   => ['Laravel', 'MySQL'],
            'image'   => null,
        ],
        [
            'title'   => 'Visa process CRM and telecalling system',
            'industry'=> 'Consultancy and sales',
            'summary' => 'Case tracking for a visa consultancy, plus a calling workflow that keeps every conversation on record.',
            'modules' => ['Application stages', 'Document checklist', 'Call logs and follow-ups', 'Team performance view'],
            'stack'   => ['Laravel', 'MySQL', 'AJAX'],
            'image'   => null,
        ],
        [
            'title'   => 'E-commerce platform',
            'industry'=> 'E-commerce',
            'summary' => 'A complete online store, from sign-up to checkout, that works smoothly on phones.',
            'modules' => ['User authentication', 'Product management', 'Shopping cart', 'Responsive storefront'],
            'stack'   => ['PHP', 'MySQL', 'JavaScript', 'AJAX'],
            'image'   => null,
        ],
    ],

    /*
    | SAMPLE testimonials. These show only while developing (local environment).
    | Replace them with real client feedback and remove 'sample' => true.
    | Samples are automatically hidden in production.
    */
    'testimonials' => [
        [
            'quote'  => 'Replace this with a real quote from a client about what changed after the system went live.',
            'name'   => 'Client name',
            'role'   => 'Owner, store or business name',
            'sample' => true,
        ],
        [
            'quote'  => 'Replace this too. Mention communication, delivery time, or the result in the client\'s own words.',
            'name'   => 'Client name',
            'role'   => 'Role, company',
            'sample' => true,
        ],
        [
            'quote'  => 'A third quote works well from a different type of client, for example a school or consultancy.',
            'name'   => 'Client name',
            'role'   => 'Role, company',
            'sample' => true,
        ],
    ],

    'form' => [
        'project_types' => [
            'Custom CRM',
            'ERP or business management system',
            'API or integration',
            'Fix or improve an existing app',
            'Something else',
        ],
        'budgets' => [
            'Under ₹50,000',
            '₹50,000 to ₹1,50,000',
            '₹1,50,000 and above',
            'Not sure yet',
        ],
    ],
];
