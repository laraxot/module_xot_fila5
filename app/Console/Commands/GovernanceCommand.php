<?php

declare(strict_types=1);

namespace Modules\Xot\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class GovernanceCommand extends Command
{
    protected $signature = 'xot:governance {operation=audit : audit, lint, doctor, report, install or sync} {--path=} {--component} {--apply}';

    protected $description = 'Audit or add missing Laraxot governance structure without overwriting existing files';

    public function handle(): int
    {
        $operation = $this->argument('operation');
        if (! in_array($operation, ['audit', 'lint', 'doctor', 'report', 'install', 'sync'], true)) {
            $this->error('Unsupported operation');

            return self::INVALID;
        }
        $scaffold = in_array($operation, ['install', 'sync'], true);
        $script = dirname(__DIR__, 3).'/resources/governance/'.($scaffold ? 'scaffold.php' : 'audit.php');
        $path = $this->option('path');
        $args = [PHP_BINARY, $script, is_string($path) && $path !== '' ? $path : dirname(base_path())];
        if ($this->option('component')) {
            $args[] = '--component';
        }
        if ($scaffold && $this->option('apply')) {
            $args[] = '--apply';
        }
        $process = new Process($args);
        $process->setTimeout(120);

        return $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });
    }
}
