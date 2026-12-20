(() => {
  const root = document.querySelector('.souqna-page');
  if (!root || typeof SouqnaDZ === 'undefined') return;
  const api = `${SouqnaDZ.restUrl.replace(/\/$/, '')}`;
  const jsonNode = root.querySelector('#sq-data');
  const data = jsonNode ? JSON.parse(jsonNode.textContent || '{}') : {};
  const ads = Array.isArray(data.ads) ? data.ads : [];
  let category = '';
  let query = '';
  let wilaya = '';
  const $ = selector => root.querySelector(selector);
  const initialParams = new URLSearchParams(location.search);
  const initialCategory = initialParams.get('sq_category') || '';
  const initialWilaya = initialParams.get('sq_wilaya') || '';
  category = SouqnaDZ.categories.includes(initialCategory) ? initialCategory : '';
  wilaya = SouqnaDZ.wilayas.includes(initialWilaya) ? initialWilaya : '';
  if ($('#sq-category-select')) $('#sq-category-select').value = category;
  if ($('#sq-wilaya')) $('#sq-wilaya').value = wilaya;
  const iconFor = name => ({'سيارات و مركبات':'🚗','عقارات':'🏡','قطع غيار':'⚙️','هواتف و أكسسوارات':'📱','إعلام آلي':'💻','أجهزة إلكترونية':'📺','ملابس و موضة':'👕','صحة و جمال':'💄','أثاث و منزل':'🛋️','تسلية و ترفيه':'🎮','رياضة':'⚽','عروض و طلبات العمل':'💼','معدات و مواد':'🧰','مواد غذائية':'🥬','سياحة و سفر':'✈️','خدمات':'🛠️','أخرى':'✨'}[name] || '✨');

  function renderCategories() {
    const target = $('#sq-category-grid');
    if (!target) return;
    target.replaceChildren();
    for (const name of SouqnaDZ.categories) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = `sq-category${category === name ? ' active' : ''}`;
      button.dataset.category = name;
      const icon = document.createElement('span');
      icon.textContent = iconFor(name);
      const label = document.createElement('strong');
      label.textContent = name;
      button.append(icon, label);
      target.append(button);
    }
  }

  function renderFilters() {
    const target = $('#sq-filters');
    if (!target) return;
    target.replaceChildren();
    for (const name of ['', ...SouqnaDZ.categories]) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = `sq-filter${category === name ? ' active' : ''}`;
      button.dataset.category = name;
      button.textContent = name || 'الكل';
      target.append(button);
    }
  }

  function renderAds() {
    const target = $('#sq-listings');
    if (!target) return;
    target.replaceChildren();
    const normalized = query.trim().toLocaleLowerCase('ar');
    const visible = ads.filter(ad => (!category || ad.category === category) && (!wilaya || ad.wilaya === wilaya) && (!normalized || `${ad.title} ${ad.description} ${ad.category} ${ad.wilaya}`.toLocaleLowerCase('ar').includes(normalized)));
    $('#sq-count').textContent = `${visible.length} إعلان`;
    $('#sq-empty').hidden = visible.length > 0;
    for (const ad of visible) {
      const card = document.createElement('article');
      card.className = 'sq-listing-card';
      const media = document.createElement('div');
      media.className = 'sq-listing-media';
      const imageUrl = Array.isArray(ad.images) ? ad.images.find(url => /^https:\/\//i.test(url)) : '';
      if (ad.video && /^https:\/\//i.test(ad.video)) {
        const video = document.createElement('video');
        video.src = ad.video;
        if (imageUrl) video.poster = imageUrl;
        video.controls = true;
        video.preload = 'none';
        video.playsInline = true;
        media.append(video);
      } else if (imageUrl) {
        const image = document.createElement('img');
        image.src = imageUrl;
        image.alt = ad.title;
        image.loading = 'lazy';
        image.referrerPolicy = 'no-referrer';
        image.onerror = () => { image.hidden = true; media.classList.add('fallback'); media.textContent = iconFor(ad.category); };
        media.append(image);
      } else {
        media.classList.add('fallback');
        media.textContent = iconFor(ad.category);
      }
      const badge = document.createElement('span');
      badge.className = `sq-ad-badge${ad.demo ? ' demo' : ''}`;
      badge.textContent = ad.demo ? 'مثال توضيحي' : ad.category;
      media.append(badge);
      const body = document.createElement('div');
      body.className = 'sq-listing-body';
      const title = document.createElement('h3');
      title.textContent = ad.title;
      const place = document.createElement('p');
      place.textContent = `⌖ ${ad.wilaya}، الجزائر`;
      const price = document.createElement('strong');
      price.className = 'sq-price';
      price.textContent = `${Number(ad.price).toLocaleString('fr-DZ')} دج`;
      body.append(title, place, price);
      if (ad.phone) {
        const contact = document.createElement('a');
        contact.className = 'sq-contact';
        contact.href = `tel:${ad.phone}`;
        contact.textContent = 'اتصل بالبائع';
        body.append(contact);
      }
      card.append(media, body);
      target.append(card);
    }
  }

  root.addEventListener('click', event => {
    const filter = event.target.closest('[data-category]');
    if (!filter || !root.contains(filter)) return;
    category = filter.dataset.category;
    const categorySelect = $('#sq-category-select');
    if (categorySelect) categorySelect.value = category;
    renderCategories();
    renderFilters();
    renderAds();
    if (filter.closest('#sq-category-grid')) $('#listings').scrollIntoView({behavior: 'smooth'});
  });

  const searchForm = $('#sq-search-form');
  if (searchForm) searchForm.addEventListener('submit', event => {
    event.preventDefault();
    query = $('#sq-query').value;
    category = $('#sq-category-select').value;
    wilaya = $('#sq-wilaya').value;
    renderCategories();
    renderFilters();
    renderAds();
    $('#listings').scrollIntoView({behavior: 'smooth'});
  });

  const form = $('#sq-ad-form');
  const imageInput = $('#sq-images-input');
  const videoInput = $('#sq-video-input');
  const imagePreview = $('#sq-image-preview');
  const videoPreview = $('#sq-video-preview');
  const maximumUpload = Number(SouqnaDZ.maxUploadBytes) || 0;
  const imageLimit = Math.min(8 * 1024 * 1024, maximumUpload || 8 * 1024 * 1024);
  const videoLimit = Math.min(25 * 1024 * 1024, maximumUpload || 25 * 1024 * 1024);
  function renderFilePreview(input, target, isVideo) {
    if (!input || !target) return;
    for (const child of target.querySelectorAll('[data-object-url]')) URL.revokeObjectURL(child.dataset.objectUrl);
    target.replaceChildren();
    for (const file of Array.from(input.files || [])) {
      const media = document.createElement(isVideo ? 'video' : 'img');
      const objectUrl = URL.createObjectURL(file);
      media.dataset.objectUrl = objectUrl;
      media.src = objectUrl;
      if (isVideo) { media.controls = true; media.preload = 'metadata'; media.playsInline = true; }
      else { media.alt = file.name; }
      const caption = document.createElement('span');
      caption.textContent = `${file.name} · ${(file.size / (1024 * 1024)).toFixed(1)} MB`;
      const item = document.createElement('div');
      item.className = 'sq-media-preview-item';
      item.append(media, caption);
      target.append(item);
    }
  }
  imageInput?.addEventListener('change', () => renderFilePreview(imageInput, imagePreview, false));
  videoInput?.addEventListener('change', () => renderFilePreview(videoInput, videoPreview, true));
  if (form) form.addEventListener('submit', async event => {
    event.preventDefault();
    const message = $('#sq-form-message');
    const submitButton = form.querySelector('[type="submit"]');
    const images = Array.from(imageInput?.files || []);
    const videos = Array.from(videoInput?.files || []);
    if (images.length > 4) { message.textContent = 'يمكنك اختيار 4 صور كحد أقصى.'; return; }
    if (images.some(file => !['image/jpeg','image/png','image/webp'].includes(file.type) || file.size > imageLimit)) { message.textContent = `اختر صور JPG أو PNG أو WebP، لا يتجاوز حجم كل منها ${(imageLimit / (1024 * 1024)).toFixed(0)}MB.`; return; }
    if (videos.length > 1 || videos.some(file => !['video/mp4','video/webm'].includes(file.type) || file.size > videoLimit)) { message.textContent = `اختر فيديو MP4 أو WebM واحداً، لا يتجاوز ${(videoLimit / (1024 * 1024)).toFixed(0)}MB.`; return; }
    const totalUpload = [...images, ...videos].reduce((total, file) => total + file.size, 0);
    if (Number(SouqnaDZ.maxPostBytes) > 0 && totalUpload > Number(SouqnaDZ.maxPostBytes)) { message.textContent = 'مجموع حجم الملفات يتجاوز حد الرفع الكلي للاستضافة.'; return; }
    const payload = new FormData(form);
    const params = new URLSearchParams(location.search);
    payload.set('consent', form.elements.consent.checked ? '1' : '0');
    payload.set('referral', params.get('ref') || '');
    message.textContent = 'جارٍ رفع الوسائط وإرسال الإعلان للمراجعة…';
    submitButton.disabled = true;
    try {
      const response = await fetch(`${api}/ads`, {
        method: 'POST',
        headers: {'X-WP-Nonce':SouqnaDZ.restNonce},
        body: payload
      });
      const result = await response.json().catch(() => null);
      if (!response.ok) throw new Error(result?.message || 'تعذّر رفع الملفات؛ تحقق من حدود الرفع في الاستضافة ثم أعد المحاولة.');
      const destination = new URL(SouqnaDZ.pageUrl, location.origin);
      destination.searchParams.set('souqna_followup', '1');
      destination.searchParams.set('token', result.trackingToken);
      destination.searchParams.set('code', result.referralCode);
      location.assign(destination.href);
    } catch (error) {
      message.textContent = error.message;
      submitButton.disabled = false;
    }
  });

  if (root.dataset.followup === '1') {
    let polling;
    const token = root.dataset.token || '';
    const code = root.dataset.code || '';
    const states = {
      pending: ['…', 'إعلانك قيد المراجعة', 'تُحدّث هذه الصفحة تلقائياً كل 30 ثانية.'],
      approved: ['✓', 'تمت الموافقة على إعلانك', 'أصبح إعلانك منشوراً في سوقنا. شكراً لاختيارك منصتنا.'],
      rejected: ['!', 'لم تتم الموافقة على الإعلان', 'راجع بيانات إعلانك ويمكنك إرسال نسخة مصححة للمراجعة.']
    };
    async function referralStats() {
      if (!code) return;
      const box = $('#sq-referral');
      box.hidden = false;
      const share = new URL(SouqnaDZ.pageUrl, location.origin);
      share.searchParams.set('ref', code);
      $('#sq-referral-link').value = share.href;
      try {
        const response = await fetch(`${api}/referrals/${encodeURIComponent(code)}`, {cache:'no-store'});
        const result = await response.json();
        if (!response.ok) throw new Error(result.message);
        $('#sq-total').textContent = result.total;
        $('#sq-pending').textContent = result.pending;
        $('#sq-approved').textContent = result.approved;
      } catch {
        $('#sq-total').textContent = '—';
        $('#sq-pending').textContent = '—';
        $('#sq-approved').textContent = '—';
      }
    }
    async function refresh() {
      if (!token) {
        $('#sq-status-title').textContent = 'رابط المتابعة غير مكتمل';
        $('#sq-status-message').textContent = 'استخدم الرابط الذي ظهر لك بعد إرسال الإعلان.';
        return;
      }
      try {
        const response = await fetch(`${api}/status/${encodeURIComponent(token)}`, {cache:'no-store'});
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'تعذّر التحقق من الحالة.');
        const state = states[result.status];
        if (!state) throw new Error('حالة غير معروفة.');
        $('#sq-status-mark').textContent = state[0];
        $('#sq-status-title').textContent = state[1];
        $('#sq-status-message').textContent = state[2];
        $('#sq-status-mark').className = `sq-status-mark ${result.status}`;
        if (result.status === 'approved') await referralStats();
        else $('#sq-referral').hidden = true;
        if (result.status !== 'pending') clearInterval(polling);
      } catch (error) {
        $('#sq-status-title').textContent = 'تعذّر تحديث الحالة الآن';
        $('#sq-status-message').textContent = `${error.message} سنحاول لاحقاً.`;
      }
    }
    $('#sq-copy')?.addEventListener('click', async () => {
      const button = $('#sq-copy');
      try { await navigator.clipboard.writeText($('#sq-referral-link').value); }
      catch { $('#sq-referral-link').select(); document.execCommand('copy'); }
      button.textContent = 'تم النسخ';
      setTimeout(() => { button.textContent = 'نسخ الرابط'; }, 1800);
    });
    refresh();
    polling = setInterval(refresh, 30000);
  } else {
    renderCategories();
    renderFilters();
    renderAds();
    const inviteName = $('#sq-invite-name');
    const inviteType = $('#sq-invite-type');
    const inviteText = () => {
      const name = inviteName?.value.trim();
      const subject = name ? `حاب ندعوك أنت و${name}` : 'حاب ندعوك';
      return `السلام عليكم، ${subject} للانضمام إلى سوقنا DZ، سوق جزائري للإعلانات. تقدر تعرض نشاطك كـ${inviteType?.value || 'محل أو متجر'} وتوصل لناس يبحثوا في ولايتك.\n\nاكتشف سوقنا وأضف إعلانك من هنا: ${SouqnaDZ.siteUrl}`;
    };
    const inviteStatus = $('#sq-invite-status');
    $('#sq-invite-whatsapp')?.addEventListener('click', () => window.open(`https://wa.me/?text=${encodeURIComponent(inviteText())}`, '_blank', 'noopener,noreferrer'));
    $('#sq-invite-facebook')?.addEventListener('click', () => { window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(SouqnaDZ.siteUrl)}`, '_blank', 'noopener,noreferrer'); inviteStatus.textContent='ستفتح مشاركة الرابط على Facebook؛ أضف نص الدعوة هناك.'; });
    $('#sq-invite-telegram')?.addEventListener('click', () => window.open(`https://t.me/share/url?url=${encodeURIComponent(SouqnaDZ.siteUrl)}&text=${encodeURIComponent(inviteText().replace(SouqnaDZ.siteUrl, '').trim())}`, '_blank', 'noopener,noreferrer'));
    $('#sq-invite-linkedin')?.addEventListener('click', () => { window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(SouqnaDZ.siteUrl)}`, '_blank', 'noopener,noreferrer'); inviteStatus.textContent='ستفتح مشاركة الرابط على LinkedIn؛ أضف نص الدعوة هناك.'; });
    $('#sq-invite-instagram')?.addEventListener('click', async () => { try { await navigator.clipboard.writeText(inviteText()); inviteStatus.textContent='نُسخت الدعوة؛ افتح Instagram والصقها في رسالة أو قصة.'; } catch { inviteStatus.textContent='انسخ الدعوة من زر المشاركة، ثم الصقها في Instagram.'; } });
    $('#sq-invite-share')?.addEventListener('click', async () => {
      try {
        if (navigator.share) await navigator.share({title:'دعوة إلى سوقنا DZ', text:inviteText()});
        else { await navigator.clipboard.writeText(inviteText()); inviteStatus.textContent='تم نسخ نص الدعوة.'; }
      } catch (error) {
        if (error.name !== 'AbortError') inviteStatus.textContent='تعذّرت المشاركة؛ جرّب نسخ الدعوة.';
      }
    });
    $('#sq-invite-copy')?.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(inviteText()); inviteStatus.textContent='تم نسخ نص الدعوة.'; }
      catch { inviteStatus.textContent='تعذّر النسخ تلقائياً؛ حدّد نص الدعوة من زر المشاركة.'; }
    });
    $('#sq-invite-email')?.addEventListener('click', event => {
      event.currentTarget.href=`mailto:?subject=${encodeURIComponent('دعوة للانضمام إلى سوقنا DZ')}&body=${encodeURIComponent(inviteText())}`;
    });
    const ref = new URLSearchParams(location.search).get('ref');
    if (ref) {
      const notice = document.createElement('p');
      notice.className = 'sq-ref-notice';
      notice.textContent = 'وصلت عبر رابط إحالة. بعد الموافقة على إعلانك ستظهر لك إحصاءات الإحالات في صفحة المتابعة.';
      form?.prepend(notice);
    }
  }
})();
