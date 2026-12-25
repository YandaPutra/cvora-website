<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
require_once __DIR__.'/../config/payment.php';
require_admin();

$pdo=db();
$message='';
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
  try{
    csrf_verify();
    $action=(string)($_POST['action']??'');
    $settings=payment_settings($pdo);

    if($action==='save'){
      $merchant=clean((string)($_POST['merchant_name']??''),150);
      $instructions=clean((string)($_POST['instructions']??''),3000);
      $active=($_POST['is_active']??'0')==='1'?1:0;
      $newFile=upload_file($_FILES['qris']??[],payment_storage('qris'),['image/jpeg','image/png','image/webp'],5*1024*1024);
      $qrisFile=$newFile?:$settings['qris_file'];
      if($active&&empty($qrisFile)){
        throw new RuntimeException('Upload QRIS terlebih dahulu sebelum mengaktifkan pembayaran.');
      }
      if($active&&!is_file(payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$qrisFile))){
        throw new RuntimeException('File QRIS tidak ditemukan. Silakan upload ulang.');
      }
      $stmt=$pdo->prepare("INSERT INTO payment_settings(id,qris_file,merchant_name,instructions,is_active) VALUES(1,?,?,?,?) ON DUPLICATE KEY UPDATE qris_file=VALUES(qris_file),merchant_name=VALUES(merchant_name),instructions=VALUES(instructions),is_active=VALUES(is_active)");
      $stmt->execute([$qrisFile,$merchant,$instructions,$active]);
      if($newFile&&$settings['qris_file']&&$settings['qris_file']!==$newFile){
        $oldPath=payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$settings['qris_file']);
        if(is_file($oldPath)) unlink($oldPath);
      }
      $message='Pengaturan pembayaran berhasil disimpan.';
    }elseif($action==='delete_qris'){
      $stmt=$pdo->prepare("UPDATE payment_settings SET qris_file=NULL,is_active=0 WHERE id=1");
      $stmt->execute();
      if(!empty($settings['qris_file'])){
        $oldPath=payment_storage('qris').DIRECTORY_SEPARATOR.basename((string)$settings['qris_file']);
        if(is_file($oldPath)) unlink($oldPath);
      }
      $message='QRIS dihapus dan pembayaran QRIS dinonaktifkan.';
    }else{
      throw new RuntimeException('Aksi tidak dikenali.');
    }
  }catch(Throwable $e){
    $error=$e->getMessage();
  }
}

$settings=payment_settings($pdo);
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<section class="panel">
  <div class="panel-head"><h2>Pengaturan Pembayaran QRIS</h2></div>
  <p>Upload QRIS resmi milik Anda. QRIS hanya ditampilkan pada halaman pembayaran ketika statusnya Aktif.</p>
  <?php if(!empty($settings['qris_file'])):?>
    <div style="max-width:320px;margin:18px 0"><img src="../qris-image.php?preview=admin" alt="QRIS merchant" style="width:100%;height:auto;border:1px solid #e5eaf0;border-radius:10px;padding:10px;background:#fff"></div>
  <?php else:?>
    <div class="alert">Belum ada gambar QRIS. Pembayaran QRIS belum tersedia untuk pelanggan.</div>
  <?php endif;?>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="save">
    <div class="form-grid">
      <div class="field"><label for="qris">Gambar QRIS resmi (JPG/PNG/WebP, maks. 5 MB)</label><input id="qris" type="file" name="qris" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
      <div class="field"><label for="merchant">Nama merchant (opsional)</label><input id="merchant" name="merchant_name" value="<?=e($settings['merchant_name'])?>" maxlength="150"></div>
      <div class="field"><label for="active">Status pembayaran</label><select id="active" name="is_active"><option value="1" <?=!empty($settings['is_active'])?'selected':''?>>Aktif</option><option value="0" <?=empty($settings['is_active'])?'selected':''?>>Nonaktif</option></select></div>
      <div class="field full"><label for="instructions">Instruksi pembayaran</label><textarea id="instructions" name="instructions" maxlength="3000"><?=e($settings['instructions'])?></textarea></div>
    </div>
    <button class="btn" style="margin-top:14px">Simpan Pengaturan</button>
  </form>
  <?php if(!empty($settings['qris_file'])):?>
  <form method="post" style="margin-top:12px" data-confirm-i18n="admin.deleteQrisConfirm">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="delete_qris">
    <button class="btn btn-danger">Hapus QRIS</button>
  </form>
  <?php endif;?>
</section>
<?php include __DIR__.'/footer.php'; ?>
