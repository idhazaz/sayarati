const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.site-nav');
if (menuToggle && nav) menuToggle.addEventListener('click', () => {
  const open = nav.classList.toggle('open');
  menuToggle.setAttribute('aria-expanded', String(open));
});
const search = document.querySelector('#garage-search');
if (search) search.addEventListener('input', () => {
  const term = search.value.trim().toLocaleLowerCase('ar');
  let count = 0;
  document.querySelectorAll('#garage-list .garage-card').forEach(card => {
    const visible = card.textContent.toLocaleLowerCase('ar').includes(term);
    card.hidden = !visible;
    if (visible) count++;
  });
  document.querySelector('#no-results').hidden = count > 0;
});
const diagnosisForm = document.querySelector('[data-diagnosis-form]');
if (diagnosisForm) diagnosisForm.addEventListener('submit', () => {
  const button = diagnosisForm.querySelector('button[type="submit"]');
  if (button) { button.textContent = 'جار تحليل الأعراض…'; button.disabled = true; }
});
