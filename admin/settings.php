<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';require_admin();
$pdo=db();$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_verify();
  foreach(($_POST['service']??[]) as$id=>$values){
    $stmt=$pdo->prepare("UPDATE services SET name=?,description=?,price=?,is_active=? WHERE id=?");
    $stmt->execute([clean((string)$values['name'],150),clean((string)$values['description'],2000),(float)$values['price'],isset($values['active'])?1:0,(int)$id]);
  }
  $message='Pengaturan harga diperbarui.';
}
$rows=$pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><h2>Pengaturan Harga Layanan</h2></div><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><?php foreach($rows as$r):?><div class="detail-section"><h3>Layanan <?= (int)$r['id']?></h3><div class="form-grid"><div class="field"><label>Nama layanan</label><input name="service[<?= (int)$r['id']?>][name]" value="<?=e($r['name'])?>" required></div><div class="field"><label>Harga (Rp)</label><input name="service[<?= (int)$r['id']?>][price]" type="number" min="0" step="1000" value="<?=e($r['price'])?>" required></div><div class="field full"><label>Deskripsi</label><textarea name="service[<?= (int)$r['id']?>][description]"><?=e($r['description'])?></textarea></div><div class="field full"><label><input type="checkbox" name="service[<?= (int)$r['id']?>][active]" <?= $r['is_active']?'checked':''?>> Layanan aktif</label></div></div></div><?php endforeach;?><button class="btn">Simpan Pengaturan</button></form></section>
<?php include __DIR__.'/footer.php'; ?>
