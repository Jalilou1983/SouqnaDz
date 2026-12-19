(() => {
  const name = document.querySelector('#inviteName');
  const type = document.querySelector('#inviteType');
  const status = document.querySelector('#inviteStatus');
  if (!name || !type || !status) return;
  const message = () => {
    const business = name.value.trim();
    const greeting = business ? `حاب ندعوك أنت و${business}` : 'حاب ندعوك';
    return `السلام عليكم، ${greeting} للانضمام إلى سوقنا DZ، سوق جزائري للإعلانات. تقدر تعرض نشاطك كـ${type.value} وتوصل لناس يبحثوا في ولايتك.\n\nاكتشف سوقنا وأضف إعلانك من هنا: ${location.origin}/`;
  };
  document.querySelector('#inviteWhatsapp').addEventListener('click', () => {
    window.open(`https://wa.me/?text=${encodeURIComponent(message())}`, '_blank', 'noopener,noreferrer');
  });
  document.querySelector('#inviteFacebook').addEventListener('click', () => {
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(`${location.origin}/`)}`, '_blank', 'noopener,noreferrer');
    status.textContent = 'ستفتح مشاركة الرابط على Facebook؛ أضف نص الدعوة هناك.';
  });
  document.querySelector('#inviteTelegram').addEventListener('click', () => {
    const url = `${location.origin}/`;
    const text = message().replace(url, '').trim();
    window.open(`https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(text)}`, '_blank', 'noopener,noreferrer');
  });
  document.querySelector('#inviteLinkedIn').addEventListener('click', () => {
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(`${location.origin}/`)}`, '_blank', 'noopener,noreferrer');
    status.textContent = 'ستفتح مشاركة الرابط على LinkedIn؛ أضف نص الدعوة هناك.';
  });
  document.querySelector('#inviteInstagram').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(message());
      status.textContent = 'نُسخت الدعوة؛ افتح Instagram والصقها في رسالة أو قصة.';
    } catch {
      status.textContent = 'انسخ الدعوة من زر المشاركة، ثم الصقها في Instagram.';
    }
  });
  document.querySelector('#inviteShare').addEventListener('click', async () => {
    try {
      if (navigator.share) await navigator.share({title: 'دعوة إلى سوقنا DZ', text: message()});
      else { await navigator.clipboard.writeText(message()); status.textContent = 'تم نسخ نص الدعوة.'; }
    } catch (error) {
      if (error.name !== 'AbortError') status.textContent = 'تعذّرت المشاركة؛ جرّب نسخ الدعوة.';
    }
  });
  document.querySelector('#inviteCopy').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(message());
      status.textContent = 'تم نسخ نص الدعوة.';
    } catch {
      status.textContent = 'تعذّر النسخ تلقائياً. جرّب زر المشاركة.';
    }
  });
  document.querySelector('#inviteEmail').addEventListener('click', event => {
    event.currentTarget.href = `mailto:?subject=${encodeURIComponent('دعوة للانضمام إلى سوقنا DZ')}&body=${encodeURIComponent(message())}`;
  });
})();
