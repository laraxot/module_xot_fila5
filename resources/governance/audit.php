<?php

declare(strict_types=1);

// Standalone audit: php resources/governance/audit.php /path/to/project
// For a standalone module or theme, add --component.
$manifest = json_decode(file_get_contents(__DIR__.'/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
$args = array_values(array_filter(array_slice($argv, 1), static fn (string $arg): bool => $arg !== '--component'));
$root = realpath($args[0] ?? getcwd());
if ($root === false || !is_dir($root)) {
    fwrite(STDERR, "Invalid project path\n");
    exit(2);
}
$componentOnly = in_array('--component', $argv, true);
$scopes = [$root => $componentOnly ? 'component' : 'root'];
if (!$componentOnly) {
    foreach (['Modules', 'Themes'] as $group) {
        foreach (glob($root.'/laravel/'.$group.'/*', GLOB_ONLYDIR) ?: [] as $dir) {
            if (!is_link($dir)) {
                $scopes[$dir] = 'component';
            }
        }
    }
    if (!is_dir($root.'/laravel')) {
        fwrite(STDERR, "Expected project root containing laravel/; use --component for standalone packages\n");
        exit(2);
    }
}
$violations = 0;
foreach ($scopes as $scope => $type) {
    echo "\n[$type] $scope\n";
    foreach ($manifest['required_files'] as $file) {
        if (!is_file($scope.'/'.$file)) {
            echo "MISSING FILE $file\n";
            ++$violations;
        }
    }
    foreach ($manifest['required_directories'] as $dir) {
        if (!is_dir($scope.'/'.$dir)) {
            echo "MISSING DIRECTORY $dir\n";
            ++$violations;
        }
    }
    foreach (['AGENTS.md' => $manifest['agents_lines'][$type], 'CLAUDE.md' => $manifest['adapter_lines'], 'GEMINI.md' => $manifest['adapter_lines']] as $file => $limit) {
        if (is_file($scope.'/'.$file)) {
            $lines = file($scope.'/'.$file);
            if ($lines === false || count($lines) > $limit) {
                echo "CONTEXT LIMIT $file (max $limit lines)\n";
                ++$violations;
            }
        }
    }
    if ($type === 'component') {
        foreach (['docs', '.github'] as $folder) {
            if (!is_dir($scope.'/'.$folder)) {
                continue;
            }
            $count = 0;
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($scope.'/'.$folder, FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if ($file->isFile() && strtolower($file->getExtension()) === 'md') {
                    ++$count;
                }
            }
            // Existing Pest ratchet remains authoritative; report legacy debt separately.
            if ($count > $manifest['component_markdown_ceiling']) {
                echo "MARKDOWN DEBT $folder: $count (target 100; verify ADR 0045 ratchet)\n";
            }
        }
    }
}
echo "\n".count($scopes)." scopes; $violations structural violations\n";
exit($violations === 0 ? 0 : 1);
