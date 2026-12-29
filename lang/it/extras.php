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
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
    ],
    'fields' => [
        'model_type' => [
            'label' => 'Tipo di record',
        ],
        'model_id' => [
            'label' => 'ID del record',
        ],
        'extra_attributes' => [
            'label' => 'Attributi aggiuntivi',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
        ],
        'created_at' => [
            'label' => 'Data creazione',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun dato extra',
        'empty_description' => 'Non ci sono elementi da mostrare: rimuovi i filtri attivi.',
    ],
];
