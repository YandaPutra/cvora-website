<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/functions.php';

$templates = [];
$services = [];
$heroShowcases = [];
$previewPagesByTemplate = [];
try {
  $templates = db()->query("SELECT * FROM templates WHERE is_active=1 ORDER BY sort_order ASC")->fetchAll();
  $services = db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY id ASC")->fetchAll();
  $heroSettings = db()->query("SELECT max_items,is_enabled FROM hero_showcase_settings WHERE id=1")->fetch();
  if ($heroSettings && (int)$heroSettings['is_enabled'] === 1) {
    $maxItems = max(1, min(6, (int)$heroSettings['max_items']));
    $heroQuery = db()->query("SELECT h.*,t.name AS template_name,t.category,t.description AS template_description,
        t.price,t.preview_image AS template_preview
      FROM hero_showcases h JOIN templates t ON t.id=h.template_id
      WHERE h.is_active=1 AND t.is_active=1
      ORDER BY h.is_featured DESC,h.sort_order ASC,h.id ASC LIMIT ".$maxItems);
    $heroShowcases = $heroQuery->fetchAll();
  }
} catch (Throwable $e) {
  error_log($e->getMessage());
}
try {
  $previewRows = db()->query('SELECT template_id,image_file,page_order FROM template_preview_pages WHERE is_active=1 ORDER BY template_id,page_order,id')->fetchAll();
  foreach($previewRows as $page) $previewPagesByTemplate[(int)$page['template_id']][]=$page;
} catch (Throwable $e) {
  error_log($e->getMessage());
}
$makePreviewPages=static function(int $templateId,string $name,?string $mainImage) use($previewPagesByTemplate): array {
  $pages=[['src'=>'assets/images/'.($mainImage?:'template-modern.svg'),'alt'=>$name]];
  foreach($previewPagesByTemplate[$templateId]??[] as$page){
    $pages[]=['src'=>'uploads/'.$page['image_file'],'alt'=>$name];
  }
  return $pages;
};
$makePreviewPayload=static function(array $template,array $pages): string {
  $payload=[
    'id'=>(int)$template['id'],
    'name'=>(string)$template['name'],
    'category'=>(string)$template['category'],
    'description'=>(string)($template['description']??''),
    'price'=>(float)$template['price'],
    'pages'=>$pages
  ];
  return e(json_encode($payload,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_THROW_ON_ERROR));
};
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="Professional CV, personally crafted by real people at an affordable price.">
  <meta name="theme-color" content="#243D35">
  <title>CVORA — Professional CV, Personally Crafted.</title>
  
  
  
  <link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/cv-preview.css">
</head>
<body>
<nav class="navbar" aria-label="Main navigation">
  <div class="container nav-inner">
    <a class="brand" href="#home" aria-label="CVORA home"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-label="Open menu">☰</button>
    <div class="nav-links">
      <a href="#home">Home</a><a href="#template">Templates</a><a href="#pricing">Pricing</a><a href="#how">How it works</a><a href="#contact">Contact</a>
      <a class="btn btn-sm" href="order.php">Create Your CV</a>
    </div>
  </div>
</nav>
<main>
<section class="hero" id="home">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="human-badge"><span></span> 100% HUMAN-MADE</span>
      <p class="eyebrow">Professional CV Creation Service</p>
      <h1>Your Career Deserves a <em>Better CV.</em></h1>
      <p class="hero-lead">Professional CV, personally crafted by real people at an affordable price.</p>
      <p class="hero-description">Setiap perjalanan karier memiliki cerita. Kami membantu menyusunnya menjadi CV profesional yang menarik, rapi, dan sesuai dengan kebutuhanmu.</p>
      <div class="hero-actions"><a class="btn" href="order.php">Create Your CV <span aria-hidden="true">→</span></a><a class="btn btn-outline" href="#template">Explore Templates</a></div>
      <div class="hero-promise"><span>Professional Quality</span><i></i><span>Affordable Price</span><i></i><span>Human Touch</span></div>
    </div>
    <div class="hero-visual hero-showcase-visual" aria-label="Pratinjau CV profesional dari CVORA">
      <?php if($heroShowcases):?>
      <div class="hero-showcase-stack">
        <?php foreach($heroShowcases as$index=>$showcase):
          $preview=(string)($showcase['preview_image']?:$showcase['template_preview']?:'template-modern.svg');
          $previewUrl=str_starts_with($preview,'hero-showcases/')?'uploads/'.$preview:'assets/images/'.$preview;
          $cardClass=count($heroShowcases)===1?' hero-showcase-card--single':'';
          $showcaseTemplate=['id'=>(int)$showcase['template_id'],'name'=>$showcase['template_name'],'category'=>$showcase['category'],'description'=>$showcase['template_description'],'price'=>$showcase['price']];
          $showcasePages=$makePreviewPages((int)$showcase['template_id'],(string)$showcase['template_name'],(string)($showcase['template_preview']?:'template-modern.svg'));
          if(str_starts_with($preview,'hero-showcases/')) $showcasePages[0]=['src'=>$previewUrl,'alt'=>(string)$showcase['title']];
          $previewPayload=$makePreviewPayload($showcaseTemplate,$showcasePages);
        ?>
        <button type="button" class="hero-showcase-card<?=$cardClass?>" data-cv-preview="<?=$previewPayload?>" aria-label="Choose <?=e($showcase['title'])?>">
          <img src="<?=e($previewUrl)?>" alt="<?=e($showcase['title'])?> CV preview" loading="<?=$index===0?'eager':'lazy'?>" decoding="async">
          <span class="hero-showcase-label"><strong><?=e($showcase['title'])?></strong><small><?=e($showcase['description']?:$showcase['template_name'])?></small></span>
        </button>
        <?php endforeach;?>
      </div>
      <?php else:?>
      <div class="hero-showcase-fallback"><span class="fallback-mark">CV</span><span class="eyebrow">Human-crafted CV studio</span><strong data-i18n="home.showcaseFallbackTitle">Cerita karier Anda, ditata dengan penuh perhatian.</strong><p data-i18n="home.showcaseFallbackDescription">Contoh CV pilihan akan tampil di sini saat showcase diaktifkan.</p></div>
      <?php endif;?>
      <div class="visual-caption"><span class="caption-dot"></span><span data-i18n="home.showcaseCaption">Setiap desain punya cerita.</span></div>
    </div>
  </div>
</section>

<section class="trust-strip" aria-label="CVORA promise"><div class="container trust-inner"><span>Thoughtful design</span><i></i><span>Real human expertise</span><i></i><span>Made for your next step</span></div></section>

<section class="section" id="why">
  <div class="container">
    <div class="section-head section-head-center"><span class="eyebrow">The CVORA difference</span><h2>Why choose CVORA?</h2><p class="section-lead">A better CV starts with people who take the time to understand your journey.</p></div>
    <div class="features-grid">
      <article class="feature-card"><div class="feature-icon">✳</div><h3>100% Human-Made</h3><p>Setiap CV dikerjakan langsung oleh manusia, bukan hasil pembuatan otomatis AI.</p></article>
      <article class="feature-card"><div class="feature-icon">↗</div><h3>Affordable Price</h3><p>Harga terjangkau dengan kualitas desain profesional dan perhatian penuh.</p></article>
      <article class="feature-card"><div class="feature-icon">▤</div><h3>Professional Design</h3><p>Desain CV modern, rapi, dan dipilih sesuai kebutuhan karier Anda.</p></article>
      <article class="feature-card"><div class="feature-icon">♡</div><h3>Personalized Service</h3><p>CV dirancang untuk informasi, pengalaman, dan tujuan unik setiap pelanggan.</p></article>
    </div>
  </div>
</section>

<section class="section section-tint" id="template">
  <div class="container">
    <div class="section-head section-head-row"><div><span class="eyebrow">Find your format</span><h2>Templates with purpose.</h2><p class="section-lead">A thoughtful first impression for every kind of next step.</p></div><a class="text-link" href="order.php">Browse all templates <span>→</span></a></div>
    <div class="template-grid">
      <?php foreach($templates as $template): ?>
      <article class="template-card">
        <?php $templatePages=$makePreviewPages((int)$template['id'],(string)$template['name'],(string)($template['preview_image']?:'template-modern.svg'));$previewPayload=$makePreviewPayload($template,$templatePages);?>
        <button type="button" class="template-preview" data-cv-preview="<?=$previewPayload?>" aria-label="Choose <?=e($template['name'])?>">
          <img src="assets/images/<?= e($template['preview_image'] ?: 'template-modern.svg') ?>" alt="<?= e($template['name']) ?> CV preview" loading="lazy">
        </button>
        <div class="template-info"><div class="template-title"><div><h3><?= e($template['name']) ?></h3><span><?= e($template['category']) ?></span></div><strong>Rp <?= number_format((float)$template['price'],0,',','.') ?></strong></div>
          <p><?= e($template['description'] ?: 'A polished, professional CV format made to present your story.') ?></p>
          <a class="btn btn-outline btn-sm" href="order.php?template=<?= (int)$template['id'] ?>">Select Template <span>→</span></a>
        </div>
      </article>
      <?php endforeach; ?>
      <?php if(!$templates):?><p>Template baru akan segera tersedia. Silakan hubungi kami untuk bantuan.</p><?php endif;?>
    </div>
  </div>
</section>

<section class="section" id="pricing">
  <div class="container">
    <div class="section-head section-head-center"><span class="eyebrow">Simple, honest pricing</span><h2>Professional work. Fair prices.</h2><p class="section-lead">Harga jelas sejak awal. Pilih layanan yang sesuai dengan langkah karier Anda.</p></div>
    <div class="service-grid">
      <?php foreach($services as $service): ?>
      <article class="service-card"><span class="service-kicker">CVORA SERVICE</span><h3><?=e($service['name'])?></h3><p><?=e($service['description'])?></p><strong class="service-price">Rp <?=number_format((float)$service['price'],0,',','.')?></strong></article>
      <?php endforeach;?>
      <?php if(!$services):?><p>Layanan baru akan segera tersedia.</p><?php endif;?>
    </div>
    <p class="pricing-note">Template dipilih secara terpisah. Total harga ditampilkan sebelum konfirmasi pesanan.</p>
  </div>
</section>

<section class="section section-tint" id="how">
  <div class="container">
    <div class="section-head section-head-center"><span class="eyebrow">A smooth process</span><h2>Your story, thoughtfully shaped.</h2></div>
    <div class="steps-grid">
      <div class="step"><div class="step-num">01</div><h3>Choose your template</h3><p>Pilih desain yang terasa tepat untuk tujuan dan perjalanan Anda.</p></div>
      <div class="step"><div class="step-num">02</div><h3>Tell us about you</h3><p>Bagikan informasi, pengalaman, dan aspirasi melalui formulir.</p></div>
      <div class="step"><div class="step-num">03</div><h3>Crafted by our team</h3><p>Tim kami menyusun setiap detail secara personal dan profesional.</p></div>
      <div class="step"><div class="step-num">04</div><h3>Ready for what’s next</h3><p>Terima CV PDF Anda dan sampaikan bila memerlukan revisi.</p></div>
    </div>
  </div>
</section>

<section class="section" id="contact"><div class="container"><div class="cta"><div><span class="eyebrow">Your next chapter starts here</span><h2>Let’s tell your career story well.</h2><p>Professional Quality. Affordable Price. Human Touch.</p></div><a class="btn btn-light" href="order.php">Create Your CV <span>→</span></a></div></div></section>
</main>
<footer class="footer">
  <div class="container footer-grid">
    <div class="footer-about"><a class="brand brand-footer" href="#home"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><p class="footer-tagline">Professional CV, Personally Crafted.</p><p>We help you present your professional journey through thoughtfully crafted CVs, made by real people at affordable prices.</p></div>
    <div class="footer-nav"><h3>Explore</h3><a href="#home">Home</a><a href="#template">Templates</a><a href="#pricing">Pricing</a><a href="#how">How It Works</a></div>
    <div class="footer-nav"><h3>Get in touch</h3><a href="https://wa.me/6281234567890" target="_blank" rel="noopener">WhatsApp</a><a href="mailto:hello@cvstudio.id">Email CVORA</a><a href="#contact">Contact</a></div>
  </div>
  <div class="container copyright">© 2026 CVORA. All Rights Reserved.<span>100% HUMAN-MADE</span></div>
</footer>
<dialog class="cv-lightbox" id="cvPreviewDialog" aria-labelledby="cvPreviewName">
  <div class="cv-lightbox-layout">
    <section class="cv-lightbox-media" aria-label="CV Preview">
      <div class="cv-lightbox-toolbar"><span id="cvPreviewPageCount">Page 1 of 1</span><button type="button" class="cv-lightbox-zoom" id="cvPreviewZoom" data-i18n="preview.zoomIn">Enlarge image</button></div>
      <div class="cv-lightbox-pages" id="cvPreviewPages" tabindex="0"></div>
    </section>
    <aside class="cv-lightbox-info">
      <button type="button" class="cv-lightbox-x" data-close-preview aria-label="Close preview" title="Close preview">×</button>
      <span class="eyebrow" data-i18n="preview.eyebrow">CVORA TEMPLATE</span>
      <h2 id="cvPreviewName" data-i18n="preview.title">CV Preview</h2>
      <div class="cv-lightbox-detail"><span data-i18n="preview.category">Category</span><strong id="cvPreviewCategory"></strong></div>
      <div class="cv-lightbox-description"><span data-i18n="preview.description">Description</span><p id="cvPreviewDescription"></p></div>
      <div class="cv-lightbox-price"><span data-i18n="preview.price">Template Price</span><strong id="cvPreviewPrice"></strong></div>
      <a class="btn cv-lightbox-select" id="cvPreviewSelect" href="order.php" data-i18n="preview.choose">Choose This Template</a>
      <button type="button" class="btn btn-outline cv-lightbox-close" data-close-preview data-i18n="preview.close">Close Preview</button>
    </aside>
  </div>
</dialog>
<script src="assets/js/main.js"></script>
<script src="assets/js/cv-preview.js"></script>
<script src="assets/js/translations.js"></script>
</body>
</html>
