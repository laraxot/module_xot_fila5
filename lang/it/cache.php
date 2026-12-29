<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Cache',
        'plural' => 'Cache',
        'group' => [
            'name' => 'Sistema',
        ],
        'label' => 'Cache',
        'icon' => 'heroicon-o-circle-stack',
        'sort' => 50,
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
    'label' => 'Voce della cache',
    'plural_label' => 'Cache (Plurale)',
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
        'value' => [
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea cache',
            'icon' => 'create',
        ],
        'edit' => [
            'label' => 'Modifica cache',
            'icon' => 'edit',
        ],
        'delete' => [
            'label' => 'Elimina cache',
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
        'route:list' => [
            'icon' => 'heroicon-o-list-bullet',
            'label' => 'Elenca le rotte',
        ],
        'icons:cache' => [
            'icon' => 'heroicon-o-photo',
            'label' => 'Metti in cache le icone',
        ],
        'filament:cache-components' => [
            'icon' => 'heroicon-o-bolt',
            'label' => 'Metti in cache i componenti Filament',
        ],
        'filament:clear-cached-components' => [
            'icon' => 'heroicon-o-trash',
            'label' => 'Svuota la cache dei componenti Filament',
        ],
    ],
    'groups' => ['commands' => 'Comandi'],
];
