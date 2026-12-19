<?php $page = $page ?? ''; ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'سيارتي') ?> | سيارتي</title>
  <link rel="stylesheet" href="css/Style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="سيارتي الرئيسية"><span class="brand-mark">✦</span><span>سيارتي<small>خدمات السيارات</small></span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">القائمة</button>
    <nav id="site-nav" class="site-nav" aria-label="التنقل الرئيسي">
      <?php foreach (['home'=>['index.php','الرئيسية'],'garages'=>['garages.php','الكراجات'],'diagnose'=>['diagnose.php','المساعد الذكي'],'about'=>['about.php','عن المنصة']] as $key=>$item): ?>
        <a href="<?= e($item[0]) ?>" <?= $page === $key ? 'aria-current="page"' : '' ?>><?= e($item[1]) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main class="container main-content">
