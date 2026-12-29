<?php

declare(strict_types=1);

return [
    'sections' => [
        'empty' => [
            'label' => '',
            'heading' => '',
        ],
    ],
    'label' => 'Health Overview',
    'plural_label' => 'Health Overview (Plurale)',
    'navigation' => [
        'name' => 'Health Overview',
        'plural' => 'Health Overview',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Health Overview',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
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
            'label' => 'Crea health overview',
        ],
        'edit' => [
            'label' => 'Modifica health overview',
        ],
        'delete' => [
            'label' => 'Elimina health overview',
        ],
    ],
];
