<?php
require_once __DIR__.'/inc/places.php';
$services=require __DIR__.'/inc/services.php';
$id=$_POST['place_id'] ?? $_GET['place_id'] ?? '';
$service=$_POST['service'] ?? $_GET['service'] ?? 'mechanical';
if (!isset($services[$service])) $service='mechanical';
$place=null; $error=''; $message=''; $whatsapp='';
$name=trim($_POST['name'] ?? ''); $phone=trim($_POST['phone'] ?? '');
$vehicle=trim($_POST['vehicle'] ?? ''); $description=trim($_POST['description'] ?? '');
$date=trim($_POST['preferred_date'] ?? '');
if ($id !== '') {
    [$place,$error]=places_detail($id);
} else {
    $error='اختر ورشة من دليل الخرائط أولًا.';
}
$contact=$place['internationalPhoneNumber'] ?? $place['nationalPhoneNumber'] ?? '';
$digits=preg_replace('/[^0-9]/','',$contact);
if (preg_match('/^05[0-9]{8}$/',$digits)) $digits='966'.substr($digits,1);
$mobile=preg_match('/^9665[0-9]{8}$/',$digits) ? $digits : '';
if ($_SERVER['REQUEST_METHOD']==='POST' && !$error && $place) {
    $parsed=DateTime::createFromFormat('!Y-m-d',$date);
    if (!$name || !$vehicle || !$description || !$parsed || $parsed->format('Y-m-d')!==$date || $date<date('Y-m-d')) {
        $error='أكمل البيانات واختر تاريخًا صالحًا.';
    } else {
        $message="السلام عليكم، أرغب في الاستفسار عن خدمة لدى ".($place['displayName']['text'] ?? 'الورشة')."\n";
        $message.="الخدمة: ".$services[$service]['label']."\nالاسم: ".$name."\nالسيارة: ".$vehicle."\n";
        $message.="الموعد المفضل: ".$date."\nوصف المشكلة: ".$description;
        if ($phone !== '') $message.="\nرقم التواصل: ".$phone;
        $whatsapp='https://wa.me/'. $mobile .'?text='.rawurlencode($message);
    }
}
$title='التواصل مع الورشة'; $page='booking'; require __DIR__.'/parts/header.php';
?>
<section class="page-intro"><span class="eyebrow">التواصل المباشر</span><h1>طلب خدمة من الورشة</h1><p>جهّز رسالة وأرسلها بنفسك للورشة، أو اتصل لتأكيد السعر والموعد.</p></section>
<?php if (!$place): ?>
<p class="notice"><?= e($error ?: 'تعذر العثور على الورشة.') ?></p><a class="button primary" href="garages.php">دليل الورش</a>
<?php else: ?>
<div class="panel booking-form">
  <img class="maps-attribution" src="css/google-maps.svg" alt="Google Maps">
  <h2><?= e($place['displayName']['text'] ?? 'الورشة') ?></h2>
  <p><?= e($place['formattedAddress'] ?? '') ?></p>
  <?php foreach (($place['attributions'] ?? []) as $a): ?>
    <small><?php if (!empty($a['providerUri'])): ?><a href="<?= e($a['providerUri']) ?>"><?= e($a['provider'] ?? '') ?></a><?php else: ?><?= e($a['provider'] ?? '') ?><?php endif; ?></small>
  <?php endforeach; ?>
  <?php if ($contact): ?><p><a class="text-link" href="tel:<?= e(preg_replace('/[^+0-9]/','',$contact)) ?>">اتصل بالورشة · <span dir="ltr"><?= e($contact) ?></span></a></p><?php else: ?><p class="muted">رقم الهاتف غير متوفر في الخرائط. راجع صفحة الورشة لمعرفة وسائل التواصل.</p><?php endif; ?>
  <?php if (!empty($place['googleMapsUri'])): ?><p><a class="text-link" href="<?= e($place['googleMapsUri']) ?>" target="_blank" rel="noopener">فتح الورشة في الخرائط ←</a></p><?php endif; ?>
  <?php if ($message): ?>
    <h3>رسالتك جاهزة</h3><p class="muted"><?= $mobile ? 'قد لا يكون الرقم مسجلًا في واتساب. تأكد من المستلم قبل الإرسال.' : 'اختر جهة الاتصال الخاصة بالورشة داخل واتساب إذا كان لديها حساب.' ?></p>
    <p style="white-space:pre-wrap"><?= e($message) ?></p>
    <a class="button primary" href="<?= e($whatsapp) ?>" target="_blank" rel="noopener"><?= $mobile ? 'فتح واتساب للورشة' : 'مشاركة الرسالة عبر واتساب' ?></a>
    <p class="muted">أرسل الرسالة من واتساب لتأكيد الطلب مع الورشة.</p>
  <?php else: ?>
  <form class="booking-form" method="post">
    <input type="hidden" name="place_id" value="<?= e($id) ?>">
    <input type="hidden" name="service" value="<?= e($service) ?>">
    <p>الخدمة المطلوبة · <?= e($services[$service]['label']) ?></p>
    <?php if ($error): ?><p class="notice"><?= e($error) ?></p><?php endif; ?>
    <div class="field-grid"><div><label for="name">الاسم</label><input id="name" name="name" value="<?= e($name) ?>" required></div><div><label for="phone">رقم الجوال (اختياري)</label><input id="phone" name="phone" type="tel" dir="ltr" value="<?= e($phone) ?>"></div></div>
    <div class="field-grid"><div><label for="vehicle">السيارة</label><input id="vehicle" name="vehicle" value="<?= e($vehicle) ?>" placeholder="الشركة والموديل والسنة" required></div><div><label for="preferred_date">التاريخ المفضل</label><input id="preferred_date" type="date" name="preferred_date" min="<?= date('Y-m-d') ?>" value="<?= e($date) ?>" required></div></div>
    <label for="description">وصف المشكلة</label><textarea id="description" name="description" rows="4" required><?= e($description) ?></textarea>
    <p class="muted">ستظهر لك رسالة للمراجعة قبل فتح واتساب.</p>
    <button type="submit" class="button primary">تجهيز رسالة واتساب</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php require __DIR__.'/parts/footer.php'; ?>
