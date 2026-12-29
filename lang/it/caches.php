<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
            'label' => 'create',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'Layout',
        ],
        'delete' => [
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'view' => [
            'icon' => 'view',
            'label' => 'Visualizza',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
    ],
    'fields' => [
        'key' => [
            'label' => 'Chiave',
        ],
        'expiration' => [
            'label' => 'Scadenza',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna voce cache',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
];
