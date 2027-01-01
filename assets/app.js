const $ = s => document.querySelector(s);
$('#menu').onclick = e => e.target.setAttribute('aria-expanded', $('nav').classList.toggle('open'));
$('#search')?.addEventListener('input', e => document.querySelectorAll('.item').forEach(r =>
  r.hidden = !r.textContent.toLowerCase().includes(e.target.value.toLowerCase())));
document.querySelectorAll('[data-confirm]').forEach(b => b.onclick = () => confirm(b.dataset.confirm));
$('#locate')?.addEventListener('click', () => {
  const msg = $('#locmsg');
  if (!navigator.geolocation) return msg.textContent = 'Location is not available. Paste the link instead.';
  msg.textContent = 'Finding your location...';
  navigator.geolocation.getCurrentPosition(
    p => { $('#map').value = `https://www.google.com/maps?q=${p.coords.latitude},${p.coords.longitude}`; msg.textContent = 'Location added.'; },
    () => msg.textContent = 'Could not get your location. Paste the link instead.');
});
