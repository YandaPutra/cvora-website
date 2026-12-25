<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/config/functions.php';
require_once __DIR__.'/config/payment.php';

$token=(string)($_GET['token']??'');
$pdo=db();
$payment=payment_for_token($pdo,$token);
if(!$payment){
  http_response_code(404);
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Payment — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="container order-wrap"><div class="alert alert-error">Halaman pembayaran tidak ditemukan.</div><a class="btn" href="index.php">Kembali ke Beranda</a></main><script src="assets/js/translations.js"></script></body></html>';
  exit;
}
$settings=payment_settings($pdo);
$qrisPath=!empty($settings['qris_file'])?payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$settings['qris_file']):'';
$qrisReady=!empty($settings['is_active'])&&$qrisPath!==''&&is_file($qrisPath);
$canSubmit=$qrisReady&&in_array($payment['status'],['Unpaid','Rejected'],true);
header('Referrer-Policy: no-referrer');
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#243D35"><title>Payment <?=e($payment['order_code'])?> — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<nav class="navbar"><div class="container nav-inner"><a class="brand" href="index.php"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><span class="status"><?=e($payment['status'])?></span></div></nav>
<main class="container payment-wrap">
  <div class="payment-card">
    <span class="eyebrow">Pembayaran Aman</span>
    <h1>Pembayaran Pesanan</h1>
    <?php if(!empty($_GET['success'])):?><div class="alert alert-success">Terima kasih! Bukti pembayaran Anda berhasil dikirim dan sedang menunggu verifikasi admin.</div><?php endif;?>
    <?php if($payment['status']==='Rejected'):?><div class="alert alert-error"><strong>Bukti pembayaran perlu diperbaiki.</strong><?php if($payment['admin_note']):?><br>Catatan admin: <?=nl2br(e($payment['admin_note']))?><?php endif;?></div><?php endif;?>
    <?php if($payment['status']==='Waiting Verification'):?><div class="alert alert-success">Bukti pembayaran diterima dan sedang menunggu verifikasi admin.</div><?php endif;?>
    <?php if($payment['status']==='Paid'):?><div class="alert alert-success">Pembayaran telah diverifikasi. Pesanan Anda dapat dilanjutkan ke proses pembuatan CV.</div><?php endif;?>

    <section class="payment-panel">
      <h2>Rincian Pesanan</h2>
      <dl class="payment-details">
        <dt>Nama</dt><dd><?=e($payment['full_name'])?></dd>
        <dt>Nomor Order</dt><dd><?=e($payment['order_code'])?></dd>
        <dt>Bahasa CV</dt><dd><?=e($payment['cv_language'])?></dd>
        <dt>Template</dt><dd><?=e($payment['template_name']??'Template dihapus')?></dd>
        <dt>Harga Template</dt><dd>Rp <?=number_format((float)$payment['template_price'],0,',','.')?></dd>
        <dt>Layanan Tambahan</dt><dd>Rp <?=number_format((float)$payment['service_price'],0,',','.')?></dd>
        <dt>Diskon</dt><dd>Rp <?=number_format((float)$payment['discount_amount'],0,',','.')?></dd>
      </dl>
      <div class="payment-total"><span>Total Pembayaran</span><strong>Rp <?=number_format((float)$payment['total_amount'],0,',','.')?></strong></div>
    </section>

    <?php if($qrisReady):?>
    <section class="payment-panel">
      <h2>Scan QRIS untuk Melakukan Pembayaran</h2>
      <?php if($settings['merchant_name']!==''):?><p>Merchant: <strong><?=e($settings['merchant_name'])?></strong></p><?php endif;?>
      <a class="qris-image-link" href="qris-image.php" target="_blank" rel="noopener" aria-label="Perbesar QRIS">
        <img class="qris-image" src="qris-image.php" alt="QRIS resmi <?=e($settings['merchant_name']?:'merchant')?>">
      </a>
      <p class="payment-total"><span>Nominal yang harus dibayar</span><strong>Rp <?=number_format((float)$payment['total_amount'],0,',','.')?></strong></p>
      <?php if($settings['instructions']!==''):?><p><?=nl2br(e($settings['instructions']))?></p><?php endif;?>
      <ol class="payment-steps"><li>Buka aplikasi mobile banking atau e-wallet.</li><li>Pilih menu Scan QRIS.</li><li>Scan QRIS yang tersedia.</li><li>Periksa nominal pembayaran sebelum melanjutkan.</li><li>Selesaikan pembayaran, lalu unggah bukti di bawah.</li></ol>
    </section>
    <?php else:?>
    <div class="alert alert-error">Pembayaran QRIS belum tersedia. Silakan hubungi admin; pesanan Anda tetap tersimpan.</div>
    <?php endif;?>

    <?php if($payment['proof_file']):?>
    <section class="payment-panel"><h2>Bukti Pembayaran Terkirim</h2><a href="payment-proof.php?token=<?=e(rawurlencode($token))?>" target="_blank" rel="noopener"><img class="proof-preview" src="payment-proof.php?token=<?=e(rawurlencode($token))?>" alt="Bukti pembayaran Anda"></a></section>
    <?php endif;?>

    <?php if($canSubmit):?>
    <section class="payment-panel">
      <h2>Upload Bukti Pembayaran</h2>
      <form method="post" action="payment-submit.php" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
        <input type="hidden" name="token" value="<?=e($token)?>">
        <div class="field"><label for="proof">Screenshot bukti pembayaran (JPG, JPEG, PNG; maks. 5 MB)</label><input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required></div>
        <button class="btn" style="margin-top:14px">Kirim Bukti Pembayaran</button>
      </form>
    </section>
    <?php endif;?>
  </div>
</main>
<footer class="order-footer">CVORA · Professional CV, Personally Crafted.</footer>
<script src="assets/js/translations.js"></script>
</body>
</html>
