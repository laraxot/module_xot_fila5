<?php

declare(strict_types=1);

return [
    'name' => 'name',
    'value' => 'value',
    'label' => 'Update Job',
    'plural_label' => 'Update Job (Plurale)',
    'navigation' => [
        'name' => 'Update Job',
        'plural' => 'Update Job',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Update Job',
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
            'label' => 'Crea update job',
        ],
        'edit' => [
            'label' => 'Modifica update job',
        ],
        'delete' => [
            'label' => 'Elimina update job',
        ],
    ],
];
