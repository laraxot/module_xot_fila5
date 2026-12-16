<?php

declare(strict_types=1);

namespace Modules\Xot\Actions\Health;

use Spatie\QueueableAction\QueueableAction;

/**
 * I guasti silenziosi della catena di avviso: un destinatario che non recapita, un backup sul server.
 *
 * REQ-29 e REQ-31/32 della gara Viveracqua (module_quaeris_fila5#167, #73). I valori di difetto di
 * `config/health.php` e `config/backup.php` sono `ops@example.com`, e `BACKUP_DISK_DRIVER` vale
 * `local`. In produzione sono tre guasti che non hanno sintomo: un avviso non recapitato non produce
 * niente da guardare, e un backup sul disco del server si perde insieme al server.
 *
 * Azione pura: riceve i tre valori, non legge la configurazione e non tocca niente. Chi li legge e'
 * `ContinuityAlertingCheck`. Stesso schema di `GetDisasterRecoveryVerdictByMeasurementsAction`
 * (ADR Quaeris `dr-readiness-fail-closed-12-ore-lavorative`): il giudizio si prova senza applicazione
 * e senza database, l'accesso alla configurazione resta in un punto solo.
 */
class GetContinuityAlertingProblemsAction
{
    use QueueableAction;

    /**
     * Domini riservati agli esempi (RFC 2606 e 6761): un indirizzo qui dentro non recapita.
     *
     * Stessa regola di `Modules/Xot/tests/Unit/Docs/TestDataHasNoRealEmailsTest.php`, applicata
     * all'opposto: li' vieta i domini veri nelle fixture, qui vieta quelli finti in produzione.
     */
    /** @var list<string> */
    private const array RESERVED_DOMAINS = ['example.com', 'example.net', 'example.org'];

    /** @var list<string> */
    private const array RESERVED_TLDS = ['test', 'example', 'invalid', 'localhost'];

    /**
     * @param  mixed  $healthAlertTo  destinatario di `health.notifications.mail.to`
     * @param  mixed  $backupAlertTo  destinatario di `backup.notifications.mail.to`
     * @param  string|null  $backupDiskDriver  driver di `filesystems.disks.backup.driver`
     * @return list<string> i problemi trovati, vuoto se la configurazione regge
     */
    public function execute(mixed $healthAlertTo, mixed $backupAlertTo, ?string $backupDiskDriver = null): array
    {
        $problemi = [
            ...$this->problemiIndirizzi($healthAlertTo, 'HEALTH_ALERT_EMAIL', 'gli avvisi dei controlli di salute (REQ-29)'),
            ...$this->problemiIndirizzi($backupAlertTo, 'BACKUP_ALERT_EMAIL', 'gli avvisi di backup fallito (REQ-31)'),
            $this->problemaDisco($backupDiskDriver),
        ];

        return array_values(array_filter($problemi, static fn (?string $p): bool => $p !== null));
    }

    /**
     * I problemi di **tutti** i destinatari configurati per una variabile.
     *
     * `mail.to` di Spatie Health e di laravel-backup accetta sia una stringa sia un elenco, quindi
     * leggerlo come sola stringa vuol dire non guardare il secondo destinatario: proprio quello
     * aggiunto perche' il primo non bastava. Un elenco con dentro un segnaposto e' un elenco che in
     * parte non recapita, e va detto per l'indirizzo che non va, non per il gruppo.
     *
     * @return list<string>
     */
    private function problemiIndirizzi(mixed $valore, string $variabile, string $scopo): array
    {
        $indirizzi = $this->indirizzi($valore);

        if ($indirizzi === []) {
            return [\sprintf('%s non e\' impostata: %s non hanno destinatario.', $variabile, $scopo)];
        }

        $problemi = [];
        foreach ($indirizzi as $indirizzo) {
            $problema = $this->problemaIndirizzo($indirizzo, $variabile, $scopo);
            if ($problema !== null) {
                $problemi[] = $problema;
            }
        }

        return $problemi;
    }

    /**
     * Gli indirizzi non vuoti dentro una configurazione che puo' essere stringa, elenco o altro.
     *
     * Quel che non e' stringa ne' elenco di stringhe non e' un indirizzo: torna vuoto, e chi chiama
     * lo segnala come «non impostata», che e' la verita' dal punto di vista di chi aspetta l'avviso.
     *
     * @return list<string>
     */
    private function indirizzi(mixed $valore): array
    {
        if (\is_string($valore)) {
            return trim($valore) === '' ? [] : [trim($valore)];
        }

        if (! \is_array($valore)) {
            return [];
        }

        return array_values(array_filter(
            array_map(static fn (mixed $v): string => \is_string($v) ? trim($v) : '', $valore),
            static fn (string $v): bool => $v !== '',
        ));
    }

    /**
     * Un indirizzo manca davvero quando e' vuoto, quando non e' un indirizzo, o quando e' di un dominio
     * riservato agli esempi: in tutti e tre i casi l'avviso non arriva a nessuno.
     */
    private function problemaIndirizzo(string $indirizzo, string $variabile, string $scopo): ?string
    {
        if (filter_var($indirizzo, FILTER_VALIDATE_EMAIL) === false) {
            return \sprintf('%s non e\' un indirizzo valido (%s): %s non partono.', $variabile, $indirizzo, $scopo);
        }

        $dominio = mb_strtolower(mb_substr($indirizzo, (int) mb_strrpos($indirizzo, '@') + 1));
        if ($this->dominioRiservato($dominio)) {
            return \sprintf(
                '%s e\' ancora un indirizzo di esempio (%s): %s non arrivano a nessuno.',
                $variabile,
                $indirizzo,
                $scopo,
            );
        }

        return null;
    }

    /**
     * Il backup deve stare su un disco che sopravvive al server. `local` e' il difetto di sviluppo.
     */
    /**
     * Vero se il dominio e' riservato agli esempi e alla prova (RFC 2606 e 6761).
     *
     * Per elenco e non per espressione regolare: la versione a regex pretendeva un punto prima del
     * TLD riservato (`[a-z0-9-]+\.(test|example|invalid|localhost)`), quindi `qualcuno@localhost`
     * le sfuggiva — ed e' proprio l'indirizzo che si trova in un `.env` copiato di fretta. Qui il
     * dominio nudo e i suoi sottodomini contano entrambi.
     */
    private function dominioRiservato(string $dominio): bool
    {
        foreach (self::RESERVED_DOMAINS as $riservato) {
            if ($dominio === $riservato || str_ends_with($dominio, '.'.$riservato)) {
                return true;
            }
        }

        $tld = mb_substr($dominio, (int) mb_strrpos($dominio, '.') + 1);

        return \in_array($tld, self::RESERVED_TLDS, true) || \in_array($dominio, self::RESERVED_TLDS, true);
    }

    private function problemaDisco(?string $driver): ?string
    {
        if ($driver === 'local') {
            return 'Il disco `backup` e\' locale (BACKUP_DISK_DRIVER): un backup sullo stesso server non '
                .'sopravvive al guasto che deve coprire (REQ-31/32).';
        }

        if ($driver === null || trim($driver) === '') {
            return 'Il disco `backup` non ha un driver: `backup:run` non ha dove scrivere (REQ-31/32).';
        }

        return null;
    }
}
