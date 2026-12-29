<?php

declare(strict_types=1);

return [
    'base' => [
        'title' => 'Base widget',
        'description' => 'Base widget from which the other widgets derive.',
        'warning' => 'Warning',
        'abstract_widget_message' => 'This is an abstract widget and must not be used directly.',
    ],
    'infolist' => [
        'record_not_available' => [
            'label' => 'Content not available or not visible.',
        ],
    ],
    'panel_overview' => [
        'title' => 'Panel overview',
        'description' => 'Sections available in this panel',
        'empty' => [
            'title' => 'No section available',
            'description' => 'You do not have access to any section of this panel.',
        ],
    ],
    'modules_overview' => [
        'module_descriptions' => [
            'Quaeris' => 'Surveys, operators and compliance',
            'Limesurvey' => 'LimeSurvey integration',
            'Notify' => 'Notifications',
            'Job' => 'Jobs and processes',
            'Activity' => 'Activity monitoring and logs',
            'Cms' => 'Content management',
            'Media' => 'Media files',
            'Chart' => 'Charts and visualizations',
            'AI' => 'Artificial intelligence',
            'Lang' => 'Languages and translations',
            'Geo' => 'Geographic data and maps',
            'CloudStorage' => 'Cloud storage',
            'User' => 'Users and authentication',
            'Tenant' => 'Tenants and domains',
            'Gdpr' => 'Privacy and data protection',
            'Setting' => 'Settings',
            'UI' => 'Interface components',
            'DbForge' => 'Database tools',
            'Xot' => 'Core utilities',
        ],
        'title' => 'Available Modules',
        'description' => 'Select a module to access its administration',
        'empty' => [
            'title' => 'No modules available',
            'description' => 'You do not have access to any administrative module.',
        ],
    ],
    'clock' => [
        'server_time' => 'Server time',
        'refresh' => 'Refresh time',
    ],
    'schema' => [
        'submit' => [
            'label' => 'Submit',
        ],
    ],
];
