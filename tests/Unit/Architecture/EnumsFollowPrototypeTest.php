<?php

declare(strict_types=1);

namespace Modules\Xot\Tests\Unit\Architecture;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Xot\Tests\TestCase;
use Modules\Xot\Traits\EnumTrait;
use ReflectionEnum;
use Symfony\Component\Finder\SplFileInfo;

use function Safe\class_implements;
use function Safe\class_uses;
use function Safe\glob;

uses(TestCase::class);

function stringFromMixed(mixed $value): string
{
    if (is_string($value)) {
        return $value;
    }
    if (is_int($value) || is_float($value) || is_bool($value)) {
        return (string) $value;
    }
    if ($value instanceof \Stringable) {
        return (string) $value;
    }
    if ($value instanceof BackedEnum) {
        return (string) $value->value;
    }

    return '';
}

/*
 * Prototipo unico degli enum (story root 0158, regola bashscripts/ai/wiki/rules/enums-states.md):
 *
 *     enum XxxEnum: string implements HasColor, HasIcon, HasLabel
 *     {
 *         use EnumTrait;
 *
 * Etichetta, colore e icona stanno in `lang/<lingua>/<nome_enum_in_snake>.php`, chiave `values.<valore>`,
 * in ogni lingua supportata: mai un `match` con testo nel PHP.
 */

/**
 * Enum tecnici: valori di protocollo o di configurazione, mai mostrati a una persona.
 * Un enum nuovo non entra qui per comodita': se ha un'etichetta, segue il prototipo.
 *
 * @return array<string, string>
 */
function technicalEnums(): array
{
    return [
        'Modules\AI\Enums\AiProviderEnum' => 'fornitore del modello: valore di configurazione',
        'Modules\AI\Enums\DealStageEnum' => 'stadio calcolato dalle Action di outreach, nessuna pagina lo mostra',
        'Modules\AI\Enums\FollowUpStateEnum' => 'stato derivato della cadenza, mai salvato ne\' mostrato',
        'Modules\AI\Enums\FollowUpStopReasonEnum' => 'codice interno della cadenza, mai mostrato',
        'Modules\AI\Enums\OutreachGateViolationEnum' => 'codice stabile del gate di invio, mai mostrato',
        'Modules\AI\Enums\ReplyIntentEnum' => 'classificazione interna delle risposte, nessuna pagina la mostra',
        'Modules\Gdpr\Enums\CookieCategory' => 'valori di statikbe/laravel-cookie-consent; i testi del banner stanno in cookie-consent::texts',
        'Modules\Geo\Enums\ComuneByCapOutcomeEnum' => 'codice di classificazione salvato nel dato di gara',
        'Modules\Geo\Enums\ComuneByCapRuleEnum' => 'codice della regola di classificazione, mai mostrato',
        'Modules\Pdnd\Enums\Anpr\ServizioAnprEnum' => 'codici e-service ANPR',
        'Modules\Pdnd\Enums\Anpr\SessoEnum' => 'codici ANPR',
        'Modules\Pdnd\Enums\Anpr\TipoErroreEnum' => 'codici ANPR',
        'Modules\Quaeris\Enums\AccessoryActivityType' => 'chiave delle regole dell\'art. 4, mai mostrata',
        'Modules\Quaeris\Enums\CatiOutcome' => 'codice del registro esiti CATI',
        'Modules\Quaeris\Enums\ClassificationStatus' => 'esito interno della ricerca di un codice',
        'Modules\Quaeris\Enums\ContactChannel' => 'codice del registro multicanale',
        'Modules\Quaeris\Enums\CoreApprovalState' => 'stato salvato; i testi stanno in quaeris::core_questionnaire_version',
        'Modules\Quaeris\Enums\CoreVersionOrigin' => 'frase dell\'appendice fonti, italiana come il report; nessuna pagina la mostra',
        'Modules\Quaeris\Enums\CriticalityAlertDeliveryStatus' => 'stato interno della consegna',
        'Modules\Quaeris\Enums\CustomerRole' => 'nome di ruolo di spatie/laravel-permission',
        'Modules\Quaeris\Enums\InterviewEventType' => 'codice del registro multicanale',
        'Modules\Quaeris\Enums\InterviewMode' => 'codice del registro multicanale',
        'Modules\Quaeris\Enums\IstatCodeOutcome' => 'codice di classificazione salvato nel dato di gara',
        'Modules\Quaeris\Enums\IstatCodeSource' => 'codice di classificazione salvato nel dato di gara',
        'Modules\Quaeris\Enums\ManualIstatAssignmentReason' => 'motivo interno; i messaggi stanno in quaeris::contacts',
        'Modules\Quaeris\Enums\PulseChartType' => 'tipo di grafico di Chart.js',
        'Modules\Quaeris\Enums\PulseSnapshotType' => 'chiave di Pulse::set()',
        'Modules\Quaeris\Enums\QuestionChartPlanOutcome' => 'esito interno del piano dei grafici',
        'Modules\Quaeris\Enums\QuestionChartType' => 'nome del tipo di grafico salvato in configurazione',
        'Modules\Quaeris\Enums\ReminderSendOutcome' => 'esito salvato nel registro dei solleciti, nessuna pagina lo mostra',
        'Modules\Quaeris\Enums\ReportFormatsSource' => 'origine dei formati; gli avvisi stanno in quaeris::report_document_files.formats_source',
        'Modules\Quaeris\Enums\ReportSuppressionReason' => 'frase dell\'appendice fonti, italiana come il report; nessuna pagina la mostra',
        'Modules\Quaeris\Enums\ReportType' => 'chiave delle regole dell\'art. 5; i titoli stanno in quaeris::report_document.titles',
        'Modules\Quaeris\Enums\ResponseChannel' => 'nome del canale, da cui derivano le colonne di contacts',
        'Modules\Quaeris\Enums\ResponseQualityStatus' => 'esito interno dei controlli di qualita\'',
        'Modules\Quaeris\Enums\SftpListIngestionStatus' => 'stato interno della ricezione SFTP',
        'Modules\User\Enums\AuthThrottleScope' => 'chiave del rate limiter',
        'Modules\User\Enums\DefaultRoleId' => 'id di ruolo',
        'Modules\User\Enums\Enums\LanguageEnum' => 'doppione senza chiamanti di Modules\User\Enums\LanguageEnum',
        'Modules\User\Enums\FetchUserApiTokenExitCode' => 'exit code di un comando',
        'Modules\User\Enums\UserNavigationGroup' => 'gruppi del menu: con un\'icona sul gruppo Filament rifiuta le voci che hanno gia\' la loro',
        'Modules\User\Enums\NameSearchEnum' => 'chiave di configurazione Socialite',
        'Modules\Xot\Enums\ArtisanActEnum' => 'nomi di comandi',
        'Modules\Xot\Enums\MultiFactorAuthenticationModeEnum' => 'valore di config/local/<dominio>/xra.php',
        'Modules\Xot\Enums\PaDesignColorEnum' => 'colori esadecimali della palette',
    ];
}

/**
 * @return list<class-string<BackedEnum>>
 */
function prototypeEnums(): array
{
    $enums = [];
    foreach (glob(base_path('Modules/*/app/Enums')) as $directory) {
        if (! is_string($directory)) {
            continue;
        }
        foreach (File::allFiles($directory) as $file) {
            if (! $file instanceof SplFileInfo) {
                continue;
            }
            $relative = Str::of($file->getPathname())
                ->replace(base_path().'/', '')
                ->replace('/app/', '\\')
                ->replace('/', '\\')
                ->replace('.php', '')
                ->toString();
            if (enum_exists($relative) && is_subclass_of($relative, BackedEnum::class) && ! array_key_exists($relative, technicalEnums())) {
                $enums[] = $relative;
            }
        }
    }

    return $enums;
}

it('ogni enum implementa HasColor, HasIcon, HasLabel e usa EnumTrait', function (): void {
    $offenders = [];
    foreach (prototypeEnums() as $enum) {
        $expected = [HasColor::class, HasIcon::class, HasLabel::class];
        $implements = class_implements($enum);
        $missing = [];
        foreach ($expected as $contract) {
            if (! in_array($contract, $implements, true)) {
                $missing[] = $contract;
            }
        }
        $uses = class_uses($enum);
        if (! in_array(EnumTrait::class, $uses, true)) {
            $missing[] = EnumTrait::class;
        }
        if ($missing !== []) {
            $missingNames = [];
            foreach ($missing as $item) {
                $missingNames[] = class_basename(stringFromMixed($item));
            }
            $offenders[] = stringFromMixed($enum).': '.implode(', ', $missingNames);
        }
    }

    expect(prototypeEnums())->not->toBeEmpty()
        ->and($offenders)->toBe([]);
});

it('nessun enum riscrive a mano etichetta, colore o icona', function (): void {
    $traitFile = (new \ReflectionClass(EnumTrait::class))->getFileName();
    $offenders = [];
    foreach (prototypeEnums() as $enum) {
        $reflection = new ReflectionEnum($enum);
        foreach (['getLabel', 'getColor', 'getIcon', 'label', 'color', 'icon'] as $method) {
            if ($reflection->hasMethod($method) && $reflection->getMethod($method)->getFileName() !== $traitFile) {
                $offenders[] = $enum.'::'.$method;
            }
        }
    }

    expect($offenders)->toBe([]);
});

it('ogni valore ha etichetta, colore e icona in ogni lingua supportata', function (): void {
    $locales = array_keys(config()->array('laravellocalization.supportedLocales'));
    $offenders = [];
    foreach (prototypeEnums() as $enum) {
        [, $module] = explode('\\', $enum);
        $group = str($enum)->after('\\Enums\\')->before('\\')->snake()->toString();
        foreach ($locales as $locale) {
            // Il file della lingua, non `trans()`: il fallback nasconderebbe la traduzione mancante.
            $path = base_path('Modules/'.$module.'/lang/'.$locale.'/'.$group.'.php');
            $lang = File::exists($path) ? File::getRequire($path) : [];
            foreach ($enum::cases() as $case) {
                foreach (['label', 'color', 'icon'] as $attribute) {
                    $values = is_array($lang) && is_array($lang['values'] ?? null) ? $lang['values'] : [];
                    $entry = is_array($values[$case->value] ?? null) ? $values[$case->value] : [];
                    if (! is_string($entry[$attribute] ?? null) || $entry[$attribute] === '') {
                        $offenders[] = $module.'/'.$locale.'/'.$group.': '.$case->value.'.'.$attribute;
                    }
                }
            }
        }
    }

    expect($locales)->not->toBeEmpty()
        ->and($offenders)->toBe([]);
});
