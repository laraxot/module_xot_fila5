<?php
declare(strict_types=1);
// Run without Laravel: php resources/governance/test.php
$root = sys_get_temp_dir().'/laraxot-governance-'.bin2hex(random_bytes(8));
mkdir($root);
function run(array $args): int {
    $cmd = implode(' ', array_map('escapeshellarg', $args));
    passthru($cmd, $code);
    return $code;
}
function check(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
}
try {
    mkdir($root.'/laravel/Modules/Example', 0777, true);
    mkdir($root.'/laravel/Themes/Example', 0777, true);
    file_put_contents($root.'/laravel/AGENTS.md', 'Boost sentinel');
    file_put_contents($root.'/AGENTS.md', 'Existing instructions');
    $scaffold = [PHP_BINARY, __DIR__.'/scaffold.php', $root];
    $audit = [PHP_BINARY, __DIR__.'/audit.php', $root];
    check(run($audit) === 1, 'Missing structure must fail audit');
    check(run($scaffold) === 0, 'Dry run must succeed');
    check(!file_exists($root.'/docs'), 'Dry run wrote files');
    check(run([...$scaffold, '--apply']) === 0, 'Scaffold failed');
    check(run($audit) === 0, 'Scaffold must satisfy audit');
    check(run([...$scaffold, '--apply']) === 0, 'Repeat must succeed');
    check(file_get_contents($root.'/AGENTS.md') === 'Existing instructions', 'Root overwritten');
    check(file_get_contents($root.'/laravel/AGENTS.md') === 'Boost sentinel', 'Boost overwritten');
    echo "Governance smoke tests passed\n";
} finally {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $file) {
        if ($file->isDir() && !$file->isLink()) rmdir($file->getPathname());
        else unlink($file->getPathname());
    }
    rmdir($root);
}
