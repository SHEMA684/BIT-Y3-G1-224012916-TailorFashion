<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<title><?= e($title ?? 'Tailor & Fashion') ?> | Women's Tailoring &amp; Fashion</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="index.php?r=dashboard" aria-label="Atelier Women's Bespoke Tailoring home">
    <img class="brand-mark" src="assets/atelier-mark.svg" alt="" width="48" height="48">
    <span class="brand-copy"><strong>Atelier</strong><small>Women's Bespoke Tailoring</small></span>
  </a>
  <?php if (is_logged_in()): ?>
  <nav>
    <a href="index.php?r=dashboard">Dashboard</a>
    <a href="index.php?r=orders/index">Orders</a>
    <a href="index.php?r=customers/index">Customers</a>
    <a href="index.php?r=tailors/index">Tailors</a>
    <?php if (is_admin()): ?><a href="index.php?r=users/index">Users</a><?php endif; ?>
    <a href="index.php?r=changelog">What's new</a>
    <form method="post" action="index.php?r=auth/logout" class="inline">
      <?= csrf_field() ?><button class="link">Logout (<?= e($_SESSION['username']) ?>)</button>
    </form>
  </nav>
  <?php endif; ?>
</header>
<main>
<?php if ($f = flash()): ?><div class="alert <?= $f[1] === 'err' ? 'err' : 'ok' ?>"><?= e($f[0]) ?></div><?php endif; ?>
