<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Arch;

use PHPUnit\Framework\Assert;

require_once __DIR__.'/scope.php';

/*
 * Regole di architettura di tutti i moduli e temi, con scansione token (scope.php).
 * Prima erano Pest arch() (pestphp/pest-plugin-arch): sostituite il 2026-12-26 perche' il
 * plugin parsava ogni classe con php-parser trattenendo le descrizioni in cache, e a
 * memory_limit=2G il processo moriva in OOM senza produrre nessun risultato (suite Xot
 * muta). Le regole, le liste dei preset e il debito sono gli stessi; cambia solo il motore.
 *
 * - Nessuna applicazione, nessun database: girano in pochi secondi anche senza MariaDB.
 * - L'ambito e' production_namespaces() (scope.php), mai `Modules`: con nwidart quel namespace non e' un prefisso PSR-4
 *   e la regola passerebbe senza controllare nulla. Il primo test lo verifica.
 * - Il debito (tests/Arch/debt.php di ogni pacchetto) e' quello di oggi, classe per classe: non c'e' una baseline, quindi il debito e' una lista visibile
 *   che puo' solo scendere. Chi corregge una classe la toglie dalla lista; chi aggiunge una voce lo spiega nella PR.
 *   Il test «debt entries still exist» fa fallire le voci di classi cancellate o rinominate.
 *
 * ADR: Modules/Xot/docs/adr/0020-architecture-tests-pest-arch.md. Rilancio: vendor/bin/pest --testsuite=Arch
 */

/**
 * Famiglie Filament/Laravel che nei moduli si estendono solo attraverso la base Xot (regola XotBase).
 *
 * @var array<class-string, class-string>
 */
const XOTBASE_FAMILIES = [
    'Filament\Resources\Resource' => 'Modules\Xot\Filament\Resources\XotBaseResource',
    'Filament\Resources\Pages\CreateRecord' => 'Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord',
    'Filament\Resources\Pages\EditRecord' => 'Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord',
    'Filament\Resources\Pages\ManageRecords' => 'Modules\Xot\Filament\Resources\Pages\XotBaseManageRecords',
    'Filament\Resources\RelationManagers\RelationManager' => 'Modules\Xot\Filament\Resources\RelationManagers\XotBaseRelationManager',
    'Filament\Widgets\ChartWidget' => 'Modules\Xot\Filament\Widgets\XotBaseChartWidget',
    'Filament\Widgets\StatsOverviewWidget' => 'Modules\Xot\Filament\Widgets\XotBaseStatsOverviewWidget',
    'Filament\Widgets\TableWidget' => 'Modules\Xot\Filament\Widgets\XotBaseTableWidget',
];

/**
 * Debito di architettura dichiarato da ogni pacchetto in `tests/Arch/debt.php` (regola => classi), unito per regola.
 * Il debito sta nel pacchetto che lo possiede: i moduli condivisi non nominano il progetto ospite, e ogni repository di
 * modulo porta con se' il proprio.
 *
 * @return array<string, list<string>>
 */
function all_arch_debt(): array
{
    static $debt = null;
    if (is_array($debt)) {
        return $debt;
    }

    $debt = [];
    foreach (debt_files() as $file) {
        foreach (read_debt_file($file) as $rule => $entries) {
            $debt[$rule] = [...($debt[$rule] ?? []), ...$entries];
        }
    }

    return $debt;
}

/** Regole che accettano debito: le chiavi ammesse in tests/Arch/debt.php. */
const ARCH_RULES = ['php', 'security', 'strict', 'services', 'xotbase'];

/**
 * @return list<string>
 */
function arch_debt(string $rule): array
{
    return all_arch_debt()[$rule] ?? [];
}

function class_like_exists(string $name): bool
{
    return class_exists($name) || interface_exists($name) || trait_exists($name) || enum_exists($name);
}

it('resolves every namespace in scope, so no rule passes on an empty set', function (): void {
    Assert::assertNotSame([], production_namespaces('modules'));
    Assert::assertSame([], unresolvable_namespaces(production_namespaces()));
});

/*
 * Pest `ignoring()` confronta i nomi per prefisso di stringa (Blueprint: str_starts_with): ignorare
 * `Modules\AI\Services\AIService` nasconde anche `Modules\AI\Services\AIServicePromptBuilder`. Ogni classe nascosta cosi'
 * deve comparire nella stessa lista, altrimenti il debito sarebbe piu' grande di quello dichiarato.
 */
it('hides no class behind a debt entry by string prefix', function (): void {
    $classes = production_classes();
    $hidden = [];
    foreach (all_arch_debt() as $rule => $entries) {
        foreach ($entries as $entry) {
            foreach ($classes as $class) {
                if ($class !== $entry && str_starts_with($class, $entry) && ! in_array($class, $entries, true)) {
                    $hidden[] = $rule.': '.$entry.' nasconde '.$class;
                }
            }
        }
    }

    Assert::assertSame([], $hidden);
});

it('keeps each debt entry in the package that owns it, with known rules only', function (): void {
    $problems = [];
    foreach (debt_files() as $owner => $file) {
        foreach (read_debt_file($file) as $rule => $entries) {
            if (! in_array($rule, ARCH_RULES, true)) {
                $problems[] = $owner.': regola sconosciuta '.$rule;
            }
            foreach ($entries as $entry) {
                if (! str_starts_with($entry, $owner.'\\')) {
                    $problems[] = $owner.': '.$entry.' appartiene a un altro pacchetto';
                }
            }
        }
    }

    Assert::assertSame([], $problems);
});

it('keeps only debt entries that still exist', function (): void {
    $stale = [];
    foreach (all_arch_debt() as $rule => $entries) {
        foreach ($entries as $entry) {
            if (! class_like_exists($entry)) {
                $stale[] = $rule.': '.$entry;
            }
        }
    }

    Assert::assertSame([], $stale);
});

/*
 * Non arch()->preset(): i preset Pest arch parsano con php-parser ogni classe raggiungibile
 * dall'autoloader e trattengono le descrizioni in ObjectsRepository (cache per prefisso):
 * misurato 2026-12-26, il solo preset php impiegava 32s e portava il processo a RSS 2,10 GB
 * contro memory_limit=2G; la regola successiva moriva in OOM e la suite Xot non produceva
 * nessun risultato. Le liste sono quelle dei preset Pest (ArchPresets\Php e \Security),
 * applicate con scansione token un file alla volta: chiamata a funzione vietata = nome
 * (anche qualificato) seguito da '(', esclusi metodi, statiche, dichiarazioni e new.
 * echo/print/goto/global/die dei preset sono costrutti, non funzioni: Pest arch non li
 * vedeva come dipendenze (echo in produzione esiste e il preset passava), quindi non sono
 * vietati qui; eval invece e' vietato esplicitamente (token T_EVAL, zero occorrenze).
 * Ambito: app/ dei pacchetti + App\ + database/ dei moduli e della radice per la regola
 * php; la security esclude factory e seeder, che producono dati finti (rand, uniqid).
 */
const ARCH_FORBIDDEN_PHP = [
    'debug_zval_dump', 'debug_backtrace', 'debug_print_backtrace', 'dump', 'ray', 'ds',
    'var_dump', 'phpinfo', 'ereg', 'eregi', 'mysql_connect', 'mysql_pconnect', 'mysql_query',
    'mysql_select_db', 'mysql_fetch_array', 'mysql_fetch_assoc', 'mysql_fetch_object',
    'mysql_fetch_row', 'mysql_num_rows', 'mysql_affected_rows', 'mysql_free_result',
    'mysql_insert_id', 'mysql_error', 'mysql_real_escape_string', 'print_r', 'var_export',
    'xdebug_break', 'xdebug_call_class', 'xdebug_call_file', 'xdebug_call_int',
    'xdebug_call_line', 'xdebug_code_coverage_started', 'xdebug_connect_to_client',
    'xdebug_debug_zval', 'xdebug_debug_zval_stdout', 'xdebug_dump_superglobals',
    'xdebug_get_code_coverage', 'xdebug_get_collected_errors', 'xdebug_get_function_count',
    'xdebug_get_function_stack', 'xdebug_get_gc_run_count', 'xdebug_get_gc_total_collected_roots',
    'xdebug_get_gcstats_filename', 'xdebug_get_headers', 'xdebug_get_monitored_functions',
    'xdebug_get_profiler_filename', 'xdebug_get_stack_depth', 'xdebug_get_tracefile_name',
    'xdebug_info', 'xdebug_is_debugger_active', 'xdebug_memory_usage', 'xdebug_notify',
    'xdebug_peak_memory_usage', 'xdebug_print_function_stack', 'xdebug_set_filter',
    'xdebug_start_code_coverage', 'xdebug_start_error_collection', 'xdebug_start_function_monitor',
    'xdebug_start_gcstats', 'xdebug_start_trace', 'xdebug_stop_code_coverage',
    'xdebug_stop_error_collection', 'xdebug_stop_function_monitor', 'xdebug_stop_gcstats',
    'xdebug_stop_trace', 'xdebug_time_index', 'xdebug_var_dump', 'trap',
];

const ARCH_FORBIDDEN_SECURITY = [
    'md5', 'sha1', 'uniqid', 'rand', 'mt_rand', 'tempnam', 'str_shuffle', 'shuffle',
    'array_rand', 'exec', 'shell_exec', 'system', 'passthru', 'create_function',
    'unserialize', 'extract', 'mb_parse_str', 'dl', 'assert',
];

/**
 * @param  list<string>  $forbidden
 * @return list<string>
 */
function arch_forbidden_violations(string $rule, array $forbidden, bool $includeDatabase): array
{
    $debt = arch_debt($rule);
    $violations = [];
    foreach (arch_scan_files($includeDatabase) as $class => $file) {
        foreach ($debt as $entry) {
            if (str_starts_with($class, $entry)) {
                continue 2;
            }
        }
        foreach (file_forbidden_calls($file, $forbidden) as $call) {
            $violations[] = $class.' usa '.$call.'()';
        }
    }

    return $violations;
}

it('no debug or deprecated functions (preset php)', function (): void {
    Assert::assertSame([], arch_forbidden_violations('php', ARCH_FORBIDDEN_PHP, true));
});

// Factory e seeder producono dati finti (rand, uniqid): fuori dalla regola, non sono codice che gira in produzione.
it('no risky functions (preset security)', function (): void {
    Assert::assertSame([], arch_forbidden_violations('security', ARCH_FORBIDDEN_SECURITY, false));
});

/*
 * Non arch()->toUseStrictTypes(): Pest arch parsa con php-parser ogni classe del monorepo e
 * trattiene le descrizioni in ObjectsRepository; dopo i preset php/security (che hanno gia'
 * scansionato tutto) la regola strict chiedeva una seconda copia e il processo moriva a
 * memory_limit=2G prima di produrre qualunque risultato (misurato 2026-12-26: fatal in
 * PhpParser\Lexer, RSS 2,13 GB, suite Xot muta). strict_types e' un token, non serve l'AST:
 * scansione token per token, un file alla volta, stessa semantica e stesso debito 'strict'
 * (prefisso incluso, come ignoring()).
 */
it('production code declares strict types', function (): void {
    $debt = arch_debt('strict');
    $violations = [];
    foreach (production_files() as $class => $file) {
        foreach ($debt as $entry) {
            if (str_starts_with($class, $entry)) {
                continue 2;
            }
        }
        if (! file_declares_strict_types($file)) {
            $violations[] = $class.' ('.$file.')';
        }
    }

    Assert::assertSame([], $violations);
});

// Sul namespace, non sul suffisso: un modello di dominio chiamato Service non e' un Service.
// Scansione sui nomi PSR-4, stessa causa OOM dei preset (vedi sopra).
it('a use case is an Action, not a Service', function (): void {
    $debt = arch_debt('services');
    $violations = [];
    foreach (array_keys(production_files()) as $class) {
        if (! str_contains($class, '\\Services\\')) {
            continue;
        }
        foreach ($debt as $entry) {
            if (str_starts_with($class, $entry)) {
                continue 2;
            }
        }
        $violations[] = $class;
    }

    Assert::assertSame([], $violations);
});

// Un test per modulo, scansione token dei nomi Themes\...: con arch() la regola era
// incompleta (18 incomplete misurate 2026-12-26) perche' in questo repo nessun tema
// dichiara un prefisso PSR-4 app/ in composer.json (Themes\Zero non ha autoload), quindi
// production_namespaces('themes') e' vuoto e la regola non controllava nulla. Il nome
// Themes\... nei sorgenti dei moduli si vede comunque, tema registrato o no.
foreach (production_namespaces('modules') as $module) {
    it($module.' does not depend on themes', function () use ($module): void {
        $violations = [];
        foreach (production_files() as $class => $file) {
            if (! str_starts_with($class, $module.'\\')) {
                continue;
            }
            foreach (file_theme_references($file) as $reference) {
                $violations[] = $class.' -> '.$reference;
            }
        }

        Assert::assertSame([], $violations);
    });
}

/*
 * Non arch()->classes()->extending(): stessa causa OOM della regola strict (vedi sopra).
 * Dopo i preset il processo era gia' vicino a 2G e la prima famiglia XotBase lo uccideva
 * (misurato 2026-12-26). Il parent diretto si legge dai token (namespace + use + extends):
 * chi estende Filament direttamente invece della base Xot e' la violazione; chi estende
 * un intermediario non-Xot viene intercettato sull'intermediario stesso.
 */
foreach (XOTBASE_FAMILIES as $filament => $xotBase) {
    it('Filament '.class_basename($filament).' is extended through '.class_basename($xotBase), function () use ($filament, $xotBase): void {
        $debt = arch_debt('xotbase');
        $violations = [];
        foreach (production_parent_classes() as $class => $parent) {
            if ($parent !== $filament || $class === $xotBase) {
                continue;
            }
            foreach ($debt as $entry) {
                if (str_starts_with($class, $entry)) {
                    continue 2;
                }
            }
            $violations[] = $class.' extends '.$filament.' invece di '.$xotBase;
        }

        Assert::assertSame([], $violations);
    });
}
