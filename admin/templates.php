<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
require_admin();

$pdo=db();
$message='';
$error='';
$newPageUpload=null;
$pageUploadToDelete=null;
$templatePageUploadsToDelete=[];
$priceValue=static function(mixed $value): string {
  $price=trim((string)$value);
  if(!preg_match('/^\d{1,10}$/',$price)){
    throw new RuntimeException('Masukkan harga template berupa angka Rupiah yang valid.');
  }
  return $price;
};

function remove_template_preview_upload(?string $storedPath): void
{
  if(!$storedPath||!str_starts_with($storedPath,'template-previews/')) return;
  $filename=substr($storedPath,strlen('template-previews/'));
  if(!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/i',$filename)) return;
  $path=__DIR__.'/../uploads/template-previews/'.$filename;
  if(is_file($path)&&!unlink($path)) error_log('Unable to remove template preview image: '.$path);
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  try{
    csrf_verify();
    $action=(string)($_POST['action']??'');

    if($action==='add'||$action==='edit'){
      $name=clean((string)($_POST['name']??''),150);
      $category=clean((string)($_POST['category']??''),100);
      $description=clean((string)($_POST['description']??''),3000);
      $price=$priceValue($_POST['price']??'');
      $active=isset($_POST['is_active'])&&(string)$_POST['is_active']==='1'?1:0;
      $sortOrder=filter_var($_POST['sort_order']??0,FILTER_VALIDATE_INT);
      if($name===''||$category===''||$sortOrder===false){
        throw new RuntimeException('Nama, kategori, dan urutan template harus valid.');
      }

      $preview=upload_file($_FILES['preview']??[],__DIR__.'/../assets/images',['image/jpeg','image/png','image/webp'],3*1024*1024);
      if($action==='add'){
        $stmt=$pdo->prepare("INSERT INTO templates(name,category,preview_image,description,price,is_active,sort_order) VALUES(?,?,?,?,?,?,?)");
        $stmt->execute([$name,$category,$preview,$description,$price,$active,$sortOrder]);
        $message='Template berhasil ditambahkan.';
      }else{
        $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
        if(!$id||$id<1) throw new RuntimeException('Template tidak valid.');
        if($preview){
          $stmt=$pdo->prepare("UPDATE templates SET name=?,category=?,preview_image=?,description=?,price=?,is_active=?,sort_order=? WHERE id=?");
          $stmt->execute([$name,$category,$preview,$description,$price,$active,$sortOrder,$id]);
        }else{
          $stmt=$pdo->prepare("UPDATE templates SET name=?,category=?,description=?,price=?,is_active=?,sort_order=? WHERE id=?");
          $stmt->execute([$name,$category,$description,$price,$active,$sortOrder,$id]);
        }
        $message='Template berhasil diperbarui.';
      }
    }elseif($action==='preview_page_add'){
      $templateId=filter_var($_POST['template_id']??null,FILTER_VALIDATE_INT);
      $pageOrder=filter_var($_POST['page_order']??null,FILTER_VALIDATE_INT);
      if($templateId===false||$templateId<1||$pageOrder===false||$pageOrder<1){
        throw new RuntimeException('Template dan urutan halaman harus valid.');
      }
      $templateStmt=$pdo->prepare('SELECT id FROM templates WHERE id=?');
      $templateStmt->execute([$templateId]);
      if(!$templateStmt->fetchColumn()) throw new RuntimeException('Template tidak ditemukan.');
      $uploaded=upload_file($_FILES['page_image']??[],__DIR__.'/../uploads/template-previews',
        ['image/jpeg','image/png','image/webp'],3*1024*1024);
      if(!$uploaded) throw new RuntimeException('Pilih gambar halaman preview terlebih dahulu.');
      $newPageUpload='template-previews/'.$uploaded;
      $stmt=$pdo->prepare('INSERT INTO template_preview_pages(template_id,image_file,page_order,is_active) VALUES(?,?,?,1)');
      $stmt->execute([$templateId,$newPageUpload,$pageOrder]);
      $newPageUpload=null;
      $message='Halaman preview berhasil ditambahkan.';
    }elseif($action==='preview_page_edit'){
      $id=filter_var($_POST['page_id']??null,FILTER_VALIDATE_INT);
      $pageOrder=filter_var($_POST['page_order']??null,FILTER_VALIDATE_INT);
      $active=(string)($_POST['is_active']??'');
      if($id===false||$id<1||$pageOrder===false||$pageOrder<1||!in_array($active,['0','1'],true)){
        throw new RuntimeException('Data halaman preview tidak valid.');
      }
      $pageStmt=$pdo->prepare('SELECT * FROM template_preview_pages WHERE id=?');
      $pageStmt->execute([$id]);
      $page=$pageStmt->fetch();
      if(!$page) throw new RuntimeException('Halaman preview tidak ditemukan.');
      $uploaded=upload_file($_FILES['page_image']??[],__DIR__.'/../uploads/template-previews',
        ['image/jpeg','image/png','image/webp'],3*1024*1024);
      if($uploaded) $newPageUpload='template-previews/'.$uploaded;
      $imageFile=$newPageUpload??$page['image_file'];
      $stmt=$pdo->prepare('UPDATE template_preview_pages SET image_file=?,page_order=?,is_active=? WHERE id=?');
      $stmt->execute([$imageFile,$pageOrder,(int)$active,$id]);
      if($newPageUpload) $pageUploadToDelete=$page['image_file'];
      $message='Halaman preview berhasil diperbarui.';
      remove_template_preview_upload($pageUploadToDelete);
      $pageUploadToDelete=null;
      $newPageUpload=null;
    }elseif($action==='preview_page_delete'){
      $id=filter_var($_POST['page_id']??null,FILTER_VALIDATE_INT);
      if($id===false||$id<1) throw new RuntimeException('Halaman preview tidak valid.');
      $pageStmt=$pdo->prepare('SELECT image_file FROM template_preview_pages WHERE id=?');
      $pageStmt->execute([$id]);
      $pageUploadToDelete=$pageStmt->fetchColumn();
      if($pageUploadToDelete===false) throw new RuntimeException('Halaman preview tidak ditemukan.');
      $delete=$pdo->prepare('DELETE FROM template_preview_pages WHERE id=?');
      $delete->execute([$id]);
      remove_template_preview_upload($pageUploadToDelete);
      $pageUploadToDelete=null;
    }elseif($action==='delete'){
      $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
      if(!$id||$id<1) throw new RuntimeException('Template tidak valid.');
      $pageFiles=$pdo->prepare('SELECT image_file FROM template_preview_pages WHERE template_id=?');
      $pageFiles->execute([$id]);
      $templatePageUploadsToDelete=$pageFiles->fetchAll(PDO::FETCH_COLUMN);
      $stmt=$pdo->prepare("DELETE FROM templates WHERE id=?");
      $stmt->execute([$id]);
      foreach($templatePageUploadsToDelete as$pageFile) remove_template_preview_upload($pageFile);
      $templatePageUploadsToDelete=[];
      $message='Template berhasil dihapus.';
    }else{
      throw new RuntimeException('Aksi tidak dikenali.');
    }
  }catch(Throwable $e){
    if($newPageUpload) remove_template_preview_upload($newPageUpload);
    $error=$e->getMessage();
  }
}

$rows=$pdo->query("SELECT * FROM templates ORDER BY sort_order ASC,id ASC")->fetchAll();
$previewPages=$pdo->query('SELECT * FROM template_preview_pages ORDER BY template_id,page_order,id')->fetchAll();
$previewPagesByTemplate=[];
foreach($previewPages as$page){
  $previewPagesByTemplate[(int)$page['template_id']][]=$page;
}
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?>
<section class="panel">
  <div class="panel-head"><h2>Manajemen Template</h2></div>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
    <input type="hidden" name="action" value="add">
    <div class="form-grid">
      <div class="field"><label for="new-name">Nama Template</label><input id="new-name" name="name" maxlength="150" required></div>
      <div class="field"><label for="new-category">Kategori Template</label><input id="new-category" name="category" maxlength="100" required></div>
      <div class="field"><label for="new-preview">Gambar preview (JPG/PNG/WebP, maks 3 MB)</label><input id="new-preview" type="file" name="preview" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
      <div class="field"><label for="new-price">Harga Template (Rp)</label><input id="new-price" name="price" type="number" min="0" max="9999999999" step="1" required></div>
      <div class="field"><label for="new-sort">Urutan</label><input id="new-sort" name="sort_order" type="number" value="0" step="1" required></div>
      <div class="field"><label for="new-active">Status</label><select id="new-active" name="is_active"><option value="1" selected>Aktif</option><option value="0">Nonaktif</option></select></div>
      <div class="field full"><label for="new-description">Deskripsi template</label><textarea id="new-description" name="description" maxlength="3000"></textarea></div>
    </div>
    <button class="btn" style="margin-top:14px">Tambah Template</button>
  </form>
</section>
<section class="panel" style="margin-top:16px">
  <div class="table-wrap">
    <table><thead><tr><th>Nama / Kategori</th><th>Harga</th><th>Urutan</th><th>Status</th><th>Edit / Hapus</th></tr></thead><tbody>
    <?php foreach($rows as $r):?>
    <tr>
      <td><strong><?=e($r['name'])?></strong><br><?=e($r['category'])?></td>
      <td>Rp <?=number_format((float)$r['price'],0,',','.')?></td>
      <td><?= (int)$r['sort_order']?></td>
      <td><span class="status"><?= $r['is_active']?'Aktif':'Nonaktif'?></span></td>
      <td>
        <details>
          <summary class="btn btn-outline btn-sm">Edit</summary>
          <form method="post" enctype="multipart/form-data" style="margin-top:10px;min-width:280px">
            <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="<?= (int)$r['id']?>">
            <div class="field"><label>Nama Template</label><input name="name" value="<?=e($r['name'])?>" maxlength="150" required></div>
            <div class="field" style="margin-top:8px"><label>Kategori Template</label><input name="category" value="<?=e($r['category'])?>" maxlength="100" required></div>
            <div class="field" style="margin-top:8px"><label>Gambar preview baru</label><input type="file" name="preview" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
            <div class="field" style="margin-top:8px"><label>Deskripsi template</label><textarea name="description" maxlength="3000"><?=e($r['description']??'')?></textarea></div>
            <div class="field" style="margin-top:8px"><label>Harga Template (Rp)</label><input name="price" type="number" min="0" max="9999999999" step="1" value="<?=e((string)(int)$r['price'])?>" required></div>
            <div class="field" style="margin-top:8px"><label>Urutan</label><input name="sort_order" type="number" step="1" value="<?= (int)$r['sort_order']?>" required></div>
            <div class="field" style="margin-top:8px"><label>Status</label><select name="is_active"><option value="1" <?=$r['is_active']?'selected':''?>>Aktif</option><option value="0" <?=!$r['is_active']?'selected':''?>>Nonaktif</option></select></div>
            <button class="btn btn-sm" style="margin-top:10px">Simpan Perubahan</button>
          </form>
        </details>
        <form method="post" style="margin-top:8px" data-confirm-i18n="admin.deleteTemplateConfirm">
          <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$r['id']?>">
          <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach;?>
    <?php if(!$rows):?><tr><td colspan="5">Belum ada template.</td></tr><?php endif;?>
    </tbody></table>
  </div>
</section>
<section class="panel template-preview-management" style="margin-top:16px">
  <div class="panel-head"><h2>Halaman Preview CV</h2></div>
  <p class="template-preview-help">Tambahkan halaman CV tambahan untuk popup preview. Gambar utama template selalu ditampilkan pertama; halaman aktif diurutkan setelahnya.</p>
  <?php foreach($rows as$template):
    $templatePages=$previewPagesByTemplate[(int)$template['id']]??[];
    $nextPageOrder=1;
    foreach($templatePages as$page) $nextPageOrder=max($nextPageOrder,(int)$page['page_order']+1);
  ?>
  <details class="template-preview-group">
    <summary class="btn btn-outline btn-sm"><?=e($template['name'])?> · <?=count($templatePages)?> <span data-i18n="admin.extraPages">halaman tambahan</span></summary>
    <form method="post" enctype="multipart/form-data" class="template-preview-add">
      <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
      <input type="hidden" name="action" value="preview_page_add">
      <input type="hidden" name="template_id" value="<?=(int)$template['id']?>">
      <div class="form-grid">
        <div class="field"><label>Unggah halaman CV (JPG/PNG/WebP, maks 3 MB)</label><input type="file" name="page_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required></div>
        <div class="field"><label>Urutan halaman tambahan</label><input type="number" name="page_order" min="1" step="1" value="<?=$nextPageOrder?>" required></div>
      </div>
      <button class="btn btn-sm" style="margin-top:10px">Tambah Halaman Preview</button>
    </form>
    <?php if($templatePages):?><div class="template-preview-pages">
      <?php foreach($templatePages as$page):?>
      <article class="template-preview-page">
        <img src="../uploads/<?=e($page['image_file'])?>" alt="<?=e($template['name'])?> — <?=e((string)$page['page_order'])?>" loading="lazy">
        <div class="template-preview-page-info"><strong>Halaman tambahan <?= (int)$page['page_order']?></strong><span class="status"><?= $page['is_active']?'Aktif':'Nonaktif'?></span></div>
        <form method="post" enctype="multipart/form-data" class="template-preview-page-edit">
          <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
          <input type="hidden" name="action" value="preview_page_edit">
          <input type="hidden" name="page_id" value="<?=(int)$page['id']?>">
          <div class="field"><label>Ganti gambar (opsional)</label><input type="file" name="page_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
          <div class="form-grid">
            <div class="field"><label>Urutan halaman</label><input type="number" name="page_order" min="1" step="1" value="<?=(int)$page['page_order']?>" required></div>
            <div class="field"><label>Status</label><select name="is_active"><option value="1" <?=$page['is_active']?'selected':''?>>Aktif</option><option value="0" <?=!$page['is_active']?'selected':''?>>Nonaktif</option></select></div>
          </div>
          <button class="btn btn-outline btn-sm">Simpan Halaman</button>
        </form>
        <form method="post" data-confirm-i18n="admin.deletePreviewPageConfirm">
          <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
          <input type="hidden" name="action" value="preview_page_delete">
          <input type="hidden" name="page_id" value="<?=(int)$page['id']?>">
          <button class="btn btn-danger btn-sm">Hapus Halaman</button>
        </form>
      </article>
      <?php endforeach;?>
    </div><?php else:?><p class="template-preview-help">Belum ada halaman tambahan.</p><?php endif;?>
  </details>
  <?php endforeach;?>
</section>
<?php include __DIR__.'/footer.php'; ?>
