<?php
require_once __DIR__.'/inc/db.php'; require_once __DIR__.'/inc/diagnosis.php';
$result=null; $vehicle=''; $description=''; $error=''; $frames=[]; $mediaKind='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $vehicle=trim($_POST['vehicle'] ?? ''); $description=trim($_POST['description'] ?? '');
    $rawFrames=$_POST['frames'] ?? [];
    $mediaKind=($_POST['media_kind'] ?? '') === 'video' ? 'video' : 'photos';
    if (!is_array($rawFrames) || count($rawFrames)>3) {
        $error='اختر حتى ثلاث صور أو فيديو واحدًا.';
    } else {
        foreach ($rawFrames as $frame) {
            if (!is_string($frame) || strlen($frame)>1600000 || !preg_match('/^data:image\\/jpeg;base64,([A-Za-z0-9+\\/=]+)$/D',$frame,$match) || base64_decode($match[1],true)===false) {
                $error='تعذر قراءة الصور المرفقة. جرّب صورًا أخرى.'; break;
            }
            $frames[]=$frame;
        }
    }
    if (!$error && ($vehicle==='' || $description==='')) $error='أدخل السيارة ووصف الأعراض. إذا كان المرفق كبيرًا جرّب ملفًا أصغر.';
    if (!$error) {
        $result=diagnose_symptoms($description,$vehicle,$frames,$mediaKind);
        if (isset($result['error'])) { $error=$result['error']; $result=null; }
    }
}
$title='المساعد الذكي'; $page='diagnose'; require __DIR__.'/parts/header.php';
?>
<section class="page-intro"><span class="eyebrow">تحليل الأعراض</span><h1>المساعد الذكي</h1><p>أدخل بيانات السيارة وما لاحظته للحصول على قراءة استرشادية أولية.</p></section>
<div class="form-layout"><form class="panel" method="post" data-diagnosis-form data-vision-form>
  <?php if ($error): ?><p class="notice"><?= e($error) ?></p><?php endif; ?>
  <label for="vehicle">السيارة والموديل</label><input id="vehicle" name="vehicle" value="<?= e($vehicle) ?>" placeholder="تويوتا كامري 2022" required>
  <label for="description">وصف الأعراض</label><textarea id="description" name="description" rows="6" placeholder="متى يظهر الصوت أو العطل؟" required><?= e($description) ?></textarea>
  <div data-vision-picker hidden>
    <label for="vision-files">صور أو فيديو للمشكلة (اختياري)</label>
    <input id="vision-files" type="file" accept="image/*,video/*" multiple>
    <p class="muted">اختر حتى 3 صور أو فيديو واحدًا. نرسل لقطات من الفيديو دون الصوت إلى Groq. صف الصوت في خانة الأعراض.</p>
    <div data-vision-preview style="display:flex;flex-wrap:wrap;gap:10px"></div>
    <p class="notice" data-vision-error hidden role="alert"></p>
    <input type="hidden" name="media_kind" value="">
  </div>
  <noscript><p class="muted">إرفاق الصور والفيديو يحتاج JavaScript. يمكنك تحليل الوصف النصي وحده.</p></noscript>
  <p class="muted">يُرسل وصف السيارة والأعراض والصور المختارة إلى Groq لإعداد القراءة.</p>
  <button class="button primary" type="submit">تحليل الأعراض</button>
</form><aside class="panel result-panel">
  <?php if ($result): ?><span class="eyebrow"><?= e($result['source']) ?></span><h2>النتيجة الأولية</h2><ul><?php foreach ($result['possibilities'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
  <?php if ($result['questions']): ?><h3>أسئلة للفني</h3><ul><?php foreach ($result['questions'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><?php endif; ?>
  <?php if ($result['safety_note']): ?><p class="notice"><?= e($result['safety_note']) ?></p><?php endif; ?>
  <p><?= e($result['next_step']) ?></p><a class="text-link" href="garages.php">ابحث عن ورشة للفحص ←</a>
  <?php else: ?><h2>كيف تُستخدم النتيجة؟</h2><p class="muted">القراءة تساعدك على وصف المشكلة للفني. تأكيد السبب يحتاج فحصًا مباشرًا.</p><?php endif; ?>
</aside></div>
<script src="js/diagnosis-media.js" defer></script>
<?php require __DIR__.'/parts/footer.php'; ?>
