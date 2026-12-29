<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
            'label' => 'Crea',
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
        'name' => [
            'label' => 'Nome',
        ],
        'description' => [
            'label' => 'Descrizione',
        ],
        'status' => [
            'label' => 'Stato',
        ],
        'priority' => [
            'label' => 'Priorità',
        ],
        'path' => [
            'label' => 'Percorso',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun modulo',
        'empty_description' => 'Non ci sono moduli da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'status' => [
            'label' => 'Attivo',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-cube',
    ],
];
