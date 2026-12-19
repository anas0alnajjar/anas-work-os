<?php
declare(strict_types=1);

if (!isset($project, $lang, $outputMode, $assetPrefix)) {
    throw new RuntimeException('Case-study template requires project, lang, outputMode and assetPrefix.');
}

$content = $project['locales'][$lang];
$isArabic = $lang === 'ar';
$isPrint = $outputMode === 'print';
$otherLang = $isArabic ? 'en' : 'ar';
$canonical = $project['urls'][$lang];
$alternate = $project['urls'][$otherLang];
$pdfEnabled = ($project['pdf']['enabled'] ?? true) === true;
$hasLiveSection = !empty($content['live_title']);
$implementationNumber = $hasLiveSection ? '06' : '05';
$resultsNumber = $hasLiveSection ? '07' : '06';
$screenshotsNumber = $hasLiveSection ? '08' : '07';
$evidenceNumber = $hasLiveSection ? '09' : '08';
$stackNumber = $hasLiveSection ? '10' : '09';
$pdfUrl = $pdfEnabled ? ($project['urls']['pdf_' . $lang] ?? '') : '';
$pdfFile = $pdfEnabled ? ($project['pdf']['filename_' . $lang] ?? '') : '';
$webPath = $isArabic ? '../' : 'ar/';
$homePath = $assetPrefix . 'index.html';

if (!function_exists('h')) {
    function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('renderList')) {
    function renderList(array $items, string $class = ''): void
    {
        echo '<ul' . ($class !== '' ? ' class="' . h($class) . '"' : '') . '>';
        foreach ($items as $item) {
            echo '<li>' . h((string) $item) . '</li>';
        }
        echo '</ul>';
    }
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $content['title'],
    'description' => $content['meta_description'],
    'inLanguage' => $lang,
    'author' => [
        '@type' => 'Person',
        'name' => 'Anas Al-Najjar',
        'url' => 'https://anas.masar-up.com/',
    ],
    'mainEntityOfPage' => $canonical,
    'isPartOf' => [
        '@type' => 'WebSite',
        'name' => 'Anas Al-Najjar',
        'url' => 'https://anas.masar-up.com/',
    ],
    'about' => $project['topics'] ?? ['Information Management', 'Case Management', 'Frappe', 'ERPNext'],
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
  <?php if (!$isPrint): ?>
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?></script>
  <?php endif; ?>
</head>
<body class="case-study <?= isset($content['story']) ? 'case-story ' : '' ?><?= $isPrint ? 'print-document' : 'web-document' ?>">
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
        <?php if ($pdfEnabled): ?><a class="nav-download" href="<?= h($assetPrefix) ?>assets/docs/<?= h($pdfFile) ?>" download><?= h($content['download_label']) ?></a><?php endif; ?>
      </nav>
    </div>
  </header>

  <main id="case-main">
    <article>
      <?php if (isset($content['story'])): ?>
      <?php
      $renderImage = static function (string $key, bool $cover = false) use ($project, $assetPrefix, $lang): void {
          $image = $project['screenshots'][$key];
          $src = $assetPrefix . 'assets/case-studies/' . $project['slug'] . '/' . $image['file'];
          ?>
          <figure class="story-figure">
            <a href="<?= h($src) ?>"><img src="<?= h($src) ?>" width="<?= (int) $image['width'] ?>" height="<?= (int) $image['height'] ?>" loading="<?= $cover ? 'eager' : 'lazy' ?>" alt="<?= h($image[$lang]['alt']) ?>"></a>
            <figcaption><?= h($image[$lang]['caption']) ?></figcaption>
          </figure>
          <?php
      };
      ?>
      <header class="client-hero">
        <div class="case-container client-hero-grid">
          <div class="client-hero-copy">
            <p class="case-eyebrow"><?= h($content['eyebrow']) ?></p>
            <h1><?= h($content['title']) ?></h1>
            <p class="client-deck"><?= h($content['subtitle']) ?></p>
          </div>
          <?php $renderImage($content['cover'], true); ?>
        </div>
      </header>
      <?php else: ?>
      <header class="case-hero">
        <div class="case-container hero-grid">
          <div class="hero-copy">
            <p class="case-eyebrow"><?= h($content['eyebrow']) ?></p>
            <h1><?= h($content['title']) ?></h1>
            <p class="hero-deck"><?= h($content['subtitle']) ?></p>
            <div class="hero-meta">
              <span><?= h($content['status_label']) ?></span>
              <span><?= h($project['platform']) ?></span>
              <span><?= h($content['context_value']) ?></span>
            </div>
          </div>
          <aside class="hero-brief" aria-label="<?= $isArabic ? 'ملخص المشروع' : 'Project brief' ?>">
            <span class="brief-index"><?= h($content['brief_index']) ?></span>
            <p><?= h($content['hero_statement']) ?></p>
            <dl>
              <div><dt><?= $isArabic ? 'دوري' : 'My role' ?></dt><dd><?= h($content['brief_role']) ?></dd></div>
              <div><dt><?= $isArabic ? 'الخصوصية' : 'Privacy' ?></dt><dd><?= h($content['brief_privacy']) ?></dd></div>
            </dl>
          </aside>
        </div>
      </header>

      <?php endif; ?>
      <section class="evidence-strip" aria-label="<?= $isArabic ? 'حجم العمل' : 'Scale of work' ?>">
        <div class="case-container metric-row">
          <?php foreach ($project['metrics'] as $metric): ?>
            <div class="metric">
              <strong dir="ltr"><?= h($metric['value']) ?></strong>
              <span><?= h($metric['label'][$lang]) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <?php if (isset($content['story'])): ?>
      <?php foreach ($content['story'] as $part): ?>
        <section class="client-section">
          <div class="case-container <?= isset($part['figure']) ? 'client-context-grid' : 'client-heading' ?>">
            <?php if (isset($part['figure'])): ?>
            <div class="client-prose">
              <h2><?= h($part['title']) ?></h2>
              <?php foreach ($part['paragraphs'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
            </div>
            <?php $renderImage($part['figure']); ?>
            <?php else: ?>
            <h2><?= h($part['title']) ?></h2>
            <div><?php foreach ($part['paragraphs'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?></div>
            <?php endif; ?>
          </div>
        </section>
      <?php endforeach; ?>
      <section class="client-section enterprise-stack">
        <div class="case-container client-stack-grid">
          <h2><?= h($content['stack_title']) ?></h2>
          <ul><?php foreach ($project['stack'] as $technology): ?><li><bdi dir="ltr"><?= h($technology) ?></bdi></li><?php endforeach; ?></ul>
          <div class="case-actions">
            <?php if ($pdfEnabled): ?><a class="button-secondary" href="<?= h($assetPrefix . 'assets/docs/' . $pdfFile) ?>" download><?= h($content['download_label']) ?></a><?php endif; ?>
            <a class="button-primary" href="<?= h($homePath) ?>#systems"><?= h($content['back_label']) ?></a>
          </div>
        </div>
      </section>
      <?php else: ?>
      <section class="case-section section-overview">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span>01</span><p><?= h($content['executive_title']) ?></p></div>
          <div class="section-content prose-lead">
            <h2><?= h($content['executive_title']) ?></h2>
            <?php foreach ($content['executive'] as $paragraph): ?><p><?= h($paragraph) ?></p><?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="case-section section-challenge">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span>02</span><p><?= h($content['challenge_title']) ?></p></div>
          <div class="section-content">
            <div class="split-heading"><div><h2><?= h($content['challenge_title']) ?></h2><p><?= h($content['challenge_intro']) ?></p></div><div><h3><?= h($content['objectives_title']) ?></h3><?php renderList($content['objectives'], 'check-list'); ?></div></div>
            <ol class="challenge-list">
              <?php foreach ($content['challenges'] as $index => $challenge): ?>
                <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><p><?= h($challenge) ?></p></li>
              <?php endforeach; ?>
            </ol>
          </div>
        </div>
      </section>

      <section class="case-section section-role">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span>03</span><p><?= h($content['role_title']) ?></p></div>
          <div class="section-content role-layout">
            <div><h2><?= h($content['role_title']) ?></h2><p class="section-intro"><?= h($content['role_intro']) ?></p></div>
            <?php renderList($content['responsibilities'], 'responsibility-list'); ?>
          </div>
        </div>
      </section>

      <section class="case-section section-architecture">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span>04</span><p><?= h($content['architecture_title']) ?></p></div>
          <div class="section-content">
            <h2><?= h($content['architecture_title']) ?></h2>
            <p class="section-intro"><?= h($content['architecture_intro']) ?></p>
            <div class="architecture-flow" role="img" aria-label="<?= h($content['architecture_title']) ?>">
              <?php foreach ($project['architecture'] as $index => $node): ?>
                <div class="architecture-node">
                  <span><?= h($node['index']) ?></span>
                  <h3><?= h($node['title'][$lang]) ?></h3>
                  <p><?= h($node['detail'][$lang]) ?></p>
                </div>
                <?php if ($index < count($project['architecture']) - 1): ?><i aria-hidden="true"></i><?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <?php if ($hasLiveSection): ?>
      <section class="case-section section-live">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span>05</span><p><?= h($content['live_title']) ?></p></div>
          <div class="section-content">
            <p class="live-kicker">EVENTFLOW LIVE</p>
            <h2><?= h($content['live_title']) ?></h2>
            <p class="section-intro"><?= h($content['live_intro']) ?></p>
            <div class="live-proof-grid">
              <section><h3><?= h($content['live_implemented_title']) ?></h3><?php renderList($content['live_implemented'], 'live-list'); ?></section>
              <section><h3><?= h($content['live_used_title']) ?></h3><?php renderList($content['live_used'], 'live-list'); ?></section>
            </div>
            <div class="live-metrics" aria-label="<?= h($content['live_used_title']) ?>">
              <?php foreach ($content['live_metrics'] as $metric): ?><div><strong dir="ltr"><?= h($metric['value']) ?></strong><span><?= h($metric['label']) ?></span></div><?php endforeach; ?>
            </div>
            <figure class="live-interface">
              <img src="<?= h($assetPrefix) ?>assets/case-studies/<?= h($project['slug']) ?>/<?= h($content['live_image']) ?>" alt="<?= h($content['live_image_alt']) ?>" loading="<?= $isPrint ? 'eager' : 'lazy' ?>">
              <figcaption><?= h($content['live_image_caption']) ?></figcaption>
            </figure>
            <div class="live-questions">
              <div class="live-questions-heading"><h3><?= h($content['live_questions_title']) ?></h3><p><?= h($content['live_questions_intro']) ?></p></div>
              <?php foreach ($content['live_questions'] as $index => $question): ?>
                <article><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><strong><?= h($question['type']) ?></strong><h4><?= h($question['prompt']) ?></h4><?php renderList($question['options'], 'question-options'); ?></div></article>
              <?php endforeach; ?>
            </div>
            <div class="live-boundary"><strong><?= h($content['live_boundary_title']) ?></strong><p><?= h($content['live_boundary']) ?></p></div>
          </div>
        </div>
      </section>
      <?php endif; ?>

      <section class="case-section section-implementation">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span><?= h($implementationNumber) ?></span><p><?= h($content['implementation_title']) ?></p></div>
          <div class="section-content">
            <h2><?= h($content['implementation_title']) ?></h2>
            <p class="section-intro"><?= h($content['implementation_intro']) ?></p>
            <ol class="implementation-steps">
              <?php foreach ($content['implementation_steps'] as $index => $step): ?>
                <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= h($step['title']) ?></h3><p><?= h($step['text']) ?></p></div></li>
              <?php endforeach; ?>
            </ol>
            <div class="workflow-block">
              <h3><?= h($content['workflows_title']) ?></h3>
              <div class="workflow-grid">
                <?php foreach ($content['workflows'] as $workflow): ?><article><h4><?= h($workflow['title']) ?></h4><p><?= h($workflow['text']) ?></p></article><?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="case-section section-results">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span><?= h($resultsNumber) ?></span><p><?= h($content['results_title']) ?></p></div>
          <div class="section-content">
            <h2><?= h($content['results_title']) ?></h2>
            <p class="section-intro"><?= h($content['results_intro']) ?></p>
            <?php renderList($content['outcomes'], 'outcome-list'); ?>
          </div>
        </div>
      </section>

      <section class="case-section section-evidence">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span><?= h($screenshotsNumber) ?></span><p><?= h($content['screenshots_title']) ?></p></div>
          <div class="section-content">
            <h2><?= h($content['screenshots_title']) ?></h2>
            <p class="section-intro"><?= h($content['screenshots_intro']) ?></p>
            <div class="figure-grid">
              <?php foreach ($project['screenshots'] as $figure): ?>
                <figure class="system-figure figure-<?= h($figure['orientation']) ?> figure-<?= h($figure['kind'] ?? 'system') ?>">
                  <div class="figure-frame"><img src="<?= h($assetPrefix) ?>assets/case-studies/<?= h($project['slug']) ?>/<?= h($figure['file']) ?>" alt="<?= h($figure['title'][$lang]) ?>" loading="<?= $isPrint ? 'eager' : 'lazy' ?>"></div>
                  <figcaption><span><?= h($content['figure_label']) ?> <?= h((string) $figure['number']) ?></span><div><strong><?= h($figure['title'][$lang]) ?></strong><p><?= h($figure['caption'][$lang]) ?></p></div></figcaption>
                </figure>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="case-section section-ledger">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span><?= h($evidenceNumber) ?></span><p><?= h($content['evidence_title']) ?></p></div>
          <div class="section-content">
            <h2><?= h($content['evidence_title']) ?></h2>
            <p class="section-intro"><?= h($content['evidence_intro']) ?></p>
            <div class="ledger-table" role="table" aria-label="<?= h($content['evidence_title']) ?>">
              <?php foreach ($project['evidence_ledger'] as $entry): ?>
                <div class="ledger-row" role="row">
                  <div role="cell"><span><?= $isArabic ? 'ما يوثقه المشروع' : 'Documented scope' ?></span><strong><?= h($entry['claim'][$lang]) ?></strong></div>
                  <div role="cell"><span><?= $isArabic ? 'المصدر' : 'Source' ?></span><p><?= h($entry['basis'][$lang]) ?></p></div>
                  <div role="cell"><span><?= $isArabic ? 'السياق' : 'Context' ?></span><p><?= h($entry['limit'][$lang]) ?></p></div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="privacy-note"><strong><?= $isArabic ? 'تصنيف الخصوصية' : 'Privacy classification' ?>: <?= h($project['privacy']['classification']) ?></strong><p><?= h($project['privacy']['handling'][$lang]) ?></p></div>
          </div>
        </div>
      </section>

      <section class="case-section section-stack">
        <div class="case-container editorial-grid">
          <div class="section-marker"><span><?= h($stackNumber) ?></span><p><?= h($content['stack_title']) ?></p></div>
          <div class="section-content stack-layout">
            <div><h2><?= h($content['stack_title']) ?></h2><p><?= h($content['document_note']) ?></p></div>
            <ul><?php foreach ($project['stack'] as $technology): ?><li><?= h($technology) ?></li><?php endforeach; ?></ul>
            <?php if (!empty($content['product_disclaimer'])): ?><div class="product-disclaimer"><strong><?= $isArabic ? 'ملكية الحلول' : 'Solution ownership' ?></strong><p><?= h($content['product_disclaimer']) ?></p></div><?php endif; ?>
            <div class="case-actions">
              <?php if ($pdfEnabled): ?><a class="button-primary" href="<?= h($assetPrefix) ?>assets/docs/<?= h($pdfFile) ?>" download><?= h($content['download_label']) ?></a><?php endif; ?>
              <?php foreach (($project['links'] ?? []) as $link): ?><a class="button-secondary" href="<?= h($link['url']) ?>" target="_blank" rel="noopener"><?= h($link['label'][$lang]) ?></a><?php endforeach; ?>
              <a class="button-secondary" href="<?= h($homePath) ?>#systems"><?= h($content['back_label']) ?></a>
            </div>
          </div>
        </div>
      </section>
      <?php endif; ?>
    </article>
  </main>

  <footer class="case-footer">
    <div class="case-container"><strong><?= $isArabic ? 'أنس النجار' : 'Anas Al-Najjar' ?></strong><span><?= h($content['document_note']) ?></span><a href="<?= h($canonical) ?>"><?= h($canonical) ?></a></div>
  </footer>

  <?php if ($isPrint): ?>
    <div class="print-running-header"><span><?= $isArabic ? 'أنس النجار' : 'Anas Al-Najjar' ?></span><span><?= h($content['title']) ?></span></div>
    <div class="print-running-footer"><a href="<?= h($canonical) ?>"><?= h($canonical) ?></a><span></span></div>
  <?php endif; ?>
</body>
</html>
