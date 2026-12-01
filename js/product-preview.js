(() => {
 const image = document.getElementById('catalogue-model-image');
 const name = document.querySelector('[data-product-name]');
 const brand = document.querySelector('[data-product-brand]');
 const buttons = [...document.querySelectorAll('[data-product-preview]')];
 if (!image || !name || !buttons.length) return;
 let selection = 0;
 buttons.forEach(button => button.addEventListener('click', () => {
  const current = ++selection;
  const preview = new Image();
  preview.onload = () => {
   if (current !== selection) return;
   image.src = preview.src;
   image.alt = `${button.dataset.brand} ${button.dataset.model}`;
   image.dataset.fit = button.dataset.fit;
   name.textContent = button.dataset.model;
   if (brand) brand.textContent = button.dataset.brand;
   buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
  };
  preview.src = button.dataset.image;
 }));
})();
