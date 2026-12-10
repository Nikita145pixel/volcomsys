/* Общие интерактивные элементы сайта. */
(() => {
  'use strict';
  const initMobileMenu = () => {
    const button=document.querySelector('.menu-toggle'), menu=document.querySelector('.mobile-nav');
    if (!button || !menu) return;
    const close=()=>{menu.classList.remove('open');button.setAttribute('aria-expanded','false');button.setAttribute('aria-label','Открыть меню');};
    button.addEventListener('click',()=>{const opened=menu.classList.toggle('open');button.setAttribute('aria-expanded',String(opened));button.setAttribute('aria-label',opened?'Закрыть меню':'Открыть меню');});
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
