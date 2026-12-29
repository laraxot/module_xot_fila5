<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Prova',
        'group' => 'Sviluppo',
        'icon' => 'heroicon-o-beaker',
        'sort' => 999,
    ],
    'label' => 'Test',
    'plural_label' => 'Test (Plurale)',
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
            'label' => 'Crea test',
        ],
        'edit' => [
            'label' => 'Modifica test',
        ],
        'delete' => [
            'label' => 'Elimina test',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'title' => 'Pagina di prova',
];
