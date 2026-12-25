(() => {
  'use strict';

  const dialog = document.getElementById('cvPreviewDialog');
  if (!(dialog instanceof HTMLDialogElement)) return;

  const pagesContainer = document.getElementById('cvPreviewPages');
  const pageCount = document.getElementById('cvPreviewPageCount');
  const name = document.getElementById('cvPreviewName');
  const category = document.getElementById('cvPreviewCategory');
  const description = document.getElementById('cvPreviewDescription');
  const price = document.getElementById('cvPreviewPrice');
  const selectLink = document.getElementById('cvPreviewSelect');
  const zoomButton = document.getElementById('cvPreviewZoom');
  const closeButtons = dialog.querySelectorAll('[data-close-preview]');
  const isEnglish = () => document.documentElement.lang === 'en';

  function setZoomed(zoomed) {
    pagesContainer.classList.toggle('is-zoomed', zoomed);
    zoomButton.textContent = isEnglish()
      ? (zoomed ? 'Fit image' : 'Enlarge image')
      : (zoomed ? 'Sesuaikan ukuran' : 'Perbesar gambar');
  }

  function openPreview(button) {
    let data;
    try {
      data = JSON.parse(button.dataset.cvPreview || '');
    } catch (error) {
      console.error('Unable to read CV preview data.', error);
      return;
    }

    if (!data || typeof data !== 'object' || !Number.isInteger(data.id) || !Array.isArray(data.pages) || data.pages.length === 0) {
      console.error('CV preview data is incomplete.');
      return;
    }
    const amount = Number(data.price);
    if (!Number.isFinite(amount) || amount < 0) {
      console.error('CV preview price is invalid.');
      return;
    }

    name.textContent = data.name;
    category.textContent = data.category;
    description.textContent = data.description;
    price.textContent = `Rp ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(amount)}`;
    selectLink.href = `order.php?template=${encodeURIComponent(data.id)}`;
    pagesContainer.replaceChildren();
    setZoomed(false);

    data.pages.forEach((page, index) => {
      if (typeof page.src !== 'string' ||
        !/^(?:assets\/images|uploads\/(?:hero-showcases|template-previews))\/[a-zA-Z0-9._-]+$/.test(page.src)) {
        console.error('CV preview image path is invalid.');
        return;
      }

      const figure = document.createElement('figure');
      figure.className = 'cv-lightbox-page';
      const image = document.createElement('img');
      image.src = page.src;
      image.alt = typeof page.alt === 'string' ? page.alt : data.name;
      image.loading = index === 0 ? 'eager' : 'lazy';
      image.decoding = 'async';
      image.addEventListener('error', () => {
        const errorMessage = document.createElement('p');
        errorMessage.className = 'alert alert-error';
        errorMessage.textContent = isEnglish()
          ? 'The preview image could not be loaded.'
          : 'Gambar preview tidak dapat dimuat.';
        figure.replaceChildren(errorMessage);
      }, { once: true });

      const caption = document.createElement('figcaption');
      caption.textContent = isEnglish()
        ? `Page ${index + 1} of ${data.pages.length}`
        : `Halaman ${index + 1} dari ${data.pages.length}`;
      figure.append(image, caption);
      pagesContainer.appendChild(figure);
    });

    pageCount.textContent = isEnglish()
      ? `${data.pages.length} ${data.pages.length === 1 ? 'page' : 'pages'}`
      : `${data.pages.length} halaman`;
    document.body.classList.add('cv-preview-open');
    dialog.showModal();
  }

  document.querySelectorAll('[data-cv-preview]').forEach(button => {
    button.addEventListener('click', () => openPreview(button));
  });
  closeButtons.forEach(button => button.addEventListener('click', () => dialog.close()));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && dialog.open) {
      event.preventDefault();
      dialog.close();
    }
  });
  zoomButton.addEventListener('click', () => setZoomed(!pagesContainer.classList.contains('is-zoomed')));
  pagesContainer.addEventListener('click', event => {
    if (event.target instanceof HTMLImageElement) setZoomed(!pagesContainer.classList.contains('is-zoomed'));
  });
  dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener('close', () => document.body.classList.remove('cv-preview-open'));
})();
