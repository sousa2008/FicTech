(() => {
  const menuButton = document.querySelector('.menu-toggle');
  const navigation = document.querySelector('#site-nav');
  const mobileViewport = window.matchMedia('(max-width: 760px)');

  if (menuButton && navigation) {
    const setMenuOpen = (open) => {
      menuButton.setAttribute('aria-expanded', String(open));
      navigation.hidden = mobileViewport.matches && !open;
    };

    const updateMenu = () => {
      menuButton.hidden = !mobileViewport.matches;
      setMenuOpen(false);
    };

    menuButton.addEventListener('click', () => {
      const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
      setMenuOpen(!isOpen);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
        setMenuOpen(false);
        menuButton.focus();
      }
    });

    navigation.addEventListener('click', (event) => {
      if (event.target instanceof Element && event.target.closest('a') && mobileViewport.matches) {
        setMenuOpen(false);
      }
    });

    document.addEventListener('click', (event) => {
      const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
      const clickedHeader = event.target instanceof Element && event.target.closest('.site-header');
      if (mobileViewport.matches && isOpen && !clickedHeader) {
        setMenuOpen(false);
      }
    });

    if (typeof mobileViewport.addEventListener === 'function') {
      mobileViewport.addEventListener('change', updateMenu);
    } else {
      mobileViewport.addListener(updateMenu);
    }

    updateMenu();
  }

  const navLinks = document.querySelectorAll('#site-nav a');
  if (navLinks.length) {
    const currentPage = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase();

    navLinks.forEach((link) => {
      const href = (link.getAttribute('href') || '').split('#')[0].toLowerCase();
      if (!href) {
        return;
      }

      const isCurrent = href === currentPage || (currentPage === '' && href === 'index.html');

      if (isCurrent) {
        link.setAttribute('aria-current', 'page');
      } else if (link.getAttribute('aria-current') === 'page') {
        link.removeAttribute('aria-current');
      }
    });
  }

  const jumpNavs = document.querySelectorAll('.jump-nav');
  if (jumpNavs.length && 'IntersectionObserver' in window) {
    jumpNavs.forEach((jumpNav) => {
      const links = Array.from(jumpNav.querySelectorAll('a[href*="#"]'));
      const items = links
        .map((link) => {
          const hash = (link.getAttribute('href') || '').split('#')[1];
          const target = hash ? document.getElementById(decodeURIComponent(hash)) : null;
          return target ? { link, target } : null;
        })
        .filter(Boolean);

      if (items.length < 2) {
        return;
      }

      const visibleTargets = new Set();

      const setActive = (activeTarget) => {
        items.forEach(({ link, target }) => {
          if (target === activeTarget) {
            link.setAttribute('aria-current', 'location');
          } else {
            link.removeAttribute('aria-current');
          }
        });
      };

      const observer = new IntersectionObserver(
        (records) => {
          records.forEach((record) => {
            if (record.isIntersecting) {
              visibleTargets.add(record.target);
            } else {
              visibleTargets.delete(record.target);
            }
          });

          const current = items.find(({ target }) => visibleTargets.has(target));
          if (current) {
            setActive(current.target);
          }
        },
        { rootMargin: '-30% 0px -55% 0px', threshold: 0 }
      );

      items.forEach(({ target }) => observer.observe(target));
    });
  }
})();
