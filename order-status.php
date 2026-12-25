<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/config/functions.php';
$order=null;$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $code=clean((string)($_POST['order_code']??''),30);
  if($code!==''){
    try{$stmt=db()->prepare("SELECT order_code,status,updated_at FROM orders WHERE order_code=?");$stmt->execute([$code]);$order=$stmt->fetch();}catch(Throwable $e){}
  }
  if(!$order) $error='Nomor pesanan tidak ditemukan.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#243D35"><title>Cek Status Pesanan — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"></head><body>
<nav class="navbar"><div class="container nav-inner"><a class="brand" href="index.php"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><a class="btn btn-outline btn-sm" href="index.php">Kembali</a></div></nav>
<main class="container order-wrap"><form class="form-card" method="post"><h2>Cek Status Pesanan</h2><div class="field"><label>Nomor Order</label><input name="order_code" placeholder="CV-20261223-ABC123" required></div><div class="form-actions" style="justify-content:flex-end"><button class="btn">Cek Status</button></div></form>
<?php if($error):?><div class="alert alert-error" style="margin-top:16px"><?=e($error)?></div><?php endif;?>
<?php if($order):?><div class="alert alert-success" style="margin-top:16px"><strong><?=e($order['order_code'])?></strong><br>Status: <strong><?=e($order['status'])?></strong><br>Diperbarui: <?=e($order['updated_at'])?></div><?php endif;?>
</main><footer class="order-footer">CVORA · Professional CV, Personally Crafted.</footer><script src="assets/js/translations.js"></script></body></html>
