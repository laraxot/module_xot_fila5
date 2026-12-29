<?php

declare(strict_types=1);

return [
    // Menu "⋮" delle azioni di riga (HasXotTable::recordActionsMenu(), tutte le tabelle XotBase).
    'more' => 'Altre azioni',
    'back' => [
        'label' => 'Torna all\'elenco',
    ],
    'export_xls' => 'Esporta dati',
    'label' => 'Actions',
    'plural_label' => 'Actions (Plurale)',
    'navigation' => [
        'name' => 'Actions',
        'plural' => 'Actions',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Actions',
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
            'label' => 'Crea actions',
        ],
        'edit' => [
            'label' => 'Modifica actions',
        ],
        'delete' => [
            'label' => 'Elimina actions',
        ],
    ],
];
