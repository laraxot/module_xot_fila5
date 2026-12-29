<?php

declare(strict_types=1);

return [
    'navigation' => [
        'name' => 'Salute',
        'plural' => 'Salute',
        'group' => [
            'name' => 'Sistema',
        ],
        'label' => 'Stato dell\'applicazione',
        'sort' => 10,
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
    'title' => 'Stato dell\'applicazione',
    'heading' => 'Stato dell\'applicazione',
    'sub_heading' => 'Controlli di stato dell\'applicazione, dell\'ambiente e dei servizi.',
    'actions' => [
        'refresh' => [
            'label' => 'Aggiorna',
            'tooltip' => 'Esegue di nuovo tutti i controlli',
            'icon' => 'heroicon-o-arrow-path',
        ],
        'logout' => [
            'tooltip' => '',
            'icon' => 'logout',
            'label' => 'logout',
        ],
        'save' => [
            'label' => 'Salva',
            'icon' => 'save',
            'tooltip' => '',
        ],
    ],
    'label' => 'Health',
    'plural_label' => 'Health (Plurale)',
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
    'page' => [
        'last_check' => [
            'label' => 'Ultimo controllo',
        ], 'never_run' => ['heading' => 'Nessun controllo ancora eseguito', 'description' => 'Premi «Aggiorna» per eseguire i controlli e vedere qui i risultati.'],
    ],
];
