<?php
declare(strict_types=1);

if (!isset($project, $lang, $outputMode, $assetPrefix)) {
    throw new RuntimeException('Enterprise case-study template requires project, lang, outputMode and assetPrefix.');
}

$content = $project['locales'][$lang];
$editorial = $content['editorial_v2'];
$isArabic = $lang === 'ar';
$isPrint = $outputMode === 'print';
$otherLang = $isArabic ? 'en' : 'ar';
$canonical = $project['urls'][$lang];
$pdfFile = $project['pdf']['filename_' . $lang] ?? '';
$webPath = $isArabic ? '../' : 'ar/';
$homePath = $assetPrefix . 'index.html';
$figures = $project['screenshots'];

if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('enterpriseShot')) {
    function enterpriseShot(array $figure, string $lang, string $assetPrefix, string $slug, bool $isPrint, string $class = '', bool $showCaption = true): void
    {
        echo '<figure class="enterprise-figure ' . h($class) . '">';
        echo '<div class="enterprise-figure-frame"><img src="' . h($assetPrefix) . 'assets/case-studies/' . h($slug) . '/' . h($figure['file']) . '" alt="' . h($figure['title'][$lang]) . '" loading="' . ($isPrint ? 'eager' : 'lazy') . '"></div>';
        if ($showCaption) {
            echo '<figcaption><strong>' . h($figure['title'][$lang]) . '</strong><p>' . h($figure['caption'][$lang]) . '</p></figcaption>';
        }
        echo '</figure>';
    }
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $content['title'],
    'description' => $content['meta_description'],
    'inLanguage' => $lang,
    'author' => ['@type' => 'Person', 'name' => 'Anas Al-Najjar', 'url' => 'https://anas.masar-up.com/'],
    'mainEntityOfPage' => $canonical,
    'about' => ['Information Management', 'Case Management', 'Frappe', 'ERPNext'],
];
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>" dir="<?= $isArabic ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= h($content['meta_description']) ?>">
  <meta name="author" content="Anas Al-Najjar">
  <meta name="robots" content="<?= $isPrint ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' ?>">
  <meta name="theme-color" content="#002347">
  <meta property="og:title" content="<?= h($content['meta_title']) ?>">
  <meta property="og:description" content="<?= h($content['meta_description']) ?>">
  <meta property="og:type" content="article">
  <meta property="og:url" content="<?= h($canonical) ?>">
  <meta property="og:image" content="https://anas.masar-up.com/assets/img/og-banner-v2.png">
  <meta property="og:locale" content="<?= $isArabic ? 'ar_SY' : 'en_US' ?>">
  <meta property="og:locale:alternate" content="<?= $isArabic ? 'en_US' : 'ar_SY' ?>">
  <link rel="canonical" href="<?= h($canonical) ?>">
  <link rel="alternate" hreflang="en" href="<?= h($project['urls']['en']) ?>">
  <link rel="alternate" hreflang="ar" href="<?= h($project['urls']['ar']) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= h($project['urls']['en']) ?>">
  <link rel="icon" href="<?= h($assetPrefix) ?>assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= h($assetPrefix) ?>assets/css/case-study.css">
  <title><?= h($content['meta_title']) ?></title>
  <?php if (!$isPrint): ?><script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?></script><?php endif; ?>
</head>
<body class="case-study enterprise-case enterprise-case-v2 <?= $isPrint ? 'print-document' : 'web-document' ?>">
  <a class="skip-link" href="#case-main"><?= $isArabic ? 'الانتقال إلى المحتوى' : 'Skip to content' ?></a>

  <header class="case-header">
    <div class="case-container case-nav">
      <a class="case-brand" href="<?= h($homePath) ?>" aria-label="<?= $isArabic ? 'الصفحة الرئيسية لأنس النجار' : 'Anas Al-Najjar home' ?>">
        <span class="brand-mark" aria-hidden="true">AN</span>
        <span><strong><?= $isArabic ? 'أنس النجار' : 'Anas Al-Najjar' ?></strong><small><?= $isArabic ? 'أنظمة البيانات التشغيلية' : 'Operational data systems' ?></small></span>
      </a>
      <nav aria-label="<?= $isArabic ? 'تنقل دراسة الحالة' : 'Case study navigation' ?>">
        <a href="<?= h($homePath) ?>#systems"><?= h($content['back_label']) ?></a>
        <a href="<?= h($webPath) ?>" lang="<?= h($otherLang) ?>" hreflang="<?= h($otherLang) ?>"><?= h($content['language_label']) ?></a>
        <a class="nav-download" href="<?= h($assetPrefix) ?>assets/docs/<?= h($pdfFile) ?>" download><?= h($content['download_label']) ?></a>
      </nav>
    </div>
  </header>

  <main id="case-main">
    <article>
      <header class="enterprise-hero">
        <div class="case-container enterprise-hero-grid">
          <div class="enterprise-hero-copy">
            <p class="case-eyebrow"><?= h($content['eyebrow']) ?></p>
            <h1><?= h($content['title']) ?></h1>
            <p class="enterprise-deck"><?= h($editorial['hero_deck']) ?></p>
            <dl class="enterprise-role">
              <div><dt><?= $isArabic ? 'الدور' : 'Role' ?></dt><dd><?= h($editorial['role']) ?></dd></div>
              <div><dt><?= $isArabic ? 'بيئة التشغيل' : 'Deployment' ?></dt><dd><?= h($editorial['deployment']) ?></dd></div>
            </dl>
          </div>
          <div class="enterprise-hero-visual">
            <?php enterpriseShot($figures[0], $lang, $assetPrefix, $project['slug'], $isPrint, 'hero-figure'); ?>
          </div>
        </div>
      </header>

      <section class="enterprise-metrics" aria-label="<?= $isArabic ? 'أرقام المشروع' : 'Project metrics' ?>">
        <div class="case-container metric-row">
          <?php foreach ($project['metrics'] as $metric): ?>
            <div class="metric"><strong dir="ltr"><?= h($metric['value']) ?></strong><span><?= h($metric['label'][$lang]) ?></span></div>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="enterprise-section enterprise-background">
        <div class="case-container enterprise-prose-grid">
          <h2><?= h($editorial['background_title']) ?></h2>
          <div class="enterprise-prose">
            <?php foreach ($editorial['background'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="enterprise-section enterprise-architecture">
        <div class="case-container">
          <div class="enterprise-prose-grid enterprise-on-dark">
            <h2><?= h($editorial['architecture_title']) ?></h2>
            <div class="enterprise-prose"><?php foreach ($editorial['architecture'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
          </div>
          <div class="enterprise-flow" role="img" aria-label="<?= h($editorial['architecture_title']) ?>">
            <?php foreach ($project['architecture'] as $index => $node): ?>
              <div class="enterprise-flow-node"><span><?= h($node['index']) ?></span><h3><?= h($node['title'][$lang]) ?></h3><p><?= h($node['detail'][$lang]) ?></p></div>
              <?php if ($index < count($project['architecture']) - 1): ?><i aria-hidden="true"></i><?php endif; ?>
            <?php endforeach; ?>
          </div>
          <div class="architecture-screens">
            <?php enterpriseShot($figures[1], $lang, $assetPrefix, $project['slug'], $isPrint, 'portrait-figure'); ?>
            <?php enterpriseShot($figures[2], $lang, $assetPrefix, $project['slug'], $isPrint); ?>
          </div>
        </div>
      </section>

      <section class="enterprise-section enterprise-inside">
        <div class="case-container">
          <div class="enterprise-prose-grid">
            <h2><?= h($editorial['inside_title']) ?></h2>
            <div class="enterprise-prose"><p><?= h($editorial['inside_intro']) ?></p></div>
          </div>
          <div class="feature-rows">
            <?php foreach ($editorial['features'] as $index => $feature): ?>
              <section class="feature-row <?= $index % 2 === 1 ? 'feature-row-reverse' : '' ?>">
                <div class="feature-copy"><h3><?= h($feature['title']) ?></h3><p><?= h($feature['body']) ?></p></div>
                <?php enterpriseShot($figures[$feature['figure']], $lang, $assetPrefix, $project['slug'], $isPrint, $feature['figure'] === 4 ? 'portrait-figure' : '', false); ?>
              </section>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="enterprise-section enterprise-implementation">
        <div class="case-container enterprise-prose-grid">
          <div><h2><?= h($editorial['implementation_title']) ?></h2><p class="enterprise-section-intro"><?= h($editorial['implementation_intro']) ?></p></div>
          <ol class="enterprise-steps">
            <?php foreach ($editorial['implementation_steps'] as $index => $step): ?>
              <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= h($step['title']) ?></h3><p><?= h($step['text']) ?></p></div></li>
            <?php endforeach; ?>
          </ol>
        </div>
      </section>

      <section class="enterprise-section enterprise-outcome-section">
        <div class="case-container enterprise-prose-grid">
          <h2><?= h($editorial['outcomes_title']) ?></h2>
          <div class="enterprise-prose enterprise-outcome-copy"><?php foreach ($editorial['outcomes'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
        </div>
      </section>

      <section class="enterprise-section enterprise-stack">
        <div class="case-container enterprise-stack-grid">
          <h2><?= h($editorial['stack_title']) ?></h2>
          <ul><?php foreach ($editorial['stack'] as $technology): ?><li><?= h($technology) ?></li><?php endforeach; ?></ul>
          <div class="case-actions">
            <a class="button-primary" href="<?= h($assetPrefix) ?>assets/docs/<?= h($pdfFile) ?>" download><?= h($content['download_label']) ?></a>
            <a class="button-secondary" href="<?= h($homePath) ?>#systems"><?= h($content['back_label']) ?></a>
          </div>
        </div>
      </section>
    </article>
  </main>

  <footer class="case-footer">
    <div class="case-container"><strong><?= $isArabic ? 'أنس النجار' : 'Anas Al-Najjar' ?></strong><span><?= h($content['document_note']) ?></span><a href="<?= h($canonical) ?>"><?= h($canonical) ?></a></div>
  </footer>
</body>
</html>
