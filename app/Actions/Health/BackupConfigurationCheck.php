<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Modules\Tenant\Actions\GetTenantNameAction;
use Spatie\Health\Checks\Check;
use Spatie\Health\Checks\Result;

use function Safe\preg_match;

/**
 * Controllo di salute: il backup e' configurato in modo che serva davvero (REQ-31/32,
 * module_quaeris_fila5#73).
 *
 * Senza questo, la configurazione sbagliata sembra a posto: `backup:run` riesce e `backup:monitor`
 * dice «sano» anche se l'archivio sta sullo stesso server che deve proteggere, non e' cifrato, o se
 * gli allarmi vanno a un indirizzo segnaposto. Legge solo la configurazione (nessun accesso al disco
 * ne' al database), e vale solo in produzione: in sviluppo il disco locale e' la scelta giusta.
 *
 * Il controllo gira dove gira il backup, cioe' nello scheduler da console, dove il tenant si risolve da
 * `APP_URL` (non c'e' una richiesta con un host). Le connessioni `user` e `limesurvey` le definisce il
 * tenant (`config/<tld>/<tenant>/database.php`); se non lo fa, `TenantServiceProvider` ne crea una
 * copia della default, e il backup salverebbe due volte lo stesso database. Se `APP_URL` non
 * corrisponde a nessun tenant vale quello di fallback, `localhost`: e' l'errore che questo
 * controllo porta fuori prima della mattina in cui serve ripristinare.
 */
final class BackupConfigurationCheck extends Check
{
    public function run(): Result
    {
        $result = Result::make();

        if (! app()->isProduction()) {
            return $result->shortSummary('non produzione')->ok();
        }

        $problems = [...$this->tenantProblems(), ...$this->connectionProblems(), ...$this->diskProblems(), ...$this->passwordProblems(), ...$this->alertProblems()];
        if ($problems === []) {
            return $result->shortSummary('ok')->ok();
        }

        return $result->shortSummary(\count($problems).' problemi')->failed('Backup mal configurato: '.implode('; ', $problems).'.');
    }

    /**
     * @return list<string>
     */
    private function tenantProblems(): array
    {
        if (! class_exists(GetTenantNameAction::class)) {
            return [];
        }

        return app(GetTenantNameAction::class)->execute() === 'localhost'
            ? ['il tenant risolto da APP_URL in console e\' quello di fallback «localhost»: il backup salverebbe i database sbagliati (APP_URL)']
            : [];
    }

    /**
     * @return list<string>
     */
    private function connectionProblems(): array
    {
        $problems = [];
        foreach ($this->strings(config('backup.backup.source.databases')) as $connection) {
            if (! \is_array(config("database.connections.{$connection}"))) {
                $problems[] = "la connessione «{$connection}» del backup non e' configurata";
            }
        }

        return $problems;
    }

    /**
     * @return list<string>
     */
    private function diskProblems(): array
    {
        if (config('backup.allow_local_disk') === true) {
            return [];
        }

        $problems = [];
        foreach ($this->strings(config('backup.backup.destination.disks')) as $disk) {
            $driver = config("filesystems.disks.{$disk}.driver");
            if (! \is_string($driver)) {
                $problems[] = "il disco «{$disk}» non e' configurato";
            } elseif ($driver === 'local') {
                $problems[] = "il disco «{$disk}» e' locale: un backup sullo stesso server non sopravvive al guasto che deve coprire (BACKUP_DISK_DRIVER=s3, o BACKUP_ALLOW_LOCAL_DISK=true se e' un montaggio fuori dal server)";
            }
        }

        return $problems;
    }

    /**
     * @return list<string>
     */
    private function passwordProblems(): array
    {
        $password = config('backup.backup.password');

        return \is_string($password) && $password !== '' ? [] : ['l\'archivio non e\' cifrato (BACKUP_ARCHIVE_PASSWORD vuota)'];
    }

    /**
     * @return list<string>
     */
    private function alertProblems(): array
    {
        $to = config('backup.notifications.mail.to');
        $addresses = \is_array($to) ? $this->strings($to) : (\is_string($to) ? [$to] : []);
        if ($addresses === []) {
            return ['nessun indirizzo per gli allarmi del backup (BACKUP_ALERT_EMAIL)'];
        }

        foreach ($addresses as $address) {
            if (preg_match('/@example\.(com|org|net)$/i', trim($address)) === 1) {
                return ["l'indirizzo degli allarmi del backup e' un segnaposto ({$address}): BACKUP_ALERT_EMAIL"];
            }
        }

        return [];
    }

    /**
     * @return list<string>
     */
    private function strings(mixed $value): array
    {
        return \is_array($value) ? array_values(array_filter($value, \is_string(...))) : [];
    }
}
