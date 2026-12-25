<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/config/functions.php';
require_once __DIR__.'/config/payment.php';

if($_SERVER['REQUEST_METHOD']!=='POST') redirect('index.php');
csrf_verify();
$pdo=db();
$token=(string)($_POST['token']??'');
$payment=payment_for_token($pdo,$token);
if(!$payment){
  http_response_code(404);
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Payment — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="container order-wrap"><div class="alert alert-error">Halaman pembayaran tidak ditemukan.</div><a class="btn" href="index.php">Kembali ke Beranda</a></main><script src="assets/js/translations.js"></script></body></html>';
  exit;
}

try{
  $pdo->beginTransaction();
  $payment=payment_for_token($pdo,$token);
  if(!$payment||!in_array($payment['status'],['Unpaid','Rejected'],true)){
    throw new RuntimeException('Pesanan ini tidak dapat menerima bukti pembayaran saat ini.');
  }
  $settings=payment_settings($pdo);
  $qrisPath=!empty($settings['qris_file'])?payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$settings['qris_file']):'';
  if(empty($settings['is_active'])||$qrisPath===''||!is_file($qrisPath)){
    throw new RuntimeException('Pembayaran QRIS sedang tidak tersedia.');
  }
  $proof=upload_file($_FILES['proof']??[],payment_storage('proofs'),['image/jpeg','image/png'],5*1024*1024);
  if(!$proof) throw new RuntimeException('Pilih gambar bukti pembayaran terlebih dahulu.');
  $oldProof=$payment['proof_file'];
  $stmt=$pdo->prepare("UPDATE payments SET proof_file=?,status='Waiting Verification',payment_date=NOW(),verified_at=NULL,admin_note=NULL WHERE id=? AND status IN ('Unpaid','Rejected')");
  $stmt->execute([$proof,(int)$payment['id']]);
  if($stmt->rowCount()!==1) throw new RuntimeException('Status pembayaran berubah. Muat ulang halaman dan coba kembali.');
  $pdo->commit();
  if($oldProof&&$oldProof!==$proof){
    $oldPath=payment_storage('proofs').DIRECTORY_SEPARATOR.basename($oldProof);
    if(is_file($oldPath)) unlink($oldPath);
  }
  redirect('payment.php?token='.rawurlencode($token).'&success=1');
}catch(Throwable $e){
  if($pdo->inTransaction()) $pdo->rollBack();
  if(!$e instanceof RuntimeException) error_log($e->getMessage());
  http_response_code(422);
  $message=$e instanceof RuntimeException?$e->getMessage():'Bukti pembayaran gagal disimpan. Silakan coba kembali.';
  echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Payment — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"><body><main class="container order-wrap"><a class="brand" href="index.php"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><div class="alert alert-error" style="margin-top:24px">'.e($message).'</div><a class="btn" href="payment.php?token='.e(rawurlencode($token)).'">Kembali ke pembayaran</a></main><script src="assets/js/translations.js"></script></body></html>';
}
