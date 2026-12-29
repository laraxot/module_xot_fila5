<?php

declare(strict_types=1);

return [
    'name' => 'name',
    'value' => 'value',
    'label' => 'Xot Base Job',
    'plural_label' => 'Xot Base Job (Plurale)',
    'navigation' => [
        'name' => 'Xot Base Job',
        'plural' => 'Xot Base Job',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Xot Base Job',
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
            'label' => 'Crea Xot base job',
        ],
        'edit' => [
            'label' => 'Modifica Xot base job',
        ],
        'delete' => [
            'label' => 'Elimina Xot base job',
        ],
    ],
];
