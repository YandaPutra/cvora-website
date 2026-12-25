<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
require_admin();
$pdo=db();
$stats=[
  'total'=>(int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
  'new'=>(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='New Order'")->fetchColumn(),
  'processing'=>(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='Processing'")->fetchColumn(),
  'completed'=>(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='Completed'")->fetchColumn(),
];
$recent=$pdo->query("SELECT o.*,c.full_name,c.whatsapp,t.name template_name FROM orders o JOIN customers c ON c.id=o.customer_id LEFT JOIN templates t ON t.id=o.template_id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
include __DIR__.'/header.php';
?>
<div class="stats-grid">
  <div class="stat"><span>Total Pesanan</span><strong><?= $stats['total'] ?></strong></div><div class="stat"><span>Pesanan Baru</span><strong><?= $stats['new'] ?></strong></div><div class="stat"><span>Sedang Diproses</span><strong><?= $stats['processing'] ?></strong></div><div class="stat"><span>Pesanan Selesai</span><strong><?= $stats['completed'] ?></strong></div>
</div>
<section class="panel"><div class="panel-head"><h2>Pesanan Terbaru</h2><a class="btn btn-outline" href="orders.php">Lihat semua</a></div><div class="table-wrap"><table><thead><tr><th>ID Order</th><th>Pelanggan</th><th>WhatsApp</th><th>Jenis CV</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($recent as $o):?><tr><td><?=e($o['order_code'])?></td><td><?=e($o['full_name'])?></td><td><?=e($o['whatsapp'])?></td><td><?=e($o['cv_type'])?></td><td><?=date('d/m/Y',strtotime($o['created_at']))?></td><td><span class="status status-<?=str_replace(' ','',$o['status'])?>"><?=e($o['status'])?></span></td><td><a class="btn btn-sm" href="order-detail.php?id=<?= (int)$o['id']?>">Detail</a></td></tr><?php endforeach;if(!$recent):?><tr><td colspan="7">Belum ada pesanan.</td></tr><?php endif;?></tbody></table></div></section>
<?php include __DIR__.'/footer.php'; ?>
