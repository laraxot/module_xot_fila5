<?php

declare(strict_types=1);

namespace Modules\Xot\Logging;

use Sentry\Breadcrumb;
use Sentry\Event;
use Sentry\EventHint;
use Sentry\Logs\Log;

/**
 * Adattatore before_send/before_send_transaction/before_breadcrumb per
 * l'SDK sentry/sentry-laravel (config/sentry.php).
 *
 * Difesa in profondita' sopra la configurazione gia' minimizzata
 * (send_default_pii=false, data_collection tutto spento, body mai,
 * breadcrumbs e tracing spenti): anche se un'integrazione o un contesto
 * impostato a mano popolasse user/request/cookie/header/body/query,
 * qui vengono rimossi o mascherati prima che l'evento lasci il processo.
 * Se la policy fail-closed non e' attiva, ogni evento viene scartato
 * (return null) anche se un DSN fosse presente in ambiente.
 */
final class SentryBeforeSend
{
    public static function beforeSend(Event $event, ?EventHint $hint = null): ?Event
    {
        $policy = self::policy();

        if (! $policy->enabled()) {
            return null;
        }

        self::scrubEvent($event, $policy);
        // Negli eventi errore gli span non servono e possono contenere
        // query SQL, URL e dati di job: fuori per intero.
        $event->setSpans([]);

        return $event;
    }

    public static function beforeSendTransaction(Event $event, ?EventHint $hint = null): ?Event
    {
        $policy = self::policy();

        if (! $policy->enabled() || self::tracesSampleRate() <= 0.0) {
            return null;
        }

        self::scrubEvent($event, $policy);

        foreach ($event->getSpans() as $span) {
            $description = $span->getDescription();
            $span->setDescription($description === null ? null : $policy->scrubString($description));
            $data = $span->getData();
            $span->setData(is_array($data) ? self::stringKeyMap($policy->scrub($data)) : []);
            $span->setTags(self::scrubStringMap($span->getTags(), $policy));
        }

        return $event;
    }

    /** Nessun breadcrumb lascia l'applicazione: log/SQL/cache/job/HTTP sono spenti in config e qui scartati comunque. */
    public static function beforeBreadcrumb(Breadcrumb $breadcrumb): null
    {
        return null;
    }

    /** Log e metriche verso il collettore sono spenti in config; qui il kill-switch resta anche se venissero riaccesi da ambiente. */
    public static function beforeSendLog(Log $log): null
    {
        return null;
    }

    /** Cron monitor spento in config; kill-switch anche se riacceso. */
    public static function beforeSendCheckIn(Event $event, ?EventHint $hint = null): null
    {
        return null;
    }

    private static function scrubEvent(Event $event, ErrorTrackingPolicy $policy): void
    {
        $event->setUser(null);
        $event->setServerName(null);
        $event->setBreadcrumb([]);
        $event->setAttachments([]);
        $event->setRequest(self::minimalRequest($event->getRequest(), $policy));
        $event->setExtra(self::stringKeyMap($policy->scrub($event->getExtra())));
        $event->setTags(self::scrubStringMap($event->getTags(), $policy));

        foreach ($event->getContexts() as $name => $context) {
            $event->setContext($name, is_array($context) ? self::stringKeyMap($policy->scrub($context)) : []);
        }

        $message = $event->getMessage();
        if ($message !== null) {
            $event->setMessage($policy->scrubString($message));
        }

        $transaction = $event->getTransaction();
        if ($transaction !== null) {
            $event->setTransaction($policy->scrubString($transaction));
        }

        $event->setFingerprint(array_map(
            static fn (string $part): string => $policy->scrubString($part),
            $event->getFingerprint(),
        ));

        foreach ($event->getExceptions() as $exception) {
            $exception->setValue($policy->scrubString($exception->getValue()));

            $stacktrace = $exception->getStacktrace();
            if ($stacktrace === null) {
                continue;
            }

            foreach ($stacktrace->getFrames() as $frame) {
                // Variabili locali e righe di sorgente possono contenere
                // segreti e dati personali: mai verso il collettore.
                $frame->setVars([]);
                $frame->setPreContext([]);
                $frame->setContextLine(null);
                $frame->setPostContext([]);
            }
        }

        $event->setLogs([]);
        $event->setMetrics([]);
    }

    /**
     * Della richiesta restano solo metodo e URL senza query: cookie,
     * header, body, query string e IP non escono mai.
     *
     * @param  array<string, mixed>  $request
     * @return array<string, string>
     */
    private static function minimalRequest(array $request, ErrorTrackingPolicy $policy): array
    {
        $minimal = [];

        if (isset($request['method']) && is_string($request['method'])) {
            $minimal['method'] = strtoupper(substr($request['method'], 0, 10));
        }

        if (isset($request['url']) && is_string($request['url'])) {
            $minimal['url'] = $policy->scrubUrl($request['url']);
        }

        return $minimal;
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, string>
     */
    private static function scrubStringMap(array $values, ErrorTrackingPolicy $policy): array
    {
        $clean = $policy->scrub($values);
        $strings = [];

        foreach ($clean as $key => $value) {
            if (is_string($key) && is_scalar($value)) {
                $strings[$key] = (string) $value;
            }
        }

        return $strings;
    }

    private static function policy(): ErrorTrackingPolicy
    {
        $config = function_exists('config') ? config('error_tracking') : null;

        return ErrorTrackingPolicy::fromConfig(is_array($config) ? self::stringKeyMap($config) : []);
    }

    /**
     * @param  array<mixed>  $values
     * @return array<string, mixed>
     */
    private static function stringKeyMap(array $values): array
    {
        $map = [];
        foreach ($values as $key => $value) {
            $map[(string) $key] = $value;
        }

        return $map;
    }

    private static function tracesSampleRate(): float
    {
        $rate = function_exists('config') ? config('sentry.traces_sample_rate') : null;

        return is_numeric($rate) ? (float) $rate : 0.0;
    }
}
