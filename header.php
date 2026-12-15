<?php require_once __DIR__.'/data.php'; $page = $page ?? 'home'; $title = $title ?? 'Home';
$nav = ['home'=>['index.php','Home'],'resume'=>['resume.php','Resume'],'biodata'=>['biodata.php','Bio-data'],'registration'=>['registration.php','Registration']]; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= e($p['name']) ?> — Computer Science student portfolio.">
<title><?= e($title) ?> | <?= e($p['name']) ?> | Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Newsreader:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="index.php"><span class="mark"><?= e($p['short']) ?></span><?= e(explode(' ',$p['name'])[0]) ?> Portfolio</a>
  <button class="burger" aria-label="Menu" aria-expanded="false">Menu</button>
  <nav id="nav">
    <?php foreach($nav as $k=>$n): ?>
      <a href="<?= $n[0] ?>" class="<?= $k===$page?'on':'' ?><?= $k==='registration'?' cta':'' ?>"><?= $n[1] ?></a>
    <?php endforeach; ?>
  </nav>
</header>
<main>
