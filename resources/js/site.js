/** Makes the photos of a series open full screen. */
const startViewer = (viewer, signal) => {
  const strip = viewer.querySelector('[data-strip]');
  const counter = viewer.querySelector('[data-counter]');
  const slides = [...strip.children];
  const thumbs = [...document.querySelectorAll('[data-photo]')];
  let current = 0;

  /** Changes the page while the photo travels between the series and the viewer. */
  const travel = (from, change, to) => {
    if (!document.startViewTransition || matchMedia('(prefers-reduced-motion: reduce)').matches) {
      change();
      return;
    }

    const before = [from, to].map((image) => image.style.viewTransitionName);
    from.style.viewTransitionName = 'photo';
    document.startViewTransition(() => {
      from.style.viewTransitionName = before[0];
      change();
      to.style.viewTransitionName = 'photo';
    }).finished.finally(() => {
      to.style.viewTransitionName = before[1];
    });
  };

  const imageOf = (index) => slides[index].querySelector('img');
  const thumbOf = (index) => thumbs[index].querySelector('img');

  const show = (index, behavior = 'smooth') => {
    current = Math.max(0, Math.min(index, slides.length - 1));
    strip.scrollTo({left: current * strip.clientWidth, behavior});
    update();
  };

  const update = () => {
    counter.textContent = `${current + 1} / ${slides.length}`;
    viewer.querySelector('[data-previous]').disabled = current === 0;
    viewer.querySelector('[data-next]').disabled = current === slides.length - 1;
    [current, current + 1].forEach((index) => slides[index] && (imageOf(index).loading = 'eager'));
  };

  const close = (withKeyboard = false) => {
    const index = current;
    thumbs[index].scrollIntoView({block: 'nearest', behavior: 'instant'});
    travel(imageOf(index), () => {
      viewer.close();
      thumbs[index].focus({preventScroll: true, focusVisible: withKeyboard});
    }, thumbOf(index));
  };

  thumbs.forEach((thumb, index) => thumb.addEventListener('click', () => {
    travel(thumbOf(index), () => {
      viewer.showModal();
      show(index, 'instant');
    }, imageOf(index));
  }, {signal}));

  strip.addEventListener('scroll', () => {
    const index = Math.round(strip.scrollLeft / strip.clientWidth);

    if (index !== current) {
      current = index;
      update();
    }
  }, {passive: true, signal});

  viewer.querySelector('[data-previous]').addEventListener('click', () => show(current - 1), {signal});
  viewer.querySelector('[data-next]').addEventListener('click', () => show(current + 1), {signal});
  viewer.querySelector('[data-close]').addEventListener('click', (event) => close(event.detail === 0), {signal});
  viewer.addEventListener('cancel', (event) => {
    event.preventDefault();
    close(true);
  }, {signal});
  viewer.addEventListener('keydown', (event) => {
    const step = {ArrowLeft: -1, ArrowRight: 1}[event.key];

    if (step) {
      event.preventDefault();
      show(current + step);
    }
  }, {signal});
  addEventListener('resize', () => viewer.open && show(current, 'instant'), {signal});
};

/** Email addresses arrive scrambled, so that address collectors don't find them. */
const showEmails = () => {
  document.querySelectorAll('[data-email]').forEach((text) => text.replaceWith(atob(text.dataset.email)));
  document.querySelectorAll('[data-mailto]').forEach((link) => {
    link.href = `mailto:${atob(link.dataset.mailto)}`;
  });
};

// Pages open without a reload, so each new page starts its own viewer and the last page's one is let go.
let leaving = new AbortController();

document.addEventListener('livewire:navigated', () => {
  showEmails();
  leaving.abort();
  leaving = new AbortController();

  const viewer = document.querySelector('[data-viewer]');

  if (viewer) {
    startViewer(viewer, leaving.signal);
  }
});

document.addEventListener('contextmenu', (event) => {
  if (event.target instanceof HTMLImageElement) {
    event.preventDefault();
  }
});
