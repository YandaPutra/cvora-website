<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#243D35">
  <title>Admin Dashboard — CVORA</title>
  
  
  <link rel="preload" href="../assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-shell">
  <aside class="sidebar" id="sidebar">
    <button class="sidebar-close" type="button" aria-label="Tutup navigasi" onclick="document.getElementById('sidebar').classList.remove('open')">×</button>
    <a class="admin-brand" href="index.php"><span class="admin-brand-mark"><img src="../assets/images/cvora-symbol.png" alt=""></span><span>CVORA<small>HUMAN-CRAFTED CV STUDIO</small></span></a>
    <nav class="admin-nav">
      <a href="index.php">Dashboard</a><a href="orders.php">Manajemen Pesanan</a><a href="templates.php">Manajemen Template</a><a href="hero-showcase.php">Pengelolaan Showcase Hero</a><a href="settings.php">Pengaturan Harga</a><a href="payment-settings.php">Pengaturan Pembayaran</a><a href="logout.php">Keluar</a>
    </nav>
  </aside>
  <main class="admin-main">
    <header class="admin-top"><button class="mobile-menu" type="button" aria-label="Buka navigasi" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button><strong>CVORA Studio <span aria-hidden="true">·</span> Halo, <?=e($_SESSION['admin_name']??'Admin')?></strong></header>
    <div class="admin-content">
