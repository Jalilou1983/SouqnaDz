const params = new URLSearchParams(location.search);
const token = params.get('token') || '';
const referralCode = params.get('code') || '';
const $ = selector => document.querySelector(selector);
let pollTimer;
let parentApproved = false;

function showStatus(status) {
  const states = {
    pending: ['…', 'إعلانك قيد المراجعة', 'نحدّث هذه الصفحة تلقائياً. احتفظ بالرابط للرجوع إليه لاحقاً.', 'waiting'],
    approved: ['✓', 'تمت الموافقة على إعلانك', 'إعلانك أصبح منشوراً في سوقنا. شكراً لاختيارك منصتنا.', 'approved'],
    rejected: ['!', 'لم تتم الموافقة على الإعلان', 'راجع تفاصيل إعلانك، ويمكنك إرسال نسخة مصححة للمراجعة.', 'rejected']
  };
  const state = states[status];
  if (!state) throw new Error('حالة غير معروفة');
  $('#statusMark').textContent = state[0];
  $('#statusMark').className = `status-mark ${state[3]}`;
  $('#statusTitle').textContent = state[1];
  $('#statusMessage').textContent = state[2];
  $('#lastChecked').textContent = `آخر تحقق: ${new Date().toLocaleTimeString('ar-DZ')}`;
  parentApproved = status === 'approved';
  $('#referralBox').hidden = !parentApproved || !referralCode;
  if (parentApproved) refreshReferrals();
  if (status !== 'pending') clearInterval(pollTimer);
}

async function refreshStatus() {
  if (!token) {
    $('#statusTitle').textContent = 'رابط المتابعة غير مكتمل';
    $('#statusMessage').textContent = 'استخدم الرابط الذي ظهر لك بعد إرسال الإعلان.';
    return;
  }
  try {
    const response = await fetch(`/api/submission-status?token=${encodeURIComponent(token)}`, { cache: 'no-store' });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'تعذّر التحقق من الحالة.');
    showStatus(data.status);
  } catch (error) {
    $('#statusTitle').textContent = 'تعذّر تحديث الحالة الآن';
    $('#statusMessage').textContent = `${error.message} سنحاول مرة أخرى تلقائياً.`;
    $('#lastChecked').textContent = '';
  }
}

async function refreshReferrals() {
  if (!referralCode) return;
  $('#referralBox').hidden = false;
  $('#referralLink').value = `${location.origin}/import?ref=${encodeURIComponent(referralCode)}`;
  try {
    const response = await fetch(`/api/referral-stats?code=${encodeURIComponent(referralCode)}`, { cache: 'no-store' });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'تعذّر جلب الإحصاءات.');
    $('#refTotal').textContent = data.total;
    $('#refPending').textContent = data.pending;
    $('#refApproved').textContent = data.approved;
  } catch {
    $('#refTotal').textContent = '—';
    $('#refPending').textContent = '—';
    $('#refApproved').textContent = '—';
  }
}

$('#copyReferral').addEventListener('click', async () => {
  const button = $('#copyReferral');
  try {
    await navigator.clipboard.writeText($('#referralLink').value);
    button.textContent = 'تم النسخ';
  } catch {
    $('#referralLink').select();
    document.execCommand('copy');
    button.textContent = 'تم النسخ';
  }
  setTimeout(() => { button.textContent = 'نسخ الرابط'; }, 1800);
});

refreshStatus();
refreshReferrals();
pollTimer = setInterval(() => {
  refreshStatus();
  refreshReferrals();
}, 30000);
