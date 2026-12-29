<?php

declare(strict_types=1);

return [
    'A' => 'A',
    'B' => 'B',
    'C' => 'C',
    'D' => 'D',
    'E' => 'E',
    'label' => 'Xls Import Action',
    'plural_label' => 'Xls Import Action (Plurale)',
    'navigation' => [
        'name' => 'Xls Import Action',
        'plural' => 'Xls Import Action',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Xls Import Action',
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
            'label' => 'Crea XLS import action',
        ],
        'edit' => [
            'label' => 'Modifica XLS import action',
        ],
        'delete' => [
            'label' => 'Elimina XLS import action',
        ],
    ],
];
