// Shared behaviour for every admin page. Pages keep working without it, only less comfortably.
(() => {
 'use strict';
 const main = document.querySelector('main');
 const text = word => window.adminText?.[word] ?? word;
 if (!main) return;

 // A reload or a later form submit must not repeat a delete or show/hide link.
 const url = new URL(location.href);
 // Dashboard shortcut: open the page's "add" window right away.
 const add = url.searchParams.has('add');
 if (add) addEventListener('load', () => document.querySelector('.page-action')?.click());
 const once = ['add', 'delete', 'toggle', 'delete_image', 'delete_video', 'delete_custom', 'delete_key'];
 if (once.some(name => url.searchParams.has(name))) {
  once.forEach(name => url.searchParams.delete(name));
  history.replaceState(null, '', url);
 }

 // One EN / TM / RU switch instead of every field three times in a row.
 const names = {en: 'English', tm: 'Türkmençe', ru: 'Русский'};
 const langOf = field => field.name.match(/_(en|tm|ru)(_multi)?$/)?.[1];
 document.querySelectorAll('main form').forEach(form => {
  const fields = [...form.querySelectorAll('input[name],textarea[name],select[name]')].filter(field => field.type !== 'hidden');
  const blocks = new Set();
  fields.filter(langOf).forEach(field => {
   const lang = langOf(field);
   let block = field;
   // Widest wrapper that still holds only this language.
   while (block.parentElement !== form && fields.every(other => !block.parentElement.contains(other) || langOf(other) === lang)) block = block.parentElement;
   if (block === field) return;
   block.dataset.langBlock = lang;
   blocks.add(block);
  });
  const langs = Object.keys(names).filter(lang => [...blocks].some(block => block.dataset.langBlock === lang));
  if (langs.length < 2) return;
  blocks.forEach(block => {
   block.querySelectorAll('h6,strong').forEach(title => { if (/\((EN|TM|RU)\)/.test(title.textContent)) title.hidden = true; });
   block.querySelectorAll('label').forEach(label => {
    label.childNodes.forEach(node => { if (node.nodeType === 3) node.textContent = node.textContent.replace(/\s*\((EN|TM|RU|English|Türkmençe|Русский)\)/, ''); });
   });
  });
  const bar = document.createElement('div');
  bar.className = 'lang-tabs';
  bar.setAttribute('role', 'group');
  bar.setAttribute('aria-label', text('Content language'));
  const refresh = () => bar.querySelectorAll('button').forEach(button => {
   const empty = fields.some(field => langOf(field) === button.dataset.lang && !field.value.trim());
   button.classList.toggle('is-empty', empty);
   button.title = empty ? text('Some fields are empty') : '';
  });
  const show = lang => {
   blocks.forEach(block => { block.hidden = block.dataset.langBlock !== lang; });
   bar.querySelectorAll('button').forEach(button => button.setAttribute('aria-pressed', button.dataset.lang === lang));
   refresh();
  };
  langs.forEach(lang => {
   const button = document.createElement('button');
   button.type = 'button';
   button.dataset.lang = lang;
   button.textContent = names[lang];
   button.addEventListener('click', () => show(lang));
   bar.append(button);
  });
  let first = [...blocks].sort((a, b) => a.compareDocumentPosition(b) & 4 ? -1 : 1)[0];
  if (first.parentElement.classList.contains('row')) {
   const cell = document.createElement('div');
   cell.className = 'col-12';
   cell.append(bar);
   first.before(cell);
  } else first.before(bar);
  show(langs[0]);
  form.addEventListener('input', refresh);
  form.closest('.modal')?.addEventListener('shown.bs.modal', () => show(langs[0]));
  // A required field in a hidden language: open that language, then show the browser's message.
  let reporting = false;
  form.addEventListener('invalid', event => {
   if (reporting || !event.target.closest('[data-lang-block][hidden]')) return;
   event.preventDefault();
   reporting = true;
   show(langOf(event.target));
   setTimeout(() => { event.target.reportValidity(); reporting = false; });
  }, true);
 });

 // Show the chosen pictures before uploading.
 document.querySelectorAll('main input[type=file]').forEach(input => {
  const preview = document.createElement('div');
  preview.className = 'file-preview';
  input.after(preview);
  const clear = () => { preview.querySelectorAll('img').forEach(image => URL.revokeObjectURL(image.src)); preview.replaceChildren(); };
  input.addEventListener('change', () => {
   clear();
   [...input.files].filter(file => file.type.startsWith('image/')).slice(0, 12).forEach(file => {
    const image = new Image();
    image.alt = file.name;
    image.src = URL.createObjectURL(file);
    preview.append(image);
   });
  });
  input.form?.addEventListener('reset', clear);
 });

 // Prevent a second click while a form is being sent.
 document.addEventListener('submit', event => {
  const button = event.submitter;
  if (event.defaultPrevented || !button) return;
  setTimeout(() => { button.disabled = true; button.setAttribute('aria-busy', 'true'); });
 });
 addEventListener('pageshow', event => { if (event.persisted) document.querySelectorAll('[aria-busy]').forEach(button => { button.disabled = false; button.removeAttribute('aria-busy'); }); });

 // Hugeicons Free (MIT), PencilEdit02 and Delete02, version 4.5.1
 const icons = {
  Edit: ['M16.4249 4.60509L17.4149 3.6151C18.2351 2.79497 19.5648 2.79497 20.3849 3.6151C21.205 4.43524 21.205 5.76493 20.3849 6.58507L19.3949 7.57506M16.4249 4.60509L9.76558 11.2644C9.25807 11.772 8.89804 12.4078 8.72397 13.1041L8 16L10.8959 15.276C11.5922 15.102 12.228 14.7419 12.7356 14.2344L19.3949 7.57506M16.4249 4.60509L19.3949 7.57506', 'M18.9999 13.5C18.9999 16.7875 18.9999 18.4312 18.092 19.5376C17.9258 19.7401 17.7401 19.9258 17.5375 20.092C16.4312 21 14.7874 21 11.4999 21H11C7.22876 21 5.34316 21 4.17159 19.8284C3.00003 18.6569 3 16.7712 3 13V12.5C3 9.21252 3 7.56879 3.90794 6.46244C4.07417 6.2599 4.2599 6.07417 4.46244 5.90794C5.56879 5 7.21252 5 10.5 5'],
  Delete: ['M18.8516 16.3743L19.5 6H4.5L5.14839 16.3743C5.315 19.0401 5.39831 20.373 6.26426 21.1865C7.13021 22 8.46571 22 11.1367 22H12.8633C15.5343 22 16.8698 22 17.7357 21.1865C18.6017 20.373 18.685 19.0401 18.8516 16.3743Z', 'M16 6H21M16 6L15.3778 4.34082C15.0007 3.33524 14.8122 2.83245 14.4402 2.50292C14.3213 2.39765 14.1904 2.3069 14.0501 2.2326C13.6109 2 13.074 2 12 2C10.926 2 10.3891 2 9.9499 2.2326C9.8096 2.3069 9.67865 2.39765 9.55982 2.50292C9.18783 2.83245 8.99928 3.33524 8.62219 4.34082L8 6M16 6H8M3 6H8', 'M9.5 11V17M14.5 11V17'],
 };
 document.querySelectorAll('main table .btn').forEach(button => {
  const name = button.textContent.trim();
  const icon = Object.keys(icons).find(word => text(word) === name);
  if (!icon) return;
  button.classList.add('btn-icon');
  button.title = name;
  button.setAttribute('aria-label', name);
  button.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + icons[icon].map(path => `<path d="${path}"/>`).join('') + '</svg>';
 });

 // Lists: labels for the phone layout, search and pages only when the list is long.
 document.querySelectorAll('main table:not(.no-dt)').forEach(table => {
  const heads = [...table.querySelectorAll('thead th')].map(head => head.textContent.trim());
  if (!heads.length) return;
  table.classList.add('stack');
  const rows = [...table.tBodies[0].rows];
  if (!rows.length) {
   const cell = table.tBodies[0].insertRow().insertCell();
   cell.colSpan = heads.length;
   cell.className = 'text-muted';
   cell.textContent = text('Nothing here yet.');
  }
  rows.forEach(row => [...row.cells].forEach((cell, index) => {
   if (cell.colSpan > 1) return;
   if (heads[index] === text('Actions')) cell.classList.add('actions');
   else cell.dataset.label = heads[index];
   if (/^\d{4}-\d\d-\d\d/.test(cell.textContent.trim())) cell.classList.add('nowrap');
   if (cell.querySelectorAll('img').length > 1) cell.classList.add('pictures');
   if (!cell.children.length && cell.textContent.trim().length > 60) {
    const text = document.createElement('span');
    text.className = 'clamp';
    text.title = text.textContent = cell.textContent.trim();
    cell.replaceChildren(text);
   }
  }));
  if (rows.length < 2 || !window.jQuery?.fn.DataTable) return;
  const long = rows.length > 10;
  jQuery(table).DataTable({
   paging: long, info: long, searching: long, lengthChange: false, pageLength: 20, autoWidth: false, order: [],
   columnDefs: [{targets: heads.flatMap((head, index) => ['Actions', 'Images', 'Image', 'PDF'].some(word => text(word) === head) ? [index] : []), orderable: false}],
   language: {search: '', searchPlaceholder: text('Search this list'), info: text('Showing _START_ to _END_ of _TOTAL_'), infoFiltered: text('(filtered from _MAX_)'), zeroRecords: text('Nothing found.'), paginate: {previous: text('Previous'), next: text('Next')}}
  });
 });
})();
