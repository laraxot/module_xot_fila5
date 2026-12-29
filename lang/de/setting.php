<?php

declare(strict_types=1);

// SettingPage des Moduls (BaseSettingPage, Xot). Alle Schlüssel, die AutoLabelAction liest, stehen
// hier: Ohne sie erzeugt das erste Rendern sie mit rohen Werten.
return [
    'navigation' => [
        'label' => 'Einstellungen',
        'group' => 'Konfiguration',
        'icon' => 'heroicon-o-cog-6-tooth',
        'sort' => 99,
    ],
    'title' => 'Einstellungen',
    'fields' => [
        'main_module' => [
            'label' => 'Hauptmodul',
            'placeholder' => 'Ein Modul wählen',
            'helper_text' => 'Sein Panel ist das Standard-Panel. Nur aktivierte Module, die ein Panel haben.',
            'tooltip' => '',
            'description' => '',
        ],
        'primary_lang' => [
            'label' => 'Primärsprache',
            'placeholder' => 'Eine Sprache wählen',
            'helper_text' => 'Inhaltssprache, die verwendet wird, wenn die Übersetzung in der aktuellen Sprache fehlt.',
            'tooltip' => '',
            'description' => '',
        ],
        'force_ssl' => [
            'label' => 'https erzwingen',
            'placeholder' => '',
            'helper_text' => 'URLs mit https erzeugen. Lokal ignoriert (localhost, 127.0.0.1).',
            'tooltip' => '',
            'description' => '',
        ],
        'disable_database_notifications' => [
            'label' => 'Panel-Benachrichtigungen ausblenden',
            'placeholder' => '',
            'helper_text' => 'Ein: keine Glocke in den Panels. Aus: Die Glocke liest Benachrichtigungen aus der Datenbank.',
            'tooltip' => '',
            'description' => '',
        ],
    ],
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
];
