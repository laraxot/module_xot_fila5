<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'sessione',
        'plural' => 'sessioni',
        'group' => [
            'name' => 'Sistema',
        ],
        'label' => 'Sessioni',
        'icon' => 'heroicon-o-user',
        'sort' => 40,
    ],
    'pages' => [
        'health_check_results' => [
            'buttons' => [
                'refresh' => 'Refresh',
            ],
            'heading' => 'Application Health',
            'navigation' => [
                'group' => 'Settings',
                'label' => 'Application Health',
            ],
            'notifications' => [
                'check_results' => 'Check results from',
            ],
        ],
    ],
    'label' => 'Sessione',
    'plural_label' => 'Session (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea session',
            'icon' => 'create',
        ],
        'edit' => [
            'label' => 'Modifica session',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina session',
            'icon' => 'delete',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
    ],
];
