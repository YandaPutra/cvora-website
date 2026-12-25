<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/functions.php';
require_once __DIR__ . '/config/payment.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('order.php');
csrf_verify();

try{
  $pdo=db();
  $fullName=clean((string)($_POST['full_name'] ?? ''),150);
  $whatsapp=clean((string)($_POST['whatsapp'] ?? ''),30);
  $email=clean((string)($_POST['email'] ?? ''),150);
  $language=clean((string)($_POST['language'] ?? ''),20);
  $templateId=(int)($_POST['template_id'] ?? 0);
  $cvType=clean((string)($_POST['cv_type'] ?? ''),100);

  if($fullName===''||$whatsapp===''||$email===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($language,['Indonesia','Inggris'],true)||$templateId<1||$cvType===''||empty($_POST['agreement'])){
    throw new RuntimeException('Pastikan seluruh data wajib dan persetujuan telah diisi.');
  }

  $birthPlace=clean((string)($_POST['birth_place'] ?? ''),100);
  $birthDate=clean((string)($_POST['birth_date'] ?? ''),10);
  if($birthDate!==''&&!preg_match('/^\d{4}-\d{2}-\d{2}$/',$birthDate)) $birthDate='';
  $address=clean((string)($_POST['address'] ?? ''),1000);
  $phone=clean((string)($_POST['phone'] ?? ''),30);
  $personalEmail=clean((string)($_POST['personal_email'] ?? ''),150);
  if($personalEmail!==''&&!filter_var($personalEmail,FILTER_VALIDATE_EMAIL)) $personalEmail='';
  $linkedin=clean((string)($_POST['linkedin'] ?? ''),255);

  $pdo->beginTransaction();
  $templateStmt=$pdo->prepare("SELECT price FROM templates WHERE id=? AND is_active=1 FOR UPDATE");
  $templateStmt->execute([$templateId]);
  $template=$templateStmt->fetch();
  if(!$template){
    throw new RuntimeException('Template tidak tersedia. Silakan pilih template aktif.');
  }
  $serviceStmt=$pdo->prepare("SELECT price FROM services WHERE name=? AND is_active=1 FOR UPDATE");
  $serviceStmt->execute([$cvType]);
  $service=$serviceStmt->fetch();
  if(!$service){
    throw new RuntimeException('Layanan tidak tersedia. Silakan pilih layanan yang aktif.');
  }
  $templatePriceCents=(int)round((float)$template['price']*100);
  $servicePriceCents=(int)round((float)$service['price']*100);
  $discountCents=0;
  $totalCents=$templatePriceCents+$servicePriceCents-$discountCents;
  if($totalCents<0||$totalCents>999999999999){
    throw new RuntimeException('Total pembayaran tidak valid.');
  }
  $templatePrice=number_format($templatePriceCents/100,2,'.','');
  $servicePrice=number_format($servicePriceCents/100,2,'.','');
  $discountAmount=number_format($discountCents/100,2,'.','');
  $totalAmount=number_format($totalCents/100,2,'.','');
  $accessToken=bin2hex(random_bytes(32));

  $photo=upload_file($_FILES['photo'] ?? [], __DIR__.'/uploads/photos',['image/jpeg','image/png','image/webp'],3*1024*1024);
  $oldCv=upload_file($_FILES['old_cv'] ?? [], __DIR__.'/uploads/documents',['application/pdf'],5*1024*1024);
  $supporting=upload_file($_FILES['supporting'] ?? [], __DIR__.'/uploads/documents',['application/pdf','image/jpeg','image/png'],5*1024*1024);

  $stmt=$pdo->prepare("INSERT INTO customers(full_name,whatsapp,email,birth_place,birth_date,address,phone,linkedin) VALUES(?,?,?,?,?,?,?,?)");
  $stmt->execute([$fullName,$whatsapp,$email,$birthPlace,$birthDate!==''?$birthDate:null,$address,$phone,$linkedin]);
  $customerId=(int)$pdo->lastInsertId();
  $orderCode=generate_order_id($pdo);
  $stmt=$pdo->prepare("INSERT INTO orders(order_code,customer_id,template_id,template_price,service_price,discount_amount,cv_language,cv_type,notes,status,photo_file,old_cv_file,supporting_file) VALUES(?,?,?,?,?,?,?, ?,?,'New Order',?,?,?)");
  $stmt->execute([$orderCode,$customerId,$templateId,$templatePrice,$servicePrice,$discountAmount,$language,$cvType,clean((string)($_POST['notes'] ?? ''),3000),$photo,$oldCv,$supporting]);
  $orderId=(int)$pdo->lastInsertId();

  $paymentStmt=$pdo->prepare("INSERT INTO payments(order_id,total_amount,payment_method,access_token_hash,status) VALUES(?,?,'QRIS',?,'Unpaid')");
  $paymentStmt->execute([$orderId,$totalAmount,hash('sha256',$accessToken)]);

  $institution=$_POST['education_institution']??[];$major=$_POST['education_major']??[];$yearStart=$_POST['education_start']??[];$yearEnd=$_POST['education_end']??[];
  $educationStmt=$pdo->prepare("INSERT INTO education(order_id,institution,major,year_start,year_end) VALUES(?,?,?,?,?)");
  foreach($institution as $i=>$value){
    $value=clean((string)$value,150);
    if($value!=='') $educationStmt->execute([$orderId,$value,clean((string)($major[$i]??''),150),clean((string)($yearStart[$i]??''),10),clean((string)($yearEnd[$i]??''),10)]);
  }

  $companies=$_POST['work_company']??[];$positions=$_POST['work_position']??[];$workStart=$_POST['work_start']??[];$workEnd=$_POST['work_end']??[];$descriptions=$_POST['work_description']??[];
  $workStmt=$pdo->prepare("INSERT INTO work_experience(order_id,company,position,year_start,year_end,description) VALUES(?,?,?,?,?,?)");
  foreach($companies as $i=>$value){
    $value=clean((string)$value,150);
    if($value!=='') $workStmt->execute([$orderId,$value,clean((string)($positions[$i]??''),150),clean((string)($workStart[$i]??''),10),clean((string)($workEnd[$i]??''),10),clean((string)($descriptions[$i]??''),3000)]);
  }

  $skillStmt=$pdo->prepare("INSERT INTO skills(order_id,hard_skills,soft_skills,languages,certificates) VALUES(?,?,?,?,?)");
  $skillStmt->execute([$orderId,clean((string)($_POST['hard_skills']??''),3000),clean((string)($_POST['soft_skills']??''),3000),clean((string)($_POST['languages']??''),3000),clean((string)($_POST['certificates']??''),3000)]);
  $pdo->commit();
  redirect('payment.php?token='.rawurlencode($accessToken));
}catch(Throwable $e){
  if(isset($pdo)&&$pdo->inTransaction()) $pdo->rollBack();
  http_response_code(422);
  echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Order — CVORA</title><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css"><body><main class="container order-wrap"><a class="brand" href="index.php"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><div class="alert alert-error" style="margin-top:24px">'.e($e->getMessage()).'</div><a class="btn" href="order.php">Kembali ke formulir</a></main><script src="assets/js/translations.js"></script></body></html>';
}
