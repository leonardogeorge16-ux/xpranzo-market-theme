(function () {
  'use strict';

  var toastTimer;
  var toastElement;

  function showToast(message, actionLabel, actionUrl) {
    if (!toastElement) {
      toastElement = document.createElement('div');
      toastElement.className = 'xm-toast';
      toastElement.setAttribute('role', 'status');
      toastElement.setAttribute('aria-live', 'polite');
      toastElement.setAttribute('aria-atomic', 'true');
      document.body.appendChild(toastElement);
    }
    toastElement.replaceChildren(document.createTextNode(message));
    if (actionLabel && actionUrl) {
      var action = document.createElement('a');
      action.className = 'xm-toast-action';
      action.href = actionUrl;
      action.textContent = actionLabel;
      toastElement.appendChild(action);
    }
    toastElement.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () { toastElement.classList.remove('is-visible'); }, 3800);
  }

  document.addEventListener('click', function (event) {
    var link = event.target.closest('a[href]');
    if (!link || link.hasAttribute('download') || link.target && link.target !== '_self' || link.matches('.add_to_cart_button, .ajax_add_to_cart') || event.defaultPrevented) return;
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    var rawHref = link.getAttribute('href');
    if (!rawHref || rawHref.trim() === '#') {
      event.preventDefault();
      showToast('This page or link is not available yet.');
      return;
    }

    var destination;
    try {
      destination = new URL(rawHref, window.location.href);
    } catch (error) {
      event.preventDefault();
      showToast('This page or link is not available yet.');
      return;
    }

    if (destination.origin !== window.location.origin || !/^https?:$/.test(destination.protocol)) return;
    if (destination.pathname === window.location.pathname && destination.search === window.location.search && destination.hash) {
      if (document.getElementById(decodeURIComponent(destination.hash.slice(1)))) return;
      event.preventDefault();
      showToast('This page or link is not available yet.');
      return;
    }
    if (destination.searchParams.get('action') === 'logout' || /(?:^|\/)customer-logout\/?$/.test(destination.pathname)) return;

    event.preventDefault();
    link.setAttribute('aria-busy', 'true');
    fetch(destination.href, { method: 'HEAD', credentials: 'same-origin', redirect: 'follow' })
      .then(function (response) {
        if (response.ok) window.location.assign(destination.href);
        else showToast('That page is not available yet. Please try another link.');
      })
      .catch(function () {
        showToast('We could not open that page right now. Please try again.');
      })
      .finally(function () { link.removeAttribute('aria-busy'); });
  });

  var toggle = document.querySelector('.xm-menu-toggle');
  var menu = document.getElementById('xm-primary-menu');
  var closeButton = document.querySelector('.xm-menu-close-button');
  var overlay = document.querySelector('.xm-menu-overlay');
  var backToTop = document.querySelector('.xm-back-to-top');
  var mobileMenu = window.matchMedia('(max-width: 991px)');
  var mobileFooter = window.matchMedia('(max-width: 700px)');

  var syncFooterDetails = function (event) {
    document.querySelectorAll('.xm-footer-column details').forEach(function (details) {
      details.open = !mobileFooter.matches;
    });
  };
  syncFooterDetails();
  mobileFooter.addEventListener('change', syncFooterDetails);

  document.querySelectorAll('.xm-current-year').forEach(function (year) {
    year.textContent = String(new Date().getUTCFullYear());
  });

  function enhanceCategorySelect(select) {
    var wrapper = select.closest('.xm-category-select');
    var label = document.querySelector('label[for="' + select.id + '"]');
    if (!wrapper || wrapper.classList.contains('is-enhanced')) return;

    wrapper.classList.add('is-enhanced');
    var trigger = document.createElement('button');
    var value = document.createElement('span');
    var list = document.createElement('ul');
    var listId = select.id + '-options';
    var activeIndex = select.selectedIndex;

    trigger.type = 'button';
    trigger.className = 'xm-category-trigger';
    trigger.setAttribute('role', 'combobox');
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', listId);
    if (label) {
      if (!label.id) label.id = select.id + '-label';
      value.id = select.id + '-value';
      trigger.setAttribute('aria-labelledby', label.id + ' ' + value.id);
    }
    value.className = 'xm-category-value';
    value.textContent = select.options[select.selectedIndex].text;
    trigger.appendChild(value);

    list.id = listId;
    list.className = 'xm-category-options';
    list.setAttribute('role', 'listbox');
    list.setAttribute('aria-label', label ? label.textContent.trim() : 'Product category');
    list.setAttribute('aria-hidden', 'true');

    Array.prototype.forEach.call(select.options, function (option, index) {
      var item = document.createElement('li');
      var optionButton = document.createElement('button');
      item.setAttribute('role', 'presentation');
      optionButton.type = 'button';
      optionButton.className = 'xm-category-option';
      optionButton.setAttribute('role', 'option');
      optionButton.setAttribute('aria-selected', String(index === select.selectedIndex));
      optionButton.setAttribute('tabindex', '-1');
      optionButton.style.setProperty('--option-index', index);
      optionButton.textContent = option.text;
      optionButton.addEventListener('click', function () {
        select.selectedIndex = index;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        value.textContent = option.text;
        list.querySelectorAll('[role="option"]').forEach(function (entry) {
          entry.setAttribute('aria-selected', String(entry === optionButton));
        });
        closeList(true);
      });
      optionButton.addEventListener('keydown', function (event) {
        var options = Array.prototype.slice.call(list.querySelectorAll('[role="option"]'));
        var current = options.indexOf(optionButton);
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          event.preventDefault();
          activeIndex = (current + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
          options[activeIndex].focus();
        } else if (event.key === 'Home' || event.key === 'End') {
          event.preventDefault();
          activeIndex = event.key === 'Home' ? 0 : options.length - 1;
          options[activeIndex].focus();
        } else if (event.key === 'Escape') {
          event.preventDefault();
          closeList(true);
        } else if (event.key === 'Tab') {
          closeList(false);
        }
      });
      item.appendChild(optionButton);
      list.appendChild(item);
    });

    function openList(index) {
      wrapper.classList.add('is-open');
      trigger.setAttribute('aria-expanded', 'true');
      list.setAttribute('aria-hidden', 'false');
      var options = list.querySelectorAll('[role="option"]');
      activeIndex = typeof index === 'number' ? index : select.selectedIndex;
      window.requestAnimationFrame(function () {
        if (trigger.getAttribute('aria-expanded') === 'true' && options[activeIndex]) options[activeIndex].focus();
      });
    }

    function closeList(returnFocus) {
      wrapper.classList.remove('is-open');
      trigger.setAttribute('aria-expanded', 'false');
      list.setAttribute('aria-hidden', 'true');
      if (returnFocus) trigger.focus();
    }

    select.addEventListener('change', function () {
      value.textContent = select.options[select.selectedIndex].text;
      list.querySelectorAll('[role="option"]').forEach(function (entry, index) {
        entry.setAttribute('aria-selected', String(index === select.selectedIndex));
      });
    });

    trigger.addEventListener('click', function () {
      if (trigger.getAttribute('aria-expanded') === 'true') closeList(false);
      else openList();
    });
    trigger.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        openList(event.key === 'ArrowDown' ? select.selectedIndex : Math.max(0, select.selectedIndex - 1));
      } else if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openList();
      }
    });
    document.addEventListener('click', function (event) {
      if (!wrapper.contains(event.target) && trigger.getAttribute('aria-expanded') === 'true') closeList(false);
    });

    wrapper.insertBefore(trigger, select);
    wrapper.appendChild(list);
    select.classList.add('xm-native-category');
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
  }

  document.querySelectorAll('.xm-category-select select').forEach(enhanceCategorySelect);

  var hero = document.querySelector('.xm-hero');
  if (hero) {
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.xm-hero-slide'));
    var dots = Array.prototype.slice.call(hero.querySelectorAll('.xm-hero-dot'));
    var previousButton = hero.querySelector('.xm-hero-prev');
    var nextButton = hero.querySelector('.xm-hero-next');
    var activeSlide = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
    var rotationTimer;
    var rotationDelay = 5000;

    var showSlide = function (index) {
      activeSlide = (index + slides.length) % slides.length;
      slides.forEach(function (slide, slideIndex) {
        var isActive = slideIndex === activeSlide;
        slide.classList.toggle('is-active', isActive);
        slide.setAttribute('aria-hidden', String(!isActive));
        slide.inert = !isActive;
      });
      dots.forEach(function (dot, dotIndex) {
        dot.setAttribute('aria-current', String(dotIndex === activeSlide));
      });
    };

    var stopRotation = function () {
      window.clearInterval(rotationTimer);
      rotationTimer = undefined;
    };

    var startRotation = function () {
      stopRotation();
      if (slides.length < 2 || document.hidden) return;
      rotationTimer = window.setInterval(function () {
        showSlide(activeSlide + 1);
      }, rotationDelay);
    };

    if (slides.length) {
      showSlide(activeSlide);
      dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
          showSlide(index);
          startRotation();
        });
      });
      if (previousButton) previousButton.addEventListener('click', function () { showSlide(activeSlide - 1); startRotation(); });
      if (nextButton) nextButton.addEventListener('click', function () { showSlide(activeSlide + 1); startRotation(); });
      document.addEventListener('visibilitychange', startRotation);
      startRotation();
    }
  }

  if (backToTop) {
    var updateBackToTop = function () {
      var isVisible = window.scrollY > 300;
      backToTop.classList.toggle('is-visible', isVisible);
      backToTop.setAttribute('aria-hidden', String(!isVisible));
      backToTop.tabIndex = isVisible ? 0 : -1;
    };

    backToTop.addEventListener('click', function (event) {
      event.preventDefault();
      var startPosition = window.scrollY;
      if (startPosition <= 0) return;

      var duration = 760;
      var startTime;
      var previousScrollBehavior = document.documentElement.style.scrollBehavior;
      document.documentElement.style.scrollBehavior = 'auto';
      var animateScroll = function (time) {
        if (startTime === undefined) startTime = time;
        var progress = Math.min((time - startTime) / duration, 1);
        var easedProgress = progress < 0.5
          ? 4 * progress * progress * progress
          : 1 - Math.pow(-2 * progress + 2, 3) / 2;
        window.scrollTo(0, Math.round(startPosition * (1 - easedProgress)));
        if (progress < 1) {
          window.requestAnimationFrame(animateScroll);
        } else {
          document.documentElement.style.scrollBehavior = previousScrollBehavior;
        }
      };

      window.requestAnimationFrame(animateScroll);
    });

    window.addEventListener('scroll', updateBackToTop, { passive: true });
    updateBackToTop();
  }

  if (!toggle || !menu) return;

  var menuScrollY = 0;

  function setMenuOpen(open) {
    var lockPageScroll = open && mobileMenu.matches;
    var wasPageScrollLocked = document.body.classList.contains('xm-menu-open');

    if (lockPageScroll) {
      menuScrollY = window.scrollY;
    }
    if (open && mobileMenu.matches) {
      var navBar = document.querySelector('.xm-nav-bar');
      if (navBar) {
        var navBarBottom = Math.max(0, navBar.getBoundingClientRect().bottom);
        document.documentElement.style.setProperty('--xm-mobile-menu-top', navBarBottom + 'px');
      }
    }
    toggle.setAttribute('aria-expanded', String(open));
    menu.classList.toggle('is-open', open);
    menu.setAttribute('aria-hidden', String(!open && mobileMenu.matches));
    menu.inert = !open && mobileMenu.matches;
    document.documentElement.classList.toggle('xm-menu-open', open && mobileMenu.matches);
    document.body.classList.toggle('xm-menu-open', open && mobileMenu.matches);

    if (lockPageScroll) {
      document.body.style.position = 'fixed';
      document.body.style.top = '-' + menuScrollY + 'px';
      document.body.style.width = '100%';
    } else if (wasPageScrollLocked) {
      document.body.style.position = '';
      document.body.style.top = '';
      document.body.style.width = '';
      window.scrollTo(0, menuScrollY);
    }
  }

  function updateMobileMenuTop() {
    if (!document.body.classList.contains('xm-menu-open')) return;
    var navBar = document.querySelector('.xm-nav-bar');
    if (!navBar) return;
    var navBarBottom = Math.max(0, navBar.getBoundingClientRect().bottom);
    document.documentElement.style.setProperty('--xm-mobile-menu-top', navBarBottom + 'px');
  }

  window.addEventListener('resize', updateMobileMenuTop);
  window.addEventListener('scroll', updateMobileMenuTop, { passive: true });

  menu.querySelectorAll('li.menu-item-has-children').forEach(function (item, index) {
    var link = item.querySelector(':scope > a');
    var submenu = item.querySelector(':scope > .sub-menu');
    if (!link || !submenu) return;

    var button = document.createElement('button');
    var label = link.textContent.trim();
    button.className = 'xm-submenu-toggle';
    button.type = 'button';
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-controls', 'xm-submenu-' + index);
    button.setAttribute('aria-label', 'Expand ' + label + ' submenu');
    submenu.id = 'xm-submenu-' + index;
    item.insertBefore(button, submenu);

    button.addEventListener('click', function () {
      var expanded = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!expanded));
      button.setAttribute('aria-label', (expanded ? 'Expand ' : 'Collapse ') + label + ' submenu');
      item.classList.toggle('xm-submenu-open', !expanded);
    });
  });

  toggle.addEventListener('click', function () {
    setMenuOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });
  if (closeButton) closeButton.addEventListener('click', function () { setMenuOpen(false); });
  if (overlay) overlay.addEventListener('click', function () { setMenuOpen(false); });

  menu.addEventListener('click', function (event) {
    if (mobileMenu.matches && event.target.closest('a') && !event.target.closest('.menu-item-has-children > a')) {
      setMenuOpen(false);
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setMenuOpen(false);
      toggle.focus();
    }
  });

  mobileMenu.addEventListener('change', function (event) {
    if (!event.matches) setMenuOpen(false);
    else setMenuOpen(false);
  });

  setMenuOpen(false);

  var categoryStrip = document.getElementById('xm-category-strip');
  var mobileCategories = window.matchMedia('(max-width: 700px)');
  var categoryOriginals = categoryStrip ? Array.prototype.slice.call(categoryStrip.querySelectorAll('.xm-category-tile')) : [];
  var categorySetWidth = 0;

  var cloneCategorySet = function () {
    var fragment = document.createDocumentFragment();
    categoryOriginals.forEach(function (item) {
      var clone = item.cloneNode(true);
      clone.classList.add('xm-category-clone');
      clone.setAttribute('aria-hidden', 'true');
      clone.removeAttribute('href');
      clone.tabIndex = -1;
      fragment.appendChild(clone);
    });
    return fragment;
  };

  var wrapCategoryStrip = function () {
    if (!categoryStrip || !categorySetWidth) return;
    while (categoryStrip.scrollLeft < categorySetWidth * 0.5) {
      categoryStrip.scrollLeft += categorySetWidth;
    }
    while (categoryStrip.scrollLeft > categorySetWidth * 1.5) {
      categoryStrip.scrollLeft -= categorySetWidth;
    }
  };

  var setupCategoryStrip = function () {
    if (!categoryStrip || !categoryOriginals.length) return;

    if (categoryStrip.dataset.categoryInfinite === 'true') {
      categoryStrip.querySelectorAll('.xm-category-clone').forEach(function (clone) { clone.remove(); });
      categoryOriginals.forEach(function (item) { categoryStrip.appendChild(item); });
      categoryStrip.dataset.categoryInfinite = 'false';
      categoryStrip.scrollLeft = 0;
    }

    var middle = document.createDocumentFragment();
    categoryOriginals.forEach(function (item) { middle.appendChild(item); });
    categoryStrip.insertBefore(cloneCategorySet(), categoryStrip.firstChild);
    categoryStrip.appendChild(middle);
    categoryStrip.appendChild(cloneCategorySet());
    categoryStrip.dataset.categoryInfinite = 'true';

    categorySetWidth = categoryStrip.scrollWidth / 3;

    window.requestAnimationFrame(function () {
      categorySetWidth = categoryStrip.scrollWidth / 3;
      categoryStrip.scrollLeft = categorySetWidth;
    });
  };

  if (categoryStrip) {
    var categoryPointerStartX = 0;
    var categoryPointerStartScroll = 0;
    var categoryDragged = false;

    categoryStrip.addEventListener('wheel', function (event) {
      if (mobileCategories.matches || categoryStrip.scrollWidth <= categoryStrip.clientWidth) return;
      var horizontalDelta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
      if (event.shiftKey || Math.abs(event.deltaY) > Math.abs(event.deltaX)) {
        event.preventDefault();
        categoryStrip.scrollLeft += horizontalDelta;
        wrapCategoryStrip();
      }
    }, { passive: false });

    categoryStrip.addEventListener('pointerdown', function (event) {
      if (mobileCategories.matches || event.pointerType !== 'mouse' || event.button !== 0) return;
      event.preventDefault();
      categoryPointerStartX = event.clientX;
      categoryPointerStartScroll = categoryStrip.scrollLeft;
      categoryDragged = false;
      if (categoryStrip.setPointerCapture) categoryStrip.setPointerCapture(event.pointerId);
    });
    categoryStrip.addEventListener('pointermove', function (event) {
      if (mobileCategories.matches || event.pointerType !== 'mouse' || !event.buttons) return;
      var movement = event.clientX - categoryPointerStartX;
      if (Math.abs(movement) > 4) {
        categoryDragged = true;
        categoryStrip.classList.add('is-dragging');
        categoryStrip.scrollLeft = categoryPointerStartScroll - movement;
        wrapCategoryStrip();
      }
    });
    ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (eventName) {
      categoryStrip.addEventListener(eventName, function () {
        categoryStrip.classList.remove('is-dragging');
      });
    });
    categoryStrip.addEventListener('click', function (event) {
      if (!categoryDragged) return;
      event.preventDefault();
      event.stopPropagation();
      categoryDragged = false;
    }, true);

    categoryStrip.addEventListener('scroll', function () {
      if (!categorySetWidth) return;
      wrapCategoryStrip();
    }, { passive: true });
    mobileCategories.addEventListener('change', setupCategoryStrip);
    setupCategoryStrip();
  }

  document.querySelectorAll('.xm-newsletter-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var status = form.querySelector('.xm-newsletter-status');
      if (!status) return;
      status.textContent = 'Newsletter sign-up is not connected yet. Please contact us to subscribe.';
      status.classList.add('is-visible');
    });
  });

  var accountWrap = document.querySelector('.xm-account-wrap');
  var accountButton = accountWrap ? accountWrap.querySelector('.xm-account') : null;
  var accountMenu = accountWrap ? accountWrap.querySelector('.xm-account-menu') : null;

  if (accountWrap && accountButton && accountMenu) {
    var setAccountOpen = function (open) {
      accountWrap.classList.toggle('is-open', open);
      accountButton.setAttribute('aria-expanded', String(open));
    };

    accountButton.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      setAccountOpen(accountButton.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('click', function (event) {
      if (!accountWrap.contains(event.target)) setAccountOpen(false);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && accountButton.getAttribute('aria-expanded') === 'true') {
        setAccountOpen(false);
        accountButton.focus();
      }
    });

    accountMenu.addEventListener('click', function (event) {
      if (event.target.closest('a')) setAccountOpen(false);
    });
  }

  var accountConfig = window.xpranzoMarketAccount || { isLoggedIn: false, accountUrl: '/my-account/' };
  document.querySelectorAll('.xm-products .xm-product[data-product-id]').forEach(function (card) {
    if (card.querySelector('.xm-wishlist-toggle')) return;
    var productName = card.querySelector('.xm-product-name');
    var button = document.createElement('button');
    var icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    button.className = 'xm-wishlist-toggle';
    button.type = 'button';
    button.dataset.wishlistProduct = card.dataset.productId;
    button.setAttribute('aria-label', 'Save ' + (productName ? productName.textContent.trim() : 'product') + ' to favourites');
    button.setAttribute('aria-pressed', 'false');
    icon.setAttribute('viewBox', '0 0 24 24');
    icon.setAttribute('aria-hidden', 'true');
    path.setAttribute('d', 'M20.8 8.8c0 5.2-8.8 11-8.8 11s-8.8-5.8-8.8-11A4.8 4.8 0 0 1 12 6.1a4.8 4.8 0 0 1 8.8 2.7Z');
    icon.appendChild(path);
    button.appendChild(icon);
    card.insertBefore(button, card.querySelector('.xm-product-info'));
  });

  document.addEventListener('click', function (event) {
    var favoriteButton = event.target.closest('.xm-wishlist-toggle');
    if (!favoriteButton) return;
    event.preventDefault();

    if (!accountConfig.isLoggedIn) {
      showToast('Sign in or create an account to save favourites.', 'Sign in / Register', accountConfig.accountUrl);
      return;
    }

    if (favoriteButton.disabled) return;
    favoriteButton.disabled = true;
    var formData = new URLSearchParams({
      action: 'xm_toggle_wishlist',
      nonce: accountConfig.wishlistNonce || '',
      product_id: favoriteButton.dataset.wishlistProduct || ''
    });
    fetch(accountConfig.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: formData.toString()
    })
      .then(function (response) {
        if (!response.ok) throw new Error('Wishlist request failed');
        return response.json();
      })
      .then(function (result) {
        if (!result.success) throw new Error(result.data && result.data.message || 'Wishlist request failed');
        var saved = Boolean(result.data.saved);
        document.querySelectorAll('.xm-wishlist-toggle[data-wishlist-product="' + favoriteButton.dataset.wishlistProduct + '"]').forEach(function (button) {
          button.classList.toggle('is-saved', saved);
          button.setAttribute('aria-pressed', String(saved));
          var productCard = button.closest('.xm-product');
          var productName = productCard && productCard.querySelector('.xm-product-name');
          var name = productName ? productName.textContent.trim() : 'product';
          button.setAttribute('aria-label', saved ? 'Remove ' + name + ' from favourites' : 'Save ' + name + ' to favourites');
        });
        showToast(saved ? 'Added to your favourites.' : 'Removed from your favourites.');
      })
      .catch(function (error) {
        showToast(error.message || 'Could not update your favourites. Please try again.');
      })
      .finally(function () { favoriteButton.disabled = false; });
  });

  var storesWrap = document.querySelector('.xm-stores-wrap');
  var storesButton = storesWrap ? storesWrap.querySelector('.xm-stores-button') : null;

  if (storesWrap && storesButton) {
    var setStoresOpen = function (open) {
      storesWrap.classList.toggle('is-open', open);
      storesButton.setAttribute('aria-expanded', String(open));
    };

    storesButton.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      setStoresOpen(storesButton.getAttribute('aria-expanded') !== 'true');
    });

    storesWrap.querySelectorAll('.xm-stores-menu a').forEach(function (link) {
      link.addEventListener('click', function () { setStoresOpen(false); });
    });

    document.addEventListener('click', function (event) {
      if (!storesWrap.contains(event.target)) setStoresOpen(false);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && storesButton.getAttribute('aria-expanded') === 'true') {
        setStoresOpen(false);
        storesButton.focus();
      }
    });
  }

  var searchForm = document.querySelector('.xm-search');
  var searchInput = searchForm ? searchForm.querySelector('input[type="search"]') : null;
  var searchSuggestions = searchForm ? searchForm.querySelector('.xm-search-suggestions') : null;

  if (searchForm && searchInput && searchSuggestions) {
    var searchEndpoint = window.xpranzoMarketSearch && window.xpranzoMarketSearch.endpoint;
    var isPreviewSearch = !searchEndpoint;
    var previewCatalog = Array.prototype.map.call(document.querySelectorAll('.xm-products .xm-product'), function (card) {
      var image = card.querySelector('.xm-product-image img');
      return {
        id: card.dataset.productId,
        name: card.querySelector('.xm-product-name').textContent.trim(),
        category: card.querySelector('.xm-product-category').textContent.trim(),
        price: card.querySelector('.xm-product-price').textContent.trim(),
        image: image ? image.getAttribute('src') : '',
        url: '#xm-latest-products'
      };
    });
    var productSection = document.getElementById('xm-latest-products');
    var productGrid = productSection ? productSection.querySelector('.xm-products') : null;
    var productTitle = productSection ? productSection.querySelector('.xm-section-head h2') : null;
    var productSummary = productSection ? productSection.querySelector('.xm-section-head p') : null;
    var originalProductTitle = productTitle ? productTitle.textContent : '';
    var originalProductSummary = productSummary ? productSummary.textContent : '';
    var searchTimer;
    var searchRequestId = 0;

    function closeSearchSuggestions() {
      searchRequestId += 1;
      searchSuggestions.hidden = true;
      searchSuggestions.replaceChildren();
      searchInput.setAttribute('aria-expanded', 'false');
    }

    function showSearchMessage(message) {
      var item = document.createElement('li');
      item.className = 'xm-search-no-results';
      item.setAttribute('role', 'option');
      item.setAttribute('aria-disabled', 'true');
      item.textContent = message;
      searchSuggestions.replaceChildren(item);
      searchSuggestions.hidden = false;
      searchInput.setAttribute('aria-expanded', 'true');
    }

    function applyPreviewSearch(query, selectedId) {
      if (!productGrid || !productTitle || !productSummary) return;
      var normalizedQuery = query.trim().toLocaleLowerCase();
      var cards = Array.prototype.slice.call(productGrid.querySelectorAll('.xm-product'));
      var matches = 0;

      cards.forEach(function (card) {
        var product = previewCatalog.find(function (item) { return item.id === card.dataset.productId; });
        var searchable = product ? (product.name + ' ' + product.category).toLocaleLowerCase() : '';
        var isMatch = !normalizedQuery || (selectedId ? card.dataset.productId === selectedId : searchable.indexOf(normalizedQuery) !== -1);
        card.style.display = isMatch ? '' : 'none';
        if (isMatch) matches += 1;
      });

      var emptyMessage = productGrid.querySelector('.xm-search-empty');
      if (!normalizedQuery) {
        productTitle.textContent = originalProductTitle;
        productSummary.textContent = originalProductSummary;
        if (emptyMessage) emptyMessage.remove();
        return;
      }

      productTitle.textContent = 'Search results';
      productSummary.textContent = matches ? matches + (matches === 1 ? ' item found' : ' items found') + ' for “' + query.trim() + '”.' : 'No items found for “' + query.trim() + '”.';
      if (!matches && !emptyMessage) {
        emptyMessage = document.createElement('div');
        emptyMessage.className = 'xm-empty-note xm-search-empty';
        productGrid.appendChild(emptyMessage);
      }
      if (emptyMessage) {
        emptyMessage.hidden = matches > 0;
        emptyMessage.style.display = matches > 0 ? 'none' : '';
        emptyMessage.textContent = 'No items found for “' + query.trim() + '”. Try another search.';
      }
    }

    function renderSearchSuggestions(query, products) {
      searchSuggestions.replaceChildren();
      if (!products.length) {
        showSearchMessage('No items found for “' + query + '”.');
        return;
      }

      products.forEach(function (product, index) {
        var item = document.createElement('li');
        var button = document.createElement('button');
        var image = document.createElement('img');
        var name = document.createElement('span');
        var price = document.createElement('span');
        var details = document.createElement('span');

        item.setAttribute('role', 'presentation');
        button.type = 'button';
        button.className = 'xm-search-suggestion';
        button.setAttribute('role', 'option');
        button.setAttribute('aria-selected', 'false');
        button.setAttribute('aria-label', product.name + (product.price ? ', ' + product.price : ''));
        button.dataset.productId = product.id;
        button.dataset.productUrl = product.url || '';
        button.dataset.suggestionIndex = String(index);
        image.src = product.image || '';
        image.alt = '';
        image.loading = 'lazy';
        name.className = 'xm-search-suggestion-name';
        name.textContent = product.name;
        price.className = 'xm-search-suggestion-price';
        price.textContent = product.price || '';
        details.className = 'xm-search-suggestion-details';
        details.append(name, price);
        button.append(image, details);
        item.appendChild(button);
        searchSuggestions.appendChild(item);
      });
      searchSuggestions.hidden = false;
      searchInput.setAttribute('aria-expanded', 'true');
    }

    function requestSearchSuggestions(query) {
      var requestId = ++searchRequestId;
      if (query.length < 2) {
        closeSearchSuggestions();
        return;
      }

      if (isPreviewSearch) {
        var localMatches = previewCatalog.filter(function (product) {
          return (product.name + ' ' + product.category).toLocaleLowerCase().indexOf(query.toLocaleLowerCase()) !== -1;
        });
        renderSearchSuggestions(query, localMatches);
        return;
      }

      showSearchMessage('Searching the full catalogue…');
      fetch(searchEndpoint + '?q=' + encodeURIComponent(query), { headers: { Accept: 'application/json' } })
        .then(function (response) {
          if (!response.ok) throw new Error('Product search request failed');
          return response.json();
        })
        .then(function (products) {
          if (requestId !== searchRequestId || searchInput.value.trim().toLocaleLowerCase() !== query.toLocaleLowerCase()) return;
          renderSearchSuggestions(query, Array.isArray(products) ? products : []);
        })
        .catch(function () {
          if (requestId === searchRequestId && searchInput.value.trim().toLocaleLowerCase() === query.toLocaleLowerCase()) {
            showSearchMessage('Search is temporarily unavailable. Please try again.');
          }
        });
    }

    searchInput.addEventListener('input', function () {
      window.clearTimeout(searchTimer);
      var query = searchInput.value.trim();
      if (!query) {
        searchRequestId += 1;
        closeSearchSuggestions();
        if (isPreviewSearch) applyPreviewSearch('');
        return;
      }
      searchTimer = window.setTimeout(function () { requestSearchSuggestions(query); }, 140);
    });

    searchInput.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' && !searchSuggestions.hidden) {
        var firstSuggestion = searchSuggestions.querySelector('.xm-search-suggestion');
        if (firstSuggestion) {
          event.preventDefault();
          firstSuggestion.focus();
        }
      } else if (event.key === 'Escape' && !searchSuggestions.hidden) {
        closeSearchSuggestions();
      }
    });

    searchSuggestions.addEventListener('keydown', function (event) {
      var options = Array.prototype.slice.call(searchSuggestions.querySelectorAll('.xm-search-suggestion'));
      var currentIndex = options.indexOf(document.activeElement);
      if (event.key === 'ArrowDown' && currentIndex < options.length - 1) {
        event.preventDefault();
        options[currentIndex + 1].focus();
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (currentIndex <= 0) searchInput.focus();
        else options[currentIndex - 1].focus();
      } else if (event.key === 'Escape') {
        event.preventDefault();
        closeSearchSuggestions();
        searchInput.focus();
      }
    });

    searchSuggestions.addEventListener('click', function (event) {
      var suggestion = event.target.closest('.xm-search-suggestion');
      if (!suggestion) return;
      var product = previewCatalog.find(function (item) { return item.id === suggestion.dataset.productId; });
      if (isPreviewSearch && product) {
        searchInput.value = product.name;
        applyPreviewSearch(product.name, product.id);
        closeSearchSuggestions();
        if (productSection) productSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else if (suggestion.dataset.productUrl) {
        window.location.assign(suggestion.dataset.productUrl);
      }
    });

    searchForm.addEventListener('submit', function (event) {
      if (isPreviewSearch) {
        event.preventDefault();
        applyPreviewSearch(searchInput.value);
        closeSearchSuggestions();
        if (productSection) productSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else {
        closeSearchSuggestions();
      }
    });

    document.addEventListener('click', function (event) {
      if (!searchForm.contains(event.target)) closeSearchSuggestions();
    });
  }

  var cartDrawer = document.getElementById('xm-cart-drawer');
  var cartTrigger = document.querySelector('.xm-cart-trigger');
  var cartBackdrop = document.querySelector('.xm-cart-backdrop');

  if (cartDrawer && cartTrigger && cartBackdrop) {
    var cartScrollY = 0;
    var cartStorageKey = 'xm-demo-cart-v1';
    var cartProducts = {
      avocado: { name: 'Ripe Hass Avocados', category: 'Fresh Produce', price: 2.49, image: 'assets/images/category-produce.jpg' },
      'fruit-box': { name: 'Tropical Fruit Box', category: 'Fruit', price: 12.99, image: 'assets/images/category-fruit.jpg' },
      'country-loaf': { name: 'Wholegrain Country Loaf', category: 'Bakery', price: 5.50, image: 'assets/images/category-bakery.jpg' },
      'jasmine-rice': { name: 'Jasmine Rice, 2 kg', category: 'Pantry', price: 9.75, image: 'assets/images/category-pantry.jpg' },
      'garden-greens': { name: 'Garden Greens Bundle', category: 'Vegetables', price: 6.25, image: 'assets/images/category-vegetables.jpg' },
      'snack-mix': { name: 'Island Crunch Snack Mix', category: 'Snacks', price: 4.99, image: 'assets/images/category-snacks.jpg' }
    };
    var demoCart = [
      { id: 'avocado', quantity: 2 },
      { id: 'country-loaf', quantity: 1 }
    ];
    var money = new Intl.NumberFormat('en-TT', { style: 'currency', currency: 'TTD' });

    try {
      var storedCart = JSON.parse(window.localStorage.getItem(cartStorageKey));
      if (Array.isArray(storedCart)) {
        demoCart = storedCart.filter(function (item) {
          return item && cartProducts[item.id] && Number.isInteger(item.quantity) && item.quantity > 0;
        });
      }
    } catch (error) {
      // Use the in-memory sample cart when storage is unavailable.
    }

    function saveCart() {
      try {
        window.localStorage.setItem(cartStorageKey, JSON.stringify(demoCart));
      } catch (error) {
        // The cart remains usable for this page view when storage is unavailable.
      }
    }

    function cartTotal() {
      return demoCart.reduce(function (total, item) {
        return total + cartProducts[item.id].price * item.quantity;
      }, 0);
    }

    function createCartLine(item) {
      var product = cartProducts[item.id];
      var row = document.createElement('article');
      var image = document.createElement('img');
      var info = document.createElement('div');
      var name = document.createElement('strong');
      var category = document.createElement('small');
      var lineTotal = document.createElement('b');
      var controls = document.createElement('div');
      var quantity = document.createElement('div');
      var decrease = document.createElement('button');
      var count = document.createElement('output');
      var increase = document.createElement('button');
      var remove = document.createElement('button');

      row.className = 'xm-cart-line';
      image.className = 'xm-cart-line-image';
      image.src = product.image;
      image.alt = product.name;
      image.loading = 'lazy';
      info.className = 'xm-cart-line-info';
      name.textContent = product.name;
      category.textContent = product.category + ' · ' + money.format(product.price) + ' each';
      lineTotal.textContent = money.format(product.price * item.quantity);
      info.append(name, category, lineTotal);
      controls.className = 'xm-cart-line-actions';
      quantity.className = 'xm-cart-quantity';
      decrease.type = 'button';
      decrease.dataset.cartAction = 'decrease';
      decrease.dataset.productId = item.id;
      decrease.setAttribute('aria-label', 'Remove one ' + product.name);
      decrease.textContent = '−';
      count.value = String(item.quantity);
      count.textContent = String(item.quantity);
      increase.type = 'button';
      increase.dataset.cartAction = 'increase';
      increase.dataset.productId = item.id;
      increase.setAttribute('aria-label', 'Add one ' + product.name);
      increase.textContent = '+';
      quantity.append(decrease, count, increase);
      remove.type = 'button';
      remove.className = 'xm-cart-remove';
      remove.dataset.cartAction = 'remove';
      remove.dataset.productId = item.id;
      remove.setAttribute('aria-label', 'Remove ' + product.name + ' from cart');
      remove.textContent = '×';
      controls.append(quantity, remove);
      row.append(image, info, controls);
      return row;
    }

    function renderCart() {
      var itemCount = demoCart.reduce(function (count, item) { return count + item.quantity; }, 0);
      var total = cartTotal();
      var items = cartDrawer.querySelector('.xm-cart-items');
      var empty = cartDrawer.querySelector('.xm-cart-empty');
      var formattedTotal = money.format(total);

      items.replaceChildren.apply(items, demoCart.map(createCartLine));
      empty.hidden = demoCart.length > 0;
      cartDrawer.querySelector('.xm-cart-item-count').textContent = itemCount + (itemCount === 1 ? ' item' : ' items');
      cartDrawer.querySelector('.xm-cart-subtotal-value').textContent = formattedTotal;
      cartDrawer.querySelector('.xm-cart-checkout-total').textContent = formattedTotal;
      cartDrawer.querySelector('.xm-cart-checkout').disabled = itemCount === 0;
      document.querySelectorAll('.xm-cart-count').forEach(function (badge) { badge.textContent = String(itemCount); });
      document.querySelectorAll('.xm-cart-total').forEach(function (label) { label.textContent = formattedTotal; });
      saveCart();
    }

    function setCartOpen(open) {
      if (open && document.body.classList.contains('xm-menu-open') && toggle) toggle.click();
      if (open) cartScrollY = window.scrollY;
      cartDrawer.classList.toggle('is-open', open);
      cartDrawer.setAttribute('aria-hidden', String(!open));
      cartDrawer.inert = !open;
      cartTrigger.setAttribute('aria-expanded', String(open));
      if (open) {
        cartBackdrop.hidden = false;
        window.requestAnimationFrame(function () { cartBackdrop.classList.add('is-visible'); });
        document.documentElement.classList.add('xm-cart-open');
        document.body.classList.add('xm-cart-open');
        document.body.style.position = 'fixed';
        document.body.style.top = '-' + cartScrollY + 'px';
        document.body.style.width = '100%';
        cartDrawer.querySelector('.xm-cart-close').focus();
      } else {
        cartBackdrop.classList.remove('is-visible');
        document.documentElement.classList.remove('xm-cart-open');
        document.body.classList.remove('xm-cart-open');
        document.body.style.position = '';
        document.body.style.top = '';
        document.body.style.width = '';
        window.scrollTo(0, cartScrollY);
        window.setTimeout(function () { if (!cartDrawer.classList.contains('is-open')) cartBackdrop.hidden = true; }, 260);
        cartTrigger.focus();
      }
    }

    cartTrigger.addEventListener('click', function () { setCartOpen(true); });
    cartDrawer.querySelector('.xm-cart-close').addEventListener('click', function () { setCartOpen(false); });
    cartBackdrop.addEventListener('click', function () { setCartOpen(false); });
    cartDrawer.querySelector('.xm-cart-continue').addEventListener('click', function () { setCartOpen(false); });
    cartDrawer.querySelector('.xm-cart-add-more').addEventListener('click', function () {
      setCartOpen(false);
      var catalog = document.getElementById('xm-latest-products');
      if (catalog) catalog.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    cartDrawer.querySelector('.xm-cart-checkout').addEventListener('click', function () {
      cartDrawer.querySelector('.xm-cart-demo-note').textContent = 'Demo cart only — checkout is not connected in this preview.';
    });
    cartDrawer.querySelectorAll('.xm-cart-fulfillment button').forEach(function (button) {
      button.addEventListener('click', function () {
        cartDrawer.querySelectorAll('.xm-cart-fulfillment button').forEach(function (option) {
          var selected = option === button;
          option.classList.toggle('is-active', selected);
          option.setAttribute('aria-pressed', String(selected));
        });
      });
    });

    document.addEventListener('click', function (event) {
      var addButton = event.target.closest('[data-add-product]');
      if (addButton && cartProducts[addButton.dataset.addProduct]) {
        var existingItem = demoCart.find(function (item) { return item.id === addButton.dataset.addProduct; });
        if (existingItem) existingItem.quantity += 1;
        else demoCart.push({ id: addButton.dataset.addProduct, quantity: 1 });
        renderCart();
        setCartOpen(true);
        return;
      }

      var actionButton = event.target.closest('[data-cart-action]');
      if (!actionButton) return;
      var cartItem = demoCart.find(function (item) { return item.id === actionButton.dataset.productId; });
      if (!cartItem) return;
      if (actionButton.dataset.cartAction === 'remove' || (actionButton.dataset.cartAction === 'decrease' && cartItem.quantity === 1)) {
        demoCart = demoCart.filter(function (item) { return item !== cartItem; });
      } else if (actionButton.dataset.cartAction === 'decrease') {
        cartItem.quantity -= 1;
      } else if (actionButton.dataset.cartAction === 'increase') {
        cartItem.quantity += 1;
      }
      cartDrawer.querySelector('.xm-cart-demo-note').textContent = '';
      renderCart();
    });

    document.addEventListener('keydown', function (event) {
      if (!cartDrawer.classList.contains('is-open')) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        setCartOpen(false);
      } else if (event.key === 'Tab') {
        var focusable = Array.from(cartDrawer.querySelectorAll('button:not(:disabled), input, a[href]')).filter(function (element) {
          return element.offsetParent !== null;
        });
        if (!focusable.length) return;
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });

    renderCart();
  }
}());
