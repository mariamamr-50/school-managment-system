<?php
require_once __DIR__ . '/includes/init.php';
$pageTitle = $pageTitle ?? 'School Management System';
$active = $active ?? '';
$logged = is_logged_in();

$nav = [
    'home'      => ['Dashboard', '', 'home'],
    'student'   => ['Students', 'student/', 'student'],
    'teachers'  => ['Teachers', 'teachers/', 'teacher'],
    'classroom' => ['Classrooms', 'classroom/', 'classroom'],
    'staff'     => ['Staff', 'staff/', 'staff'],
    'users'     => ['Admins', 'users/', 'users'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> · School Management</title>
  <link rel="stylesheet" href="<?= url('assets/style/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/style/app.css') ?>">
</head>
<body class="<?= $logged ? 'has-sidebar' : 'guest' ?>">
<?php if ($logged): ?>
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= url() ?>"><span class="brand-mark"><?= icon('school', 20) ?></span><span>School<br><small>Management</small></span></a>
    <nav>
      <span class="nav-label">Menu</span>
      <?php foreach ($nav as $key => [$label, $path, $ico]): ?>
        <a class="nav-item-link <?= $active === $key ? 'active' : '' ?>" href="<?= url($path) ?>"><?= icon($ico) ?><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-user">
      <span class="avatar"><?= e(strtoupper(mb_substr($_SESSION['userName'], 0, 1))) ?></span>
      <div><strong><?= e($_SESSION['userName']) ?></strong><small>Signed in</small></div>
      <a href="<?= url('users/logout.php') ?>" title="Log out" aria-label="Log out"><?= icon('logout') ?></a>
    </div>
  </aside>
  <div class="sidebar-backdrop" id="sidebar-backdrop"></div>
<?php endif; ?>

<div class="app-main">
  <header class="topbar">
    <?php if ($logged): ?>
      <button class="btn btn-icon d-lg-none" id="sidebar-toggle" type="button" aria-label="Open menu"><?= icon('menu', 22) ?></button>
      <span class="topbar-title"><?= e($pageTitle) ?></span>
    <?php else: ?>
      <a class="brand brand-light" href="<?= url() ?>"><span class="brand-mark"><?= icon('school', 20) ?></span><span>School Management</span></a>
    <?php endif; ?>
    <div class="topbar-actions">
      <?php if ($logged): ?>
        <span class="muted d-none d-md-inline"><?= e(date('l, d F Y')) ?></span>
      <?php else: ?>
        <a class="btn btn-light btn-sm" href="<?= url('users/login.php') ?>"><?= icon('login', 16) ?> Log in</a>
        <a class="btn btn-primary btn-sm" href="<?= url('users/add.php') ?>">Register</a>
      <?php endif; ?>
    </div>
  </header>
  <main class="content">
