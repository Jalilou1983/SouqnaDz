const resources = [
  {
    id: 'listing-checklist',
    category: 'دليل البيع',
    icon: '✎',
    theme: 'mint',
    title: 'إعلان واضح يبيع أسرع',
    excerpt: 'عنوان دقيق، صور حقيقية ومعلومات كاملة: خطوات بسيطة ترفع ثقة المشتري.',
    reading: 'دقيقتان',
    intro: 'الإعلان الجيد يجاوب على أسئلة المشتري قبل ما يبعثلك. خليه واضح وصادق، وسهّل عليه يعرف واش تبيع وكيف يتواصل معاك.',
    points: [
      'اكتب اسم المنتج والموديل والحالة في العنوان، بدل عبارات عامة مثل «فرصة» فقط.',
      'صوّر المنتج بنفسك في ضوء واضح ومن أكثر من زاوية، وأظهر أي عيب مهم.',
      'اذكر السعر بالدينار، الولاية، حالة المنتج وأي تفاصيل تؤثر على قرار الشراء.',
      'راجع رقم الهاتف والوصف قبل الإرسال، ولا تضع بيانات شخص آخر دون إذنه.',
      'تواصل داخل مكان عام وآمن عند المعاينة، وتأكد من الدفع قبل تسليم المنتج.'
    ]
  },
  {
    id: 'ai-description',
    category: 'الذكاء الاصطناعي',
    icon: '✦',
    theme: 'lavender',
    title: 'استخدم الذكاء الاصطناعي لكتابة وصف إعلانك',
    excerpt: 'حوّل ملاحظاتك إلى وصف مرتب، مع مراجعة كل معلومة قبل النشر.',
    reading: '3 دقائق',
    intro: 'يمكن لمساعد الكتابة أن يرتب أفكارك، لكنه لا يعرف المنتج كما تعرفه أنت. أعطه معلومات صحيحة فقط، ثم راجع النص كلمة بكلمة.',
    points: [
      'اكتب له: «رتّب المعلومات التالية في وصف قصير وواضح لإعلان بيع، ولا تضف أي معلومة غير موجودة».',
      'زوّده بنوع المنتج وموديله وحالته وسعره ومكانه وأبرز الملاحظات التي تريد ذكرها.',
      'احذف أي ميزة أو ضمان أو حالة ممتازة لم تؤكدها بنفسك.',
      'لا تلصق أرقام هواتف الآخرين أو بيانات زبائنك أو معلومات خاصة في أدوات عامة.',
      'اقرأ النسخة النهائية باللهجة أو اللغة المناسبة لمشتريك، وعدّلها لتبدو طبيعية.'
    ]
  },
  {
    id: 'seller-toolkit',
    category: 'أدوات البائع',
    icon: '▦',
    theme: 'amber',
    title: 'عدة رقمية بسيطة للبائع الصغير',
    excerpt: 'ابدأ بأدوات تعرفها لتنظيم الصور، الطلبات والمتابعة—بدون اشتراكات كثيرة.',
    reading: 'دقيقتان',
    intro: 'ما تحتاجش عشرات التطبيقات حتى تبدأ. مجموعة صغيرة ومنظمة تكفي لمتابعة الإعلانات والرسائل والمصاريف اليومية.',
    points: [
      'احتفظ بصور منتجاتك في مجلدات مرتبة حسب المنتج أو تاريخ التصوير.',
      'استخدم جدولاً بسيطاً لتسجيل اسم المنتج والسعر وتاريخ النشر وحالة البيع.',
      'حدّد وقتاً يومياً للرد على الاستفسارات، وسجّل الطلبات الجادة حتى لا تنساها.',
      'فعّل قفل الهاتف والتحقق بخطوتين على حساباتك، ولا تشارك رموز الدخول مع أحد.',
      'ابدأ بالأدوات المجانية أو المتاحة لديك، ولا تشترك في خدمة مدفوعة قبل فهم تكلفتها وشروطها.'
    ]
  },
  {
    id: 'digital-offers',
    category: 'العروض والشفافية',
    icon: '٪',
    theme: 'blue',
    title: 'كيف تتحقق من عرض رقمي قبل الاشتراك؟',
    excerpt: 'تاريخ الانتهاء، التجديد، العملة وشروط الإلغاء أهم من نسبة الخصم الكبيرة.',
    reading: '3 دقائق',
    intro: 'العروض تتغير بسرعة. لا تعتمد على لقطة شاشة قديمة أو عنوان جذاب؛ ارجع دائماً إلى صفحة الشركة الرسمية واقرأ تفاصيل الاشتراك.',
    points: [
      'تحقق من تاريخ انتهاء العرض ومن الدول التي يشملها، ومن الصفحة الرسمية للمزود.',
      'قارن سعر الفترة المخفضة بسعر التجديد بعد انتهائها، وانتبه لمدة الالتزام.',
      'تأكد من العملة والضرائب وطريقة الدفع، خصوصاً إذا كان الاشتراك بعملة أجنبية.',
      'اقرأ شروط التجربة المجانية والإلغاء وسياسة استرجاع الأموال قبل إدخال بيانات الدفع.',
      'إذا كان الرابط تابعاً أو قد يحقق ناشره عمولة، يجب الإفصاح عن ذلك بوضوح.'
    ]
  }
];

const resourceGrid = document.querySelector('#resourceGrid');
const resourceFilters = document.querySelector('#resourceFilters');
const resourceCount = document.querySelector('#resourceCount');
const resourceDialog = document.querySelector('#resourceDialog');
let activeResourceCategory = 'الكل';

function renderResources() {
  const categories = ['الكل', ...new Set(resources.map(resource => resource.category))];
  resourceFilters.replaceChildren();
  for (const category of categories) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = `resource-filter${activeResourceCategory === category ? ' active' : ''}`;
    button.textContent = category;
    button.setAttribute('aria-pressed', String(activeResourceCategory === category));
    button.addEventListener('click', () => {
      activeResourceCategory = category;
      renderResources();
    });
    resourceFilters.append(button);
  }

  const visible = resources.filter(resource => activeResourceCategory === 'الكل' || resource.category === activeResourceCategory);
  resourceCount.textContent = `${visible.length} ${visible.length === 1 ? 'دليل' : 'أدلة'}`;
  resourceGrid.replaceChildren();
  for (const resource of visible) {
    const card = document.createElement('article');
    card.className = 'resource-card';
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'resource-card-button';
    button.setAttribute('aria-haspopup', 'dialog');
    button.setAttribute('aria-label', `اقرأ: ${resource.title}`);
    button.innerHTML = `<span class="resource-visual ${resource.theme}" aria-hidden="true"><span>${resource.icon}</span><small>دليل سوقنا</small></span><span class="resource-card-content"><span class="resource-meta"><span>${resource.category}</span><span>${resource.reading}</span></span><strong>${resource.title}</strong><span class="resource-excerpt">${resource.excerpt}</span><span class="resource-read">اقرأ الدليل <b aria-hidden="true">←</b></span></span>`;
    button.addEventListener('click', () => openResource(resource));
    card.append(button);
    resourceGrid.append(card);
  }
}

function openResource(resource) {
  document.querySelector('#resourceDialogKicker').textContent = `${resource.category} · ${resource.reading}`;
  document.querySelector('#resourceDialogTitle').textContent = resource.title;
  const body = document.querySelector('#resourceDialogBody');
  body.replaceChildren();
  const intro = document.createElement('p');
  intro.textContent = resource.intro;
  body.append(intro);
  const list = document.createElement('ul');
  for (const point of resource.points) {
    const item = document.createElement('li');
    item.textContent = point;
    list.append(item);
  }
  body.append(list);
  resourceDialog.showModal();
}

document.querySelector('#closeResource').addEventListener('click', () => resourceDialog.close());
resourceDialog.addEventListener('click', event => {
  if (event.target === resourceDialog) resourceDialog.close();
});
renderResources();
