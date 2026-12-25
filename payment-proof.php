<?php
declare(strict_types=1);
require_once __DIR__.'/config/functions.php';
require_once __DIR__.'/config/payment.php';

$payment=payment_for_token(db(),(string)($_GET['token']??''));
if(!$payment||empty($payment['proof_file'])){http_response_code(404);exit;}
$path=payment_storage('proofs').DIRECTORY_SEPARATOR.basename((string)$payment['proof_file']);
if(!is_file($path)){http_response_code(404);exit;}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
if(!in_array($mime,['image/jpeg','image/png'],true)){http_response_code(404);exit;}
header('Content-Type: '.$mime);
header('Content-Length: '.(string)filesize($path));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
readfile($path);
