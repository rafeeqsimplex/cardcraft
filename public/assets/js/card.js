/**
 * CardCraft — Public Card Interactivity
 * Click tracking, Lazy YouTube, Gallery Lightbox, Share API, Copy UPI, QR Modal
 */
(function () {
  const cfg = window.CARDCRAFT_CARD || {};

  function trackEvent(eventType) {
    if (!cfg.cardId || !cfg.trackUrl) return;
    const payload = new URLSearchParams({ card_id: String(cfg.cardId), event: eventType });
    if (navigator.sendBeacon) {
      navigator.sendBeacon(cfg.trackUrl, payload);
    } else {
      fetch(cfg.trackUrl, { method: 'POST', body: payload, keepalive: true }).catch(() => {});
    }
  }

  // Track action clicks
  document.addEventListener('click', function (e) {
    const tracked = e.target.closest('[data-track]');
    if (tracked) {
      trackEvent(tracked.getAttribute('data-track'));
    }
  });

  // Lazy-load YouTube iframe on click
  document.querySelectorAll('.yt-facade').forEach((box) => {
    box.addEventListener('click', function () {
      const ytId = box.getAttribute('data-yt-id');
      if (!ytId || box.querySelector('iframe')) return;
      const iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(ytId) + '?autoplay=1&rel=0';
      iframe.title = 'YouTube video player';
      iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      iframe.allowFullscreen = true;
      box.innerHTML = '';
      box.appendChild(iframe);
    });
  });

  // Web Share API + Clipboard fallback
  document.querySelectorAll('[data-share-card]').forEach((btn) => {
    btn.addEventListener('click', async function () {
      trackEvent('share');
      const shareData = {
        title: cfg.title || document.title,
        text: cfg.tagline || 'Check out this Digital Visiting Card',
        url: cfg.url || window.location.href,
      };
      if (navigator.share) {
        try {
          await navigator.share(shareData);
          return;
        } catch (err) {
          if (err && err.name === 'AbortError') return;
        }
      }
      try {
        await navigator.clipboard.writeText(shareData.url);
        window.showToast('Card link copied to clipboard!');
      } catch (_) {
        window.prompt('Copy card link:', shareData.url);
      }
    });
  });

  // Copy UPI ID
  document.querySelectorAll('[data-copy-text]').forEach((btn) => {
    btn.addEventListener('click', async function () {
      const text = btn.getAttribute('data-copy-text');
      if (!text) return;
      try {
        await navigator.clipboard.writeText(text);
        window.showToast('Copied: ' + text);
      } catch (_) {
        window.prompt('Copy:', text);
      }
    });
  });

  // Gallery Lightbox
  const galleryItems = Array.from(document.querySelectorAll('.gallery-thumb'));
  const lightbox = document.getElementById('cc-lightbox');
  const lbImg = document.getElementById('cc-lightbox-img');
  const lbCap = document.getElementById('cc-lightbox-cap');
  let currentIdx = 0;

  function openLightbox(idx) {
    if (!lightbox || !galleryItems[idx]) return;
    currentIdx = idx;
    const item = galleryItems[idx];
    lbImg.src = item.getAttribute('data-full') || item.querySelector('img').src;
    lbCap.textContent = item.getAttribute('data-caption') || '';
    lightbox.classList.add('open');
  }

  function closeLightbox() {
    if (lightbox) lightbox.classList.remove('open');
  }

  galleryItems.forEach((item, idx) => {
    item.addEventListener('click', () => openLightbox(idx));
  });

  if (lightbox) {
    document.getElementById('cc-lb-close')?.addEventListener('click', closeLightbox);
    document.getElementById('cc-lb-prev')?.addEventListener('click', () => {
      openLightbox((currentIdx - 1 + galleryItems.length) % galleryItems.length);
    });
    document.getElementById('cc-lb-next')?.addEventListener('click', () => {
      openLightbox((currentIdx + 1) % galleryItems.length);
    });
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') openLightbox((currentIdx - 1 + galleryItems.length) % galleryItems.length);
      if (e.key === 'ArrowRight') openLightbox((currentIdx + 1) % galleryItems.length);
    });
  }

  // QR Modal
  const qrModal = document.getElementById('cc-qr-modal');
  const qrImg = document.getElementById('cc-qr-img');
  const qrDownload = document.getElementById('cc-qr-download');

  function getQrApiUrl(dataUrl) {
    return 'https://api.qrserver.com/v1/create-qr-code/?size=320x320&margin=10&data=' + encodeURIComponent(dataUrl);
  }

  document.querySelectorAll('[data-open-qr]').forEach((btn) => {
    btn.addEventListener('click', function () {
      if (!qrModal) return;
      const targetUrl = cfg.url || window.location.href;
      if (qrImg && !qrImg.src) {
        qrImg.src = getQrApiUrl(targetUrl);
      }
      qrModal.classList.add('open');
    });
  });

  document.getElementById('cc-qr-close')?.addEventListener('click', () => qrModal?.classList.remove('open'));
  qrModal?.addEventListener('click', (e) => {
    if (e.target === qrModal) qrModal.classList.remove('open');
  });

  if (qrDownload) {
    qrDownload.addEventListener('click', async function () {
      const targetUrl = cfg.url || window.location.href;
      const qrSrc = getQrApiUrl(targetUrl);
      try {
        const res = await fetch(qrSrc);
        const blob = await res.blob();
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = (cfg.slug || 'digital-card') + '-qr.png';
        a.click();
        URL.revokeObjectURL(a.href);
      } catch (_) {
        window.open(qrSrc, '_blank');
      }
    });
  }
})();
