<?php
declare(strict_types=1);

$portfolioRoot = dirname(__DIR__);
$contentFiles = glob($portfolioRoot . '/content/projects/*.json') ?: [];
$requestedSlug = $argv[1] ?? null;
$webOnly = in_array('--web-only', $argv, true);

foreach ($contentFiles as $contentPath) {
    $project = json_decode((string) file_get_contents($contentPath), true, 512, JSON_THROW_ON_ERROR);
    $slug = (string) $project['slug'];
    if ($requestedSlug !== null && !str_starts_with($requestedSlug, '--') && $slug !== $requestedSlug) {
        continue;
    }

    $templateName = match ($project['template'] ?? 'default') {
        'enterprise-system' => 'case-study-enterprise.php',
        'client-engagement' => 'case-study-client.php',
        default => 'case-study.php',
    };
    $templatePath = $portfolioRoot . '/templates/' . $templateName;
    if (!is_file($templatePath)) {
        throw new RuntimeException('Missing case-study template: ' . $templatePath);
    }
    $targets = [
        'en' => [
            'path' => $portfolioRoot . "/projects/{$slug}/index.html",
            'asset_prefix' => '../../',
        ],
        'ar' => [
            'path' => $portfolioRoot . "/projects/{$slug}/ar/index.html",
            'asset_prefix' => '../../../',
        ],
    ];

    foreach ($targets as $lang => $target) {
        $outputMode = 'web';
        $assetPrefix = $target['asset_prefix'];
        ob_start();
        require $templatePath;
        $html = (string) ob_get_clean();
        $directory = dirname($target['path']);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create ' . $directory);
        }
        file_put_contents($target['path'], $html);
        echo "Built {$target['path']}\n";
    }

    if ($webOnly || ($project['pdf']['enabled'] ?? true) !== true) {
        continue;
    }

    $printDirectory = $portfolioRoot . "/.build/case-studies/{$slug}";
    if (!is_dir($printDirectory) && !mkdir($printDirectory, 0775, true) && !is_dir($printDirectory)) {
        throw new RuntimeException('Unable to create ' . $printDirectory);
    }

    foreach (['en', 'ar'] as $lang) {
        $outputMode = 'print';
        $assetPrefix = '../../../';
        ob_start();
        require $templatePath;
        $html = (string) ob_get_clean();
        $path = $printDirectory . '/' . $lang . '.html';
        file_put_contents($path, $html);
        echo "Built {$path}\n";
    }
}
