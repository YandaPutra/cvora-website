<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';require_admin();
require_once __DIR__.'/../config/payment.php';
$pdo=db();$id=(int)($_GET['id']??0);$message='';
$orderStmt=$pdo->prepare("SELECT o.*,c.*,t.name template_name FROM orders o JOIN customers c ON c.id=o.customer_id LEFT JOIN templates t ON t.id=o.template_id WHERE o.id=?");
$orderStmt->execute([$id]);$order=$orderStmt->fetch();
if(!$order){
  http_response_code(404);
  include __DIR__.'/header.php';
  echo '<div class="alert alert-error">Pesanan tidak ditemukan.</div>';
  include __DIR__.'/footer.php';
  exit;
}
$paymentStmt=$pdo->prepare("SELECT * FROM payments WHERE order_id=?");$paymentStmt->execute([$id]);$payment=$paymentStmt->fetch();
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_verify();
  $action=$_POST['action']??'';
  if($action==='update'){
    $status=clean((string)($_POST['status']??''),20);$note=clean((string)($_POST['admin_note']??''),3000);
    $validStatus=in_array($status,['New Order','Paid','Processing','Revision','Completed'],true);
    $requiresPayment=in_array($status,['Paid','Processing','Revision','Completed'],true);
    if($validStatus&&(!$requiresPayment||($payment&&$payment['status']==='Paid'))){$stmt=$pdo->prepare("UPDATE orders SET status=?,admin_note=? WHERE id=?");$stmt->execute([$status,$note,$id]);$message='Pesanan diperbarui.';}
    else{$message='Verifikasi pembayaran harus berstatus Paid sebelum pesanan diproses.';}
  }
  if($action==='payment_review'){
    $decision=(string)($_POST['decision']??'');
    $note=clean((string)($_POST['payment_note']??''),3000);
    $proofPath=$payment&&!empty($payment['proof_file'])?payment_storage('proofs').DIRECTORY_SEPARATOR.basename((string)$payment['proof_file']):'';
    $proofAvailable=$proofPath!==''&&is_file($proofPath);
    if(!$payment||$payment['status']!=='Waiting Verification'){
      $message='Pembayaran ini tidak sedang menunggu verifikasi.';
    }elseif($decision==='reject'&&$note===''){
      $message='Catatan penolakan wajib diisi.';
    }elseif($decision==='approve'&&!$proofAvailable){
      $message='Tidak dapat menyetujui pembayaran tanpa bukti yang diunggah.';
    }elseif(in_array($decision,['approve','reject'],true)){
      $pdo->beginTransaction();
      $lock=$pdo->prepare("SELECT status FROM payments WHERE id=? FOR UPDATE");$lock->execute([(int)$payment['id']]);$lockedStatus=$lock->fetchColumn();
      if($lockedStatus!=='Waiting Verification'){
        $pdo->rollBack();$message='Status pembayaran berubah. Muat ulang halaman.';
      }else{
        $newStatus=$decision==='approve'?'Paid':'Rejected';
        $stmt=$pdo->prepare("UPDATE payments SET status=?,verified_at=NOW(),admin_note=? WHERE id=?");
        $stmt->execute([$newStatus,$decision==='approve'?'':$note,(int)$payment['id']]);
        if($decision==='approve'){$pdo->prepare("UPDATE orders SET status='Paid' WHERE id=?")->execute([$id]);}
        $pdo->commit();
        $message=$decision==='approve'?'Pembayaran disetujui. Status pesanan menjadi Paid.':'Pembayaran ditolak; pelanggan dapat mengunggah bukti baru.';
      }
    }else{
      $message='Aksi verifikasi tidak valid.';
    }
  }
  if($action==='customer'){
    $name=clean((string)($_POST['full_name']??''),150);$whatsapp=clean((string)($_POST['whatsapp']??''),30);$email=clean((string)($_POST['email']??''),150);$address=clean((string)($_POST['address']??''),1000);
    $stmt=$pdo->prepare("UPDATE customers SET full_name=?,whatsapp=?,email=?,address=? WHERE id=?");$stmt->execute([$name,$whatsapp,$email,$address,(int)$order['customer_id']]);$message='Data pelanggan diperbarui.';
  }
  if($action==='result'){
    $file=upload_file($_FILES['cv_result']??[],__DIR__.'/../uploads/cv-results',['application/pdf'],10*1024*1024);
    if($file){$stmt=$pdo->prepare("INSERT INTO cv_files(order_id,file_name,original_name) VALUES(?,?,?)");$stmt->execute([$id,$file,'Hasil CV.pdf']);$pdo->prepare("UPDATE orders SET status='Completed' WHERE id=?")->execute([$id]);$message='Hasil CV berhasil diunggah.';}
  }
  if($action==='revision'){
    $file=upload_file($_FILES['revision_file']??[],__DIR__.'/../uploads/cv-results',['application/pdf'],10*1024*1024);
    if($file){$stmt=$pdo->prepare("INSERT INTO revisions(order_id,file_name,note) VALUES(?,?,?)");$stmt->execute([$id,$file,clean((string)($_POST['revision_note']??''),3000)]);$pdo->prepare("UPDATE orders SET status='Revision' WHERE id=?")->execute([$id]);$message='Revisi berhasil diunggah.';}
  }
  $orderStmt->execute([$id]);$order=$orderStmt->fetch();
  $paymentStmt->execute([$id]);$payment=$paymentStmt->fetch();
}
$education=$pdo->prepare("SELECT * FROM education WHERE order_id=?");$education->execute([$id]);$education=$education->fetchAll();
$work=$pdo->prepare("SELECT * FROM work_experience WHERE order_id=?");$work->execute([$id]);$work=$work->fetchAll();
$skill=$pdo->prepare("SELECT * FROM skills WHERE order_id=?");$skill->execute([$id]);$skill=$skill->fetch()?:[];
$cvFiles=$pdo->prepare("SELECT * FROM cv_files WHERE order_id=? ORDER BY created_at DESC");$cvFiles->execute([$id]);$cvFiles=$cvFiles->fetchAll();
$revisions=$pdo->prepare("SELECT * FROM revisions WHERE order_id=? ORDER BY created_at DESC");$revisions->execute([$id]);$revisions=$revisions->fetchAll();
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<div class="detail-grid"><div>
<section class="panel"><div class="panel-head"><h2>Pesanan <?=e($order['order_code'])?></h2><span class="status status-<?=str_replace(' ','',$order['status'])?>"><?=e($order['status'])?></span></div>
<div class="detail-section"><h3>Data Pribadi</h3><dl><dt>Nama</dt><dd><?=e($order['full_name'])?></dd><dt>WhatsApp</dt><dd><?=e($order['whatsapp'])?></dd><dt>Email</dt><dd><?=e($order['email'])?></dd><dt>TTL</dt><dd><?=e($order['birth_place'])?>, <?=e($order['birth_date'])?></dd><dt>Alamat</dt><dd><?=e($order['address'])?></dd><dt>LinkedIn</dt><dd><?=e($order['linkedin'])?></dd></dl></div>
<div class="detail-section"><h3>Informasi Pesanan</h3><p>Template: <?=e($order['template_name'])?> | Bahasa: <?=e($order['cv_language'])?> | Jenis: <?=e($order['cv_type'])?></p><p>Harga template: Rp <?=number_format((float)$order['template_price'],0,',','.')?> | Layanan tambahan: Rp <?=number_format((float)$order['service_price'],0,',','.')?> | Diskon: Rp <?=number_format((float)$order['discount_amount'],0,',','.')?></p><p>Catatan pelanggan: <?=nl2br(e($order['notes']))?></p></div>
<div class="detail-section"><h3>Pendidikan</h3><?php foreach($education as$r):?><p><strong><?=e($r['institution'])?></strong><br><?=e($r['major'])?> (<?=e($r['year_start'])?>–<?=e($r['year_end'])?>)</p><?php endforeach;if(!$education):?><p>-</p><?php endif;?></div>
<div class="detail-section"><h3>Pengalaman Kerja</h3><?php foreach($work as$r):?><p><strong><?=e($r['position'])?> — <?=e($r['company'])?></strong><br><?=e($r['year_start'])?>–<?=e($r['year_end'])?><br><?=nl2br(e($r['description']))?></p><?php endforeach;if(!$work):?><p>-</p><?php endif;?></div>
<div class="detail-section"><h3>Keahlian</h3><p><strong>Hard Skills:</strong> <?=e($skill['hard_skills']??'-')?></p><p><strong>Soft Skills:</strong> <?=e($skill['soft_skills']??'-')?></p><p><strong>Bahasa:</strong> <?=e($skill['languages']??'-')?></p><p><strong>Sertifikat:</strong> <?=e($skill['certificates']??'-')?></p></div>
<div class="detail-section"><h3>Dokumen Pelanggan</h3><?php foreach(['photo_file'=>'Foto','old_cv_file'=>'CV Lama','supporting_file'=>'Dokumen Pendukung'] as$key=>$label):if(!empty($order[$key])):?><p><?=$label?>: <a href="download.php?order=<?= (int)$id ?>&file=<?=e($key)?>" target="_blank">Unduh / Lihat</a></p><?php endif;endforeach;?></div>
</section></div><aside>
<section class="panel"><div class="panel-head"><h2>Verifikasi Pembayaran</h2><?php if($payment):?><span class="status status-<?=str_replace(' ','',$payment['status'])?>"><?=e($payment['status'])?></span><?php endif;?></div>
<?php if($payment):?>
<p>Total: <strong>Rp <?=number_format((float)$payment['total_amount'],0,',','.')?></strong></p>
<p>Metode: <?=e($payment['payment_method'])?><?php if($payment['payment_date']):?> · Pembayaran dilaporkan <?=e($payment['payment_date'])?><?php endif;?></p>
<?php if($payment['proof_file']):?><a href="payment-proof.php?id=<?= (int)$payment['id']?>" target="_blank" rel="noopener"><img class="admin-proof-preview" src="payment-proof.php?id=<?= (int)$payment['id']?>" alt="Bukti pembayaran pelanggan"></a><p><a href="payment-proof.php?id=<?= (int)$payment['id']?>&download=1">Unduh bukti pembayaran</a></p><?php else:?><p>Belum ada bukti pembayaran.</p><?php endif;?>
<?php if($payment['status']==='Waiting Verification'):?>
<form method="post" style="margin-top:12px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="payment_review"><div class="field"><label>Catatan penolakan (wajib saat menolak)</label><textarea name="payment_note" maxlength="3000"></textarea></div><div class="actions" style="margin-top:10px"><button class="btn" name="decision" value="approve">Setujui Pembayaran</button><button class="btn btn-danger" name="decision" value="reject">Tolak</button></div></form>
<?php elseif($payment['status']==='Rejected'&&$payment['admin_note']):?><p class="alert alert-error">Catatan penolakan: <?=nl2br(e($payment['admin_note']))?></p><?php endif;?>
<?php else:?><p>Informasi pembayaran belum tersedia.</p><?php endif;?>
</section>
<section class="panel" style="margin-top:16px"><h2>Edit Data Pelanggan</h2><form method="post" style="margin-top:14px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="customer"><div class="field"><label>Nama</label><input name="full_name" value="<?=e($order['full_name'])?>" required></div><div class="field" style="margin-top:10px"><label>WhatsApp</label><input name="whatsapp" value="<?=e($order['whatsapp'])?>" required></div><div class="field" style="margin-top:10px"><label>Email</label><input name="email" type="email" value="<?=e($order['email'])?>" required></div><div class="field" style="margin-top:10px"><label>Alamat</label><textarea name="address"><?=e($order['address'])?></textarea></div><button class="btn" style="margin-top:12px">Simpan Data</button></form></section>
<section class="panel" style="margin-top:16px"><h2>Edit Pesanan</h2><form method="post" style="margin-top:14px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="update"><div class="field"><label>Status</label><select name="status"><?php foreach(['New Order','Paid','Processing','Revision','Completed'] as$s):?><option value="<?=e($s)?>" <?= $order['status']===$s?'selected':''?>><?=e($s)?></option><?php endforeach;?></select></div><div class="field" style="margin-top:12px"><label>Catatan admin</label><textarea name="admin_note"><?=e($order['admin_note'])?></textarea></div><button class="btn" style="margin-top:12px">Simpan Status</button></form></section>
<section class="panel" style="margin-top:16px"><h2>Upload Hasil CV</h2><form method="post" enctype="multipart/form-data" style="margin-top:14px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="result"><div class="field"><input type="file" name="cv_result" accept=".pdf,application/pdf" required></div><button class="btn" style="margin-top:12px">Upload Hasil PDF</button></form><?php foreach($cvFiles as$f):?><p><a href="download.php?order=<?= (int)$id ?>&result=<?= (int)$f['id']?>">Hasil <?=date('d/m/Y',strtotime($f['created_at']))?></a></p><?php endforeach;?></section>
<section class="panel" style="margin-top:16px"><h2>Upload Revisi</h2><form method="post" enctype="multipart/form-data" style="margin-top:14px"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="revision"><div class="field"><label>File PDF</label><input type="file" name="revision_file" accept=".pdf,application/pdf" required></div><div class="field" style="margin-top:10px"><label>Catatan revisi</label><textarea name="revision_note"></textarea></div><button class="btn" style="margin-top:12px">Upload Revisi</button></form><?php foreach($revisions as$r):?><p><a href="download.php?order=<?= (int)$id ?>&revision=<?= (int)$r['id']?>">Revisi <?=date('d/m/Y',strtotime($r['created_at']))?></a></p><?php endforeach;?></section>
</aside></div>
<?php include __DIR__.'/footer.php'; ?>
