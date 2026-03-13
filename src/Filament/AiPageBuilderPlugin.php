<?php

declare(strict_types=1);

namespace Synapse\AiPageBuilder\Filament;

use Synapse\AiPageBuilder\Filament\Pages\AppPortability;
use Synapse\AiPageBuilder\Filament\Pages\CollectionsApiDocs;
use Synapse\AiPageBuilder\Filament\Pages\PageBuilderSettings;
use Synapse\AiPageBuilder\Filament\Pages\ThemeSettings;
use Synapse\AiPageBuilder\Filament\Resources\CredentialResource;
use Synapse\AiPageBuilder\Filament\Resources\FlowResource;
use Synapse\AiPageBuilder\Filament\Resources\FunctionResource;
use Synapse\AiPageBuilder\Filament\Resources\MediaResource;
use Synapse\AiPageBuilder\Filament\Resources\PageResource;
use Synapse\AiPageBuilder\Filament\Resources\PartialResource;
use Synapse\AiPageBuilder\Filament\Resources\PbApiTokenResource;
use Synapse\AiPageBuilder\Filament\Resources\PbModelResource;
use Synapse\AiPageBuilder\Filament\Resources\PbRoleResource;
use Synapse\AiPageBuilder\Filament\Resources\PbUserInviteResource;
use Synapse\AiPageBuilder\Filament\Resources\PbUserResource;
use Synapse\AiPageBuilder\Filament\Resources\RecordRevisionResource;
use Synapse\AiPageBuilder\Filament\Resources\ScheduleResource;
use Synapse\AiPageBuilder\Filament\Resources\VariableResource;
use Synapse\AiPageBuilder\Filament\Resources\WatcherResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

/**
 * Filament plugin exposing the AI Page Builder admin UI.
 *
 * Host apps opt in on their panel:
 *
 *     use Synapse\AiPageBuilder\Filament\AiPageBuilderPlugin;
 *
 *     $panel->plugin(AiPageBuilderPlugin::make());
 */
class AiPageBuilderPlugin implements Plugin
{
    public function getId(): string
    {
        return 'ai-page-builder';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            PageResource::class,
            MediaResource::class,
            FlowResource::class,
            FunctionResource::class,
            VariableResource::class,
            ScheduleResource::class,
            WatcherResource::class,
            PbModelResource::class,
            RecordRevisionResource::class,
            PbUserResource::class,
            PbRoleResource::class,
            PbUserInviteResource::class,
            PbApiTokenResource::class,
            PartialResource::class,
            CredentialResource::class,
        ]);

        $panel->pages([
            PageBuilderSettings::class,
            ThemeSettings::class,
            AppPortability::class,
            CollectionsApiDocs::class,
        ]);

        // Render the Synapse menu groups in a sensible top-down order. Distinct
        // labels only (so merging groups via config still works).
        $groups = array_values(array_unique(array_values(
            (array) config('ai-page-builder.filament.navigation_groups', []),
        )));
        if ($groups !== []) {
            $panel->navigationGroups($groups);
        }

        // Give every Synapse page more room — long forms (Pages, Records) and the
        // flow canvas all benefit from the extra width. Uniform across the panel via
        // one setting; a host can dial it back (or null it) through config. Passed as
        // a STRING (maxContentWidth accepts Width|string|null) so it works whether the
        // installed Filament exposes the enum as MaxWidth (v3) or Width (v4+).
        $maxWidth = config('ai-page-builder.filament.max_content_width', 'full');
        if ($maxWidth) {
            $panel->maxContentWidth((string) $maxWidth);
        }
    }

    public function boot(Panel $panel): void
    {
        // Registration is enough.
    }
}
