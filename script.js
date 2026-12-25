/**
 * bootstrap5 template: scripts
 *
 * DokuWiki adds this file to lib/exe/js.php. The code runs before bootstrap.bundle.min.js (both deferred),
 * so everything that uses window.bootstrap waits for DOMContentLoaded.
 * No jQuery plugins in the Bootstrap 3 style. The page works without JS too (CSS replaces the phone menu).
 */
(function () {
    'use strict';

    /** Cookie with the page width choice (Template::FLUID_COOKIE) */
    var FLUID_COOKIE = 'wiFluid';

    /** localStorage key with the theme choice (Template::THEME_STORAGE) and icons of the choices (Tools::THEME_ICONS) */
    var THEME_STORAGE = 'wiTheme';
    var THEME_ICONS = { light: 'bi-sun', dark: 'bi-moon-stars', auto: 'bi-circle-half' };

    /**
     * Light and dark theme. The script in <head> (Template::THEME_SCRIPT) has already set data-bs-theme
     * and data-wi-theme (choice: light, dark, auto). Here:
     * - switcher in the top bar (Tools::themeSwitcher()) and the theme group in the tools menu on phones:
     *   saving the choice in localStorage, marking the item, icon and name of the button,
     * - "auto": live changes of the system theme (prefers-color-scheme),
     * - choice changed in another tab (storage event),
     * - <meta name="theme-color">: media of both tags according to the choice (Template::themeColorMeta()),
     * - print is always light: data-bs-theme="light" while printing (css/print.css).
     */
    function initTheme() {
        var root = document.documentElement;
        var mq = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
        var defaultTheme = valid(root.getAttribute('data-wi-theme-default')) || 'auto';
        var switcher = root.hasAttribute('data-wi-theme-switcher');
        var toggle = document.querySelector('.wi-theme-btn'); // button in the bar (from 576 px when the choice is also in the tools menu)

        function valid(value) {
            return value === 'light' || value === 'dark' || value === 'auto' ? value : '';
        }

        function resolve(choice) {
            if (choice !== 'auto') return choice;
            return mq && mq.matches ? 'dark' : 'light';
        }

        function apply(choice) {
            root.setAttribute('data-wi-theme', choice);
            root.setAttribute('data-bs-theme', resolve(choice));
            document.querySelectorAll('meta[name="theme-color"][data-wi-theme]').forEach(function (meta) {
                var theme = meta.getAttribute('data-wi-theme');
                meta.setAttribute('media', choice === 'auto'
                    ? '(prefers-color-scheme: ' + theme + ')'
                    : (theme === choice ? 'all' : 'not all'));
            });
            // items in the bar button and in the tools menu (phones, Tools::themeList())
            var name = '';
            document.querySelectorAll('[data-wi-theme-value]').forEach(function (item) {
                var active = item.getAttribute('data-wi-theme-value') === choice;
                item.classList.toggle('active', active);
                item.setAttribute('aria-pressed', active ? 'true' : 'false');
                if (active) name = item.querySelector('.wi-theme-name').textContent;
            });
            if (!toggle) return;
            toggle.querySelector('.wi-theme-icon').className = 'bi ' + THEME_ICONS[choice] + ' wi-theme-icon';
            // name of the button: "Theme: Dark" (title and text for screen readers)
            var label = toggle.parentNode.querySelector('[data-wi-theme-label]').getAttribute('data-wi-theme-label') + ': ' + name;
            toggle.setAttribute('title', label);
            toggle.querySelector('.visually-hidden').textContent = label;
        }

        apply(valid(root.getAttribute('data-wi-theme')) || defaultTheme);

        if (mq) {
            var onSystemChange = function () {
                if (root.getAttribute('data-wi-theme') === 'auto') apply('auto');
            };
            if (mq.addEventListener) mq.addEventListener('change', onSystemChange);
            else if (mq.addListener) mq.addListener(onSystemChange); // Safari older than 14
        }

        if (switcher) {
            window.addEventListener('storage', function (event) {
                if (event.key === THEME_STORAGE) apply(valid(event.newValue) || defaultTheme);
            });
        }

        document.addEventListener('click', function (event) {
            var item = event.target.closest('[data-wi-theme-value]');
            if (!item) return;
            var choice = valid(item.getAttribute('data-wi-theme-value'));
            if (!choice) return;
            try {
                window.localStorage.setItem(THEME_STORAGE, choice);
            } catch (e) {
                // localStorage disabled: the theme changes only until another page is opened
            }
            apply(choice);
            // the menu closes and focus returns to its button (switcher or tools menu)
            var menuToggle = item.closest('.dropdown');
            menuToggle = menuToggle && menuToggle.querySelector('[data-bs-toggle="dropdown"]');
            if (menuToggle) menuToggle.focus();
        });

        window.addEventListener('beforeprint', function () {
            root.setAttribute('data-bs-theme', 'light');
        });
        window.addEventListener('afterprint', function () {
            apply(root.getAttribute('data-wi-theme') || defaultTheme);
        });
    }

    /**
     * Height of the sticky top bar in the --wi-header-h variable
     * (offset of anchors and of the sticky table of contents from the top of the window)
     */
    function trackHeaderHeight() {
        var header = document.querySelector('.wi-header-fixed');
        if (!header) return;
        var update = function () {
            document.documentElement.style.setProperty('--wi-header-h', header.offsetHeight + 'px');
        };
        update();
        if (window.ResizeObserver) {
            new ResizeObserver(update).observe(header);
        } else {
            window.addEventListener('resize', update);
        }
    }

    /**
     * Button that toggles the page width (fluidContainerBtn option)
     * The choice is saved in a cookie, which the template reads when the next page is loaded.
     */
    function initFluidToggle() {
        var button = document.querySelector('[data-wi-toggle="fluid"]');
        if (!button) return;
        button.addEventListener('click', function () {
            var fluid = button.getAttribute('aria-pressed') !== 'true';
            button.setAttribute('aria-pressed', fluid ? 'true' : 'false');
            document.querySelectorAll('.wi-container').forEach(function (el) {
                el.classList.toggle('container-fluid', fluid);
                el.classList.toggle('container-xl', !fluid);
            });
            var path = (window.DOKU_COOKIE_PARAM && DOKU_COOKIE_PARAM.path) || DOKU_BASE || '/';
            document.cookie = FLUID_COOKIE + '=' + (fluid ? '1' : '0') + ';path=' + path
                + ';max-age=31536000;SameSite=Lax' + (window.location.protocol === 'https:' ? ';secure' : '');
        });
    }

    /**
     * aria-expanded on buttons that open an offcanvas (Bootstrap sets it only for collapse and dropdown)
     */
    function initOffcanvasState() {
        document.querySelectorAll('[data-bs-toggle="offcanvas"][data-bs-target]').forEach(function (button) {
            var target = document.querySelector(button.getAttribute('data-bs-target'));
            if (!target) return;
            button.setAttribute('aria-expanded', 'false');
            target.addEventListener('shown.bs.offcanvas', function () {
                button.setAttribute('aria-expanded', 'true');
            });
            target.addEventListener('hidden.bs.offcanvas', function () {
                button.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /**
     * Table of contents (Template::toc()):
     * - data-wi-toc-subsections: collapsed subsections, a button at every item with subsections (tocCollapseSubSections),
     * - data-wi-toc-autoclose: close the list after choosing an item and after scrolling by 300 px (tocCollapseOnScroll).
     */
    function initToc() {
        var toc = document.getElementById('dw__toc');
        var body = document.getElementById('wi-toc-body');
        if (!toc || !body || !toc.classList.contains('wi-toc')) return;

        // on phones the list is an overlay: expanded at the start (tocCollapsed = 0) it would cover the beginning of the content
        if (window.matchMedia('(max-width: 767.98px)').matches && body.classList.contains('show')) {
            body.classList.remove('show');
            var toggle = toc.querySelector('.wi-toc-toggle');
            toggle.classList.add('collapsed');
            toggle.setAttribute('aria-expanded', 'false');
        }

        var subLabel = toc.getAttribute('data-wi-toc-subsections');
        if (subLabel) {
            toc.querySelectorAll('ul.toc li').forEach(function (li) {
                var sub = li.querySelector(':scope > ul');
                var row = li.querySelector(':scope > .li');
                if (!sub || !row) return;
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'wi-toc-subtoggle';
                button.setAttribute('aria-expanded', 'false');
                button.setAttribute('aria-label', subLabel);
                button.innerHTML = '<i class="bi bi-chevron-right" aria-hidden="true"></i>';
                row.insertBefore(button, row.firstChild);
                li.classList.add('wi-toc-sub-closed');
                button.addEventListener('click', function () {
                    var open = li.classList.toggle('wi-toc-sub-closed') === false;
                    button.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });
            toc.classList.add('wi-toc-has-subtoggles');
            // the first level stays expanded so that the sections are visible
            // (nested lists have the class toc too, so the first level is counted from the first list)
            var root = toc.querySelector('ul.toc');
            root.querySelectorAll(':scope > li > .li > .wi-toc-subtoggle').forEach(function (button) {
                button.click();
            });
        }

        if (toc.getAttribute('data-wi-toc-autoclose') && window.bootstrap) {
            var collapse = bootstrap.Collapse.getOrCreateInstance(body, { toggle: false });
            var openedAt = null;
            body.addEventListener('shown.bs.collapse', function () {
                openedAt = window.scrollY;
            });
            body.addEventListener('hidden.bs.collapse', function () {
                openedAt = null;
            });
            window.addEventListener('scroll', function () {
                if (openedAt !== null && Math.abs(window.scrollY - openedAt) > 300) {
                    openedAt = null;
                    collapse.hide();
                }
            }, { passive: true });
            body.addEventListener('click', function (event) {
                if (event.target.closest('a[href^="#"]')) {
                    openedAt = null;
                    collapse.hide();
                }
            });
        }
    }

    /**
     * Collapsible level 2 sections on phones (collapsibleSections, Template::contentData()).
     * The h2 heading gets a button with aria-expanded and the section (div.level2) the class wi-section-collapsed.
     * On a wider screen everything returns to the normal view.
     */
    function initCollapsibleSections() {
        var article = document.querySelector('.wi-page[data-wi-collapsible]');
        if (!article || !window.matchMedia) return;
        var label = article.getAttribute('data-wi-collapsible');
        var mq = window.matchMedia('(max-width: 767.98px)');
        var items = [];

        function setOpen(item, open) {
            item.section.classList.toggle('wi-section-collapsed', !open);
            item.button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        function setup() {
            article.querySelectorAll('.page h2').forEach(function (heading, i) {
                var section = heading.nextElementSibling;
                if (!section || !section.classList.contains('level2')) return;
                if (!section.id) section.id = 'wi-section-' + (i + 1);
                var button = document.createElement('button');
                button.type = 'button';
                button.className = 'wi-section-toggle';
                button.title = label;
                button.setAttribute('aria-controls', section.id);
                button.innerHTML = '<i class="bi bi-chevron-right" aria-hidden="true"></i>';
                // heading content goes into the button; the anchor (initAnchors) stays next to it
                var text = document.createElement('span');
                var anchor = heading.querySelector(':scope > .wi-anchor');
                Array.prototype.slice.call(heading.childNodes).forEach(function (node) {
                    if (node !== anchor) text.appendChild(node);
                });
                button.appendChild(text);
                heading.insertBefore(button, anchor);
                heading.classList.add('wi-section-heading');
                var item = { heading: heading, section: section, button: button, text: text };
                button.addEventListener('click', function () {
                    setOpen(item, section.classList.contains('wi-section-collapsed'));
                });
                setOpen(item, false);
                items.push(item);
            });
            openTarget();
        }

        function teardown() {
            items.forEach(function (item) {
                while (item.text.firstChild) item.heading.insertBefore(item.text.firstChild, item.button);
                item.button.remove();
                item.heading.classList.remove('wi-section-heading');
                item.section.classList.remove('wi-section-collapsed');
            });
            items = [];
        }

        // a URL with an anchor (table of contents, link) expands the section that contains the target
        function openTarget() {
            var id = decodeURIComponent(window.location.hash.slice(1));
            var target = id && document.getElementById(id);
            if (!target) return;
            items.forEach(function (item) {
                if (item.section.contains(target) || item.heading === target) setOpen(item, true);
            });
        }

        if (mq.matches) setup();
        var onChange = function () {
            if (mq.matches) setup(); else teardown();
        };
        if (mq.addEventListener) mq.addEventListener('change', onChange);
        else if (mq.addListener) mq.addListener(onChange); // Safari older than 14
        window.addEventListener('hashchange', openTarget);
    }

    /**
     * Anchors at content headings (useAnchorJS, Template::contentData()), without the AnchorJS library.
     * The link to a section appears when hovering the heading or reaching it with the Tab key.
     */
    function initAnchors() {
        var article = document.querySelector('.wi-page[data-wi-anchors]');
        if (!article) return;
        var label = article.getAttribute('data-wi-anchors');
        article.querySelectorAll('.page h1[id], .page h2[id], .page h3[id], .page h4[id], .page h5[id]').forEach(function (heading) {
            var link = document.createElement('a');
            link.className = 'wi-anchor';
            link.href = '#' + encodeURIComponent(heading.id);
            link.setAttribute('aria-label', label + ': ' + heading.textContent.trim());
            link.innerHTML = '<i class="bi bi-link-45deg" aria-hidden="true"></i>';
            heading.appendChild(link);
        });
    }

    /**
     * Buttons with data-wi-action ("Print" icon)
     */
    function initActions() {
        document.addEventListener('click', function (event) {
            var button = event.target.closest('[data-wi-action="print"]');
            if (button) window.print();
        });
    }

    /**
     * vshare video in GDPR mode (gdpr = 1): the plugin outputs a div which is replaced with a video frame on a mouse click,
     * but has no keyboard support. Here the div gets role="button" and tabindex, and Enter and Space work like a click.
     * The plugin copies all attributes of the div to the frame, so role and tabindex are removed before its click handler
     * runs (capture phase on the document), and focus moves to the frame.
     */
    function initVshareKeyboard() {
        var videos = document.querySelectorAll('.dokuwiki div.vshare');
        if (!videos.length) return;
        videos.forEach(function (video) {
            video.setAttribute('role', 'button');
            video.setAttribute('tabindex', '0');
            video.addEventListener('keydown', function (event) {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                video.click();
            });
        });
        document.addEventListener('click', function (event) {
            var video = event.target.closest && event.target.closest('div.vshare[role="button"]');
            if (!video) return;
            var hadFocus = document.activeElement === video;
            var next = video.nextSibling;
            var parent = video.parentNode;
            video.removeAttribute('role');
            video.removeAttribute('tabindex');
            if (!hadFocus) return;
            // the frame is created in the click handler of the plugin, which runs right after this function
            setTimeout(function () {
                var frame = next ? next.previousSibling : parent.lastChild;
                if (frame && frame.tagName === 'IFRAME') frame.focus();
            }, 0);
        }, true);
    }

    /**
     * Accessibility:
     * - a table wider than its column (div.table with overflow-x: auto, tableStyle "responsive") gets tabindex="0",
     *   role="region" and a name, so that it can be scrolled with the keyboard; checked again when the window is resized
     *   and when an accordion is expanded,
     * - the code field of the captcha plugin has no label: aria-labelledby points to the description above the image,
     * - the query field in the form on the search results page (core) has no label: aria-label.
     */
    function initA11y() {
        var strings = (window.LANG && window.LANG.template && window.LANG.template.bootstrap5) || {};

        var tables = document.querySelectorAll('.wi-tables-responsive .page div.table');
        function updateTables() {
            tables.forEach(function (box) {
                var scrolls = box.scrollWidth > box.clientWidth + 1;
                if (scrolls && !box.hasAttribute('tabindex')) {
                    box.setAttribute('tabindex', '0');
                    box.setAttribute('role', 'region');
                    box.setAttribute('aria-label', strings.table_scroll || 'Table');
                    box.setAttribute('data-wi-scroll', '');
                } else if (!scrolls && box.hasAttribute('data-wi-scroll')) {
                    ['tabindex', 'role', 'aria-label', 'data-wi-scroll'].forEach(function (name) {
                        box.removeAttribute(name);
                    });
                }
            });
        }
        if (tables.length) {
            updateTables();
            var timer;
            window.addEventListener('resize', function () {
                clearTimeout(timer);
                timer = setTimeout(updateTables, 150);
            });
            // a table in a collapsed accordion has a width of 0, so it is checked after expanding
            document.addEventListener('shown.bs.collapse', updateTables);
        }

        document.querySelectorAll('.plugin__captcha_wrapper').forEach(function (wrapper, i) {
            var text = wrapper.querySelector('.plugin__captcha_label');
            var input = wrapper.querySelector(':scope > input[type="text"]');
            if (!text || !input || input.hasAttribute('aria-label') || input.hasAttribute('aria-labelledby')) return;
            if (!text.id) text.id = 'wi-captcha-label-' + i;
            input.setAttribute('aria-labelledby', text.id);
        });

        document.querySelectorAll('.search-results-form input[name="q"]:not([aria-label])').forEach(function (input) {
            input.setAttribute('aria-label', strings.search_query || 'Search');
        });
    }

    /**
     * Current section in the table of contents: while scrolling, the item of the section whose heading has passed the top bar
     * gets the class wi-toc-current and aria-current. Items above it (parents of collapsed subsections) get wi-toc-trail.
     * In a scrollable list the current item stays visible (without scrolling the page). Works for the table of contents in
     * the card (#dw__toc) and in the top bar (.wi-toc-menu). Headings in collapsed sections are skipped.
     */
    function initTocSpy() {
        var items = [];
        var byId = {};
        document.querySelectorAll('#dw__toc ul.toc a[href^="#"], .wi-toc-menu ul.toc a[href^="#"]').forEach(function (link) {
            var id;
            try { id = decodeURIComponent(link.getAttribute('href').slice(1)); } catch (e) { return; }
            if (!byId[id]) {
                var heading = document.getElementById(id);
                if (!heading) return;
                byId[id] = { heading: heading, links: [] };
                items.push(byId[id]);
            }
            byId[id].links.push(link);
        });
        if (!items.length) return;

        var root = document.documentElement;
        var current = null;
        var ticking = false;

        function mark(item, on) {
            item.links.forEach(function (link) {
                link.classList.toggle('wi-toc-current', on);
                if (on) link.setAttribute('aria-current', 'true'); else link.removeAttribute('aria-current');
                var li = link.closest('li');
                while (li && (li = li.parentElement.closest('li'))) li.classList.toggle('wi-toc-trail', on);
            });
        }

        function keepVisible(link) {
            var box = link.closest('.wi-toc-body, .wi-toc-menu');
            if (!box || !box.getClientRects().length || box.scrollHeight <= box.clientHeight) return;
            var l = link.getBoundingClientRect();
            var b = box.getBoundingClientRect();
            if (l.top < b.top) box.scrollTop -= b.top - l.top + 8;
            else if (l.bottom > b.bottom) box.scrollTop += l.bottom - b.bottom + 8;
        }

        function update() {
            ticking = false;
            var line = (parseFloat(getComputedStyle(root).getPropertyValue('--wi-header-h')) || 0) + 24;
            var active = null;
            for (var i = 0; i < items.length; i++) {
                if (!items[i].heading.getClientRects().length) continue; // in a collapsed section
                if (items[i].heading.getBoundingClientRect().top > line) break;
                active = items[i];
            }
            // end of the page: short last sections never reach the top edge
            if (window.innerHeight + window.scrollY >= root.scrollHeight - 2 && window.scrollY > 0) {
                for (var j = items.length - 1; j >= 0; j--) {
                    if (items[j].heading.getClientRects().length) { active = items[j]; break; }
                }
            }
            if (active === current) return;
            if (current) mark(current, false);
            current = active;
            if (current) {
                mark(current, true);
                current.links.forEach(keepVisible);
            }
        }

        function schedule() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }
        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule);
        document.addEventListener('shown.bs.collapse', function () {
            schedule();
            if (current) current.links.forEach(keepVisible);
        });
        document.addEventListener('shown.bs.dropdown', function () {
            if (current) current.links.forEach(keepVisible);
        });
        update();
    }

    /**
     * "Back to top" button (Template::backToTop(), backToTop option): visible after scrolling by the height of the window.
     * A click scrolls smoothly (not with prefers-reduced-motion) and does not add #dokuwiki__top to the URL.
     * With the keyboard, focus moves to the "skip to content" link at the beginning of the page.
     */
    function initToTop() {
        var button = document.querySelector('[data-wi-to-top]');
        if (!button) return;
        var shown = false;
        var ticking = false;
        function update() {
            ticking = false;
            var show = window.scrollY > window.innerHeight;
            if (show === shown) return;
            shown = show;
            button.classList.toggle('wi-to-top-show', show);
        }
        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });
        update();
        button.addEventListener('click', function (event) {
            event.preventDefault();
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (event.detail === 0) { // Enter on the link
                var skip = document.querySelector('.wi-skip');
                if (skip) skip.focus({ preventScroll: true });
            }
            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        });
    }

    /**
     * Shortcut Ctrl+K (⌘K on a Mac) to the search field. A shortcut with a modifier rather than a bare "/": users must be
     * able to turn off single character shortcuts (WCAG 2.1.4). Works outside of form fields and the editor, only when the
     * field is visible. Announced with aria-keyshortcuts and the title.
     */
    function initSearchShortcut() {
        var input = document.getElementById('qsearch__in');
        if (!input) return;
        var strings = (window.LANG && window.LANG.template && window.LANG.template.bootstrap5) || {};
        var mac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent || '');
        input.setAttribute('aria-keyshortcuts', mac ? 'Meta+K' : 'Control+K');
        if (strings.search_shortcut) { // before the access key hint of the core, e.g. "[F]"
            input.title = strings.search_shortcut.replace('%s', mac ? '⌘K' : 'Ctrl+K')
                + (input.title ? ' ' + input.title : '');
        }
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'k' && event.key !== 'K') return;
            if (event.altKey || event.shiftKey || !(mac ? event.metaKey : event.ctrlKey)) return;
            var target = event.target;
            if (target !== input && target.closest && target.closest('input, textarea, select, [contenteditable]')) return;
            if (!input.getClientRects().length) return;
            event.preventDefault();
            input.focus();
            input.select();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        trackHeaderHeight();
        initFluidToggle();
        initOffcanvasState();
        initToc();
        initCollapsibleSections(); // before the anchors: the button takes over the heading content, the anchor is next to it
        initAnchors();
        initActions();
        initVshareKeyboard();
        initA11y();
        initTocSpy(); // after the collapsible sections (hidden headings are skipped)
        initToTop();
        initSearchShortcut();
    });
})();
