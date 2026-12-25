<?php
declare(strict_types=1);
session_start();
require_once __DIR__.'/../config/functions.php';
$error='';
try{
  $pdo=db();
  $count=(int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
  if($count===0){
    $stmt=$pdo->prepare("INSERT INTO admins(username,password_hash,name) VALUES(?,?,?)");
    $stmt->execute(['admin',password_hash('admin123',PASSWORD_DEFAULT),'Administrator']);
  }
}catch(Throwable $e){$error='Database belum siap. Jalankan database.sql terlebih dahulu.';}
if(!empty($_SESSION['admin_id'])) redirect('index.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_verify();
  $username=clean((string)($_POST['username']??''),100);
  $password=(string)($_POST['password']??'');
  try{
    $stmt=$pdo->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$username]);$admin=$stmt->fetch();
    if($admin&&password_verify($password,$admin['password_hash'])){
      session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_name']=$admin['name'];redirect('index.php');
    }
  }catch(Throwable $e){}
  $error='Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#243D35"><title>Admin Login — CVORA</title><link rel="preload" href="../assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/Italiana-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="preload" href="../assets/fonts/ComicNeue-Regular.ttf" as="font" type="font/ttf" crossorigin><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="login-page">
<form class="login-card" method="post"><div class="login-logo"><img src="../assets/images/cvora-logo.png" alt="CVORA — Human-Crafted CV Studio"></div><h1>Welcome back.</h1><p style="color:#727b78">Masuk untuk mengelola studio CVORA.</p><?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?> <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Username</label><input name="username" autocomplete="username" required></div><div class="field"><label>Password</label><input name="password" type="password" autocomplete="current-password" required></div><button class="btn">Masuk ke Dashboard</button></form>
<script src="../assets/js/translations.js"></script>
</body></html>
