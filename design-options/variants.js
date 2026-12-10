(() => {
  'use strict';
  document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
    const menu = document.getElementById(button.getAttribute('aria-controls'));
    if (!menu) return;
    button.addEventListener('click', () => {
      const open = menu.classList.toggle('open');
      button.setAttribute('aria-expanded', String(open));
      button.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
    });
    menu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
      menu.classList.remove('open');
      button.setAttribute('aria-expanded', 'false');
    }));
  });

  document.querySelectorAll('[data-service-search]').forEach((input) => {
    const cards = [...document.querySelectorAll('[data-service-card]')];
    const status = document.querySelector('[data-search-status]');
    const filter = () => {
      const query = input.value.trim().toLocaleLowerCase('ru');
      let shown = 0;
      cards.forEach((card) => {
        const match = !query || card.textContent.toLocaleLowerCase('ru').includes(query);
        card.hidden = !match;
        if (match) shown += 1;
      });
      if (status) status.textContent = query ? `Найдено разделов: ${shown}` : 'Показаны все разделы';
    };
    input.addEventListener('input', filter);
  });

  document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const status = form.querySelector('[data-demo-status]');
      if (status) status.textContent = 'Демо-макет: проверка формы пройдена. В рабочем проекте обращение отправляется серверному обработчику.';
      form.reset();
    });
  });
})();
