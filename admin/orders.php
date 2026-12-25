<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';require_admin();
$pdo=db();
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_verify();
  if(($_POST['action']??'')==='delete'){
    $id=(int)($_POST['id']??0);$stmt=$pdo->prepare("DELETE FROM orders WHERE id=?");$stmt->execute([$id]);$message='Pesanan berhasil dihapus.';
  }
  if(($_POST['action']??'')==='download'){
    $exportLanguage=($_POST['interface_language']??'id')==='en'?'en':'id';
    $headers=$exportLanguage==='en'
      ?['Order ID','Customer Name','WhatsApp','CV Type','CV Language','Template Price (Rp)','Total Payment (Rp)','Payment Status','Date','Order Status']
      :['ID Order','Nama Pelanggan','WhatsApp','Jenis CV','Bahasa','Harga Template (Rp)','Total Pembayaran (Rp)','Status Pembayaran','Tanggal','Status Pesanan'];
    $statusLabels=$exportLanguage==='en'
      ?['New Order'=>'Order Received','Unpaid'=>'Awaiting Payment','Waiting Verification'=>'Awaiting Verification','Paid'=>'Paid','Rejected'=>'Rejected','Processing'=>'Processing','Revision'=>'Revision Required','Completed'=>'Completed']
      :['New Order'=>'Pesanan Diterima','Unpaid'=>'Menunggu Pembayaran','Waiting Verification'=>'Menunggu Verifikasi','Paid'=>'Lunas','Rejected'=>'Ditolak','Processing'=>'Sedang Diproses','Revision'=>'Perlu Revisi','Completed'=>'Selesai'];
    header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="pesanan-cv.csv"');
    $out=fopen('php://output','w');fputcsv($out,$headers);
    $rows=$pdo->query("SELECT o.order_code,c.full_name,c.whatsapp,o.cv_type,o.cv_language,o.template_price,p.total_amount,p.status,o.created_at,o.status AS order_status FROM orders o JOIN customers c ON c.id=o.customer_id LEFT JOIN payments p ON p.order_id=o.id ORDER BY o.created_at DESC")->fetchAll();
    foreach($rows as$r){
      $r['status']=$statusLabels[$r['status']??'']??($r['status']??'');
      $r['order_status']=$statusLabels[$r['order_status']??'']??($r['order_status']??'');
      $r['cv_language']=$exportLanguage==='en'?(['Indonesia'=>'Indonesian','Inggris'=>'English'][$r['cv_language']??'']??$r['cv_language']):$r['cv_language'];
      $cvTypes=$exportLanguage==='en'?['CV Bahasa Indonesia'=>'CV in Indonesian','CV Bahasa Inggris'=>'CV in English','CV ATS Friendly'=>'ATS-friendly CV']:['CV in Indonesian'=>'CV Bahasa Indonesia','CV in English'=>'CV Bahasa Inggris','ATS-friendly CV'=>'CV ATS Friendly'];
      $r['cv_type']=$cvTypes[$r['cv_type']??'']??$r['cv_type'];
      fputcsv($out,array_values($r));
    }
    exit;
  }
}
$search=clean((string)($_GET['q']??''),100);$filter=clean((string)($_GET['status']??''),30);
$sql="SELECT o.*,c.full_name,c.whatsapp,p.id AS payment_id,p.total_amount,p.status AS payment_status,p.proof_file FROM orders o JOIN customers c ON c.id=o.customer_id LEFT JOIN payments p ON p.order_id=o.id WHERE 1=1";$params=[];
if($search!==''){$sql.=" AND (o.order_code LIKE ? OR c.full_name LIKE ? OR c.whatsapp LIKE ?)";$term='%'.$search.'%';$params=[$term,$term,$term];}
if(in_array($filter,['New Order','Paid','Processing','Revision','Completed'],true)){$sql.=" AND o.status=?";$params[]=$filter;}
$sql.=" ORDER BY o.created_at DESC";$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
include __DIR__.'/header.php';
?>
<?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<section class="panel"><div class="panel-head"><h2>Manajemen Pesanan</h2><form method="post" data-i18n-export><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="download"><input type="hidden" name="interface_language" value="id"><button class="btn btn-outline">Download Data</button></form></div>
<form class="toolbar" method="get" style="margin-bottom:14px"><input name="q" value="<?=e($search)?>" placeholder="Cari nama, WhatsApp, atau ID"><select name="status"><option value="">Semua status pesanan</option><?php foreach(['New Order','Paid','Processing','Revision','Completed'] as$s):?><option value="<?=e($s)?>" <?= $filter==$s?'selected':''?>><?=e($s)?></option><?php endforeach;?></select><button class="btn">Filter</button></form>
<div class="table-wrap"><table><thead><tr><th>Nomor Order</th><th>Nama Pelanggan</th><th>Total Pembayaran</th><th>Bukti Pembayaran</th><th>Status Pembayaran</th><th>Status Pesanan</th><th>Aksi</th></tr></thead><tbody><?php foreach($rows as$o):?><tr><td><?=e($o['order_code'])?></td><td><?=e($o['full_name'])?></td><td>Rp <?=number_format((float)($o['total_amount']??0),0,',','.')?></td><td><?php if(!empty($o['proof_file'])):?><a href="payment-proof.php?id=<?= (int)$o['payment_id']?>" target="_blank" rel="noopener">Lihat / Unduh</a><?php else:?>Belum ada<?php endif;?></td><td><span class="status status-<?=str_replace(' ','',$o['payment_status']??'Unpaid')?>"><?=e($o['payment_status']??'Unpaid')?></span></td><td><span class="status status-<?=str_replace(' ','',$o['status'])?>"><?=e($o['status'])?></span></td><td><a class="btn btn-sm" href="order-detail.php?id=<?= (int)$o['id']?>">Detail / Verifikasi</a></td></tr><?php endforeach;if(!$rows):?><tr><td colspan="7">Tidak ada pesanan ditemukan.</td></tr><?php endif;?></tbody></table></div></section>
<?php include __DIR__.'/footer.php'; ?>
