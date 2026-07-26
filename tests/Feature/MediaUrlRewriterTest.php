<?php

declare(strict_types=1);

use Synapse\AiPageBuilder\Models\Page;
use Synapse\AiPageBuilder\Models\Partial;
use Synapse\AiPageBuilder\Services\MediaUrlRewriter;

it('rewrites media urls across page columns and project_data leaves', function (): void {
    $page = Page::factory()->create([
        'html' => '<img src="/storage/page-builder/a.png"><img src="/storage/page-builder/b.png">',
        'css' => '.hero{background:url(/storage/page-builder/a.png)}',
        'custom_css' => '.x{background:url(/storage/page-builder/a.png)}',
        'custom_js' => 'const img = "/storage/page-builder/a.png";',
        'project_data' => [
            'assets' => [['src' => '/storage/page-builder/a.png']],
            'pages' => [['html' => 'deep /storage/page-builder/a.png string']],
        ],
    ]);

    $report = app(MediaUrlRewriter::class)->rewrite([
        '/storage/page-builder/a.png' => 'EXTERNAL_URL_REMOVED',
    ]);

    $page->refresh();

    expect($page->html)
        ->toContain('EXTERNAL_URL_REMOVED')
        ->toContain('/storage/page-builder/b.png') // unmapped URL untouched
        ->and($page->css)->toContain('EXTERNAL_URL_REMOVED')
        ->and($page->custom_css)->toContain('EXTERNAL_URL_REMOVED')
        ->and($page->custom_js)->toContain('EXTERNAL_URL_REMOVED')
        ->and($page->project_data['assets'][0]['src'])->toBe('EXTERNAL_URL_REMOVED')
        ->and($page->project_data['pages'][0]['html'])->toContain('EXTERNAL_URL_REMOVED')
        ->and(array_sum($report))->toBe(6);
});

it('rewrites partials and email-template pages too', function (): void {
    $email = Page::factory()->create([
        'kind' => 'email',
        'html' => '<img src="/storage/page-builder/logo.png">',
    ]);
    $partial = Partial::create([
        'name' => 'Header',
        'slug' => 'header',
        'html' => '<img src="/storage/page-builder/logo.png">',
        'project_data' => ['assets' => [['src' => '/storage/page-builder/logo.png']]],
    ]);

    app(MediaUrlRewriter::class)->rewrite([
        '/storage/page-builder/logo.png' => 'EXTERNAL_URL_REMOVED',
    ]);

    expect($email->refresh()->html)->toContain('EXTERNAL_URL_REMOVED')
        ->and($partial->refresh()->html)->toContain('EXTERNAL_URL_REMOVED')
        ->and($partial->project_data['assets'][0]['src'])->toBe('EXTERNAL_URL_REMOVED');
});

it('replaces longer urls first so prefixes cannot clobber them', function (): void {
    $page = Page::factory()->create([
        'html' => '<img src="/m/a.png"><img src="/m/a.png.webp">',
    ]);

    app(MediaUrlRewriter::class)->rewrite([
        '/m/a.png' => 'EXTERNAL_URL_REMOVED',
        '/m/a.png.webp' => 'EXTERNAL_URL_REMOVED',
    ]);

    expect($page->refresh()->html)
        ->toContain('src="EXTERNAL_URL_REMOVED"')
        ->toContain('src="EXTERNAL_URL_REMOVED"');
});

it('counts but persists nothing on a dry run', function (): void {
    $page = Page::factory()->create([
        'html' => '<img src="/storage/page-builder/a.png">',
        'project_data' => ['assets' => [['src' => '/storage/page-builder/a.png']]],
    ]);

    $report = app(MediaUrlRewriter::class)->rewrite(
        ['/storage/page-builder/a.png' => 'EXTERNAL_URL_REMOVED'],
        dryRun: true,
    );

    expect(array_sum($report))->toBe(2)
        ->and($page->refresh()->html)->toContain('/storage/page-builder/a.png')
        ->and($page->project_data['assets'][0]['src'])->toBe('/storage/page-builder/a.png');
});

it('ignores empty and identity mappings', function (): void {
    $page = Page::factory()->create(['html' => '<img src="/m/a.png">']);

    $report = app(MediaUrlRewriter::class)->rewrite([
        '' => 'EXTERNAL_URL_REMOVED',
        '/m/a.png' => '/m/a.png',
    ]);

    expect($report)->toBe([])
        ->and($page->refresh()->html)->toContain('/m/a.png');
});

