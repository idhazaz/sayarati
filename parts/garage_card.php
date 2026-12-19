<article class="garage-card">
  <div class="place-data">
    <img class="maps-attribution" src="css/google-maps.svg" alt="Google Maps">
    <div class="card-top">
      <?php if (isset($garage['rating'])): ?><span class="rating">★ <?= e($garage['rating']) ?> (<?= e($garage['userRatingCount'] ?? 0) ?>)</span><?php endif; ?>
    </div>
    <h3><?= e($garage['displayName']['text'] ?? 'كراج') ?></h3>
    <p class="muted"><?= e($garage['formattedAddress'] ?? 'العنوان غير متوفر') ?></p>
    <p>تصنيف المكان · <?= e($garage['primaryTypeDisplayName']['text'] ?? 'غير متوفر') ?></p>
    <?php $phone=$garage['internationalPhoneNumber'] ?? $garage['nationalPhoneNumber'] ?? ''; ?>
    <?php if ($phone): ?><p><a class="text-link" dir="ltr" href="tel:<?= e(preg_replace('/[^+0-9]/','',$phone)) ?>"><?= e($phone) ?></a></p><?php else: ?><p class="muted">رقم التواصل غير متوفر في الخرائط</p><?php endif; ?>
    <?php if (!empty($garage['googleMapsUri'])): ?><a class="text-link" href="<?= e($garage['googleMapsUri']) ?>" target="_blank" rel="noopener">فتح الموقع في الخرائط ←</a><?php endif; ?>
    <?php foreach (($garage['attributions'] ?? []) as $a): ?>
      <small><?php if (!empty($a['providerUri'])): ?><a href="<?= e($a['providerUri']) ?>"><?= e($a['provider'] ?? '') ?></a><?php else: ?><?= e($a['provider'] ?? '') ?><?php endif; ?></small>
    <?php endforeach; ?>
  </div>
  <div class="estimate-box">
    <p>نوع البحث · <?= e($services[$service]['label']) ?></p>
    <p class="hours">تقدير المنصة لـ<?= e($services[$service]['scope']) ?> · <?= e($services[$service]['min']) ?>–<?= e($services[$service]['max']) ?> ر.س</p>
    <p class="muted">تقدير توضيحي، يتغير حسب السيارة ويؤكده الكراج.</p>
  </div>
  <?php if (!empty($garage['id'])): ?><p><a class="text-link" href="booking.php?place_id=<?= rawurlencode($garage['id']) ?>&amp;service=<?= rawurlencode($service) ?>">التواصل مع الورشة ←</a></p><?php endif; ?>
</article>