<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
require_once __DIR__.'/../config/payment.php';
require_admin();

$id=(int)($_GET['id']??0);
$stmt=db()->prepare("SELECT proof_file FROM payments WHERE id=?");
$stmt->execute([$id]);
$file=$stmt->fetchColumn();
if(!$file){http_response_code(404);exit('Bukti pembayaran tidak ditemukan.');}
$path=payment_storage('proofs').DIRECTORY_SEPARATOR.basename((string)$file);
if(!is_file($path)){http_response_code(404);exit('Bukti pembayaran tidak ditemukan.');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
if(!in_array($mime,['image/jpeg','image/png'],true)){http_response_code(404);exit('Format bukti pembayaran tidak valid.');}
header('Content-Type: '.$mime);
header('Content-Length: '.(string)filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
$disposition=isset($_GET['download'])?'attachment':'inline';
header('Content-Disposition: '.$disposition.'; filename="payment-proof-'.(int)$id.'.'.($mime==='image/png'?'png':'jpg').'"');
readfile($path);
