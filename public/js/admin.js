(() => {
  const side = document.querySelector('.side'), menu = document.querySelector('.menu');
  if (menu) menu.onclick = () => menu.setAttribute('aria-expanded', side.classList.toggle('open'));

  // Deleting asks for a second press instead of a pop-up
  document.addEventListener('submit', e => {
    const b = e.target.querySelector('[data-sure]');
    if (!b || b.dataset.armed) return;
    e.preventDefault();
    b.dataset.armed = 1;
    const was = b.innerHTML;
    b.className = 'btn red'; b.textContent = b.dataset.sure;
    setTimeout(() => { delete b.dataset.armed; b.className = b.dataset.cls; b.innerHTML = was; }, 5000);
  });

  document.querySelectorAll('[data-copy]').forEach(b => {
    b.onclick = async () => {
      const field = document.getElementById(b.dataset.copy);
      field.select();
      try { await navigator.clipboard.writeText(field.value); } catch { document.execCommand('copy'); }
      b.textContent = 'Copied';
      setTimeout(() => { b.textContent = 'Copy link'; }, 2000);
    };
  });
})();
