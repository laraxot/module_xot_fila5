<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Modules\Xot\Filament\Pages\ArtisanCommandsManager;
use Modules\Xot\Filament\Pages\Test as TestPage;
use Modules\Xot\Tests\TestCase;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Pagina «Gestore comandi Artisan»: dieci pulsanti di quattro colori sono diventati due menu neutri, con conferma.
 *
 * @see Modules/UI/docs/linee-guida-interfaccia.md
 */
it('groups the artisan commands in neutral menus that ask for confirmation', function (): void {
    $groups = (new ReflectionMethod(ArtisanCommandsManager::class, 'getHeaderActions'))->invoke(new ArtisanCommandsManager);
    Assert::isArray($groups);
    expect($groups)->toHaveCount(2);

    $names = [];
    foreach ($groups as $group) {
        Assert::isInstanceOf($group, ActionGroup::class);
        foreach ($group->getActions() as $action) {
            Assert::isInstanceOf($action, Action::class);
            expect($action->getColor())->toBe('gray')
                ->and($action->isConfirmationRequired())->toBeTrue()
                ->and($action->getLabel())->not->toStartWith('xot::');
            $names[] = $action->getName();
        }
    }

    expect($names)->toHaveCount(10)->toContain('migrate', 'config_cache', 'composer_dump_autoload');
});

it('keeps the empty test page out of the menu', function (): void {
    expect(TestPage::shouldRegisterNavigation())->toBeFalse();
});
