<?php

declare(strict_types=1);

return [
    'values' => [
        'spipu' => [
            'label' => 'Spipu',
            'icon' => 'heroicon-o-table-cells',
            'color' => 'info',
            'description' => 'Motore PDF basato su TCPDF/mPDF per report tabellari',
        ],
        'spatie' => [
            'label' => 'Spatie',
            'icon' => 'heroicon-o-document-text',
            'color' => 'primary',
            'description' => 'Motore PDF basato su DomPDF per documenti HTML/CSS',
        ],
    ],
    'label' => 'Motore PDF',
    'options' => [
        'spipu' => 'Spipu',
        'spatie' => 'Spatie',
    ],
    'plural_label' => 'Pdf Engine Enum (Plurale)',
    'navigation' => [
        'name' => 'Pdf Engine Enum',
        'plural' => 'Pdf Engine Enum',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Motore PDF',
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
            'label' => 'Crea PDF engine enum',
        ],
        'edit' => [
            'label' => 'Modifica PDF engine enum',
        ],
        'delete' => [
            'label' => 'Elimina PDF engine enum',
        ],
    ],
    'test' => 'pdf engine enum',
];
