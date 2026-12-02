<?php
declare(strict_types=1);

// Safe additive scaffold. Default is dry-run; --apply is explicit.
$m = json_decode(file_get_contents(__DIR__.'/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
$args = array_values(array_filter(array_slice($argv, 1), static fn(string $a): bool => !str_starts_with($a, '--')));
$root = realpath($args[0] ?? getcwd());
$single = in_array('--component', $argv, true);
$apply = in_array('--apply', $argv, true);
if ($root === false || !is_dir($root) || (!$single && !is_dir($root.'/laravel'))) {
    fwrite(STDERR, "Invalid scope; use --component for a standalone package.\n"); exit(2);
}
$scopes = [$root => $single ? 'component' : 'root'];
if (!$single) {
    foreach (['Modules', 'Themes'] as $group) {
        if (is_link($root.'/laravel') || is_link($root.'/laravel/'.$group)) {
            fwrite(STDERR, "Symlinked component parent refused\n"); exit(2);
        }
        foreach (glob($root.'/laravel/'.$group.'/*', GLOB_ONLYDIR) ?: [] as $dir) {
            if (!is_link($dir)) $scopes[$dir] = 'component';
        }
    }
}
function safePath(string $scope, string $relative): bool {
    $path = $scope;
    foreach (explode('/', $relative) as $part) {
        $path .= '/'.$part;
        if (is_link($path)) return false;
    }
    return true;
}
$templates = [
    'AGENTS.md' => "# Agent instructions\n\n- Work on dev; preserve existing project rules.\n- Respect Nwidart module and Laraxot theme boundaries.\n- Read project and local instructions, relevant ADRs and contracts.\n- Consult [wiki index](docs/wiki/index.md) and [schema](docs/wiki/SCHEMA.md) on demand.\n- Use DRY, KISS, SSOT and progressive disclosure.\n- Apply relevant BMAD, ECC and Harness checks; test changes.\n- Record validated knowledge, update wiki index and log.\n- Never edit Boost-generated instructions manually.\n",
    'CLAUDE.md' => "@AGENTS.md\n",
    'GEMINI.md' => "@AGENTS.md\n",
    'docs/README.md' => "# Documentation\n\n- [Wiki](wiki/index.md)\n- [ADR](adr/)\n- [Contracts](contracts/)\n",
    'docs/wiki/README.md' => "# LLM Wiki\n\n[Schema](SCHEMA.md) · [Index](index.md) · [Log](log.md) · [Overview](overview.md)\n",
    'docs/wiki/SCHEMA.md' => "# LLM Wiki schema\n\nRaw sources live in ../raw/. Keep them unchanged and exclude secrets.\nIngest: cite sources, consolidate knowledge and link related pages.\nQuery: read the index and only relevant pages.\nLint: check stale claims, contradictions, duplicates and broken references.\nKeep ADRs and contracts authoritative; link rather than duplicate.\nUpdate index and append log entries for validated changes.\nDo not import the entire wiki. Respect the 100 Markdown file ceiling for modules and themes.\n",
    'docs/wiki/index.md' => "# Wiki index\n\nInventory pending verification. Add links to existing and validated pages; do not invent entries.\n",
    'docs/wiki/log.md' => "# Wiki log\n\nAppend dated ingest, query and lint outcomes.\n",
    'docs/wiki/overview.md' => "# Overview\n\nComponent-specific knowledge pending verification.\n",
];
$errors = 0;
foreach ($scopes as $scope => $type) {
    $plan = [];
    foreach ($m['required_files'] as $file) {
        if (!safePath($scope, $file) || (file_exists($scope.'/'.$file) && !is_file($scope.'/'.$file))) {
            fwrite(STDERR, "Unsafe or conflicting path: $scope/$file\n"); ++$errors; continue;
        }
        if (!file_exists($scope.'/'.$file)) $plan[$file] = $templates[$file];
    }
    if ($type === 'component' && is_dir($scope.'/docs') && !is_link($scope.'/docs')) {
        $count = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($scope.'/docs', FilesystemIterator::SKIP_DOTS)) as $f) {
            if ($f->isFile() && strtolower($f->getExtension()) === 'md') ++$count;
        }
        $extra = count(array_filter(array_keys($plan), static fn(string $p): bool => str_starts_with($p, 'docs/')));
        if ($extra > 0 && $count + $extra > $m['component_markdown_ceiling']) {
            fwrite(STDERR, "Markdown budget exceeded at $scope; consolidate manually before scaffolding.\n");
            ++$errors; continue;
        }
    }
    foreach ($m['required_directories'] as $dir) {
        if (!safePath($scope, $dir) || (file_exists($scope.'/'.$dir) && !is_dir($scope.'/'.$dir))) {
            fwrite(STDERR, "Unsafe or conflicting directory: $scope/$dir\n"); ++$errors; continue;
        }
        if (!is_dir($scope.'/'.$dir)) $plan[$dir.'/.gitkeep'] = '';
    }
    foreach ($plan as $file => $body) {
        echo ($apply ? 'CREATE ' : 'WOULD CREATE ').$scope.'/'.$file."\n";
        if (!$apply) continue;
        $path = $scope.'/'.$file;
        if (!safePath($scope, $file)) { ++$errors; continue; }
        if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0777, true)) { ++$errors; continue; }
        $handle = fopen($path, 'x');
        if ($handle === false) { ++$errors; continue; }
        if (fwrite($handle, $body) !== strlen($body)) ++$errors;
        fclose($handle);
    }
}
exit($errors === 0 ? 0 : 1);
