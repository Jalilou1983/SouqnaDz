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
