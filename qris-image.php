<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/config/functions.php';
require_once __DIR__.'/config/payment.php';

$preview=($_GET['preview']??'')==='admin';
if($preview&&empty($_SESSION['admin_id'])){
  header('Location: admin/login.php');
  exit;
}
$settings=payment_settings(db());
if(empty($settings['qris_file'])||(!$preview&&empty($settings['is_active']))){
  http_response_code(404);
  exit;
}
$path=payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$settings['qris_file']);
if(!is_file($path)){http_response_code(404);exit;}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
if(!in_array($mime,['image/jpeg','image/png','image/webp'],true)){http_response_code(404);exit;}
header('Content-Type: '.$mime);
header('Content-Length: '.(string)filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
readfile($path);
