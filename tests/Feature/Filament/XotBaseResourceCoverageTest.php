<?php

declare(strict_types=1);
use Filament\Facades\Filament;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Modules\Media\Actions\GetAttachmentsSchemaAction;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Actions\GetTransKeyAction;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Modules\Xot\Tests\Fixtures\Filament\Resources\ProbeResource;
use Modules\Xot\Tests\Fixtures\Models\Probe;
use Modules\Xot\Tests\Fixtures\Models\ProbeBadAttachments;
use Modules\Xot\Tests\Fixtures\Models\ProbeGoodAttachments;
use Modules\Xot\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_put_contents;
use function Safe\mkdir;

uses(TestCase::class);

it('covers model resolution and model cache', function (): void {
    ProbeResource::resetModelCache();

    Assert::assertSame(Probe::class, ProbeResource::getModel());
});

it('covers default relation discovery with missing relation manager classes', function (): void {
    Assert::assertSame([], ProbeResource::getRelations());
});

it('covers default page discovery including optional view page', function (): void {
    $pages = ProbeResource::getPages();

    Assert::assertArrayHasKey('index', $pages);
    Assert::assertArrayHasKey('create', $pages);
    Assert::assertArrayHasKey('edit', $pages);
    Assert::assertArrayHasKey('view', $pages);
});

it('covers translation helper key normalization', function (): void {
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'probe.cluster.pages.item_widget';
        }
    });

    Assert::assertSame('probe.item_widget.title', ProbeResource::callGetKeyTrans('title'));
});

it('covers translation helper edit and widget normalization branches', function (): void {
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'edit_';
        }
    });

    Assert::assertSame('.name', ProbeResource::callGetKeyTrans('name'));
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'probe';
        }
    });

    Assert::assertSame('probe.title', ProbeResource::callGetKeyTrans('title_widget'));
});

it('covers translation helper string path and missing key fallback', function (): void {
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'probe.messages';
        }
    });

    app('translator')->addLines(['probe.messages.ok' => 'Done'], app()->getLocale());

    Assert::assertSame('Done', ProbeResource::trans('ok'));
    Assert::assertSame('probe.messages.missing', ProbeResource::trans('missing'));
});

it('covers translation helper array and fix fallback branches', function (): void {
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'probe.arr';
        }
    });

    app('translator')->addLines([
        'probe.arr.scalar' => [123],
        'probe.arr.nonscalar' => [['x' => 1]],
    ], app()->getLocale());

    Assert::assertSame('123', ProbeResource::trans('scalar'));
    Assert::assertSame('fix:probe.arr.nonscalar', ProbeResource::trans('nonscalar'));
});

it('covers translation helper exception branch', function (): void {
    app()->instance(GetTransKeyAction::class, new class
    {
        public function execute(string $class): string
        {
            return 'probe.exceptions';
        }
    });

    $threwException = false;
    try {
        ProbeResource::trans('missing', true);
    } catch (Exception $e) {
        $threwException = true;
    }
    Assert::assertTrue($threwException);
});

it('counts the navigation badge with the resource query, once every few minutes', function (): void {
    // Tabella assente: il menu resta in piedi e l'errore non finisce in cache.
    Schema::dropIfExists('probes');
    Assert::assertSame('--', ProbeResource::getNavigationBadge());

    Schema::create('probes', static function (Blueprint $table): void {
        $table->id();
        $table->timestamps();
    });
    try {
        Probe::query()->create();
        Assert::assertSame('1', ProbeResource::getNavigationBadge());

        Probe::query()->create();
        Assert::assertSame('1', ProbeResource::getNavigationBadge(), 'entro cinque minuti vale il numero in cache');

        Cache::flush();
        Assert::assertSame('2', ProbeResource::getNavigationBadge(), 'scaduta la cache il numero si aggiorna');
    } finally {
        Schema::dropIfExists('probes');
    }
});

it('formats a navigation badge count cached as a numeric string', function (): void {
    app()->setLocale('it');
    $badgeKey = 'navigation-badge:'
        .SafeStringCastAction::cast(Filament::getCurrentPanel()?->getId()).':'
        .SafeStringCastAction::cast(Filament::getTenant()?->getKey()).':'
        .SafeStringCastAction::cast(auth()->id()).':'
        .ProbeResource::class;
    Cache::put($badgeKey, '1234', 300);

    Assert::assertSame('1.234', ProbeResource::getNavigationBadge());
});

it('covers get attachments schema branches', function (): void {
    $resourceNoAttachments = new class extends XotBaseResource
    {
        protected static ?string $model = Probe::class;
    };

    Assert::assertSame([], $resourceNoAttachments::getAttachmentsSchema());

    $resourceBadAttachments = new class extends XotBaseResource
    {
        protected static ?string $model = ProbeBadAttachments::class;
    };

    Assert::assertSame([], $resourceBadAttachments::getAttachmentsSchema());

    app()->instance(GetAttachmentsSchemaAction::class, new class
    {
        /**
         * @param  string[]  $attachments
         * @return string[]
         */
        public function execute(array $attachments, string $disk): array
        {
            if ($attachments !== ['one', 'two'] || $disk !== 'attachments') {
                throw new RuntimeException('unexpected attachments payload');
            }

            return ['schema'];
        }
    });

    $resourceGoodAttachments = new class extends XotBaseResource
    {
        protected static ?string $model = ProbeGoodAttachments::class;
    };

    Assert::assertSame(['schema'], $resourceGoodAttachments::getAttachmentsSchema());
});

it('covers wizard submit action success and failure paths', function (): void {
    $tmpViewDir = sys_get_temp_dir().'/xot-resource-view-'.uniqid('', true);
    $viewPath = $tmpViewDir.'/filament/wizard';
    mkdir($viewPath, 0777, true);
    file_put_contents($viewPath.'/submit-button.blade.php', '<button>submit</button>');

    view()->addNamespace('pub_theme', $tmpViewDir);

    $html = ProbeResource::getWizardSubmitAction();
    Assert::assertInstanceOf(HtmlString::class, $html);
    Assert::assertStringContainsString('submit', (string) $html->toHtml());
});

it('covers step builder branches', function (): void {
    $step = ProbeResource::callGetStepByName('details');

    Assert::assertSame('details', $step->getLabel());
});

it('covers simple base helpers', function (): void {
    $resource = new ProbeResource;

    Assert::assertSame([], $resource->getInfolistSchema());
    Assert::assertSame([], ProbeResource::extendTableCallback());
    Assert::assertSame([], ProbeResource::extendFormCallback());
    Assert::assertStringStartsWith('Xot', ProbeResource::getModuleName());
    Assert::assertTrue($resource->hasCombinedRelationManagerTabsWithContent());
    Assert::assertGreaterThan(0, ProbeResource::getFormColumns());
});
