<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';require_admin();
$pdo=db();$orderId=(int)($_GET['order']??0);
$fileKey=$_GET['file']??'';$path=null;$name='dokumen';
if(in_array($fileKey,['photo_file','old_cv_file','supporting_file'],true)){
  $stmt=$pdo->prepare("SELECT $fileKey FROM orders WHERE id=?");$stmt->execute([$orderId]);$file=$stmt->fetchColumn();
  if($file){$dir=$fileKey==='photo_file'?'photos':'documents';$path=__DIR__.'/../uploads/'.$dir.'/'.$file;$name=$file;}
}
if(isset($_GET['result'])){
  $id=(int)$_GET['result'];$stmt=$pdo->prepare("SELECT file_name FROM cv_files WHERE id=? AND order_id=?");$stmt->execute([$id,$orderId]);$file=$stmt->fetchColumn();
  if($file){$path=__DIR__.'/../uploads/cv-results/'.$file;$name=$file;}
}
if(isset($_GET['revision'])){
  $id=(int)$_GET['revision'];$stmt=$pdo->prepare("SELECT file_name FROM revisions WHERE id=? AND order_id=?");$stmt->execute([$id,$orderId]);$file=$stmt->fetchColumn();
  if($file){$path=__DIR__.'/../uploads/cv-results/'.$file;$name=$file;}
}
if(!$path||!is_file($path)){http_response_code(404);exit('File tidak ditemukan.');}
$mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
header('Content-Type: '.$mime);header('Content-Disposition: inline; filename="'.basename($name).'"');header('Content-Length: '.filesize($path));readfile($path);
