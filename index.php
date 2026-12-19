<?php require_once __DIR__.'/inc/db.php'; $title='الرئيسية'; $page='home'; require __DIR__.'/parts/header.php'; ?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">مساعدك في صيانة السيارة</span>
    <h1>افهم مشكلة سيارتك<br><span>واختر الكراج المناسب</span></h1>
    <p>صف الأعراض، احصل على قراءة أولية، وتصفح مراكز الصيانة قبل إرسال طلب الخدمة.</p>
    <div class="actions"><a class="button primary" href="diagnose.php">ابدأ تحليل الأعراض</a><a class="button secondary" href="garages.php">تصفح الكراجات</a></div>
  </div>
  <div class="hero-art" aria-hidden="true">
    <svg viewBox="0 0 440 250" role="img"><defs><linearGradient id="car" x2="0" y2="1"><stop stop-color="#65d5cf"/><stop offset="1" stop-color="#168b92"/></linearGradient></defs><path d="M50 166 L76 127 Q83 115 104 111 L142 73 Q151 64 173 62 L265 62 Q284 62 298 77 L331 111 L373 122 Q391 128 394 148 L394 171 L50 171Z" fill="url(#car)"/><path d="M123 109 L155 78 Q161 72 177 72 L215 72 L215 109Z M227 72 L261 72 Q275 72 285 83 L309 109 L227 109Z" fill="#173c53"/><path d="M55 142 H85 M359 139 H390" stroke="#e2fffa" stroke-width="8" stroke-linecap="round"/><circle cx="116" cy="171" r="25" fill="#102c43"/><circle cx="116" cy="171" r="11" fill="#9dc8c9"/><circle cx="329" cy="171" r="25" fill="#102c43"/><circle cx="329" cy="171" r="11" fill="#9dc8c9"/><path d="M38 204 H407" stroke="#80b9bb" stroke-width="3" stroke-linecap="round"/></svg>
    <span class="art-label">فحص أولي · حجز خدمة</span>
  </div>
</section>
<section class="section"><div class="section-heading"><div><span class="eyebrow">مراكز الصيانة</span><h2>ابحث عن كراج في مدينتك</h2></div></div>
<p>استعرض مواقع الكراجات وأرقام التواصل وتصنيفاتها من Google Maps، مع تقدير توضيحي للخدمة.</p>
<a class="button primary" href="garages.php">فتح دليل الكراجات</a></section>
<?php require __DIR__.'/parts/footer.php'; ?>
