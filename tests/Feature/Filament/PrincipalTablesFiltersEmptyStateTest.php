<?php

declare(strict_types=1);

use Modules\Activity\Filament\Resources\ActivityResource\Tables\ActivitiesTable;
use Modules\AI\Filament\Resources\AiActionProposalResource\Tables\AiActionProposalsTable;
use Modules\AI\Filament\Resources\AiKnowledgeEntryResource\Tables\AiKnowledgeEntriesTable;
use Modules\Chart\Filament\Resources\ChartResource\Tables\ChartsTable;
use Modules\Cms\Filament\Resources\AttachmentResource\Tables\AttachmentsTable;
use Modules\Cms\Filament\Resources\MenuResource\Tables\MenusTable;
use Modules\Cms\Filament\Resources\PageResource\Tables\PagesTable;
use Modules\Cms\Filament\Resources\SectionResource\Tables\SectionsTable;
use Modules\Gdpr\Filament\Resources\EventResource\Tables\EventsTable;
use Modules\Gdpr\Filament\Resources\ProfileResource\Tables\ProfilesTable;
use Modules\Gdpr\Filament\Resources\TreatmentResource\Tables\TreatmentsTable;
use Modules\Geo\Filament\Resources\AddressResource\Tables\AddressesTable;
use Modules\Job\Filament\Resources\FailedJobResource\Tables\FailedJobsTable;
use Modules\Job\Filament\Resources\ImportResource\Tables\ImportsTable;
use Modules\Limesurvey\Filament\Resources\SurveyFlipResponseResource\Tables\SurveyFlipResponsesTable;
use Modules\Media\Filament\Resources\MediaResource\Tables\MediaTable;
use Modules\Media\Filament\Resources\TemporaryUploadResource\Tables\TemporaryUploadsTable;
use Modules\Notify\Filament\Resources\ContactResource\Tables\ContactsTable;
use Modules\Notify\Filament\Resources\MailTemplateResource\Tables\MailTemplatesTable;
use Modules\Notify\Filament\Resources\NotificationLogResource\Tables\NotificationLogsTable;
use Modules\Notify\Filament\Resources\NotificationResource\Tables\NotificationsTable;
use Modules\Notify\Filament\Resources\NotificationTemplateResource\Tables\NotificationTemplatesTable;
use Modules\Setting\Filament\Resources\DatabaseConnectionResource\Tables\DatabaseConnectionsTable;
use Modules\Tenant\Filament\Resources\DomainResource\Tables\DomainsTable;
use Modules\User\Filament\Resources\PermissionResource\Tables\PermissionsTable;
use Modules\User\Filament\Resources\RoleResource\Tables\RolesTable;
use Modules\User\Filament\Resources\TeamResource\Tables\TeamsTable;
use Modules\User\Filament\Resources\TenantResource\Tables\TenantsTable;
use Modules\User\Filament\Resources\UserResource\Tables\UsersTable;
use Modules\Xot\Filament\Resources\ModuleResource\Tables\ModulesTable;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Modules\Xot\Tests\TestCase;

uses(TestCase::class);

/**
 * Lotto filtri/empty state #1315 (altri moduli, dopo il lotto C su Quaeris):
 * le Resource principali fuori da Quaeris hanno filtri reali sulle colonne
 * mostrate ed empty state da lang it/en (`<modulo>::<plurale>.table.empty_*`),
 * stesso prototipo delle tabelle Job (`table()` override + `getTableFilters()`).
 * Eccezioni motivate 2026-12-26: gdpr_profiles 0 filtri (la tabella profiles
 * non ha type/is_active, filtri su colonne inesistenti davano 500); contacts
 * senza active/inactive e permissions senza active per lo stesso motivo.
 *
 * @return array<string, array{class-string, string, int}>
 */
function principalTablesDataset(): array
{
    return [
        'users' => [UsersTable::class, 'user::users', 4],
        'roles' => [RolesTable::class, 'user::roles', 1],
        'permissions' => [PermissionsTable::class, 'user::permissions', 1],
        'teams' => [TeamsTable::class, 'user::teams', 1],
        'tenants' => [TenantsTable::class, 'user::tenants', 1],
        'contacts' => [ContactsTable::class, 'notify::contacts', 2],
        'mail_templates' => [MailTemplatesTable::class, 'notify::mail_templates', 1],
        'notification_logs' => [NotificationLogsTable::class, 'notify::notification_logs', 2],
        'notification_templates' => [NotificationTemplatesTable::class, 'notify::notification_templates', 3],
        'notifications' => [NotificationsTable::class, 'notify::notifications', 3],
        'pages' => [PagesTable::class, 'cms::pages', 1],
        'sections' => [SectionsTable::class, 'cms::sections', 0],
        'menus' => [MenusTable::class, 'cms::menus', 1],
        'attachments' => [AttachmentsTable::class, 'cms::attachments', 1],
        'media' => [MediaTable::class, 'media::media', 2],
        'temporary_uploads' => [TemporaryUploadsTable::class, 'media::temporary_uploads', 2],
        'treatments' => [TreatmentsTable::class, 'gdpr::treatments', 2],
        'events' => [EventsTable::class, 'gdpr::events', 2],
        'gdpr_profiles' => [ProfilesTable::class, 'gdpr::profiles', 0],
        'failed_jobs' => [FailedJobsTable::class, 'job::failed_jobs', 2],
        'imports' => [ImportsTable::class, 'job::imports', 2],
        'domains' => [DomainsTable::class, 'tenant::domains', 0],
        'addresses' => [AddressesTable::class, 'geo::addresses', 2],
        'charts' => [ChartsTable::class, 'chart::charts', 2],
        'ai_action_proposals' => [AiActionProposalsTable::class, 'ai::ai_action_proposals', 2],
        'ai_knowledge_entries' => [AiKnowledgeEntriesTable::class, 'ai::ai_knowledge_entries', 2],
        'activities' => [ActivitiesTable::class, 'activity::activities', 2],
        'modules' => [ModulesTable::class, 'xot::modules', 1],
        'database_connections' => [DatabaseConnectionsTable::class, 'setting::database_connections', 2],
        'survey_flip_responses' => [SurveyFlipResponsesTable::class, 'limesurvey::survey_flip_responses', 2],
    ];
}

it('principal tables outside Quaeris declare empty state and real filters', function (string $tableClass, string $langKey, int $minFilters): void {
    expect(class_exists($tableClass))->toBeTrue();

    // `table()` con empty state dichiarato nella tabella (o nella sua base
    // concreta, es. UsersTable -> BaseUsersTable), non ereditato da HasXotTable.
    $declaring = (new ReflectionMethod($tableClass, 'table'))->getDeclaringClass()->getName();
    expect($declaring)->not->toBe(XotBaseResourceTable::class);

    $table = app($tableClass);
    if (! is_object($table) || ! method_exists($table, 'getTableFilters')) {
        throw new RuntimeException('tabella senza getTableFilters: '.$tableClass);
    }
    $filters = $table->getTableFilters();
    expect(is_array($filters) || $filters instanceof Countable ? count($filters) : -1)
        ->toBeGreaterThanOrEqual($minFilters);

    foreach (['it', 'en'] as $locale) {
        foreach (['table.empty_heading', 'table.empty_description'] as $suffix) {
            $key = $langKey.'.'.$suffix;
            $value = trans($key, [], $locale);

            if ($value === $key) {
                // Modulo inattivo in modules_statuses.json (AI): il provider
                // non registra il namespace lang e il pannello e'
                // irraggiungibile, ma le chiavi devono esistere nei file
                // lang per quando il modulo viene attivato (retry D 2026-12-27).
                [$namespace, $file] = explode('::', $langKey, 2);
                $module = ucfirst($namespace) === 'Ai' ? 'AI' : ucfirst($namespace);
                $path = dirname(__DIR__, 4).'/'.$module.'/lang/'.$locale.'/'.$file.'.php';
                $lines = is_file($path) ? require $path : [];
                $table = is_array($lines) && is_array($lines['table'] ?? null)
                    ? $lines['table']
                    : [];
                $leaf = $table[explode('.', $suffix)[1]] ?? $key;
                $value = is_string($leaf) ? $leaf : $key;
            }

            expect($value)->not->toBe($key, "Missing {$locale} translation {$key}");
        }
    }
})->with(principalTablesDataset());
