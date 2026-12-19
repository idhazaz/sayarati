<?php
require_once __DIR__.'/inc/places.php';
$services=require __DIR__.'/inc/services.php';
$city=trim($_GET['city'] ?? 'الدمام');
if ($city === '') $city='الدمام';
$service=$_GET['service'] ?? 'mechanical';
if (!isset($services[$service])) $service='mechanical';
$searched=isset($_GET['search']); $garages=[]; $error='';
if ($searched) {
    [$data,$error]=places_search(substr($city,0,160),$services[$service]['query']);
    $garages=array_filter($data['places'] ?? [],fn($p)=>($p['businessStatus'] ?? '') !== 'CLOSED_PERMANENTLY');
}
$title='الكراجات'; $page='garages'; require __DIR__.'/parts/header.php';
?>
<section class="page-intro"><span class="eyebrow">دليل المراكز</span><h1>الكراجات القريبة</h1><p>ابحث عن ورش في مدينتك واعرض بياناتها من Google Maps.</p></section>
<form class="panel booking-form" method="get">
  <input type="hidden" name="search" value="1">
  <div class="field-grid">
    <div><label for="city">المدينة</label><input id="city" name="city" value="<?= e($city) ?>" maxlength="80" required></div>
    <div><label for="service">نوع الخدمة</label><select id="service" name="service"><?php foreach ($services as $key=>$item): ?><option value="<?= e($key) ?>" <?= $key===$service?'selected':'' ?>><?= e($item['label']) ?></option><?php endforeach; ?></select></div>
  </div>
  <button class="button primary" type="submit">ابحث في الخرائط</button>
</form>
<?php if ($error): ?><p class="notice"><?= e($error) ?></p><?php endif; ?>
<?php if ($searched && !$error && !$garages): ?><p class="notice">لم تظهر نتائج. جرّب مدينة أو خدمة أخرى.</p><?php endif; ?>
<?php if ($garages): ?>
<p><span translate="no" dir="ltr" style="white-space:nowrap">Google Maps</span> · النتائج حسب البحث. التخصص الفعلي والسعر يؤكدها الكراج.</p>
<div class="card-grid"><?php foreach ($garages as $garage) require __DIR__.'/parts/garage_card.php'; ?></div>
<?php endif; ?>
<?php require __DIR__.'/parts/footer.php'; ?>

