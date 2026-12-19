<?php
declare(strict_types=1);

if (!isset($project, $lang, $outputMode, $assetPrefix)) {
    throw new RuntimeException('Client case-study template requires project, lang, outputMode and assetPrefix.');
}

$content = $project['locales'][$lang];
$editorial = $content['editorial_v2'];
$isArabic = $lang === 'ar';
$isPrint = $outputMode === 'print';
$otherLang = $isArabic ? 'en' : 'ar';
$canonical = $project['urls'][$lang];
$webPath = $isArabic ? '../' : 'ar/';
$homePath = $assetPrefix . 'index.html';
$figures = $project['screenshots'];

if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('clientShot')) {
    function clientShot(array $figure, string $lang, string $assetPrefix, string $slug, bool $isPrint, string $class = ''): void
    {
        echo '<figure class="client-figure ' . h($class) . '">';
        echo '<div class="client-figure-frame"><img src="' . h($assetPrefix) . 'assets/case-studies/' . h($slug) . '/' . h($figure['file']) . '" alt="' . h($figure['title'][$lang]) . '" loading="' . ($isPrint ? 'eager' : 'lazy') . '"></div>';
        echo '<figcaption>' . h($figure['caption'][$lang]) . '</figcaption>';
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
    'about' => ['Digital Event Operations', 'Information Management', 'EventFlow', 'KoBoToolbox'],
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
<body class="case-study client-case <?= $isPrint ? 'print-document' : 'web-document' ?>">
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
        <?php if (!empty($project['pdf']['enabled'])): ?><a class="nav-download" href="<?= h($assetPrefix . 'assets/docs/' . $project['pdf']['filename_' . $lang]) ?>" download><?= h($content['download_label']) ?></a><?php endif; ?>
      </nav>
    </div>
  </header>

  <main id="case-main">
    <article>
      <header class="client-hero">
        <div class="case-container client-hero-grid">
          <div class="client-hero-copy">
            <p class="case-eyebrow"><?= h($content['eyebrow']) ?></p>
            <h1><?= h($content['title']) ?></h1>
            <p class="client-deck"><?= h($editorial['hero_deck']) ?></p>
            <dl class="client-meta">
              <div><dt><?= $isArabic ? 'الدور' : 'Role' ?></dt><dd><?= h($editorial['role']) ?></dd></div>
              <div><dt><?= $isArabic ? 'الجهة' : 'Client' ?></dt><dd><?= h($editorial['client']) ?></dd></div>
              <div><dt><?= $isArabic ? 'الفعالية' : 'Event' ?></dt><dd><?= h($editorial['event']) ?></dd></div>
            </dl>
          </div>
          <?php clientShot($figures[0], $lang, $assetPrefix, $project['slug'], $isPrint, 'client-hero-photo'); ?>
        </div>
      </header>

      <section class="client-metrics" aria-label="<?= $isArabic ? 'مؤشرات المشروع' : 'Project metrics' ?>">
        <div class="case-container metric-row">
          <?php foreach ($project['metrics'] as $metric): ?><div class="metric"><strong dir="ltr"><?= h($metric['value']) ?></strong><span><?= h($metric['label'][$lang]) ?></span></div><?php endforeach; ?>
        </div>
      </section>

      <section class="client-section client-context">
        <div class="case-container client-context-grid">
          <div class="client-prose"><h2><?= h($editorial['context_title']) ?></h2><?php foreach ($editorial['context'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
          <?php clientShot($figures[5], $lang, $assetPrefix, $project['slug'], $isPrint); ?>
        </div>
      </section>

      <section class="client-section client-journey">
        <div class="case-container">
          <div class="client-heading"><h2><?= h($editorial['journey_title']) ?></h2><p><?= h($editorial['journey_intro']) ?></p></div>
          <div class="client-flow" role="img" aria-label="<?= h($editorial['journey_title']) ?>">
            <?php foreach ($project['architecture'] as $node): ?><div><strong><?= h($node['title'][$lang]) ?></strong><span><?= h($node['detail'][$lang]) ?></span></div><?php endforeach; ?>
          </div>
          <?php clientShot($figures[1], $lang, $assetPrefix, $project['slug'], $isPrint, 'journey-photo'); ?>
        </div>
      </section>

      <section class="client-section client-operations">
        <div class="case-container">
          <div class="client-heading"><h2><?= h($editorial['operations_title']) ?></h2><div><?php foreach ($editorial['operations'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div></div>
          <div class="operations-visuals">
            <?php clientShot($figures[2], $lang, $assetPrefix, $project['slug'], $isPrint, 'operations-dashboard'); ?>
            <?php clientShot($figures[3], $lang, $assetPrefix, $project['slug'], $isPrint, 'operations-phone'); ?>
            <?php clientShot($figures[4], $lang, $assetPrefix, $project['slug'], $isPrint, 'operations-pass'); ?>
          </div>
        </div>
      </section>

      <section class="client-section client-live">
        <div class="case-container">
          <div class="client-live-grid">
            <div class="client-prose"><h2><?= h($editorial['live_title']) ?></h2><?php foreach ($editorial['live'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
            <figure class="client-live-figure"><img src="<?= h($assetPrefix) ?>assets/case-studies/<?= h($project['slug']) ?>/<?= h($content['live_image']) ?>" alt="<?= h($content['live_image_alt']) ?>" loading="<?= $isPrint ? 'eager' : 'lazy' ?>"><figcaption><?= h($isArabic ? 'استوديو EventFlow Live المستخدم لإعداد جلسة أبولودورس الثنائية اللغة.' : 'EventFlow Live studio used to prepare the bilingual Apollodorus session.') ?></figcaption></figure>
          </div>
          <div class="client-live-metrics"><?php foreach ($editorial['live_metrics'] as $metric): ?><div><strong dir="ltr"><?= h($metric['value']) ?></strong><span><?= h($metric['label']) ?></span></div><?php endforeach; ?></div>
          <div class="client-questions">
            <?php foreach ($content['live_questions'] as $question): ?>
              <article><span><?= h($question['type']) ?></span><h3><?= h($question['prompt']) ?></h3><ul><?php foreach ($question['options'] as $option): ?><li><?= h($option) ?></li><?php endforeach; ?></ul></article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="client-section client-data">
        <div class="case-container client-data-grid">
          <div class="client-prose"><h2><?= h($editorial['data_title']) ?></h2><?php foreach ($editorial['data'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
          <div class="client-data-metrics"><?php foreach ($editorial['data_metrics'] as $metric): ?><div><strong dir="ltr"><?= h($metric['value']) ?></strong><span><?= h($metric['label']) ?></span></div><?php endforeach; ?></div>
        </div>
      </section>

      <section class="client-section client-outcomes">
        <div class="case-container client-outcome-grid">
          <h2><?= h($editorial['outcomes_title']) ?></h2>
          <div><?php foreach ($editorial['outcomes'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
        </div>
      </section>

      <section class="client-section client-stack">
        <div class="case-container client-stack-grid">
          <h2><?= h($editorial['stack_title']) ?></h2>
          <ul><?php foreach ($editorial['stack'] as $technology): ?><li><?= h($technology) ?></li><?php endforeach; ?></ul>
          <div class="case-actions">
            <?php if (!empty($project['pdf']['enabled'])): ?><a class="button-primary" href="<?= h($assetPrefix . 'assets/docs/' . $project['pdf']['filename_' . $lang]) ?>" download><?= h($content['download_label']) ?></a><?php endif; ?>
            <?php foreach (($project['links'] ?? []) as $link): ?><a class="button-primary" href="<?= h($link['url']) ?>" target="_blank" rel="noopener"><?= h($link['label'][$lang]) ?></a><?php endforeach; ?>
            <a class="button-secondary" href="<?= h($homePath) ?>#systems"><?= h($content['back_label']) ?></a>
          </div>
        </div>
      </section>
    </article>
  </main>

  <footer class="case-footer"><div class="case-container"><strong><?= $isArabic ? 'أنس النجار' : 'Anas Al-Najjar' ?></strong><span><?= h($content['document_note']) ?></span><a href="<?= h($canonical) ?>"><?= h($canonical) ?></a></div></footer>
</body>
</html>
