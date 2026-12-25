<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
require_admin();

$pdo=db();
$message='';
$error='';
$newUpload=null;
$oldPreviewToDelete=null;

function remove_hero_showcase_upload(?string $storedPath): void
{
  if(!$storedPath||!str_starts_with($storedPath,'hero-showcases/')) return;
  $filename=substr($storedPath,strlen('hero-showcases/'));
  if(!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/i',$filename)) return;
  $path=__DIR__.'/../uploads/hero-showcases/'.$filename;
  if(is_file($path)&&!unlink($path)) error_log('Unable to remove hero showcase image: '.$path);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  try{
    csrf_verify();
    $action=(string)($_POST['action']??'');

    if($action==='settings'){
      $maxItems=filter_var($_POST['max_items']??null,FILTER_VALIDATE_INT);
      $enabled=(string)($_POST['is_enabled']??'');
      if($maxItems===false||$maxItems<1||$maxItems>6||!in_array($enabled,['0','1'],true)){
        throw new RuntimeException('Pengaturan showcase tidak valid.');
      }
      $stmt=$pdo->prepare('UPDATE hero_showcase_settings SET max_items=?,is_enabled=? WHERE id=1');
      $stmt->execute([$maxItems,(int)$enabled]);
      $message='Pengaturan showcase berhasil disimpan.';
    }elseif($action==='add'||$action==='edit'){
      $templateId=filter_var($_POST['template_id']??null,FILTER_VALIDATE_INT);
      $sortOrder=filter_var($_POST['sort_order']??null,FILTER_VALIDATE_INT);
      $active=(string)($_POST['is_active']??'');
      $featured=(string)($_POST['is_featured']??'');
      $title=clean((string)($_POST['title']??''),150);
      $description=clean((string)($_POST['description']??''),500);
      if($templateId===false||$templateId<1||$sortOrder===false||$sortOrder<0||$title===''||
        !in_array($active,['0','1'],true)||!in_array($featured,['0','1'],true)){
        throw new RuntimeException('Isi template, judul, urutan, dan status dengan benar.');
      }
      $templateStmt=$pdo->prepare('SELECT id FROM templates WHERE id=?');
      $templateStmt->execute([$templateId]);
      if(!$templateStmt->fetchColumn()) throw new RuntimeException('Template yang dipilih tidak ditemukan.');

      $existing=null;
      if($action==='edit'){
        $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
        if($id===false||$id<1) throw new RuntimeException('Showcase tidak valid.');
        $existingStmt=$pdo->prepare('SELECT * FROM hero_showcases WHERE id=?');
        $existingStmt->execute([$id]);
        $existing=$existingStmt->fetch();
        if(!$existing) throw new RuntimeException('Showcase tidak ditemukan.');
      }

      $uploaded=upload_file($_FILES['preview']??[],__DIR__.'/../uploads/hero-showcases',
        ['image/jpeg','image/png','image/webp'],3*1024*1024);
      if($uploaded) $newUpload='hero-showcases/'.$uploaded;
      $previewPath=$newUpload??($existing['preview_image']??null);

      $pdo->beginTransaction();
      if($featured==='1') $pdo->exec('UPDATE hero_showcases SET is_featured=0');
      if($action==='add'){
        $stmt=$pdo->prepare('INSERT INTO hero_showcases(template_id,preview_image,title,description,sort_order,is_active,is_featured) VALUES(?,?,?,?,?,?,?)');
        $stmt->execute([$templateId,$previewPath,$title,$description,$sortOrder,(int)$active,(int)$featured]);
        $message='CV showcase berhasil ditambahkan.';
      }else{
        $stmt=$pdo->prepare('UPDATE hero_showcases SET template_id=?,preview_image=?,title=?,description=?,sort_order=?,is_active=?,is_featured=? WHERE id=?');
        $stmt->execute([$templateId,$previewPath,$title,$description,$sortOrder,(int)$active,(int)$featured,(int)$id]);
        if($newUpload) $oldPreviewToDelete=$existing['preview_image'];
        $message='CV showcase berhasil diperbarui.';
      }
      $pdo->commit();
      if($oldPreviewToDelete) remove_hero_showcase_upload($oldPreviewToDelete);
      $newUpload=null;
    }elseif($action==='delete'){
      $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
      if($id===false||$id<1) throw new RuntimeException('Showcase tidak valid.');
      $stmt=$pdo->prepare('SELECT preview_image FROM hero_showcases WHERE id=?');
      $stmt->execute([$id]);
      $oldPreviewToDelete=$stmt->fetchColumn();
      if($oldPreviewToDelete===false) throw new RuntimeException('Showcase tidak ditemukan.');
      $delete=$pdo->prepare('DELETE FROM hero_showcases WHERE id=?');
      $delete->execute([$id]);
      remove_hero_showcase_upload($oldPreviewToDelete);
      $oldPreviewToDelete=null;
      $message='CV showcase berhasil dihapus.';
    }else{
      throw new RuntimeException('Aksi tidak dikenali.');
    }
  }catch(Throwable $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    if($newUpload) remove_hero_showcase_upload($newUpload);
    $error=$e->getMessage();
  }
}

$settings=$pdo->query('SELECT max_items,is_enabled FROM hero_showcase_settings WHERE id=1')->fetch()
  ?:['max_items'=>3,'is_enabled'=>1];
$templates=$pdo->query('SELECT id,name,preview_image,is_active FROM templates ORDER BY is_active DESC,sort_order,id')->fetchAll();
$showcases=$pdo->query('SELECT h.*,t.name AS template_name,t.preview_image AS template_preview FROM hero_showcases h JOIN templates t ON t.id=h.template_id ORDER BY h.is_featured DESC,h.sort_order,h.id')->fetchAll();
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<section class="panel">
  <div class="panel-head"><h2>Pengaturan Hero Showcase</h2></div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="settings">
    <div class="form-grid">
      <div class="field"><label for="hero-max-items">Maksimal CV yang ditampilkan</label><select id="hero-max-items" name="max_items"><?php for($count=1;$count<=6;$count++):?><option value="<?=$count?>" <?=$count===(int)$settings['max_items']?'selected':''?>><?=$count?></option><?php endfor;?></select></div>
      <div class="field"><label for="hero-enabled">Tampilan Hero Showcase</label><select id="hero-enabled" name="is_enabled"><option value="1" <?=$settings['is_enabled']?'selected':''?>>Aktif</option><option value="0" <?=!$settings['is_enabled']?'selected':''?>>Nonaktif</option></select></div>
    </div>
    <button class="btn" style="margin-top:14px">Simpan Pengaturan</button>
  </form>
</section>

<section class="panel" style="margin-top:16px">
  <div class="panel-head"><h2>Tambah CV Showcase</h2></div>
  <p class="showcase-help">Jika gambar preview tidak diunggah, Hero menggunakan gambar dari template yang dipilih. Format JPG, PNG, atau WebP, maksimal 3 MB.</p>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="field"><label for="showcase-template">Template CV</label><select id="showcase-template" name="template_id" required><option value="">Pilih template</option><?php foreach($templates as$template):?><option value="<?=(int)$template['id']?>"><?=e($template['name'])?><?=$template['is_active']?'':' — Nonaktif'?></option><?php endforeach;?></select></div>
      <div class="field"><label for="showcase-title">Judul CV Showcase</label><input id="showcase-title" name="title" maxlength="150" required></div>
      <div class="field"><label for="showcase-preview">Gambar preview (JPG/PNG/WebP, maks 3 MB)</label><input id="showcase-preview" type="file" name="preview" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
      <div class="field"><label for="showcase-sort">Urutan tampilan</label><input id="showcase-sort" type="number" name="sort_order" min="0" step="1" value="0" required></div>
      <div class="field"><label for="showcase-active">Status</label><select id="showcase-active" name="is_active"><option value="1" selected>Aktif</option><option value="0">Nonaktif</option></select></div>
      <div class="field"><label for="showcase-featured">CV utama</label><select id="showcase-featured" name="is_featured"><option value="0" selected>Tidak</option><option value="1">Ya</option></select></div>
      <div class="field full"><label for="showcase-description">Deskripsi singkat</label><textarea id="showcase-description" name="description" maxlength="500"></textarea></div>
    </div>
    <button class="btn" style="margin-top:14px">Tambah CV Showcase</button>
  </form>
</section>

<section class="panel" style="margin-top:16px">
  <div class="panel-head"><h2>CV Showcase</h2></div>
  <?php if($showcases):?><div class="hero-showcase-admin-grid">
    <?php foreach($showcases as$showcase):
      $image=$showcase['preview_image']?'../uploads/'.e($showcase['preview_image']):'../assets/images/'.e($showcase['template_preview']?:'template-modern.svg');
    ?>
    <article class="hero-showcase-admin-card">
      <img class="hero-showcase-admin-preview" src="<?=$image?>" alt="<?=e($showcase['title'])?>" loading="lazy">
      <div class="hero-showcase-admin-content">
        <div class="hero-showcase-admin-title"><h3><?=e($showcase['title'])?></h3><?php if($showcase['is_featured']):?><span class="status">CV utama</span><?php endif;?></div>
        <p><?=e($showcase['description'])?></p>
        <small><?=e($showcase['template_name'])?> · <span><?= $showcase['is_active']?'Aktif':'Nonaktif'?></span> · <?= (int)$showcase['sort_order']?></small>
        <details class="hero-showcase-edit">
          <summary class="btn btn-outline btn-sm">Edit Showcase</summary>
          <form method="post" enctype="multipart/form-data" style="margin-top:12px">
            <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?=(int)$showcase['id']?>">
            <div class="field"><label>Template CV</label><select name="template_id" required><?php foreach($templates as$template):?><option value="<?=(int)$template['id']?>" <?=(int)$showcase['template_id']===(int)$template['id']?'selected':''?>><?=e($template['name'])?><?=$template['is_active']?'':' — Nonaktif'?></option><?php endforeach;?></select></div>
            <div class="field"><label>Judul CV Showcase</label><input name="title" value="<?=e($showcase['title'])?>" maxlength="150" required></div>
            <div class="field"><label>Ganti gambar preview (opsional)</label><input type="file" name="preview" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
            <div class="field"><label>Deskripsi singkat</label><textarea name="description" maxlength="500"><?=e($showcase['description'])?></textarea></div>
            <div class="field"><label>Urutan tampilan</label><input type="number" name="sort_order" min="0" step="1" value="<?=(int)$showcase['sort_order']?>" required></div>
            <div class="field"><label>Status</label><select name="is_active"><option value="1" <?=$showcase['is_active']?'selected':''?>>Aktif</option><option value="0" <?=!$showcase['is_active']?'selected':''?>>Nonaktif</option></select></div>
            <div class="field"><label>CV utama</label><select name="is_featured"><option value="0" <?=!$showcase['is_featured']?'selected':''?>>Tidak</option><option value="1" <?=$showcase['is_featured']?'selected':''?>>Ya</option></select></div>
            <button class="btn btn-sm" style="margin-top:10px">Simpan Perubahan</button>
          </form>
        </details>
        <form method="post" class="hero-showcase-delete" data-confirm-i18n="admin.deleteShowcaseConfirm">
          <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?=(int)$showcase['id']?>">
          <button class="btn btn-danger btn-sm">Hapus Showcase</button>
        </form>
      </div>
    </article>
    <?php endforeach;?>
  </div><?php else:?><p>Belum ada CV showcase. Tambahkan template untuk ditampilkan pada Hero halaman utama.</p><?php endif;?>
</section>
<?php include __DIR__.'/footer.php'; ?>
