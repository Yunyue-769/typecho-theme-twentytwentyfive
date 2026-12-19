/**
 * Twenty Twenty-Five for Typecho
 * Lightweight UI interactions: mobile navigation drawer, header search toggle, responsive tables.
 */
(function () {
  'use strict';

  function initThemeToggle() {
    var btn = document.querySelector('[data-tt5-theme-toggle]');
    if (!btn) return;

    var STORAGE_KEY = 'tt5-color-scheme';
    var root = document.documentElement;
    var body = document.body;
    var darkVariations = ['evening', 'twilight', 'sunrise', 'midnight'];
    var switchTimer = null;
    var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function isBaseDark() {
      for (var i = 0; i < darkVariations.length; i++) {
        if (body.classList.contains('tt5-style-' + darkVariations[i])) {
          return true;
        }
      }
      if (body.classList.contains('tt5-style-default') && body.classList.contains('tt5-auto-dark')) {
        return Boolean(mq && mq.matches);
      }
      return false;
    }

    function getEffectiveScheme() {
      var stored = root.getAttribute('data-tt5-scheme');
      if (stored === 'dark' || stored === 'light') {
        return stored;
      }
      return isBaseDark() ? 'dark' : 'light';
    }

    function syncButtonLabel() {
      var current = getEffectiveScheme();
      var nextLabel = current === 'dark' ? '切换为浅色模式' : '切换为深色模式';
      btn.setAttribute('aria-label', nextLabel);
      btn.setAttribute('title', nextLabel);
      btn.setAttribute('aria-pressed', current === 'dark' ? 'true' : 'false');
    }

    btn.addEventListener('click', function () {
      var next = getEffectiveScheme() === 'dark' ? 'light' : 'dark';
      clearTimeout(switchTimer);
      root.classList.add('tt5-theme-switching');
      root.setAttribute('data-tt5-scheme', next);
      try {
        localStorage.setItem(STORAGE_KEY, next);
      } catch (e) {
        // Ignore storage errors in restricted browsing modes
      }
      syncButtonLabel();
      switchTimer = setTimeout(function () {
        root.classList.remove('tt5-theme-switching');
      }, 260);
    });

    if (mq) {
      var onMediaChange = function () {
        if (!root.getAttribute('data-tt5-scheme')) {
          syncButtonLabel();
        }
      };
      if (typeof mq.addEventListener === 'function') {
        mq.addEventListener('change', onMediaChange);
      } else if (typeof mq.addListener === 'function') {
        mq.addListener(onMediaChange);
      }
    }

    syncButtonLabel();
  }

  function initMobileNav() {
    var openBtn = document.querySelector('[data-tt5-nav-open]');
    var closeBtn = document.querySelector('[data-tt5-nav-close]');
    var drawer = document.getElementById('tt5-mobile-drawer');
    if (!openBtn || !drawer) return;

    function resetDrawerState() {
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      openBtn.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('tt5-nav-open');
    }

    function openDrawer() {
      drawer.classList.add('is-open');
      drawer.setAttribute('aria-hidden', 'false');
      openBtn.setAttribute('aria-expanded', 'true');
      document.body.classList.add('tt5-nav-open');
      if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
      resetDrawerState();
      openBtn.focus();
    }

    openBtn.addEventListener('click', openDrawer);
    if (closeBtn) {
      closeBtn.addEventListener('click', closeDrawer);
    }

    drawer.addEventListener('click', function (event) {
      if (event.target && event.target.closest && event.target.closest('a[href]')) {
        resetDrawerState();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 768 && drawer.classList.contains('is-open')) {
        resetDrawerState();
      }
    });

    window.addEventListener('pageshow', function (event) {
      if (event.persisted && drawer.classList.contains('is-open')) {
        resetDrawerState();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
        closeDrawer();
      }
    });
  }

  function initHeaderSearch() {
    var toggleBtn = document.querySelector('[data-tt5-search-toggle]');
    var panel = document.getElementById('tt5-header-search');
    if (!toggleBtn || !panel) return;

    var input = panel.querySelector('input[type="search"], input[name="s"]');
    var focusTimer = null;

    function setOpen(open) {
      clearTimeout(focusTimer);
      panel.classList.toggle('is-open', open);
      panel.setAttribute('aria-hidden', open ? 'false' : 'true');
      toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open && input) {
        focusTimer = setTimeout(function () {
          try {
            input.focus({ preventScroll: true });
          } catch (e) {
            input.focus();
          }
        }, 40);
      }
    }

    toggleBtn.addEventListener('click', function () {
      var isOpen = panel.classList.contains('is-open');
      setOpen(!isOpen);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && panel.classList.contains('is-open')) {
        setOpen(false);
        toggleBtn.focus();
      }
    });

    document.addEventListener('click', function (event) {
      if (
        panel.classList.contains('is-open') &&
        !panel.contains(event.target) &&
        !toggleBtn.contains(event.target)
      ) {
        setOpen(false);
      }
    });
  }

  function wrapArticleTables() {
    var tables = document.querySelectorAll('.tt5-entry-content table');
    for (var i = 0; i < tables.length; i++) {
      var table = tables[i];
      if (table.parentElement && table.parentElement.classList.contains('tt5-table-wrap')) {
        continue;
      }
      var wrap = document.createElement('div');
      wrap.className = 'tt5-table-wrap';
      table.parentNode.insertBefore(wrap, table);
      wrap.appendChild(table);
    }
  }

  function initComments() {
    var commentsEl = document.getElementById('comments');
    if (!commentsEl) return;

    var form = document.getElementById('comment-form');
    var replyingEl = commentsEl.querySelector('[data-tt5-replying-to]');
    var statusEl = commentsEl.querySelector('[data-tt5-comment-status]');
    var ajaxEnabled = commentsEl.getAttribute('data-tt5-ajax-comments') === '1';
    var isSubmitting = false;

    function setReplying(author) {
      if (!replyingEl) return;
      if (author) {
        replyingEl.textContent = '正在回复 @' + author;
        replyingEl.hidden = false;
      } else {
        replyingEl.textContent = '';
        replyingEl.hidden = true;
      }
    }

    function setStatus(message, type) {
      if (!statusEl) return;
      if (!message) {
        statusEl.textContent = '';
        statusEl.className = 'tt5-comment-status';
        statusEl.hidden = true;
        return;
      }
      statusEl.textContent = message;
      statusEl.className = 'tt5-comment-status is-' + (type || 'success');
      statusEl.hidden = false;
    }

    commentsEl.addEventListener('click', function (event) {
      var replyLink = event.target.closest('.comment-reply a');
      if (replyLink) {
        var commentItem = replyLink.closest('li[data-comment-author]');
        var author = commentItem ? commentItem.getAttribute('data-comment-author') : '';
        setReplying(author);
        setStatus('');
        return;
      }

      var cancelLink = event.target.closest('#cancel-comment-reply-link');
      if (cancelLink) {
        setReplying('');
      }
    });

    if (!form) return;

    var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
    var defaultBtnText = submitBtn ? (submitBtn.textContent || submitBtn.value || '提交评论') : '提交评论';

    function setBusy(busy) {
      isSubmitting = busy;
      if (!submitBtn) return;
      submitBtn.disabled = busy;
      if ('value' in submitBtn && submitBtn.tagName === 'INPUT') {
        submitBtn.value = busy ? '提交中...' : defaultBtnText;
      } else {
        submitBtn.textContent = busy ? '提交中...' : defaultBtnText;
      }
    }

    form.addEventListener('submit', function (event) {
      if (isSubmitting) {
        event.preventDefault();
        return;
      }

      if (!ajaxEnabled || typeof window.fetch !== 'function' || typeof window.DOMParser !== 'function') {
        setBusy(true);
        return;
      }

      event.preventDefault();
      setStatus('');
      setBusy(true);

      var formData = new FormData(form);
      fetch(form.getAttribute('action') || window.location.href, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
        .then(function (res) {
          return res.text().then(function (htmlText) {
            return { ok: res.ok, url: res.url, htmlText: htmlText };
          });
        })
        .then(function (result) {
          var doc = new DOMParser().parseFromString(result.htmlText, 'text/html');
          var nextBody = doc.querySelector('[data-tt5-comments-body]');

          if (!result.ok || !nextBody) {
            var errEl = doc.querySelector('.container, .typecho-page-main, p');
            var errMsg = errEl ? errEl.textContent.trim() : '';
            setStatus(errMsg || '评论提交失败，请检查填写内容后重试。', 'error');
            setBusy(false);
            return;
          }

          if (window.TypechoComment && typeof window.TypechoComment.cancelReply === 'function') {
            window.TypechoComment.cancelReply();
          }

          var currentBody = commentsEl.querySelector('[data-tt5-comments-body]');
          if (currentBody) {
            currentBody.innerHTML = nextBody.innerHTML;
          }

          var textarea = form.querySelector('textarea[name="text"]');
          if (textarea) {
            textarea.value = '';
          }
          setReplying('');

          var hash = '';
          if (result.url && result.url.indexOf('#') !== -1) {
            hash = result.url.slice(result.url.indexOf('#') + 1);
          }

          var newComment = hash ? document.getElementById(hash) : null;
          if (newComment) {
            var awaitingMod = newComment.querySelector('.tt5-comment__moderation');
            setStatus(awaitingMod ? '评论已提交，正在等待审核。' : '评论发表成功。', 'success');
            newComment.classList.add('is-highlight');
            if (typeof newComment.scrollIntoView === 'function') {
              newComment.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            setTimeout(function () {
              newComment.classList.remove('is-highlight');
            }, 2500);
          } else {
            setStatus('评论已提交。', 'success');
          }

          setBusy(false);
        })
        .catch(function () {
          setStatus('网络请求失败，请稍后重试。', 'error');
          setBusy(false);
        });
    });
  }

  function initLinkPrefetch() {
    if (!document.body || !document.body.classList.contains('tt5-smooth-nav')) return;

    var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (conn) {
      if (conn.saveData) return;
      if (conn.effectiveType === 'slow-2g' || conn.effectiveType === '2g') return;
    }

    if (
      window.HTMLScriptElement &&
      typeof HTMLScriptElement.supports === 'function' &&
      HTMLScriptElement.supports('speculationrules')
    ) {
      return;
    }

    var prefetched = new Set();
    var timer = null;
    var linkTester = document.createElement('link');
    var supportsLinkPrefetch = Boolean(linkTester.relList && typeof linkTester.relList.supports === 'function' && linkTester.relList.supports('prefetch'));

    function isEligible(anchor) {
      if (!anchor || !anchor.href) return null;
      if (anchor.hasAttribute('download') || anchor.hasAttribute('data-no-prefetch')) return null;
      if (anchor.target && anchor.target !== '_self') return null;

      var url;
      try {
        url = new URL(anchor.href, window.location.href);
      } catch (e) {
        return null;
      }

      if (url.protocol !== 'http:' && url.protocol !== 'https:') return null;
      if (url.origin !== window.location.origin) return null;
      if (url.pathname === window.location.pathname && url.search === window.location.search) return null;
      if (/\/(admin|action|feed)\b|login\.php|logout/i.test(url.pathname)) return null;

      return url.href;
    }

    function prefetchUrl(href) {
      if (!href || prefetched.has(href) || prefetched.size >= 30) return;
      prefetched.add(href);

      if (supportsLinkPrefetch) {
        var link = document.createElement('link');
        link.rel = 'prefetch';
        link.as = 'document';
        link.href = href;
        document.head.appendChild(link);
        return;
      }

      if (typeof window.fetch === 'function') {
        try {
          fetch(href, { credentials: 'same-origin', priority: 'low' }).catch(function () {});
        } catch (e) {
          // Ignore prefetch errors on older browsers
        }
      }
    }

    document.addEventListener(
      'pointerenter',
      function (event) {
        var anchor = event.target && event.target.closest ? event.target.closest('a[href]') : null;
        var href = isEligible(anchor);
        if (!href) return;

        clearTimeout(timer);
        timer = setTimeout(function () {
          prefetchUrl(href);
        }, 65);
      },
      true
    );

    document.addEventListener(
      'pointerleave',
      function (event) {
        if (event.target && event.target.closest && event.target.closest('a[href]')) {
          clearTimeout(timer);
        }
      },
      true
    );

    document.addEventListener(
      'touchstart',
      function (event) {
        var anchor = event.target && event.target.closest ? event.target.closest('a[href]') : null;
        var href = isEligible(anchor);
        if (href) prefetchUrl(href);
      },
      { passive: true }
    );
  }

  function initLightbox() {
    if (!document.body || !document.body.classList.contains('tt5-lightbox-enabled')) return;

    var candidates = document.querySelectorAll(
      '.tt5-single-cover img, .tt5-entry-content img, .tt5-photo-grid .tt5-photo-card__img'
    );
    var items = [];
    var imageHrefRe = /\.(jpe?g|png|gif|webp|avif|svg)(\?.*)?$/i;

    for (var i = 0; i < candidates.length; i++) {
      var img = candidates[i];
      if (!img.getAttribute('src') || img.classList.contains('emoji')) continue;
      if (img.closest('.tt5-comment__avatar')) continue;

      var photoCardLink = img.closest('a.tt5-photo-card__link');
      var wrapLink = img.closest('a[href]');
      var postUrl = '';
      var triggerEl = img;

      if (photoCardLink) {
        postUrl = photoCardLink.getAttribute('href') || '';
        triggerEl = photoCardLink;
      } else if (wrapLink) {
        var href = wrapLink.getAttribute('href') || '';
        if (!imageHrefRe.test(href) && href.indexOf('data:image/') !== 0) {
          continue;
        }
        triggerEl = wrapLink;
      }

      var index = items.length;
      items.push({
        src: img.currentSrc || img.getAttribute('src'),
        alt: img.getAttribute('alt') || '',
        postUrl: postUrl,
        trigger: triggerEl
      });

      (function (idx, target) {
        target.addEventListener('click', function (event) {
          event.preventDefault();
          openAt(idx, target);
        });
      })(index, triggerEl);
    }

    if (!items.length) return;

    var root = null;
    var imgEl = null;
    var captionEl = null;
    var countEl = null;
    var postLinkEl = null;
    var prevBtn = null;
    var nextBtn = null;
    var closeBtn = null;
    var currentIndex = 0;
    var lastFocus = null;

    function buildLightbox() {
      root = document.createElement('div');
      root.id = 'tt5-lightbox';
      root.className = 'tt5-lightbox';
      root.setAttribute('role', 'dialog');
      root.setAttribute('aria-modal', 'true');
      root.setAttribute('aria-hidden', 'true');
      root.setAttribute('aria-label', '图片预览');
      root.innerHTML =
        '<div class="tt5-lightbox__backdrop" data-tt5-lb-close></div>' +
        '<button type="button" class="tt5-lightbox__close" data-tt5-lb-close aria-label="关闭预览">' +
        '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
        '</button>' +
        '<button type="button" class="tt5-lightbox__nav tt5-lightbox__nav--prev" data-tt5-lb-prev aria-label="上一张">&#8592;</button>' +
        '<button type="button" class="tt5-lightbox__nav tt5-lightbox__nav--next" data-tt5-lb-next aria-label="下一张">&#8594;</button>' +
        '<div class="tt5-lightbox__dialog">' +
        '<div class="tt5-lightbox__stage"><img class="tt5-lightbox__img" src="" alt=""></div>' +
        '<div class="tt5-lightbox__bar">' +
        '<span class="tt5-lightbox__caption"></span>' +
        '<span class="tt5-lightbox__meta"></span>' +
        '<a class="tt5-lightbox__post-link" href="#" hidden>查看文章 →</a>' +
        '</div>' +
        '</div>';

      document.body.appendChild(root);
      imgEl = root.querySelector('.tt5-lightbox__img');
      captionEl = root.querySelector('.tt5-lightbox__caption');
      countEl = root.querySelector('.tt5-lightbox__meta');
      postLinkEl = root.querySelector('.tt5-lightbox__post-link');
      prevBtn = root.querySelector('[data-tt5-lb-prev]');
      nextBtn = root.querySelector('[data-tt5-lb-next]');
      closeBtn = root.querySelector('.tt5-lightbox__close');

      imgEl.addEventListener('load', function () {
        var rect = imgEl.getBoundingClientRect();
        if (rect.width < 2 || /\.svg(\?|$)/i.test(imgEl.src) || imgEl.src.indexOf('data:image/svg+xml') === 0) {
          imgEl.classList.add('is-fluid-svg');
        }
      });

      root.addEventListener('click', function (event) {
        if (event.target.closest('[data-tt5-lb-close]')) {
          closeBox();
        } else if (event.target.closest('[data-tt5-lb-prev]')) {
          showItem(currentIndex - 1);
        } else if (event.target.closest('[data-tt5-lb-next]')) {
          showItem(currentIndex + 1);
        }
      });

      document.addEventListener('keydown', function (event) {
        if (!root.classList.contains('is-open')) return;
        if (event.key === 'Escape') {
          closeBox();
        } else if (event.key === 'ArrowLeft' && items.length > 1) {
          showItem(currentIndex - 1);
        } else if (event.key === 'ArrowRight' && items.length > 1) {
          showItem(currentIndex + 1);
        }
      });
    }

    function showItem(idx) {
      currentIndex = (idx + items.length) % items.length;
      var item = items[currentIndex];
      imgEl.classList.remove('is-fluid-svg');
      imgEl.src = item.src;
      imgEl.alt = item.alt;
      if (item.src.indexOf('data:image/svg+xml') === 0 || /\.svg(\?|$)/i.test(item.src)) {
        imgEl.classList.add('is-fluid-svg');
      }
      captionEl.textContent = item.alt;
      captionEl.hidden = !item.alt;
      countEl.textContent = items.length > 1 ? (currentIndex + 1) + ' / ' + items.length : '';
      countEl.hidden = items.length <= 1;
      prevBtn.hidden = items.length <= 1;
      nextBtn.hidden = items.length <= 1;
      if (item.postUrl) {
        postLinkEl.href = item.postUrl;
        postLinkEl.hidden = false;
      } else {
        postLinkEl.hidden = true;
      }
    }

    function openAt(idx, trigger) {
      if (!root) buildLightbox();
      lastFocus = trigger || document.activeElement;
      showItem(idx);
      root.classList.add('is-open');
      root.setAttribute('aria-hidden', 'false');
      document.body.classList.add('tt5-lightbox-open');
      if (closeBtn) closeBtn.focus();
    }

    function closeBox() {
      if (!root) return;
      root.classList.remove('is-open');
      root.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('tt5-lightbox-open');
      if (lastFocus && typeof lastFocus.focus === 'function') {
        lastFocus.focus();
      }
    }
  }

  function initLazyImages() {
    var imgs = document.querySelectorAll(
      '.tt5-entry-content img, .tt5-post-cover img, .tt5-single-cover img, .tt5-photo-card__img'
    );
    if (!imgs.length) return;

    for (var i = 0; i < imgs.length; i++) {
      (function (img) {
        if (!img.hasAttribute('decoding')) {
          img.decoding = 'async';
        }
        if (img.classList.contains('emoji') || img.getAttribute('loading') !== 'lazy' || img.complete) {
          return;
        }

        img.classList.add('tt5-img-pending');

        function reveal() {
          img.classList.remove('tt5-img-pending');
          img.classList.add('tt5-img-ready');
        }

        img.addEventListener('load', reveal, { once: true });
        img.addEventListener('error', function () {
          img.classList.remove('tt5-img-pending');
        }, { once: true });
      })(imgs[i]);
    }
  }

  function initCodeBlocks() {
    var blocks = document.querySelectorAll('.tt5-entry-content pre');
    if (!blocks.length) return;

    var langRe = /(?:^|\s)(?:language|lang)-([a-z0-9+#._-]+)/i;

    function detectLang(pre, code) {
      var cls = (code ? code.className : '') + ' ' + (pre.className || '');
      var match = cls.match(langRe);
      if (!match) return '';
      var raw = match[1].toLowerCase();
      if (raw === 'none' || raw === 'plain' || raw === 'plaintext' || raw === 'text') {
        return 'text';
      }
      return raw;
    }

    function fallbackCopy(text) {
      var textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.setAttribute('readonly', '');
      textarea.style.position = 'fixed';
      textarea.style.top = '-9999px';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();
      var ok = false;
      try {
        ok = document.execCommand('copy');
      } catch (e) {
        ok = false;
      }
      document.body.removeChild(textarea);
      return ok;
    }

    function copyText(text) {
      if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function' && window.isSecureContext) {
        return navigator.clipboard.writeText(text).then(function () {
          return true;
        }).catch(function () {
          return fallbackCopy(text);
        });
      }
      return Promise.resolve(fallbackCopy(text));
    }

    for (var i = 0; i < blocks.length; i++) {
      var pre = blocks[i];
      if (pre.parentElement && pre.parentElement.classList.contains('tt5-code-block')) {
        continue;
      }

      var code = pre.querySelector('code');
      var lang = detectLang(pre, code);

      var wrap = document.createElement('div');
      wrap.className = 'tt5-code-block';

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = lang ? 'tt5-code-copy' : 'tt5-code-copy tt5-code-copy--float';
      btn.textContent = '复制';
      btn.setAttribute('aria-label', '复制代码');

      pre.parentNode.insertBefore(wrap, pre);

      if (lang) {
        var bar = document.createElement('div');
        bar.className = 'tt5-code-block__bar';

        var label = document.createElement('span');
        label.className = 'tt5-code-block__lang';
        label.textContent = lang;

        bar.appendChild(label);
        bar.appendChild(btn);
        wrap.appendChild(bar);
      } else {
        wrap.appendChild(btn);
      }

      wrap.appendChild(pre);

      (function (copyBtn, targetPre, targetCode) {
        var resetTimer = null;
        copyBtn.addEventListener('click', function () {
          var text = targetCode ? targetCode.textContent : targetPre.textContent;
          clearTimeout(resetTimer);
          copyText(text).then(function (ok) {
            copyBtn.textContent = ok ? '已复制' : '复制失败';
            copyBtn.classList.toggle('is-copied', ok);
            resetTimer = setTimeout(function () {
              copyBtn.textContent = '复制';
              copyBtn.classList.remove('is-copied');
            }, 1800);
          });
        });
      })(btn, pre, code);
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    initThemeToggle();
    initMobileNav();
    initHeaderSearch();
    initLazyImages();
    initCodeBlocks();
    wrapArticleTables();
    initComments();
    initLinkPrefetch();
    initLightbox();
  });
})();
