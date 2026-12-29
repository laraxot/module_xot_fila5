<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Docs;

use Modules\Xot\Tests\Support\GovernanceBaseline;

use function Safe\file_get_contents;
use function Safe\glob;
use function Safe\preg_match;
use function Safe\preg_match_all;
use function Safe\preg_split;

/*
 * Regola: Modules/Xot/docs/adr/rules/action-behavioral-contract.md. Source-level (nessuna app).
 * I contratti stanno in docs/contracts/ di ogni modulo e tema; il docblock dell'Action
 * contiene il riferimento machine-readable `@contract`.
 */

const ACTION_CONTRACT_SECTIONS = ['Input', 'Output', 'Invarianti', 'Effetti collaterali', 'Errori', 'Non fa'];

/**
 * Punto di estensione: Action dei moduli condivisi che trattano dati personali o chiamano servizi
 * esterni, per cui il contratto e' obbligatorio. Il modulo condiviso non elenca nessuna Action
 * (resta vuoto); il progetto ospite le elenca nel proprio test (es. tests/Unit/ActionContractsTest.php).
 *
 * @return list<string> percorsi relativi a laravel/ dei file di contratto
 */
function actionContractRequired(): array
{
    return [];
}

function laravelRootForContracts(): string
{
    // questo file: Modules/Xot/tests/Unit/Docs -> laravel = 5 livelli sopra
    return dirname(__DIR__, 5);
}

/** @return list<string> problemi del file di contratto; [] se e' completo e collegato all'Action */
function behavioralContractProblems(string $contractPath, ?string $source = null): array
{
    $root = laravelRootForContracts();
    $source ??= file_get_contents($contractPath);
    $problems = [];

    $headings = [];
    preg_match_all('/^## (.+)$/m', $source, $headings);
    $found = array_values(array_intersect(array_map('trim', $headings[1]), ACTION_CONTRACT_SECTIONS));
    if ($found !== ACTION_CONTRACT_SECTIONS) {
        $problems[] = 'sezioni '.implode(', ', $found).' invece di '.implode(', ', ACTION_CONTRACT_SECTIONS);
    }

    $match = [];
    if (preg_match('/^(?:action|interface): "?([^"\n]+)"?$/m', $source, $match) !== 1 || ! isset($match[1])) {
        return [...$problems, 'manca action: o interface: <FQCN> nella frontmatter'];
    }
    // Modules\Geo\Actions\Osm\X -> Modules/Geo/app/Actions/Osm/X.php
    $parts = explode('\\', str_replace('\\\\', '\\', trim($match[1])));
    // Un segnaposto (`<FQCN>` di un template) non e' un nome di classe: prima dava "Undefined array key 1"
    if (count($parts) < 3) {
        return [...$problems, 'l\'Action '.$match[1].' non esiste'];
    }
    $classPath = $root.'/'.$parts[0].'/'.$parts[1].'/app/'.implode('/', array_slice($parts, 2)).'.php';
    if (! is_file($classPath)) {
        return [...$problems, 'la classe o interfaccia '.$match[1].' non esiste'];
    }
    $classSource = file_get_contents($classPath);
    $reference = 'docs/contracts/'.basename($contractPath);
    if (! str_contains($classSource, '@contract '.$reference) && ! str_contains($classSource, 'Contratto di comportamento: '.$reference)) {
        $problems[] = 'il docblock di '.$parts[count($parts) - 1].' non ha @contract '.$reference;
    }

    return [...$problems, ...invariantProblems($source, dirname($contractPath, 3))];
}

/** Il tipo sta nella frontmatter iniziale: nel corpo la stessa riga puo' comparire come testo citato. */
function contractDocumentType(string $source): string
{
    $frontmatter = [];
    $type = [];
    if (preg_match('/\A---\n(.*?)\n---\n/s', $source, $frontmatter) !== 1
        || preg_match('/^type:\s*"?([\w-]+)"?\s*$/m', (string) ($frontmatter[1] ?? ''), $type) !== 1) {
        return '';
    }

    return (string) ($type[1] ?? '');
}

/**
 * Le sezioni di un `contract-group`, coi titoli riportati al livello del contratto singolo: cosi' valgono le stesse
 * verifiche, compresa la presenza di `action:` o `interface:`. Fuori solo le sezioni ritirate (`status: superseded`);
 * un titolo ripetuto non copre la sezione precedente.
 *
 * @return array<string, string> titolo della sezione => contratto
 */
function contractGroupSections(string $source): array
{
    $sections = [];
    foreach (array_slice(preg_split('/^## /m', $source), 1) as $section) {
        if (! is_string($section) || preg_match('/^status: superseded$/m', $section) === 1) {
            continue;
        }
        $title = trim(explode("\n", $section, 2)[0]);
        if (isset($sections[$title])) {
            $title .= ' ('.(count($sections) + 1).')';
        }
        $sections[$title] = str_replace("\n### ", "\n## ", $section);
    }

    return $sections;
}

/**
 * Le righe della tabella Invarianti: | ID | Regola | Group Pest |. ID = <PREFISSO>-INV-<N>; un group dichiarato deve
 * esistere nei test del pacchetto (->group('<ID>')), «—» e' debito dichiarato.
 *
 * @return list<string>
 */
function invariantProblems(string $contract, string $packageDir): array
{
    $section = [];
    if (preg_match('/^## Invarianti\n(.*?)(?=^## )/ms', $contract, $section) !== 1) {
        return [];
    }
    $rows = [];
    preg_match_all('/^\|\s*`?([A-Z0-9-]+)`?\s*\|.*\|\s*`?([^|`]*?)`?\s*\|\s*$/m', (string) ($section[1] ?? ''), $rows, PREG_SET_ORDER);
    $problems = [];
    $seen = [];
    foreach ($rows as $row) {
        $id = $row[1];
        if ($id === 'ID' || trim($id, '-') === '') { // intestazione e riga separatrice |---|
            continue;
        }
        if (preg_match('/^[A-Z][A-Z0-9]*(?:-[A-Z0-9]+)*-INV-\d+$/', $id) !== 1) {
            $problems[] = 'ID di invariante «'.$id.'» non nel formato <PREFISSO>-INV-<N>';

            continue;
        }
        if (isset($seen[$id])) {
            $problems[] = 'ID di invariante «'.$id.'» ripetuto';
        }
        $seen[$id] = true;
        $group = trim($row[2]);
        // «—» e quanto segue («— (non dimostrato)», «— (motivo)») e' debito dichiarato, non un group Pest.
        if ($group === '' || $group === '-' || str_starts_with($group, '—')) {
            continue;
        }
        if (! packageTestsDeclareGroup($packageDir, $group)) {
            $problems[] = 'nessun test in '.basename($packageDir).'/tests con ->group(\''.$group.'\')';
        }
    }

    return $problems;
}

function packageTestsDeclareGroup(string $packageDir, string $group): bool
{
    if (! is_dir($packageDir.'/tests')) {
        return false;
    }
    $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($packageDir.'/tests', \FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file instanceof \SplFileInfo && $file->getExtension() === 'php'
            && preg_match('/(?:->|#\[)\s*group\([^)]*[\'"]'.preg_quote($group, '/').'[\'"]/i', file_get_contents($file->getPathname())) === 1) {
            return true;
        }
    }

    return false;
}
it('gives a behavioral contract to every shared-module Action that handles personal data or external services', function (): void {
    $problems = [];
    foreach (actionContractRequired() as $relative) {
        $path = laravelRootForContracts().'/'.$relative;
        if (! is_file($path)) {
            $problems[] = $relative.': file mancante';

            continue;
        }
        foreach (behavioralContractProblems($path) as $problem) {
            $problems[] = $relative.': '.$problem;
        }
    }

    GovernanceBaseline::assertWithin('contracts-required', array_values($problems));
});

it('keeps every behavioral contract complete and linked from its Action', function (): void {
    $root = laravelRootForContracts();
    $problems = [];
    foreach ([...glob($root.'/Modules/*/docs/contracts/*.md'), ...glob($root.'/Themes/*/docs/contracts/*.md')] as $path) {
        if (! is_string($path) || in_array(basename($path), ['README.md', '_template.md'], true)) {
            continue;
        }
        $source = file_get_contents($path);
        $contracts = match (contractDocumentType($source)) {
            'contract' => ['' => $source],
            'contract-group' => contractGroupSections($source),
            default => [],
        };
        foreach ($contracts as $title => $contract) {
            foreach (behavioralContractProblems($path, $contract) as $problem) {
                $problems[] = substr($path, strlen($root) + 1).($title === '' ? '' : ' «'.$title.'»').': '.$problem;
            }
        }
    }

    GovernanceBaseline::assertWithin('contracts-complete', array_values($problems));
});
