<?php

declare(strict_types=1);

return [
    'panel_overview' => [
        'title' => 'Panoramica pannello',
        'description' => 'Sezioni disponibili in questo pannello',
        'empty' => [
            'title' => 'Nessuna sezione disponibile',
            'description' => 'Non hai accesso a nessuna sezione di questo pannello.',
        ],
    ],
    'modules_overview' => [
        'module_descriptions' => [
            'Quaeris' => 'Questionari, gestori e conformità',
            'Limesurvey' => 'Integrazione LimeSurvey',
            'Notify' => 'Notifiche',
            'Job' => 'Lavori e processi',
            'Activity' => 'Monitoraggio attività e log',
            'Cms' => 'Gestione contenuti',
            'Media' => 'File multimediali',
            'Chart' => 'Grafici e visualizzazioni',
            'AI' => 'Intelligenza artificiale',
            'Lang' => 'Lingue e traduzioni',
            'Geo' => 'Dati geografici e mappe',
            'CloudStorage' => 'Archiviazione in cloud',
            'User' => 'Utenti e autenticazione',
            'Tenant' => 'Tenant e domini',
            'Gdpr' => 'Privacy e protezione dati',
            'Setting' => 'Impostazioni',
            'UI' => 'Componenti interfaccia',
            'DbForge' => 'Strumenti database',
            'Xot' => 'Utilità di base',
        ],
        'title' => 'Moduli disponibili',
        'description' => 'Seleziona un modulo per accedere alla sua amministrazione',
        'empty' => [
            'title' => 'Nessun modulo disponibile',
            'description' => 'Non hai accesso a nessun modulo amministrativo.',
        ],
    ],
    'label' => 'Widgets',
    'plural_label' => 'Widgets (Plurale)',
    'navigation' => [
        'name' => 'Widgets',
        'plural' => 'Widgets',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Widgets',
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
            'label' => 'Data Creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima Modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'infolist' => [
        'record_not_available' => [
            'label' => 'Contenuto non disponibile o non visibile.',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Widgets',
        ],
        'edit' => [
            'label' => 'Modifica Widgets',
        ],
        'delete' => [
            'label' => 'Elimina Widgets',
        ],
    ],
    'base' => [
        'title' => 'Widget base',
        'description' => 'Widget di base da cui derivano gli altri widget.',
        'warning' => 'Attenzione',
        'abstract_widget_message' => 'Questo è un widget astratto e non deve essere usato direttamente.',
    ],
    'clock' => [
        'server_time' => 'Ora del server',
        'refresh' => 'Aggiorna ora',
    ],
    'schema' => [
        'submit' => [
            'label' => 'Invia',
        ],
    ],
];
