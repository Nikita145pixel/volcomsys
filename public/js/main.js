/* Общие интерактивные элементы сайта. */
(() => {
  'use strict';
  const initMobileMenu = () => {
    const button=document.querySelector('.menu-toggle'), menu=document.querySelector('.mobile-nav');
    if (!button || !menu) return;
    if (button.dataset.mobileMenuBound === '1') return;
    button.dataset.mobileMenuBound = '1';
    const label=button.querySelector('.menu-toggle-label');
    const close=()=>{menu.classList.remove('open');button.setAttribute('aria-expanded','false');button.setAttribute('aria-label','Открыть меню');if(label)label.textContent='Меню';};
    button.addEventListener('click',()=>{const opened=menu.classList.toggle('open');button.setAttribute('aria-expanded',String(opened));button.setAttribute('aria-label',opened?'Закрыть меню':'Открыть меню');if(label)label.textContent=opened?'Закрыть':'Меню';});
    document.addEventListener('click',event=>{if(!menu.contains(event.target)&&!button.contains(event.target))close();});
    menu.querySelectorAll('a').forEach(link=>link.addEventListener('click',close));
    document.addEventListener('keydown',event=>{if(event.key==='Escape')close();});
  };
  const initPasswordToggles=()=>document.querySelectorAll('[data-password-toggle]').forEach(button=>button.addEventListener('click',()=>{
    const input=document.getElementById(button.dataset.passwordToggle);if(!input)return;
    const show=input.type==='password';input.type=show?'text':'password';button.textContent=show?'Скрыть':'Показать';button.setAttribute('aria-label',show?'Скрыть пароль':'Показать пароль');
  }));
  const initAccountTypeFields=()=>{
    const selector=document.querySelector('[data-account-type-toggle]'), fields=document.querySelector('[data-account-type-fields]');
    if(!selector||!fields)return;
    const org=fields.querySelector('[name="organization_name"]'), inn=fields.querySelector('[name="inn"]');
    const update=()=>{const legal=selector.value==='legal';fields.hidden=!legal;fields.style.display=legal?'grid':'none';if(org)org.required=legal;if(inn)inn.required=legal;};
    selector.addEventListener('change',update);update();
  };
  const initForms=()=>{
    document.querySelectorAll('form[data-client-validation]').forEach(form=>form.addEventListener('submit',event=>{
      if(!form.reportValidity()){event.preventDefault();return;}
      const button=form.querySelector('button[type="submit"],input[type="submit"]');
      if(button&&!form.dataset.allowRepeat){button.disabled=true;if(button.tagName==='BUTTON')button.textContent='Отправка…';}
    }));
    document.querySelectorAll('form[data-confirm]').forEach(form=>form.addEventListener('submit',event=>{if(!window.confirm(form.dataset.confirm))event.preventDefault();}));
  };
  document.addEventListener('DOMContentLoaded',()=>{initMobileMenu();initPasswordToggles();initAccountTypeFields();initForms();});
})();


/* v3: active section state and image fallback */
(function () {
  function updateNavigation() {
    var page = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase();
    var routeMap = {
      'index.html':'index.html','about.html':'about.html','management.html':'about.html',
      'vacancies.html':'about.html','presentation.html':'about.html','honor-board.html':'about.html',
      'investments.html':'about.html','subscribers.html':'subscribers.html','faq.html':'subscribers.html',
      'personal-account-individuals.html':'subscribers.html','personal-account-legal.html':'subscribers.html',
      'how-to-connect.html':'subscribers.html','safe-home.html':'subscribers.html','service-map.html':'subscribers.html',
      'news.html':'news.html','gallery.html':'news.html','video.html':'news.html','media.html':'news.html','newspaper.html':'news.html',
      'tariffs.html':'tariffs.html','services.html':'services.html','documents.html':'documents.html',
      'disclosure.html':'documents.html','requisites.html':'documents.html','sections.html':'sections.html',
      'contacts.php':'contacts.php'
    };
    var target = routeMap[page];
    if (!target) return;
    document.querySelectorAll('.main-nav .nav-link, .mobile-nav .nav-link').forEach(function (link) {
      var href = (link.getAttribute('href') || '').split('#')[0].split('?')[0];
      var targetName = href.split('/').pop().toLowerCase();
      var active = targetName === target;
      link.classList.toggle('active', active);
      if (active) link.setAttribute('aria-current', 'page');
      else link.removeAttribute('aria-current');
    });
  }
  function enableImageFallbacks() {
    document.querySelectorAll('img[data-fallback]').forEach(function (img) {
      img.addEventListener('error', function () {
        if (img.dataset.fallbackUsed === '1') return;
        img.dataset.fallbackUsed = '1';
        img.src = img.dataset.fallback;
        img.alt = 'Иллюстративное изображение инфраструктуры водоснабжения';
      });
    });
  }
  function init() { updateNavigation(); enableImageFallbacks(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();


/* v7: working hero slider and accessible client-side site search. */
(function () {
  'use strict';
  const run = () => {
    const heroImage = document.getElementById('referenceHeroImage');
    const heroTitle = document.getElementById('home-title');
    const heroCopy = document.getElementById('referenceHeroCopy');
    const heroCta = document.getElementById('referenceHeroCta');
    const dots = Array.from(document.querySelectorAll('[data-hero-slide]'));
    if (heroImage && heroTitle && heroCopy && heroCta && dots.length) {
      const slides = [
        {
          image: '/public/images/homepage-water-panorama.webp',
          alt: 'Панорамный вид водной инфраструктуры и водного резервуара у города',
          title: 'Чистая вода —\nзалог здоровья\nи комфорта',
          copy: 'Волжские коммунальные системы обеспечивают надёжное водоснабжение для жителей Тольятти.',
          href: '/public/html/about.html',
          label: 'Узнать больше'
        },
        {
          image: 'https://volcomsys.ru/userfiles/%D0%94%D0%9E%D0%9A%D0%90-26_7.JPG',
          alt: 'Специалист РКС-Тольятти обслуживает трубопроводную арматуру',
          title: 'Надёжная работа\nгородских сетей',
          copy: 'Ежедневное обслуживание оборудования помогает поддерживать стабильную работу коммунальной инфраструктуры.',
          href: '/public/html/services.html',
          label: 'Наши услуги'
        },
        {
          image: 'https://volcomsys.ru/userfiles/%D0%91%D1%80%D1%8F%D0%BD%D1%86%D0%B5%D0%B2_%D0%A1%D0%9C_1.jpg',
          alt: 'Сотрудник РКС-Тольятти отмечен наградой за работу на объектах водоснабжения',
          title: 'Работаем для\nкомфорта Тольятти',
          copy: 'Водоснабжение и водоотведение — важная часть повседневной жизни города.',
          href: '/public/html/about.html',
          label: 'О компании'
        }
      ];
      const showSlide = (index) => {
        const slide = slides[index];
        if (!slide) return;
        heroImage.removeAttribute('srcset');
        heroImage.removeAttribute('sizes');
        heroImage.src = slide.image;
        heroImage.alt = slide.alt;
        heroTitle.textContent = slide.title;
        heroCopy.textContent = slide.copy;
        heroCta.href = slide.href;
        heroCta.textContent = slide.label;
        dots.forEach((dot, dotIndex) => {
          const active = dotIndex === index;
          dot.classList.toggle('is-current', active);
          if (active) dot.setAttribute('aria-current', 'true');
          else dot.removeAttribute('aria-current');
        });
      };
      dots.forEach((dot) => dot.addEventListener('click', () => {
        const index = Number(dot.getAttribute('data-hero-slide'));
        if (Number.isInteger(index)) showSlide(index);
      }));
      heroTitle.style.whiteSpace = 'pre-line';
      showSlide(0);
    }

    const searchForm = document.getElementById('siteSearchForm');
    const searchInput = document.getElementById('siteSearchInput');
    const searchResults = document.getElementById('siteSearchResults');
    const searchStatus = document.getElementById('siteSearchStatus');
    if (searchForm && searchInput && searchResults) {
      const pages = [
        { title: 'Главная', url: '/public/html/index.html', text: 'Чистая вода, водоснабжение и водоотведение в Тольятти', keys: 'вода город компания' },
        { title: 'О компании', url: '/public/html/about.html', text: 'Сведения о предприятии и направлениях деятельности', keys: 'история руководство организация' },
        { title: 'Услуги', url: '/public/html/services.html', text: 'Водоснабжение, водоотведение, подключение и обслуживание сетей', keys: 'сети подключение услуги' },
        { title: 'Абонентам', url: '/public/html/subscribers.html', text: 'Инструкции, сведения и полезная информация для абонентов', keys: 'абонент клиент потребитель' },
        { title: 'Личный кабинет физического лица', url: '/public/html/personal-account-individuals.html', text: 'Информация о личном кабинете для физических лиц', keys: 'показания счетчик регистрация' },
        { title: 'Личный кабинет юридического лица', url: '/public/html/personal-account-legal.html', text: 'Информация для организаций и предпринимателей', keys: 'организация юридический лицо' },
        { title: 'Тарифы и нормативы', url: '/public/html/tariffs.html', text: 'Тарифы, нормативы потребления и документы', keys: 'цены стоимость оплата' },
        { title: 'Документы', url: '/public/html/documents.html', text: 'Документы, формы, раскрытие информации', keys: 'файлы бланки нормативы' },
        { title: 'Новости', url: '/public/html/news.html', text: 'Новости предприятия и актуальная информация', keys: 'публикации события пресс центр' },
        { title: 'Фотогалерея', url: '/public/html/gallery.html', text: 'Фотографии и иллюстрации водной инфраструктуры', keys: 'фото фотографии галерея' },
        { title: 'Видео', url: '/public/html/video.html', text: 'Видеоматериалы о работе инженерных служб', keys: 'ролики медиаматериалы' },
        { title: 'Частые вопросы', url: '/public/html/faq.html', text: 'Ответы на частые вопросы абонентов', keys: 'вопрос ответ faq' },
        { title: 'Контакты', url: '/public/php/contacts.php', text: 'Адрес, телефоны и форма обратной связи', keys: 'связь телефон адрес написать' },
        { title: 'Реквизиты', url: '/public/html/requisites.html', text: 'Реквизиты и платёжные данные предприятия', keys: 'инн банковские реквизиты' },
        { title: 'Как подключиться', url: '/public/html/how-to-connect.html', text: 'Порядок подключения к системам водоснабжения и водоотведения', keys: 'технические условия подключение' }
      ];
      const normalize = (value) => value.toLocaleLowerCase('ru').replace(/ё/g, 'е').trim();
      const renderResults = (query) => {
        const normalized = normalize(query);
        searchResults.replaceChildren();
        if (!normalized) {
          if (searchStatus) searchStatus.textContent = 'Введите слово или название раздела.';
          return;
        }
        const words = normalized.split(/\s+/).filter(Boolean);
        const matches = pages.filter((page) => {
          const haystack = normalize(page.title + ' ' + page.text + ' ' + page.keys);
          return words.every((word) => haystack.includes(word));
        });
        if (!matches.length) {
          if (searchStatus) searchStatus.textContent = 'По вашему запросу ничего не найдено. Попробуйте другое слово.';
          return;
        }
        if (searchStatus) searchStatus.textContent = 'Найдено разделов: ' + matches.length;
        matches.forEach((page) => {
          const item = document.createElement('a');
          item.className = 'site-search-result';
          item.href = page.url;
          const title = document.createElement('strong');
          title.textContent = page.title;
          const text = document.createElement('span');
          text.textContent = page.text;
          item.append(title, text);
          searchResults.append(item);
        });
      };
      searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        renderResults(searchInput.value);
      });
      searchInput.addEventListener('input', () => renderResults(searchInput.value));
      const params = new URLSearchParams(window.location.search);
      if (params.get('q')) {
        searchInput.value = params.get('q');
        renderResults(searchInput.value);
      }
    }
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
  else run();
})();
