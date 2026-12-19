(function () {
  const form = document.querySelector('[data-vision-form]');
  if (!form) return;
  const picker = form.querySelector('[data-vision-picker]');
  const input = form.querySelector('#vision-files');
  const preview = form.querySelector('[data-vision-preview]');
  const errorBox = form.querySelector('[data-vision-error]');
  const kind = form.querySelector('[name="media_kind"]');
  const button = form.querySelector('button[type="submit"]');
  let files = [];
  let previewUrls = [];
  picker.hidden = false;
  function showError(text) {
    errorBox.textContent = text;
    errorBox.hidden = !text;
  }
  function clearPreview() {
    previewUrls.forEach(function (url) { URL.revokeObjectURL(url); });
    previewUrls = [];
    preview.replaceChildren();
  }
  input.addEventListener('change', function () {
    clearPreview();
    files = Array.from(input.files);
    const videos = files.filter(function (f) { return f.type.startsWith('video/'); });
    const photos = files.filter(function (f) { return f.type.startsWith('image/'); });
    if (files.length > 3 || videos.length > 1 || (videos.length && photos.length) || videos.length + photos.length !== files.length) {
      files = []; input.value = '';
      showError('اختر حتى ثلاث صور أو فيديو واحدًا فقط.');
      return;
    }
    showError('');
    files.forEach(function (file) {
      const url = URL.createObjectURL(file);
      previewUrls.push(url);
      const item = document.createElement(file.type.startsWith('video/') ? 'video' : 'img');
      item.src = url;
      item.style.cssText = 'width:110px;height:78px;object-fit:cover;border-radius:8px';
      if (item.tagName === 'VIDEO') { item.controls = true; item.preload = 'metadata'; }
      else item.alt = 'معاينة الصورة';
      preview.append(item);
    });
  });
  function waitEvent(element, event, action) {
    return new Promise(function (resolve, reject) {
      const timer = setTimeout(function () { finish(false); }, 15000);
      function finish(ok) {
        clearTimeout(timer);
        element.removeEventListener(event, success);
        element.removeEventListener('error', failure);
        if (ok) resolve(); else reject(new Error('media'));
      }
      function success() { finish(true); }
      function failure() { finish(false); }
      element.addEventListener(event, success, {once:true});
      element.addEventListener('error', failure, {once:true});
      try { action(); } catch (e) { finish(false); }
    });
  }
  function frame(source, width, height) {
    if (!width || !height) throw new Error('media');
    const scale = Math.min(1, 1024 / Math.max(width, height));
    const canvas = document.createElement('canvas');
    canvas.width = Math.max(1, Math.round(width * scale));
    canvas.height = Math.max(1, Math.round(height * scale));
    canvas.getContext('2d').drawImage(source, 0, 0, canvas.width, canvas.height);
    const data = canvas.toDataURL('image/jpeg', 0.76);
    if (!data.startsWith('data:image/jpeg;base64,') || data.length > 1600000) throw new Error('media');
    return data;
  }
  async function photoFrame(file) {
    const url = URL.createObjectURL(file);
    try {
      const img = new Image();
      await waitEvent(img, 'load', function () { img.src = url; });
      return frame(img, img.naturalWidth, img.naturalHeight);
    } finally { URL.revokeObjectURL(url); }
  }
  async function videoFrames(file) {
    const url = URL.createObjectURL(file);
    const video = document.createElement('video');
    video.preload = 'auto'; video.muted = true; video.playsInline = true;
    try {
      await waitEvent(video, 'loadedmetadata', function () { video.src = url; video.load(); });
      if (!Number.isFinite(video.duration) || video.duration <= 0) throw new Error('media');
      const result = [];
      for (const fraction of [0.2, 0.5, 0.8]) {
        await waitEvent(video, 'seeked', function () { video.currentTime = video.duration * fraction; });
        result.push(frame(video, video.videoWidth, video.videoHeight));
      }
      return result;
    } finally {
      video.removeAttribute('src'); video.load(); URL.revokeObjectURL(url);
    }
  }
  form.addEventListener('submit', async function (event) {
    if (!files.length) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    showError('');
    button.disabled = true;
    const label = button.textContent;
    button.textContent = 'جار تجهيز الصور…';
    try {
      const isVideo = files[0].type.startsWith('video/');
      const frames = isVideo ? await videoFrames(files[0]) : await Promise.all(files.map(photoFrame));
      form.querySelectorAll('[data-generated-frame]').forEach(function (el) { el.remove(); });
      kind.value = isVideo ? 'video' : 'photos';
      frames.forEach(function (data) {
        const field = document.createElement('input');
        field.type = 'hidden'; field.name = 'frames[]'; field.value = data;
        field.dataset.generatedFrame = '1'; form.append(field);
      });
      button.textContent = 'جار تحليل الأعراض…';
      HTMLFormElement.prototype.submit.call(form);
    } catch (e) {
      button.disabled = false; button.textContent = label;
      showError('تعذر قراءة المرفق. جرّب صورة بصيغة JPG أو فيديو بصيغة MP4.');
    }
  }, true);
})();
