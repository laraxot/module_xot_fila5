<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Feature\Filament;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Lang;
use Modules\Setting\Filament\Pages\Dashboard as SettingDashboard;
use Modules\Xot\Actions\File\SvgExistsAction;
use Modules\Xot\Filament\Pages\XotBaseDashboard;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Modules\Xot\Tests\TestCase;
use Throwable;

uses(TestCase::class);

/*
 * #1315 lotto icone: icona di navigazione dalle traduzioni
 * (`{modulo}::{classe}.navigation.icon`), ripiego sull'icona del modulo
 * dal registro unico, mai il punto interrogativo. La guardia censisce
 * cio' che i pannelli scoprono davvero (Resource, Pagine, Cluster),
 * come ResourceSchemasBuildTest.
 */

class NavigationIconQuestionStub
{
    use NavigationLabelTrait;
}

test('nessuna voce scoperta dai pannelli mostra il punto interrogativo o un icona inesistente', function (): void {
    $components = [];
    foreach (Filament::getPanels() as $panel) {
        Filament::setCurrentPanel($panel);
        foreach ([...$panel->getResources(), ...$panel->getPages(), ...$panel->getClusters()] as $component) {
            $components[$component] = true;
        }
    }
    expect($components)->not->toBeEmpty();

    $errors = [];
    foreach (array_keys($components) as $component) {
        try {
            $icon = $component::getNavigationIcon();
        } catch (Throwable $e) {
            $errors[$component] = $e->getMessage();

            continue;
        }
        $iconName = $icon instanceof \BackedEnum ? (string) $icon->value : $icon;

        // Contratto Laraxot (trait/base): icona sempre presente e vera.
        $laraxot = is_subclass_of($component, XotBasePage::class)
            || is_subclass_of($component, XotBaseDashboard::class)
            || in_array(NavigationLabelTrait::class, class_uses_recursive($component), true);
        if ($laraxot && (! is_string($iconName) || $iconName === '')) {
            $errors[$component] = 'icona mancante';

            continue;
        }
        if (is_string($iconName) && $iconName !== ''
            && (str_contains($iconName, 'question-mark')
                || ! app(SvgExistsAction::class)->execute($iconName))) {
            $errors[$component] = 'icona non valida: '.$iconName;
        }
    }

    expect($errors)->toBe([]);
});

test('icona lang punto interrogativo rifiutata, icona lang valida usata', function (): void {
    $originalLocale = app()->getLocale();
    try {
        app()->setLocale('it');
        Lang::addLines(
            ['navigation_icon_question_stub.navigation.icon' => 'heroicon-o-question-mark-circle'],
            'it',
            'xot',
        );
        // Ripiego: icona del modulo Xot dal registro, mai "?".
        expect(NavigationIconQuestionStub::getNavigationIcon())->toBe('heroicon-o-cube');

        Lang::addLines(
            ['navigation_icon_question_stub.navigation.icon' => 'heroicon-o-beaker'],
            'it',
            'xot',
        );
        expect(NavigationIconQuestionStub::getNavigationIcon())->toBe('heroicon-o-beaker');
    } finally {
        app()->setLocale($originalLocale);
    }
});

test('upgrade Setting: label e icona dalle traduzioni it/en, icona dashboard da lang', function (): void {
    expect(trans('setting::dashboard.actions.upgrade.label', [], 'it'))->toBe('Aggiorna Filament')
        ->and(trans('setting::dashboard.actions.upgrade.label', [], 'en'))->toBe('Upgrade Filament')
        ->and(trans('setting::dashboard.actions.upgrade.icon', [], 'it'))->toBe('heroicon-o-arrow-up-circle')
        ->and(trans('setting::dashboard.actions.upgrade.icon', [], 'en'))->toBe('heroicon-o-arrow-up-circle');

    $originalLocale = app()->getLocale();
    try {
        app()->setLocale('it');
        expect(SettingDashboard::getNavigationIcon())->toBe('heroicon-o-document-text');

        $method = new \ReflectionMethod(SettingDashboard::class, 'getHeaderActions');
        $actions = $method->invoke(new SettingDashboard);
        if (! is_array($actions) || ! ($actions[0] ?? null) instanceof Action) {
            throw new \RuntimeException('getHeaderActions: Action attesa');
        }
        expect($actions)->toHaveCount(1)
            ->and($actions[0]->getLabel())->toBe('Aggiorna Filament')
            ->and($actions[0]->getIcon())->toBe('heroicon-o-arrow-up-circle');
    } finally {
        app()->setLocale($originalLocale);
    }
});

test('icone Media temporary_upload e media_convert vere nelle lang it/en/de', function (): void {
    $expected = [
        'temporary_upload' => 'heroicon-o-arrow-up-tray',
        'media_convert' => 'heroicon-o-arrows-right-left',
    ];
    foreach (['it', 'en', 'de'] as $locale) {
        foreach ($expected as $file => $icon) {
            $lang = require module_path('Media', "lang/{$locale}/{$file}.php");
            expect(data_get($lang, 'navigation.icon'))->toBe($icon, "{$file} ({$locale})")
                ->and(app(SvgExistsAction::class)->execute($icon))->toBeTrue($icon);
        }
    }
});
