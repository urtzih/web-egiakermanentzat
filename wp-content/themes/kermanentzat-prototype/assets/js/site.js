(() => {
  const body = document.body;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const copyButtons = document.querySelectorAll('[data-copy-value]');
  const revealItems = !reduceMotion.matches && 'IntersectionObserver' in window
    ? [...document.querySelectorAll('[data-reveal]')]
    : [];

  if (!reduceMotion.matches) {
    window.requestAnimationFrame(() => body.classList.add('motion-ready'));
  }

  const mobileNav = document.querySelector('.mobile-nav');
  if (mobileNav) {
    const mobileNavSummary = mobileNav.querySelector('summary');
    const desktopNavigation = window.matchMedia('(min-width: 64rem)');
    const coveredRegions = document.querySelectorAll('main, .site-footer');

    const syncMobileNav = () => {
      const mobileMenuIsOpen = mobileNav.open && !desktopNavigation.matches;
      body.classList.toggle('mobile-menu-open', mobileMenuIsOpen);
      if (!mobileMenuIsOpen) {
        mobileNav.querySelector('.nav-group[open]')?.removeAttribute('open');
      }
      coveredRegions.forEach((region) => region.toggleAttribute('inert', mobileMenuIsOpen));
    };

    mobileNav.addEventListener('toggle', syncMobileNav);
    mobileNav.querySelectorAll('nav a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileNav.open = false;
      });
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape' || !mobileNav.open) return;
      mobileNav.open = false;
      mobileNavSummary.focus();
    });

    desktopNavigation.addEventListener('change', () => {
      if (desktopNavigation.matches) mobileNav.open = false;
      syncMobileNav();
    });

    syncMobileNav();
  }

  const desktopNav = document.querySelector('.desktop-nav');
  if (desktopNav) {
    const hoverPointer = window.matchMedia('(any-hover: hover)');
    desktopNav.querySelectorAll('.nav-group').forEach((group) => {
      const summary = group.querySelector('summary');

      group.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse' && hoverPointer.matches) group.open = true;
      });

      group.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse' && !group.querySelector('.nav-group__items :focus')) {
          group.open = false;
        }
      });

      group.addEventListener('focusout', (event) => {
        if (!group.contains(event.relatedTarget)) group.open = false;
      });

      group.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !group.open) return;
        group.open = false;
        summary.focus();
      });

      summary.addEventListener('click', (event) => {
        if (event.pointerType === 'mouse' && hoverPointer.matches && group.open) {
          event.preventDefault();
        }
      });
    });

    document.addEventListener('pointerdown', (event) => {
      if (!desktopNav.contains(event.target)) {
        desktopNav.querySelector('.nav-group[open]')?.removeAttribute('open');
      }
    });
  }

  copyButtons.forEach((button) => {
    button.addEventListener('click', async () => {
      const value = button.dataset.copyValue;
      const feedback = document.querySelector(button.dataset.feedbackTarget || '');
      try {
        await navigator.clipboard.writeText(value);
        if (feedback) feedback.textContent = button.dataset.successMessage || 'Copiado.';
        if (button.dataset.analyticsEvent && window.kermanentzatAnalytics) {
          window.kermanentzatAnalytics.track(button.dataset.analyticsEvent);
        }
      } catch {
        if (feedback) feedback.textContent = value;
      }
    });
  });

  if (revealItems.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('reveal-visible');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: .08 });

    revealItems.forEach((item) => {
      item.classList.add('reveal-ready');
      observer.observe(item);
    });
  }

})();
