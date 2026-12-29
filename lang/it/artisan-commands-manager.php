<?php

declare(strict_types=1);

return [
    'navigation' => [
        'icon' => 'heroicon-o-command-line',
        'group' => ['name' => 'Sistema'],
        'label' => 'Comandi Artisan',
        'sort' => 80,
    ],
    'commands' => [
        'migrate' => [
            'label' => 'Esegui le migrazioni del database',
        ],
        'filament_upgrade' => [
            'label' => 'Aggiorna gli asset di Filament',
        ],
        'filament_optimize' => [
            'label' => 'Ottimizza Filament',
        ],
        'view_cache' => [
            'label' => 'Metti in cache le viste',
        ],
        'config_cache' => [
            'label' => 'Metti in cache la configurazione',
        ],
        'route_cache' => [
            'label' => 'Metti in cache le rotte',
        ],
        'event_cache' => [
            'label' => 'Metti in cache gli eventi',
        ],
        'queue_restart' => [
            'label' => 'Riavvia i worker della coda',
        ],
        'composer_dump_autoload' => [
            'label' => 'Rigenera l\'autoload di Composer',
        ],
        'notify_migrate_themes_to_mail_templates' => [
            'label' => 'Importa i vecchi template di email e SMS',
            'modal_description' => 'Copia i contenuti email/SMS dalla vecchia tabella notify_themes verso mail_templates (il nuovo sistema di invio inviti). Operazione idempotente: rilanciarla aggiorna i template già migrati invece di duplicarli, sovrascrivendo eventuali modifiche fatte a mano dopo l\'ultima esecuzione.',
        ],
    ],
    'status' => [
        'completed' => 'Completato',
        'failed' => 'Fallito',
        'waiting' => 'In attesa dell\'output...',
        'running' => 'In esecuzione...',
    ],
    'messages' => [
        'command_started' => 'Comando Avviato',
        'command_started_desc' => 'Il comando :command è stato avviato. L\'output apparirà in tempo reale.',
        'command_completed' => 'Comando Completato',
        'command_completed_desc' => 'Il comando :command è stato completato con successo',
        'command_failed' => 'Comando Fallito',
        'command_failed_desc' => 'Il comando :command è fallito. Controlla l\'output per i dettagli.',
        'running_command' => [
            'message' => 'Comando in esecuzione: :command',
        ],
        'confirm' => 'Verrà eseguito sul server il comando «:command». Procedere?',
    ],
    'hints' => [
        'running' => 'Il comando è in esecuzione. L\'output apparirà in tempo reale.',
        'disabled' => 'Non è possibile eseguire altri comandi mentre un comando è in esecuzione.',
        'scroll' => 'L\'output si aggiorna automaticamente e scorre verso il basso.',
    ],
    'label' => 'Artisan Commands Manager',
    'plural_label' => 'Artisan Commands Manager (Plurale)',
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
            'label' => 'Crea Artisan commands manager',
        ],
        'edit' => [
            'label' => 'Modifica Artisan commands manager',
        ],
        'delete' => [
            'label' => 'Elimina Artisan commands manager',
        ],
    ],
    'select_command' => 'Scegli un comando dai menu in alto: il risultato comparirà qui.',
    'groups' => ['cache' => 'Cache e ottimizzazione', 'maintenance' => 'Manutenzione'],
];
