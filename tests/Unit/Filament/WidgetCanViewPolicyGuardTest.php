<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Filament;

use PHPUnit\Framework\Assert;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Guardia corsia BO widget (2026-12-27, #1315): i widget sensibili o montati
 * su pagine ristrette dichiarano un `canView()` policy-safe, i widget dati
 * senza chiamanti con props di contesto non sono scoperti dalla discovery e
 * i campioni demo con dati hardcoded non sono metriche operatore.
 *
 * Censimento base `origin/dev` 38903a73c3: 147 classi widget in
 * `Modules/*\/app/Filament/Widgets`, 21 con `canView` proprio (3 dei quali
 * `return true`), 13 `isDiscovered=false`. Dopo questa corsia: 37 con
 * `canView` proprio, nessuno `return true` fra i sensibili elencati, 54
 * non scoperti. Il resto si appoggia a pagina ospite, scope interno o
 * superficie front-office/auth dichiarata nell'audit BO.
 *
 * Niente database e niente app: scansione dei sorgenti, come le altre
 * guardie di catalogo.
 */

/** @return array<string, string> percorso relativo a laravel/ => ago atteso nel canView */
function boWidgetCanViewNeedles(): array
{
    return [
        'Modules/Xot/app/Filament/Widgets/HealthOverviewWidget.php' => 'return static::canAccess();',
        'Modules/Xot/app/Filament/Widgets/PanelOverviewWidget.php' => 'return Auth::check();',
        'Modules/Xot/app/Filament/Widgets/ModulesOverviewWidget.php' => 'return Auth::check();',
        'Modules/Xot/app/Filament/Widgets/TestWidget.php' => 'return app()->isLocal() && static::canAccess();',
        'Modules/Job/app/Filament/Widgets/QueueOverviewWidget.php' => "Gate::allows('viewAny', Job::class)",
        'Modules/Job/app/Filament/Widgets/ScheduleCrudWidget.php' => "Gate::allows('viewAny', Task::class)",
        'Modules/User/app/Filament/Widgets/RecentLoginsWidget.php' => 'return Auth::check();',
        'Modules/User/app/Filament/Widgets/UsersChartWidget.php' => 'return Auth::check();',
        'Modules/Quaeris/app/Filament/Widgets/WelcomeWidget.php' => 'return Auth::check();',
        'Modules/Quaeris/app/Filament/Widgets/QuestionChartAnswersCompositeWidget.php' => "Gate::allows('viewAny', QuestionChart::class)",
        'Modules/Quaeris/app/Filament/Widgets/QuestionChartDataTableWidget.php' => "Gate::allows('viewAny', QuestionChart::class)",
        'Modules/Quaeris/app/Filament/Widgets/QuestionChartStatsOverviewWidget.php' => "Gate::allows('viewAny', QuestionChart::class)",
        'Modules/Quaeris/app/Filament/Widgets/QuestionChartAnswersTableWidget.php' => "Gate::allows('viewAny', QuestionChart::class)",
        'Modules/Chart/app/Filament/Widgets/Samples/Bar01Chart.php' => 'return app()->isLocal();',
        'Modules/Chart/app/Filament/Widgets/Samples/Bar02Chart.php' => 'return app()->isLocal();',
        'Modules/Chart/app/Filament/Widgets/Samples/Doughnut01Chart.php' => 'return app()->isLocal();',
        'Modules/Chart/app/Filament/Widgets/Samples/Sample01Chart.php' => 'return app()->isLocal();',
        'Modules/Chart/app/Filament/Widgets/Samples/Sample02Chart.php' => 'return app()->isLocal();',
        'Modules/Chart/app/Filament/Widgets/Samples/Sample03Chart.php' => 'return app()->isLocal();',
    ];
}

/** @return list<string> widget che la discovery non deve montare senza contesto */
function boWidgetNotDiscovered(): array
{
    $lime = ['TypeB', 'TypeF', 'TypeL', 'TypeM', 'TypeN', 'TypeS', 'TypeT', 'TypeX', 'TypeY', 'TypeExclamationPoint', 'SingleChoiceChart', 'RankingChart', 'MultipleChoiceChart', 'MatrixChart', 'LikertScaleChart', 'LimeSurveyMonthlyStatsChart', 'OpenEndedResponses'];
    $quaeris = ['QuestionChartGroupWidget', 'QuestionChartFilterWidget', 'QuestionChartDataWidget', 'QuestionChartAnswersTripleChartWidget', 'QuestionChartAnswersChartWidgetV2', 'QuestionChartAnswersChartWidget', 'QuestionChartAnswersByWeekTableWidget', 'QuestionChartAnswersByValueTableWidget', 'QuestionChartAnswersByValueDonutChartWidget', 'QuestionChartAnswersByValueChartWidget', 'QuestionChartAnswersByMonthTableWidget', 'QuestionChartAnswersByMonthChartWidget2', 'QuestionChartAnswersByMonthChartWidget', 'QuestionChartAnswersAVGByWeekChartWidget', 'QuestionChartAnswersAVGByMouthChartWidget', 'TotAnswersWidget', 'SurveysSentWidget', 'OverlookStatsWidget'];
    $chart = ['Bar01Chart', 'Bar02Chart', 'Doughnut01Chart', 'Sample01Chart', 'Sample02Chart', 'Sample03Chart'];

    return [
        ...array_map(static fn (string $n): string => "Modules/Limesurvey/app/Filament/Widgets/{$n}.php", $lime),
        ...array_map(static fn (string $n): string => "Modules/Quaeris/app/Filament/Widgets/{$n}.php", $quaeris),
        ...array_map(static fn (string $n): string => "Modules/Chart/app/Filament/Widgets/Samples/{$n}.php", $chart),
    ];
}

it('keeps sensitive and mounted widgets behind a policy-safe canView', function (): void {
    $laravel = \dirname(__DIR__, 5);

    foreach (boWidgetCanViewNeedles() as $relative => $needle) {
        $source = file_get_contents($laravel.'/'.$relative);
        Assert::assertStringContainsString('public static function canView(): bool', $source, "{$relative} senza canView proprio (#1315)");
        Assert::assertStringContainsString($needle, $source, "{$relative} canView non policy-safe atteso: {$needle}");
        Assert::assertStringNotContainsString('return true;', $source, "{$relative} canView finto return true (#1315)");
    }

    // executeTask e' un metodo Livewire pubblico: canView da solo non basta.
    $schedule = file_get_contents($laravel.'/Modules/Job/app/Filament/Widgets/ScheduleCrudWidget.php');
    Assert::assertSame(2, substr_count($schedule, 'abort_unless(static::canView(), 403);'), 'ScheduleCrudWidget deve ripetere il controllo in taskCreate ed executeTask');
});

it('keeps context-bound data widgets and demo samples out of panel discovery', function (): void {
    $laravel = \dirname(__DIR__, 5);

    foreach (boWidgetNotDiscovered() as $relative) {
        $source = file_get_contents($laravel.'/'.$relative);
        Assert::assertStringContainsString('protected static bool $isDiscovered = false;', $source, "{$relative} scoperto senza contesto (#1315)");
    }
});

it('keeps the widget canView census at or above the measured floor', function (): void {
    $modulesDir = \dirname(__DIR__, 4);
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($modulesDir, RecursiveDirectoryIterator::SKIP_DOTS),
    );

    $widgets = 0;
    $canView = 0;
    $notDiscovered = 0;

    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (! $file->isFile() || $file->getExtension() !== 'php') {
            continue;
        }
        $path = $file->getPathname();
        if (! str_contains($path, '/app/Filament/Widgets/')) {
            continue;
        }
        $source = file_get_contents($path);
        if (preg_match('/^(?:final\s+|abstract\s+)?class\s+\w+/m', $source) !== 1) {
            continue;
        }
        $widgets++;
        $canView += str_contains($source, 'function canView(') ? 1 : 0;
        $notDiscovered += str_contains($source, '$isDiscovered = false') ? 1 : 0;
    }

    Assert::assertGreaterThanOrEqual(147, $widgets, 'censimento widget vuoto o ridotto (#1315)');
    Assert::assertGreaterThanOrEqual(37, $canView, 'canView propri sotto il pavimento misurato 37/147 (#1315)');
    Assert::assertGreaterThanOrEqual(54, $notDiscovered, 'widget non scoperti sotto il pavimento misurato 54 (#1315)');
});
