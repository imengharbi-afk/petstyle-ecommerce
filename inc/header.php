<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pet Style</title>
  <link rel="stylesheet" href="<?= BASE ?>assets/style.css">
</head>
<body>
<header>
  <a class="logo" href="<?= BASE ?>index.php">Pet Style</a>
  <button id="menu" type="button">&#9776;</button>
  <nav>
    <a href="<?= BASE ?>index.php">Boutique</a>
    <a href="<?= BASE ?>panier.php">Panier (<?= array_sum($_SESSION['panier'] ?? []) ?>)</a>
    <?php if (user()): ?>
      <a href="<?= BASE ?>commandes.php">Mes commandes</a>
      <a href="<?= BASE ?>profil.php">Profil</a>
      <?php if (user()['role'] === 'admin'): ?><a href="<?= BASE ?>admin/index.php">Administration</a><?php endif ?>
      <a href="<?= BASE ?>logout.php">Deconnexion</a>
    <?php else: ?>
      <a href="<?= BASE ?>login.php">Connexion</a>
      <a href="<?= BASE ?>register.php">Inscription</a>
    <?php endif ?>
  </nav>
</header>
<main>
<?php if ($m = flash()): ?><p class="flash"><?= e($m) ?></p><?php endif ?>
