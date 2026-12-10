(() => {
  'use strict';
  const pages = [
    ['Главная','Главная страница, услуги и полезная информация','/public/html/index.html','главная вода ркс волжские коммунальные системы'],
    ['О компании','Сведения о предприятии и направлениях работы','/public/html/about.html','компания предприятие история о нас'],
    ['Абонентам','Информация для физических и юридических лиц','/public/html/subscribers.html','абонент лицевой счет показания'],
    ['Отключения воды на карте','Плановые и аварийные работы, карта и список сообщений','/public/html/outages.html','отключение авария нет воды карта'],
    ['Калькулятор воды','Ориентировочный расчет платы за холодную воду и водоотведение','/public/html/water-calculator.html','калькулятор вода расчет стоимость сумма тариф'],
    ['Тарифы','Действующие тарифы на холодную воду и водоотведение','/public/html/tariffs.html','тариф стоимость цена водоотведение'],
    ['Услуги','Услуги предприятия и технологическое подключение','/public/html/services.html','услуги подключение технологическое'],
    ['Новости','Новости и объявления предприятия','/public/html/news.html','новости объявления пресс центр'],
    ['Документы','Бланки, нормативные документы и раскрытие информации','/public/html/documents.html','документы бланки pdf нормативы'],
    ['Вопросы и ответы','Ответы на частые вопросы абонентов','/public/html/faq.html','вопрос ответы помощь справка'],
    ['Галерея','Фотографии объектов, сотрудников и мероприятий','/public/html/gallery.html','фото фотографии галерея'],
    ['Контакты','Телефоны, адрес и форма обратной связи','/public/php/contacts.php','контакты телефон адрес обратная связь'],
    ['Личный кабинет','Вход, регистрация и восстановление пароля','/public/php/account.php','вход регистрация пароль личный кабинет'],
    ['Передать показания','Форма передачи показаний приборов учета','/public/php/meter-readings.php','счетчик показания вода передать'],
    ['Статус обращения','Проверить статус обращения по его номеру','/public/php/track-request.php','обращение отслеживание номер статус']
  ];
  const normalise = value => String(value || '').toLocaleLowerCase('ru').replace(/ё/g,'е').trim();
  function renderResults(container, query) {
    if (!container) return;
    const q=normalise(query);
    if (!q) { container.innerHTML='<p>Введите название услуги или раздела.</p>'; return; }
    const tokens=q.split(/\s+/).filter(Boolean);
    const matches=pages.map(page=>({page,score:tokens.reduce((sum,token)=>sum+(normalise(page.join(' ')).includes(token)?1:0),0)})).filter(x=>x.score>0).sort((a,b)=>b.score-a.score).slice(0,8);
    if (!matches.length) { container.innerHTML='<p>По вашему запросу ничего не найдено. Попробуйте другое слово.</p>'; return; }
    container.innerHTML=matches.map(({page})=>`<a class="site-search-result" href="${page[2]}"><strong>${page[0]}</strong><span>${page[1]}</span></a>`).join('');
  }

  const headerLinks = [
    ['О компании','/public/html/about.html'],['Услуги','/public/html/services.html'],['Абонентам','/public/html/subscribers.html'],
    ['Отключения','/public/html/outages.html'],['Тарифы','/public/html/tariffs.html'],['Новости','/public/html/news.html'],
    ['Документы','/public/html/documents.html'],['Контакты','/public/php/contacts.php']
  ];
  function makeNavLinks(container, includeSections) {
    if (!container) return;
    container.replaceChildren();
    headerLinks.forEach(([label,href])=>{
      const link=document.createElement('a');link.className='nav-link';link.href=href;link.textContent=label;container.appendChild(link);
    });
    if(includeSections){const all=document.createElement('a');all.className='nav-link';all.href='/public/html/sections.html';all.textContent='Все разделы';container.appendChild(all);}
  }
  function createSearchLink(){
    const a=document.createElement('button');a.type='button';a.className='search-link';a.setAttribute('aria-label','Открыть поиск по сайту');a.setAttribute('aria-expanded','false');a.title='Поиск по сайту';
    a.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>';
    return a;
  }
  function initUnifiedHeader(){
    const isAdmin=/\/admin\//i.test(location.pathname);
    // Contacts has had legacy and redesigned header markup in some deployments.
    // Keep the first real site header and remove only duplicate header wrappers.
    if (document.body.classList.contains('page-contacts')) {
      const contactHeaders = Array.from(document.querySelectorAll('header.site-header'));
      contactHeaders.slice(1).forEach(duplicate => duplicate.remove());
      // Remove the obsolete utility strip from legacy contact templates; the
      // unified header already contains the same navigation/account actions.
      document.querySelectorAll('.page-contacts .site-header .topline').forEach(strip => strip.remove());
    }
    let header=document.querySelector('.site-header');
    if(!header && !isAdmin && document.querySelector('main.auth-section')){
      header=document.createElement('header');header.className='site-header';
      const main=document.createElement('div');main.className='container header-main';header.appendChild(main);
      document.body.insertBefore(header,document.body.firstChild);
    }
    if(!header)return;
    const main=header.querySelector('.header-main')||header;
    const existingRight=header.querySelector('.header-right');
    const right=existingRight||document.createElement('div');right.classList.add('header-right');
    const legacySearchPanel=header.querySelector('.site-search');
    if(legacySearchPanel)legacySearchPanel.remove();
    let existingSearch=right.querySelector('.search-link')||right.querySelector('.search-toggle')||header.querySelector('.search-link')||header.querySelector('.search-toggle');
    if(existingSearch && existingSearch.tagName!=='BUTTON'){const button=createSearchLink();button.innerHTML=existingSearch.innerHTML;button.setAttribute('aria-label','Открыть поиск по сайту');existingSearch.replaceWith(button);existingSearch=button;}
    if(!existingSearch)existingSearch=createSearchLink();
    existingSearch.type='button';existingSearch.setAttribute('aria-label','Открыть поиск по сайту');
    const existingLogout=right.querySelector('.header-logout-form, .logout-form')||header.querySelector('.header-logout-form, .logout-form');
    let account=right.querySelector('.account-link')||header.querySelector('.account-link');
    if(account && /на главную/i.test(account.textContent||'')) account=null;
    if(!account && !existingLogout){account=document.createElement('a');account.className='account-link';account.href='/public/php/account.php';account.innerHTML='<span class="account-symbol" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.4"></circle><path d="M5.2 20c.7-3.1 3.2-4.8 6.8-4.8s6.1 1.7 6.8 4.8"></path></svg></span><span class="account-label">Личный кабинет</span>';}
    const existingToggle=right.querySelector('.menu-toggle')||header.querySelector('.menu-toggle');
    const toggle=existingToggle||document.createElement('button');
    toggle.classList.add('menu-toggle');toggle.type='button';toggle.setAttribute('aria-expanded',toggle.getAttribute('aria-expanded')||'false');toggle.setAttribute('aria-label','Открыть меню');
    if(!toggle.querySelector('.menu-toggle-label'))toggle.innerHTML='<span class="menu-toggle-label">Меню</span>';
    const brandOld=main.querySelector('.brand')||header.querySelector('.brand');
    const brand=document.createElement('a');brand.className='brand';brand.href='/public/html/index.html';brand.setAttribute('aria-label','Волжские коммунальные системы — на главную');
    brand.innerHTML='<img class="brand-logo" src="/public/images/volzhskie-kommunalnye-sistemy-logo.png" alt="Волжские коммунальные системы" width="720" height="193" decoding="async">';
    const nav=main.querySelector('.main-nav')||document.createElement('nav');nav.className='main-nav';nav.setAttribute('aria-label','Основная навигация');
    let navInner=nav.querySelector('.nav-inner');if(!navInner){navInner=document.createElement('div');navInner.className='nav-inner';nav.appendChild(navInner);}makeNavLinks(navInner,false);
    const mobile=main.querySelector('.mobile-nav')||header.querySelector('.mobile-nav')||document.createElement('nav');mobile.className='mobile-nav';mobile.setAttribute('aria-label','Мобильная навигация');makeNavLinks(mobile,true);
    right.replaceChildren(existingSearch);
    if(existingLogout)right.appendChild(existingLogout);else if(account)right.appendChild(account);
    right.appendChild(toggle);
    main.replaceChildren(brand,nav,right,mobile);
    document.body.classList.add('has-unified-site-header');
    if(toggle.dataset.mobileMenuBound!=='1'){
      toggle.dataset.mobileMenuBound='1';
      const close=()=>{mobile.classList.remove('open');toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Открыть меню');const label=toggle.querySelector('.menu-toggle-label');if(label)label.textContent='Меню';};
      toggle.addEventListener('click',()=>{const opened=mobile.classList.toggle('open');toggle.setAttribute('aria-expanded',String(opened));toggle.setAttribute('aria-label',opened?'Закрыть меню':'Открыть меню');const label=toggle.querySelector('.menu-toggle-label');if(label)label.textContent=opened?'Закрыть':'Меню';});
      document.addEventListener('click',event=>{if(!mobile.contains(event.target)&&!toggle.contains(event.target))close();});
      mobile.addEventListener('click',event=>{if(event.target.closest('a'))close();});
      document.addEventListener('keydown',event=>{if(event.key==='Escape')close();});
    }
  }
  function initHeaderSearch(){
    document.querySelectorAll('.site-header .header-right').forEach(right=>{
      const link=right.querySelector('.search-link');if(!link||link.dataset.popoverBound==='1')return;
      link.dataset.popoverBound='1';link.setAttribute('aria-expanded','false');
      const panel=document.createElement('div');panel.className='header-search-popover';panel.id='site-search';panel.hidden=true;link.setAttribute('aria-controls','site-search');
      panel.innerHTML='<strong class="header-search-heading">Поиск по сайту</strong><form class="header-search-form" role="search"><input class="header-search-input" type="search" placeholder="Услуга или раздел" aria-label="Введите поисковый запрос" autocomplete="off"><button class="header-search-submit" type="submit">Найти</button></form><div class="header-search-results" aria-live="polite"></div>';
      right.appendChild(panel);
      const input=panel.querySelector('input');const results=panel.querySelector('.header-search-results');const form=panel.querySelector('form');
      const run=()=>renderResults(results,input.value);
      const close=()=>{panel.hidden=true;link.setAttribute('aria-expanded','false');};
      link.addEventListener('click',event=>{event.preventDefault();const open=panel.hidden;panel.hidden=!open;link.setAttribute('aria-expanded',String(open));if(open){input.focus();run();}});
      input.addEventListener('input',run);form.addEventListener('submit',event=>{event.preventDefault();run();input.focus();});
      document.addEventListener('click',event=>{if(!right.contains(event.target))close();});
      document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!panel.hidden){close();link.focus();}});
    });
  }

  function initSearch() {
    document.querySelectorAll('.header-right').forEach(right=>{
      if (right.querySelector('.search-link,.search-toggle')) return;
      const link=document.createElement('button');
      link.type='button';link.className='search-link';link.setAttribute('aria-label','Поиск по сайту');link.title='Поиск по сайту';
      link.innerHTML='<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>';
      right.insertBefore(link,right.firstChild);
    });
    const searchForm=document.getElementById('siteSearchForm');
    if (searchForm) {
      const input=document.getElementById('siteSearchInput');
      const results=document.getElementById('siteSearchResults');
      const status=document.getElementById('siteSearchStatus');
      const run=()=>{renderResults(results,input?.value||'');if(status)status.textContent=(input?.value||'').trim()?'Результаты поиска по разделам сайта.':'Введите слово или название раздела.';};
      searchForm.addEventListener('submit',event=>{event.preventDefault();run();});
      input?.addEventListener('input',run);
      const params=new URLSearchParams(location.search);const initial=params.get('q');if(initial&&input){input.value=initial;run();}
    }
    document.querySelectorAll('.search-toggle').forEach(button=>{
      const panel=document.getElementById(button.getAttribute('aria-controls')||'site-search');
      if(!panel)return;
      const input=panel.querySelector('input[type="search"]');
      button.addEventListener('click',()=>{const open=panel.hidden;panel.hidden=!open;button.setAttribute('aria-expanded',String(open));if(open)input?.focus();});
      const form=panel.querySelector('form'),results=panel.querySelector('.site-search-results');
      const run=()=>renderResults(results,input?.value||'');
      form?.addEventListener('submit',event=>{event.preventDefault();run();});
      input?.addEventListener('input',run);
    });
  }
  function initActiveNavigation() {
    const filename=(location.pathname.split('/').pop()||'index.html').toLocaleLowerCase('ru');
    const routes={
      'index.html':'index.html','about.html':'about.html','management.html':'about.html','vacancies.html':'about.html',
      'subscribers.html':'subscribers.html','faq.html':'subscribers.html','personal-account-individuals.html':'subscribers.html',
      'personal-account-legal.html':'subscribers.html','how-to-connect.html':'subscribers.html','safe-home.html':'subscribers.html',
      'outages.html':'outages.html','water-calculator.html':'water-calculator.html','tariffs.html':'tariffs.html',
      'services.html':'services.html','contacts.php':'contacts.php','account.php':'account.php','login.php':'account.php','register.php':'account.php','forgot-password.php':'account.php','reset-password.php':'account.php','news.html':'news.html','gallery.html':'news.html','video.html':'news.html',
      'media.html':'news.html','newspaper.html':'news.html','documents.html':'documents.html','disclosure.html':'documents.html',
      'requisites.html':'documents.html','sections.html':'sections.html','search.html':'search.html'
    };
    const target=routes[filename];
    if(!target)return;
    document.querySelectorAll('.main-nav .nav-link,.mobile-nav .nav-link').forEach(link=>{
      const href=(link.getAttribute('href')||'').split('#')[0].split('?')[0].split('/').pop().toLocaleLowerCase('ru');
      const active=href===target;
      link.classList.toggle('active',active);
      if(active)link.setAttribute('aria-current','page');else link.removeAttribute('aria-current');
    });
  }
  function initScrollEffects() {
    const header = document.querySelector('.site-header');
    const updateHeader = () => {
      if (!header) return;
      const scrolled = window.scrollY > 24;
      header.classList.toggle('is-scrolled', scrolled);
      const logo = header.querySelector('.brand-logo');
      if (logo) {
        const sitsOverHero = document.body.classList.contains('page-reference-home') || document.body.hasAttribute('data-page-hero');
        const logoSrc = (!scrolled && sitsOverHero)
          ? '/public/images/volzhskie-kommunalnye-sistemy-logo-light.png'
          : '/public/images/volzhskie-kommunalnye-sistemy-logo.png';
        if (logo.getAttribute('src') !== logoSrc) logo.setAttribute('src', logoSrc);
      }
    };
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const selector = [
      '.reference-news-card', '.reference-quick-panel', '.reference-about-copy',
      '.reference-video-feature', '.reference-service-grid > a', '.content-layout',
      '.side-note', '.news-list article', '.gallery-grid > *', '.video-grid > *',
      '.contact-card', '.contact-photo-band', '.form-section', '.water-calculator',
      '.outage-map-wrap', '.outage-list-panel', '.outage-bottom-grid > *',
      '.quick-card', '.info-tile', '.document-card', '.service-card', '.auth-card'
    ].join(',');
    const targets = Array.from(document.querySelectorAll(selector));
    if (!targets.length) return;
    if (!('IntersectionObserver' in window)) {
      targets.forEach(element => element.classList.add('is-revealed'));
      return;
    }
    document.documentElement.classList.add('has-scroll-reveal');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: .08, rootMargin: '0px 0px -26px 0px' });
    targets.forEach((element, index) => {
      element.classList.add('reveal-on-scroll');
      element.classList.add(index % 4 === 1 ? 'reveal-soft' : (index % 4 === 2 ? 'reveal-left' : (index % 4 === 3 ? 'reveal-right' : 'reveal-rise')));
      element.style.setProperty('--reveal-delay', (index % 3) * 55 + 'ms');
      observer.observe(element);
    });
  }
  document.addEventListener('DOMContentLoaded',()=>{initUnifiedHeader();initHeaderSearch();initSearch();initActiveNavigation();initScrollEffects();});
})();
