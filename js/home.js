(() => {
 'use strict';
 // Visitor statistics (track.php). Prefetched pages do not run scripts, so only real visits count.
 const track = type => {
   const data = new URLSearchParams({type, page: document.body.dataset.page || 'home'});
   navigator.sendBeacon?.(new URL('../track.php', scriptUrl), data);
 };
 const scriptUrl = document.currentScript.src;
 track('view');
 document.addEventListener('click', event => {
   const href = event.target.closest?.('a[href]')?.href || '';
   const type = href.startsWith('tel:') ? 'phone' : href.startsWith('mailto:') ? 'mail' : /\.pdf($|[?#])/i.test(href) ? 'download' : '';
   if (type) track(type);
 }, true);
 const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
 const nav = document.querySelector('.h-nav');
 const progress = document.querySelector('.h-reading-progress');
  let framePending = false;
 const renderScroll = () => {
   framePending = false;
   nav?.classList.toggle('is-scrolled', window.scrollY > 16);
   const max = document.documentElement.scrollHeight - window.innerHeight;
   if (progress) progress.style.transform = `scaleX(${max > 0 ? Math.min(1, window.scrollY / max) : 0})`;
 };
 const queueScroll = () => { if (!framePending) { framePending = true; requestAnimationFrame(renderScroll); } };
 window.addEventListener('scroll', queueScroll, {passive:true});
 window.addEventListener('resize', queueScroll, {passive:true});
 renderScroll();
 // Keep the native browser scroll and anchor history; no scroll hijacking.
 document.querySelectorAll('a[href^="#"]').forEach(link => link.addEventListener('click', event => {
   const target = document.getElementById(link.getAttribute('href').slice(1));
   if (!target) return;
   event.preventDefault();
   target.scrollIntoView({behavior:reduced.matches || event.detail === 0 ? 'instant' : 'smooth',block:'start'});
   history.replaceState(null, '', link.getAttribute('href'));
   target.setAttribute('tabindex','-1');
   target.focus({preventScroll:true});
 }));
 // Native details provides keyboard support and a readable no-JS menu.
 const menus = [...document.querySelectorAll('.h-dropdown')];
 menus.forEach(menu => menu.addEventListener('toggle',() => {
   if (menu.open) menus.forEach(other => { if (other !== menu) other.open = false; });
 }));
 document.addEventListener('click',event => menus.forEach(menu => { if (!menu.contains(event.target)) menu.open = false; }));
 document.addEventListener('keydown',event => {
   if (event.key === 'Escape') menus.forEach(menu => { if (menu.open) { menu.open = false; menu.querySelector('summary').focus(); } });
 });
 // Mobile menu: toggle button, Escape, outside click, and auto-close when leaving the mobile breakpoint.
 const menuButton = document.querySelector('.h-menu-toggle');
 const mobileMenu = document.getElementById('h-mobile-menu');
 if (menuButton && mobileMenu) {
   const wide = window.matchMedia('(min-width: 1081px)');
   const setMenu = (open, returnFocus = false) => {
     mobileMenu.hidden = !open;
     menuButton.setAttribute('aria-expanded', String(open));
     menuButton.setAttribute('aria-label', open ? menuButton.dataset.closeLabel : menuButton.dataset.openLabel);
     document.body.classList.toggle('h-menu-open', open);
     if (open) menus.forEach(menu => { menu.open = false; });
     if (!open && returnFocus) menuButton.focus();
   };
   menuButton.addEventListener('click', () => setMenu(mobileMenu.hidden));
   mobileMenu.addEventListener('click', event => { if (event.target.closest('a')) setMenu(false); });
   document.addEventListener('keydown', event => { if (event.key === 'Escape' && !mobileMenu.hidden) setMenu(false, true); });
   document.addEventListener('click', event => { if (!mobileMenu.hidden && !mobileMenu.contains(event.target) && !menuButton.contains(event.target)) setMenu(false); });
   wide.addEventListener('change', () => { if (wide.matches) setMenu(false); });
 }
 // Load one real factory banner at a time; the first frame is visible without JavaScript.
 const banners = [...document.querySelectorAll('.hv-slides .hv-bg')];
 if (banners.length > 1) {
   let activeBanner = 0;
   let bannerTimer;
   let bannerInView = true;
   let changingBanner = false;
   const shouldRotate = () => !document.hidden && bannerInView && !reduced.matches && !navigator.connection?.saveData;
   const queueBanner = () => {
     clearTimeout(bannerTimer);
     if (shouldRotate()) bannerTimer = window.setTimeout(showNextBanner, 6200);
   };
   const showNextBanner = async () => {
     if (!shouldRotate() || changingBanner) return;
     changingBanner = true;
     const nextIndex = (activeBanner + 1) % banners.length;
     const next = banners[nextIndex];
     if (next.dataset.src) {
       if (next.dataset.srcset) next.srcset = next.dataset.srcset;
       next.src = next.dataset.src;
       delete next.dataset.src;
     }
     try { if (next.decode) await next.decode(); } catch (_) {}
     if (shouldRotate() && next.complete && next.naturalWidth) {
       banners[activeBanner].classList.remove('is-active');
       next.classList.add('is-active');
       activeBanner = nextIndex;
     }
     changingBanner = false;
     queueBanner();
   };
   if ('IntersectionObserver' in window) {
     new IntersectionObserver(entries => {
       bannerInView = entries[0].isIntersecting;
       queueBanner();
     }, {threshold:.05}).observe(document.querySelector('.hv-hero'));
   }
   document.addEventListener('visibilitychange', queueBanner);
   reduced.addEventListener('change', queueBanner);
   navigator.connection?.addEventListener?.('change', queueBanner);
   queueBanner();
 }
 // A single video element plays the selected local film; inactive films stay unloaded.
 const video = document.getElementById('hero-film');
 const videoControl = document.querySelector('.h-film-toggle');
 if (video && videoControl) {
   const hero = document.querySelector('[data-film-frame]');
   const poster = document.querySelector('.hm-hero-media img');
   const filmButtons = [...document.querySelectorAll('[data-hero-film]')];
   const filmSwitcher = document.querySelector('.h-film-switcher');
   const filmName = document.querySelector('.h-film-caption [data-film-name]');
   const filmDuration = document.querySelector('[data-film-duration]');
   let activeFilm = 0;
   let sourceVersion = 0;
   const smallScreen = window.matchMedia('(max-width: 600px)');
   const lowBandwidth = () => Boolean(navigator.connection?.saveData) || /^(slow-2g|2g|3g)$/.test(navigator.connection?.effectiveType || '');
   let userHasChosenPlayback = false;
   let userPaused = reduced.matches || smallScreen.matches || lowBandwidth();
   let inView = false;
   const filmIcon = videoControl.querySelector('use');
   const iconSprite = filmIcon?.getAttribute('href')?.split('#')[0];
   const updateControl = () => {
     videoControl.setAttribute('aria-label',video.paused ? videoControl.dataset.playLabel : videoControl.dataset.pauseLabel);
     if (filmIcon && iconSprite) filmIcon.setAttribute('href',`${iconSprite}#${video.paused ? 'play' : 'pause'}`);
   };
   const syncPlayback = () => {
     if (!inView || document.hidden || userPaused) { video.pause(); return; }
     if (!video.getAttribute('src')) {
       video.src = lowBandwidth() && video.dataset.srcLite ? video.dataset.srcLite : smallScreen.matches && video.dataset.srcMobile ? video.dataset.srcMobile : video.dataset.src;
       video.load();
     }
     const version=sourceVersion;
     video.play().catch(error => {
       if (version!==sourceVersion || error.name==='AbortError') return;
       userPaused=true; videoControl.hidden=false; updateControl();
     });
   };
   const selectFilm = (next,explicit=false,instant=false) => {
     if (!filmButtons.length) return;
     activeFilm=(next+filmButtons.length)%filmButtons.length;
     const choice=filmButtons[activeFilm];
     sourceVersion++;
     video.pause();
     hero.classList.toggle('is-film-instant',instant || reduced.matches);
     video.classList.remove('is-playing');
     video.removeAttribute('src');
     video.load();
     video.dataset.src=choice.dataset.src;
     video.poster=choice.dataset.poster;
     if (poster) poster.src=choice.dataset.poster;
     if (filmName) filmName.textContent=choice.dataset.filmName;
     if (filmDuration) filmDuration.textContent=choice.dataset.duration;
     hero.dataset.activeFilm=choice.dataset.heroFilm;
     filmButtons.forEach((button,index)=>button.setAttribute('aria-pressed',String(index===activeFilm)));
     if (explicit) userPaused=false;
     videoControl.hidden=false;
     updateControl();
     syncPlayback();
   };
   filmButtons.forEach((button,index)=>button.addEventListener('click',event=>selectFilm(index,true,event.detail===0)));
   if (filmSwitcher) filmSwitcher.hidden=filmButtons.length<2;
   if (hero && filmButtons.length) hero.dataset.activeFilm=filmButtons[0].dataset.heroFilm;
   video.loop=filmButtons.length<2;
   videoControl.hidden = false;
   videoControl.addEventListener('click',() => { userHasChosenPlayback = true; userPaused = !video.paused; syncPlayback(); });
   video.addEventListener('playing',() => { video.classList.add('is-playing'); updateControl(); });
   video.addEventListener('pause',updateControl);
   video.addEventListener('ended',() => { if (!userPaused && filmButtons.length>1) selectFilm(activeFilm+1); });
   video.addEventListener('error',() => { video.classList.remove('is-playing'); videoControl.hidden = true; });
   if ('IntersectionObserver' in window) new IntersectionObserver(entries => { inView=entries[0].isIntersecting; syncPlayback(); }, {threshold:.05}).observe(hero);
   else inView=true;
   document.addEventListener('visibilitychange',syncPlayback);
   reduced.addEventListener('change',() => { if (!userHasChosenPlayback) userPaused=reduced.matches || smallScreen.matches || lowBandwidth(); syncPlayback(); });
   smallScreen.addEventListener('change',() => { if (!userHasChosenPlayback) userPaused=reduced.matches || smallScreen.matches || lowBandwidth(); syncPlayback(); });
   navigator.connection?.addEventListener?.('change',() => { if (!userHasChosenPlayback) userPaused=reduced.matches || smallScreen.matches || lowBandwidth(); syncPlayback(); });
   updateControl();
   syncPlayback();
 }
})();
