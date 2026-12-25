<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config/functions.php';
$templates=[];$services=[];
try{
  $templates=db()->query("SELECT * FROM templates WHERE is_active=1 ORDER BY sort_order")->fetchAll();
  $services=db()->query("SELECT * FROM services WHERE is_active=1 ORDER BY id")->fetchAll();
}catch(Throwable $e){}
$selectedTemplate=(int)($_GET['template'] ?? 0);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#243D35">
  <title>Order Your CV — CVORA</title>
  
  
  <link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar"><div class="container nav-inner"><a class="brand" href="index.php"><span class="brand-monogram"><img src="assets/images/cvora-symbol.png" alt=""></span><span class="brand-copy"><strong>CVORA</strong><small>HUMAN-CRAFTED CV STUDIO</small></span></a><a class="btn btn-outline btn-sm" href="index.php">Kembali ke Beranda</a></div></nav>
<main class="container order-wrap">
  <div class="order-intro"><span class="eyebrow">100% Human-Made</span><h1>Your CV starts with your story.</h1><p>Bagikan perjalanan Anda. Tim CVORA akan membantu menyusunnya menjadi CV profesional yang dibuat secara personal.</p></div>
  <div class="progress" aria-label="Tahap formulir"><span class="active"></span><span class="active"></span><span class="active"></span></div>
  <?php if(!empty($_GET['success'])): ?>
  <div class="alert alert-success"><strong>Pesanan berhasil diterima.</strong><br>Nomor order Anda: <strong><?= e($_GET['order'] ?? '') ?></strong><br>Silakan simpan nomor ini untuk mengecek status pesanan.</div>
  <?php endif; ?>
  <form id="orderForm" class="form-card" action="order-submit.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <h2>Form Pemesanan CV</h2>
    <section class="form-section">
      <h3>Informasi Pemesanan</h3>
      <div class="form-grid">
        <div class="field"><label for="full_name">Nama lengkap *</label><input id="full_name" name="full_name" data-preview="full_name" required maxlength="150"></div>
        <div class="field"><label for="whatsapp">Nomor WhatsApp *</label><input id="whatsapp" name="whatsapp" data-preview="whatsapp" required maxlength="30" inputmode="tel"></div>
        <div class="field"><label for="email">Email *</label><input id="email" name="email" type="email" data-preview="email" required maxlength="150"></div>
        <div class="field"><label for="language">Pilihan bahasa CV *</label><select id="language" name="language" data-preview="language" required><option value="">Pilih bahasa</option><option value="Indonesia">Indonesia</option><option value="Inggris">Inggris</option></select></div>
        <div class="field"><label for="template_id">Pilihan template *</label><select id="template_id" name="template_id" data-preview="template" required><option value="">Pilih template</option><?php foreach($templates as $t): ?><option value="<?= (int)$t['id'] ?>" data-price="<?= e($t['price']) ?>" <?= $selectedTemplate===(int)$t['id']?'selected':'' ?>><?= e($t['name']) ?> — <?= e($t['category']) ?> — Rp <?= number_format((float)$t['price'],0,',','.') ?></option><?php endforeach; ?></select><p class="section-lead" style="margin:5px 0">Harga template: <strong id="templatePriceDisplay">Pilih template</strong></p></div>
        <div class="field"><label for="cv_type">Layanan tambahan *</label><select id="cv_type" name="cv_type" data-preview="cv_type" required><option value="">Pilih layanan tambahan</option><?php foreach($services as $s): ?><option value="<?=e($s['name'])?>" data-price="<?=e($s['price'])?>"><?= e($s['name']) ?> — Rp <?=number_format((float)$s['price'],0,',','.')?></option><?php endforeach; ?></select></div>
        <div class="field full"><div class="preview-box"><strong>Ringkasan Harga</strong><p>Harga template: <span id="summaryTemplatePrice">-</span></p><p>Layanan tambahan: <span id="servicePrice">-</span></p><p>Diskon: Rp 0</p><p><strong>Total: <span id="totalPrice">-</span></strong></p></div></div>
        <div class="field full"><label for="notes">Catatan tambahan</label><textarea id="notes" name="notes" data-preview="notes" maxlength="3000"></textarea></div>
      </div>
    </section>
    <section class="form-section">
      <h3>Data Pribadi</h3>
      <div class="form-grid">
        <div class="field"><label for="birth_place">Tempat lahir</label><input id="birth_place" name="birth_place" maxlength="100"></div>
        <div class="field"><label for="birth_date">Tanggal lahir</label><input id="birth_date" name="birth_date" type="date"></div>
        <div class="field full"><label for="address">Alamat</label><textarea id="address" name="address" maxlength="1000"></textarea></div>
        <div class="field"><label for="phone">Nomor telepon</label><input id="phone" name="phone" maxlength="30"></div>
        <div class="field"><label for="personal_email">Email</label><input id="personal_email" name="personal_email" type="email" maxlength="150"></div>
        <div class="field full"><label for="linkedin">LinkedIn (opsional)</label><input id="linkedin" name="linkedin" type="url" placeholder="https://" maxlength="255"></div>
      </div>
    </section>
    <section class="form-section">
      <h3>Pendidikan</h3>
      <div id="educationRows">
        <div class="repeat-row"><button type="button" class="remove-row btn btn-outline btn-sm">Hapus</button><div class="form-grid"><div class="field"><label>Nama sekolah/universitas</label><input name="education_institution[]"></div><div class="field"><label>Jurusan</label><input name="education_major[]"></div><div class="field"><label>Tahun masuk</label><input name="education_start[]" placeholder="2018"></div><div class="field"><label>Tahun lulus</label><input name="education_end[]" placeholder="2022"></div></div></div>
      </div>
      <button type="button" class="btn btn-outline btn-sm" onclick="addRepeat('educationRows','education')">+ Tambah Pendidikan</button>
    </section>
    <section class="form-section">
      <h3>Pengalaman Kerja</h3>
      <div id="workRows">
        <div class="repeat-row"><button type="button" class="remove-row btn btn-outline btn-sm">Hapus</button><div class="form-grid"><div class="field"><label>Nama perusahaan</label><input name="work_company[]"></div><div class="field"><label>Posisi</label><input name="work_position[]"></div><div class="field"><label>Tahun mulai</label><input name="work_start[]"></div><div class="field"><label>Tahun selesai</label><input name="work_end[]" placeholder="Sekarang"></div><div class="field full"><label>Deskripsi pekerjaan</label><textarea name="work_description[]"></textarea></div></div></div>
      </div>
      <button type="button" class="btn btn-outline btn-sm" onclick="addRepeat('workRows','work')">+ Tambah Pengalaman</button>
    </section>
    <section class="form-section">
      <h3>Keahlian</h3>
      <div class="form-grid"><div class="field"><label for="hard_skills">Hard skills</label><textarea id="hard_skills" name="hard_skills" placeholder="Contoh: Microsoft Excel, PHP, Desain Grafis"></textarea></div><div class="field"><label for="soft_skills">Soft skills</label><textarea id="soft_skills" name="soft_skills" placeholder="Contoh: Komunikasi, kepemimpinan"></textarea></div><div class="field"><label for="languages">Kemampuan bahasa</label><textarea id="languages" name="languages"></textarea></div><div class="field"><label for="certificates">Sertifikat (opsional)</label><textarea id="certificates" name="certificates"></textarea></div></div>
    </section>
    <section class="form-section">
      <h3>Foto dan Dokumen</h3>
      <div class="form-grid">
        <div class="field"><label for="photo">Foto profil (JPG/PNG/WebP, maks 3 MB)</label><input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></div>
        <div class="field"><label for="old_cv">CV lama (PDF, maks 5 MB)</label><input id="old_cv" name="old_cv" type="file" accept=".pdf,application/pdf"></div>
        <div class="field full"><label for="supporting">Dokumen pendukung (PDF/JPG/PNG, maks 5 MB)</label><input id="supporting" name="supporting" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"></div>
      </div>
    </section>
    <section class="form-section">
      <h3>Konfirmasi</h3>
      <div class="preview-box" id="previewContent"><p><strong>Nama:</strong> <span data-preview-output="full_name">-</span></p><p><strong>WhatsApp:</strong> <span data-preview-output="whatsapp">-</span></p><p><strong>Email:</strong> <span data-preview-output="email">-</span></p><p><strong>Bahasa:</strong> <span data-preview-output="language">-</span></p><p><strong>Template:</strong> <span data-preview-output="template">-</span></p><p><strong>Layanan:</strong> <span data-preview-output="cv_type">-</span></p><p><strong>Total pembayaran:</strong> <span id="previewTemplatePrice">-</span></p></div>
      <p><label><input type="checkbox" name="agreement" value="1" required> Saya memastikan seluruh data yang diberikan sudah benar.</label></p>
    </section>
    <div class="form-actions"><button type="button" class="btn btn-outline" id="previewData">Preview Data</button><button type="submit" class="btn">Lanjut ke Pembayaran <span>→</span></button></div>
  </form>
</main>
<footer class="order-footer">CVORA · Professional CV, Personally Crafted.</footer>
<template id="educationTemplate"><div class="repeat-row"><button type="button" class="remove-row btn btn-outline btn-sm">Hapus</button><div class="form-grid"><div class="field"><label>Nama sekolah/universitas</label><input name="education_institution[]"></div><div class="field"><label>Jurusan</label><input name="education_major[]"></div><div class="field"><label>Tahun masuk</label><input name="education_start[]"></div><div class="field"><label>Tahun lulus</label><input name="education_end[]"></div></div></div></template>
<template id="workTemplate"><div class="repeat-row"><button type="button" class="remove-row btn btn-outline btn-sm">Hapus</button><div class="form-grid"><div class="field"><label>Nama perusahaan</label><input name="work_company[]"></div><div class="field"><label>Posisi</label><input name="work_position[]"></div><div class="field"><label>Tahun mulai</label><input name="work_start[]"></div><div class="field"><label>Tahun selesai</label><input name="work_end[]"></div><div class="field full"><label>Deskripsi pekerjaan</label><textarea name="work_description[]"></textarea></div></div></div></template>
<script src="assets/js/main.js"></script><script src="assets/js/order.js?v=2"></script><script src="assets/js/translations.js"></script>
</body>
</html>
