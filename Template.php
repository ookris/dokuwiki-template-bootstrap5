<?php

namespace dokuwiki\template\bootstrap5;

use dokuwiki\Extension\Event;
use dokuwiki\File\PageResolver;
use dokuwiki\Form\Form;
use dokuwiki\Menu\Item\Login;
use dokuwiki\Search\MetadataSearch;
use dokuwiki\StyleUtils;

/**
 * Helper functions of the bootstrap5 template
 *
 * The class is loaded by the DokuWiki autoloader (namespace dokuwiki\template\<template>).
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */
class Template
{
    /** Bootstrap version in assets/bootstrap/ (assets/README.md) */
    public const BOOTSTRAP_VERSION = '5.3.9';

    /** Bootstrap Icons version in assets/bootstrap-icons/ (assets/README.md) */
    public const ICONS_VERSION = '1.13.2';

    /** Wiki page with the top bar menu (like :navbar in the bootstrap3 template) */
    public const NAVBAR_PAGE = 'navbar';

    /**
     * Prints the common part of <head> for main.php, detail.php and mediamanager.php
     *
     * Order: meta, theme script, Bootstrap, tpl_metaheaders() and finally, right before </head>, the custom code of the
     * administrator: customHeadCode and meta.html (as in the dokuwiki template). Bootstrap comes before tpl_metaheaders()
     * so that DokuWiki, plugin and template styles (lib/exe/css.php) can override it.
     * The theme script has to come before the stylesheets so that the page has the right theme from the start.
     *
     * DokuWiki looks for include files (meta.html and others) in conf/ first, then in the template folder
     * (tpl_includeFile()). The template does not ship any include files.
     *
     * @param string $titleHtml window title, already escaped with hsc()
     */
    public static function printHead(string $titleHtml): void
    {
        echo '<meta charset="utf-8">' . NL;
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . NL;
        echo '<title>' . $titleHtml . '</title>' . NL;
        echo '<script>' . self::THEME_SCRIPT . '</script>' . NL;
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('TPL_METAHEADER_OUTPUT', 'BEFORE', null, [self::class, 'themeColorMeta']);
        self::printFontPreloads();
        self::printStylesheet('assets/bootstrap/bootstrap.min.css', self::BOOTSTRAP_VERSION);
        [$iconsCss, $iconsVersion] = self::iconStylesheet();
        self::printStylesheet($iconsCss, $iconsVersion);
        tpl_metaheaders();
        echo tpl_favicon(['favicon', 'mobile']);
        // defer: runs after the document is parsed, in order with the scripts from tpl_metaheaders() (jQuery, js.php)
        echo '<script src="' . self::assetUrl('assets/bootstrap/bootstrap.bundle.min.js', self::BOOTSTRAP_VERSION)
            . '" defer="defer"></script>' . NL;
        self::printSpeculationRules();
        self::printCustomCode('customHeadCode');
        tpl_includeFile('meta.html');
    }

    /** Window title pattern used when the browserTitle option is empty */
    public const BROWSER_TITLE_DEFAULT = '@TITLE@ - @WIKI@';

    /**
     * Browser window title built from browserTitle, browserTitleShowNS, browserTitleCharSepNS and browserTitleOrderNS
     *
     * Same logic as in bootstrap3, so titles in search results stay the same after switching. With browserTitleShowNS,
     * @TITLE@ in the page view consists of the titles of the parent namespaces and the page (first headings when useheading
     * covers navigation, otherwise parts of the page ID). "normal" goes from the page up to the top namespace, "reverse"
     * the other way round.
     *
     * @param string|null $title title used instead of the page title (detail.php, media manager), plain text
     * @return string title escaped with hsc()
     */
    public static function browserTitle(?string $title = null): string
    {
        global $conf, $ACT, $ID;

        if ($title === null) {
            $page = htmlspecialchars_decode(tpl_pagetitle($ID, true), ENT_QUOTES); // tpl_pagetitle() returns text already passed through hsc()
            $title = $page;
            if (tpl_getConf('browserTitleShowNS') && $ACT === 'show') {
                $parts = explode(':', $ID);
                if (useHeading('navigation')) {
                    $titles = [];
                    if (count($parts) > 1) {
                        $ns = '';
                        foreach ($parts as $part) {
                            $ns .= $part . ':';
                            $nsPage = (new PageResolver($ns))->resolveId($ns);
                            if (!page_exists($nsPage)) continue;
                            $heading = (string) p_get_first_heading($nsPage);
                            if ($heading !== $conf['start']) $titles[] = $heading;
                        }
                    }
                    $titles[] = page_exists($ID) ? $page : noNS($ID);
                    $titles = array_filter(array_unique($titles), static fn($t) => $t !== '');
                } else {
                    $titles = $parts;
                }
                if (tpl_getConf('browserTitleOrderNS') === 'normal') $titles = array_reverse($titles);
                $title = implode(' ' . tpl_getConf('browserTitleCharSepNS') . ' ', $titles);
            }
        }

        $pattern = trim((string) tpl_getConf('browserTitle'));
        if ($pattern === '') $pattern = self::BROWSER_TITLE_DEFAULT;

        return hsc(strtr($pattern, ['@TITLE@' => $title, '@WIKI@' => strip_tags($conf['title'])]));
    }

    /** Options with custom code of the administrator */
    public const CUSTOM_CODE = ['customHeadCode', 'customFooterCode', 'customBodyEndCode'];

    /**
     * Custom code of the administrator from the template options (customHeadCode, customFooterCode, customBodyEndCode)
     *
     * The code is inserted as is, without filtering, on purpose: any script has to work. Only a superuser can change it
     * in the configuration manager. With customCodeSkipForAdmin = 1 it is not sent to logged-in administrators
     * (so statistics do not count their visits).
     *
     * @param string $key option name from CUSTOM_CODE
     * @return string code or ''
     */
    public static function customCode(string $key): string
    {
        if (!in_array($key, self::CUSTOM_CODE, true)) return '';
        if (tpl_getConf('customCodeSkipForAdmin') && auth_isadmin()) return '';
        return trim((string) tpl_getConf($key));
    }

    /**
     * Prints custom code of the administrator with comments that make it easy to find in the page source
     *
     * Links written in consecutive lines of customFooterCode are joined into one line (joinFooterLinks()).
     *
     * @param string $key option name from CUSTOM_CODE
     */
    public static function printCustomCode(string $key): void
    {
        $code = self::customCode($key);
        if ($code === '') return;
        if ($key === 'customFooterCode') $code = self::joinFooterLinks($code);
        echo '<!-- ' . $key . ' -->' . NL . $code . NL . '<!-- /' . $key . ' -->' . NL;
    }

    /**
     * Joins links from consecutive lines into one line, separated by the character from footerLinkSeparator
     *
     * Applies only to two or more consecutive lines that contain exactly one <a>…</a> link each (a trailing | is dropped).
     * An empty line ends the group, so the following links start on a new line. All other code stays unchanged.
     * The row is a <span> because the links may be inside a paragraph written by the administrator.
     *
     * @param string $code code from the customFooterCode option
     * @return string HTML
     */
    public static function joinFooterLinks(string $code): string
    {
        $char = trim((string) tpl_getConf('footerLinkSeparator'));
        // non-breaking space before the character: when the line wraps, the character stays at the end of the line
        $separator = $char === '' ? ' ' : '&nbsp;<span class="wi-footer-sep" aria-hidden="true">' . hsc($char) . '</span> ';

        $out = [];
        $links = [];
        $rows = []; // rows of the group in their original form
        $flush = static function () use (&$out, &$links, &$rows, $separator): void {
            if (count($links) > 1) {
                $out[] = '<span class="wi-footer-row">' . implode($separator . NL, $links) . '</span>';
            } else {
                array_push($out, ...$rows);
            }
            $links = $rows = [];
        };
        foreach (preg_split('/\r\n|\r|\n/', $code) as $row) {
            if (preg_match('~^\s*(<a\s[^>]*>(?:(?!</?a\b).)*</a>)\s*\|?\s*$~i', $row, $match)) {
                $links[] = $match[1];
                $rows[] = $row;
                continue;
            }
            $flush();
            $out[] = $row;
        }
        $flush();
        return implode(NL, $out);
    }

    /**
     * URL of a file in the template folder with the version as a parameter (refreshes the browser cache)
     *
     * @param string $path path relative to the template folder
     * @param string $version library version
     * @return string URL escaped with hsc(), ready to use in an attribute
     */
    public static function assetUrl(string $path, string $version): string
    {
        return hsc(tpl_basedir() . $path . '?v=' . rawurlencode($version));
    }

    /**
     * Preloaded fonts: body text and headings. Without this the browser discovers them only after downloading and parsing
     * lib/exe/css.php. The URLs match css/fonts.less (no parameter, otherwise the file would be downloaded twice);
     * crossorigin because fonts are always fetched in CORS mode. The small "pl" files and the code font are not preloaded.
     */
    public const FONT_PRELOADS = [
        'assets/fonts/geist/geist-latin-wght-normal.woff2',
        'assets/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-wght-normal.woff2',
    ];

    protected static function printFontPreloads(): void
    {
        foreach (self::FONT_PRELOADS as $path) {
            echo '<link rel="preload" href="' . hsc(tpl_basedir() . $path) . '" as="font" type="font/woff2" crossorigin>' . NL;
        }
    }

    /** Bootstrap Icons subset (assets/README.md) */
    public const ICONS_SUBSET_CSS = 'assets/bootstrap-icons/bootstrap-icons-subset.min.css';
    public const ICONS_SUBSET_LIST = 'assets/bootstrap-icons/bootstrap-icons-subset.json';
    public const ICONS_FULL_CSS = 'assets/bootstrap-icons/bootstrap-icons.min.css';

    /** Actions that always get the full icon set: an editor can enter any icon ("Insert element" dialog, preview) */
    protected const ICONS_FULL_ACTIONS = ['edit', 'preview', 'draft', 'admin'];

    /**
     * Icon stylesheet: the subset (iconSubset) or the full Bootstrap Icons set
     *
     * The full set is used when the option is off, the subset files are missing, in edit, preview and admin mode, or when
     * the current page, the sidebar, the right sidebar or the navbar page contains an icon outside the subset. Icons used
     * on a page are stored in its metadata by the bs5wrapper plugin (plugin_bs5wrapper icons: taken from tag attributes,
     * e.g. icon="bi bi-house"). The template itself uses only icons from the subset.
     *
     * @return array{0: string, 1: string} stylesheet path relative to the template folder and version for the ?v= parameter
     */
    public static function iconStylesheet(): array
    {
        global $ACT, $ID, $conf;

        $full = [self::ICONS_FULL_CSS, self::ICONS_VERSION];
        if (!tpl_getConf('iconSubset') || in_array($ACT, self::ICONS_FULL_ACTIONS, true)) return $full;

        $base = tpl_incdir();
        $listFile = $base . self::ICONS_SUBSET_LIST;
        $cssFile = $base . self::ICONS_SUBSET_CSS;
        if (!is_file($listFile) || !is_file($cssFile)) return $full;
        $subset = json_decode((string) file_get_contents($listFile), true);
        if (!is_array($subset)) return $full;
        $subset = array_flip($subset);

        $pages = [(string) $ID, page_findnearest($conf['sidebar']), page_findnearest(self::NAVBAR_PAGE)];
        $right = trim((string) tpl_getConf('rightSidebar'));
        if ($right !== '') $pages[] = page_findnearest($right);
        foreach (array_unique(array_filter($pages)) as $page) {
            if (!page_exists($page)) continue;
            $icons = p_get_metadata($page, 'plugin_bs5wrapper icons');
            foreach (is_array($icons) ? $icons : [] as $icon) {
                if (!isset($subset[$icon])) return $full;
            }
        }
        return [self::ICONS_SUBSET_CSS, self::ICONS_VERSION . '.' . filemtime($cssFile)];
    }

    /**
     * Prints a <link rel="stylesheet"> to a file in the template folder
     *
     * @param string $path path relative to the template folder
     * @param string $version library version
     */
    protected static function printStylesheet(string $path, string $version): void
    {
        echo '<link rel="stylesheet" href="' . self::assetUrl($path, $version) . '">' . NL;
    }

    // ------------------------------------------------------------------
    // Options and user state

    /**
     * Whether the user is logged in
     */
    public static function isLoggedIn(): bool
    {
        global $INPUT;
        return $INPUT->server->str('REMOTE_USER') !== '';
    }

    /**
     * Whether an element controlled by a "never / logged / always" option is visible
     *
     * @param string $key template option name
     */
    public static function isVisible(string $key): bool
    {
        $value = tpl_getConf($key);
        if ($value === 'always') return true;
        if ($value === 'logged') return self::isLoggedIn();
        return false;
    }

    /**
     * Option holding a list of values (checkboxes in the configuration manager) as an array
     *
     * @param string $key template option name
     * @return string[]
     */
    public static function confList(string $key): array
    {
        return array_filter(array_map('trim', explode(',', (string) tpl_getConf($key))));
    }

    /** Cookie with the page width chosen by the visitor (fluidContainerBtn button, script.js) */
    public const FLUID_COOKIE = 'wiFluid';

    /**
     * Whether the page is full width: the choice of the visitor (button) or the fluidContainer option
     */
    public static function isFluid(): bool
    {
        if (tpl_getConf('fluidContainerBtn')) {
            $choice = $_COOKIE[self::FLUID_COOKIE] ?? '';
            if ($choice === '1') return true;
            if ($choice === '0') return false;
        }
        return (bool) tpl_getConf('fluidContainer');
    }

    /**
     * Layout container class: fixed or full width
     */
    public static function containerClass(): string
    {
        return self::isFluid() ? 'container-fluid wi-container' : 'container-xl wi-container';
    }

    // ------------------------------------------------------------------
    // Light and dark theme

    /** localStorage key with the choice made in the switcher: light, dark or auto (script.js) */
    public const THEME_STORAGE = 'wiTheme';

    /** Allowed values of the defaultTheme option and of the switcher */
    public const THEMES = ['auto', 'light', 'dark'];

    /**
     * Script in <head>, before the stylesheets: sets data-bs-theme on <html> before the page is painted (no flash of the
     * light theme). The choice comes from localStorage (when the switcher is enabled), otherwise from the defaultTheme
     * option in data-wi-theme-default; "auto" follows the system theme (prefers-color-scheme).
     * data-wi-theme keeps the choice (auto, light, dark) for the switcher in script.js.
     * Without JS the attribute from htmlAttrs() stays or, with "auto", the @media rule in css/variables.less applies.
     * Without localStorage (disabled in the browser) try/catch falls back to the defaultTheme option.
     */
    public const THEME_SCRIPT = '(function(h){var p=h.getAttribute("data-wi-theme-default")||"auto",v;'
        . 'try{v=h.hasAttribute("data-wi-theme-switcher")&&localStorage.getItem("' . self::THEME_STORAGE . '")}catch(e){}'
        . 'if(v==="auto"||v==="light"||v==="dark")p=v;'
        . 'h.setAttribute("data-wi-theme",p);'
        . 'h.setAttribute("data-bs-theme",p!=="auto"?p:window.matchMedia&&matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light")'
        . '})(document.documentElement);';

    /**
     * Theme from the defaultTheme option (auto, light, dark); an unknown value means "auto"
     */
    public static function defaultTheme(): string
    {
        $theme = (string) tpl_getConf('defaultTheme');
        return in_array($theme, self::THEMES, true) ? $theme : 'auto';
    }

    /**
     * Whether the top bar contains the theme switcher (themeSwitcher)
     */
    public static function hasThemeSwitcher(): bool
    {
        return (bool) tpl_getConf('themeSwitcher');
    }

    /**
     * Theme attributes of <html>: options for the script in <head> and, with defaultTheme light/dark, data-bs-theme
     * right away (for pages without JS; the script sets it anyway)
     *
     * @return string attributes with a leading space
     */
    public static function htmlAttrs(): string
    {
        $theme = self::defaultTheme();
        $attrs = ' data-wi-theme-default="' . $theme . '"';
        if (self::hasThemeSwitcher()) $attrs .= ' data-wi-theme-switcher=""';
        if ($theme !== 'auto') $attrs .= ' data-bs-theme="' . $theme . '"';
        return $attrs;
    }

    /**
     * TPL_METAHEADER_OUTPUT: <meta name="theme-color"> for both themes
     *
     * DokuWiki adds one tag with __theme_color__ (style.ini). The template gives it a media attribute for the light theme
     * and adds a second tag with __wi_dark_theme_color__. With defaultTheme light/dark the media attributes select that
     * theme. script.js applies the choice made in the switcher to the media attributes of both tags (data-wi-theme).
     *
     * @param Event $event data: array of tags ['meta' => [...], ...]
     */
    public static function themeColorMeta(Event $event): void
    {
        $dark = (new StyleUtils())->cssStyleini()['replacements']['__wi_dark_theme_color__'] ?? '';
        $theme = self::defaultTheme();
        $media = [
            'light' => $theme === 'auto' ? '(prefers-color-scheme: light)' : ($theme === 'light' ? 'all' : 'not all'),
            'dark'  => $theme === 'auto' ? '(prefers-color-scheme: dark)' : ($theme === 'dark' ? 'all' : 'not all'),
        ];
        foreach ($event->data['meta'] ?? [] as $i => $meta) {
            if (($meta['name'] ?? '') !== 'theme-color') continue;
            $event->data['meta'][$i]['media'] = $media['light'];
            $event->data['meta'][$i]['data-wi-theme'] = 'light';
            if ($dark !== '') {
                $event->data['meta'][] = [
                    'name' => 'theme-color', 'content' => $dark, 'media' => $media['dark'], 'data-wi-theme' => 'dark',
                ];
            }
            break;
        }
    }

    // ------------------------------------------------------------------
    // Top bar

    /**
     * URL of the home page (homePageURL or the start page of the wiki)
     *
     * @return string URL without hsc()
     */
    public static function homeUrl(): string
    {
        $url = trim((string) tpl_getConf('homePageURL'));
        return $url !== '' ? $url : wl();
    }

    /**
     * Logo from the wiki media (:wiki:logo.svg, :wiki:logo.png, :logo.svg, :logo.png). The template has no logo of its own.
     *
     * @return string URL escaped with hsc() or '' (no logo: only the name is shown)
     */
    public static function logoUrl(): string
    {
        static $logo = null; // used by the top bar and the footer
        if ($logo === null) {
            $url = tpl_getMediaFile([':wiki:logo.svg', ':wiki:logo.png', ':logo.svg', ':logo.png'], false, $info, false);
            $logo = $url ? hsc($url) : '';
        }
        return $logo;
    }

    /**
     * Top bar menu from the navbar wiki page (a list of links)
     *
     * The page is looked up like the sidebar: the nearest one in the namespace hierarchy, respecting the ACL.
     * The HTML stays as created by the DokuWiki renderer (includePage()).
     *
     * @return string HTML or '' (no such page, showNavbar option)
     */
    public static function mainMenu(): string
    {
        global $ID;

        if (tpl_getConf('showNavbar') === 'logged' && !self::isLoggedIn()) return '';

        $html = '';
        if (tpl_getConf('showHomePageLink')) {
            $current = (self::homeUrl() === wl($ID)) ? ' aria-current="page"' : '';
            $html .= '<ul class="wi-menu-home"><li class="level1"><div class="li">'
                . '<a href="' . hsc(self::homeUrl()) . '"' . $current . '>'
                . '<i class="bi bi-house" aria-hidden="true"></i> ' . hsc(tpl_getLang('home')) . '</a>'
                . '</div></li></ul>';
        }

        return $html . self::includePage(self::NAVBAR_PAGE);
    }

    /**
     * Wiki page included in the layout (sidebar, navbar menu): the nearest one in the namespace hierarchy, respecting the ACL
     *
     * The template changes only two things in the HTML, without a DOM parser: it removes section edit comments
     * (<!-- EDIT{...} -->) and marks the link to the current page with aria-current="page".
     *
     * @param string $page page ID
     * @return string HTML or '' (no such page or no permission)
     */
    public static function includePage(string $page): string
    {
        global $ID;

        $html = (string) tpl_include_page($page, false, true);
        if (trim($html) === '') return '';

        $html = preg_replace('/<!-- EDIT\{.*?\} -->/s', '', $html);
        $attr = 'data-wiki-id="' . hsc($ID) . '"';
        return str_replace($attr, $attr . ' aria-current="page"', $html);
    }

    /**
     * Sidebar title in the phone menu: first heading of the sidebar page (sidebarShowPageTitle) or "Menu"
     */
    public static function sidebarTitle(): string
    {
        global $conf;
        if (tpl_getConf('sidebarShowPageTitle')) {
            $page = page_findnearest($conf['sidebar']);
            $heading = $page ? (string) p_get_first_heading($page) : '';
            if ($heading !== '') return $heading;
        }
        return tpl_getLang('menu');
    }

    /**
     * "You are here" breadcrumbs (core option youarehere) as a Bootstrap list
     *
     * Same order as tpl_youarehere() in the core: start page, namespaces, current page. A namespace without a start page is
     * plain text (instead of a red link to a missing page). The current page is text with aria-current.
     *
     * @return string HTML or '' (youarehere disabled)
     */
    public static function youAreHere(): string
    {
        global $conf, $ID, $lang;

        if (!$conf['youarehere']) return '';

        $items = [];
        $start = $conf['start'];
        $items[] = self::crumb($start, $ID === $start);

        $parts = explode(':', $ID);
        $count = count($parts);
        $part = '';
        for ($i = 0; $i < $count - 1; $i++) {
            $part .= $parts[$i] . ':';
            $nsPage = (new \dokuwiki\File\PageResolver('root'))->resolveId($part);
            if ($nsPage === $start) continue;
            if ($nsPage === $ID) {
                // the current page is the start page of this namespace: show it once, at the end
                continue;
            }
            $items[] = page_exists($nsPage)
                ? self::crumb($nsPage, false)
                : '<li class="breadcrumb-item">' . hsc(self::nsLabel($parts[$i])) . '</li>';
        }
        if ($ID !== $start) {
            $items[] = self::crumb($ID, true);
        }

        $label = rtrim(trim($lang['youarehere']), ':');

        return '<nav class="wi-breadcrumbs" aria-label="' . hsc($label) . '">'
            . '<span class="wi-breadcrumbs-label"><i class="bi bi-house-door" aria-hidden="true"></i>'
            . hsc($label) . '</span>'
            . '<ol class="breadcrumb">' . implode('', $items) . '</ol>'
            . '</nav>';
    }

    /**
     * Trace of visited pages (core option breadcrumbs)
     *
     * @return string HTML or ''
     */
    public static function trace(): string
    {
        global $conf;
        if (!$conf['breadcrumbs']) return '';
        return '<div class="wi-trace">' . tpl_breadcrumbs('/', true) . '</div>';
    }

    /**
     * Breadcrumb item: a link or the current page
     *
     * @param string $id page ID
     * @param bool $current whether this is the current page
     */
    protected static function crumb(string $id, bool $current): string
    {
        global $conf;

        if ($id === $conf['start']) {
            $title = tpl_getLang('home');
        } else {
            // title from the first heading when the core uses it in navigation (useheading), like tpl_pagelink()
            $heading = useHeading('navigation') ? (string) p_get_first_heading($id) : '';
            $title = $heading !== '' ? $heading : self::nsLabel(noNS($id));
        }
        $title = hsc($title);
        if ($current) {
            return '<li class="breadcrumb-item active" aria-current="page">' . $title . '</li>';
        }
        return '<li class="breadcrumb-item"><a href="' . wl($id) . '" title="' . hsc($id) . '">' . $title . '</a></li>';
    }

    /**
     * Readable name of a namespace or of a page without a title: "getting-started" becomes "Getting started"
     */
    protected static function nsLabel(string $name): string
    {
        return \dokuwiki\Utf8\PhpString::ucfirst(str_replace(['-', '_'], ' ', $name));
    }

    /**
     * Search form in the top bar
     *
     * Same form as tpl_searchform() in the core (DokuWiki scripts need the IDs dw__search, qsearch__in and qsearch__out,
     * plugins the FORM_QUICKSEARCH_OUTPUT event), with Bootstrap classes and an icon in the button.
     *
     * @return string HTML or '' (search disabled or hidden with showSearchForm)
     */
    public static function searchForm(): string
    {
        global $lang, $ACT, $QUERY, $ID;

        if (!actionOK('search') || !self::isVisible('showSearchForm')) return '';

        $suggest = !tpl_getConf('disableSearchSuggest');

        $form = new Form([
            'action' => wl(),
            'method' => 'get',
            'role' => 'search',
            'class' => 'search wi-search',
            'id' => 'dw__search',
        ], true);
        $form->addTagOpen('div')->addClass('wi-search-group');
        $form->setHiddenField('do', 'search');
        $form->setHiddenField('id', $ID);
        $form->addHTML('<label class="visually-hidden" for="qsearch__in">' . hsc($lang['btn_search']) . '</label>');
        $form->addTextInput('q')
            ->addClass('edit form-control wi-search-input')
            ->attrs([
                'type' => 'search',
                'title' => '[F]',
                'accesskey' => 'f',
                'placeholder' => tpl_getLang('search_placeholder'),
                'autocomplete' => $suggest ? 'off' : 'on',
            ])
            ->id('qsearch__in')
            ->val($ACT === 'search' ? $QUERY : '')
            ->useInput(false);
        $form->addButtonHTML('', '<i class="bi bi-search" aria-hidden="true"></i>'
            . '<span class="visually-hidden">' . hsc($lang['btn_search']) . '</span>')
            ->attrs(['type' => 'submit', 'title' => $lang['btn_search']])
            ->addClass('wi-search-btn');
        if ($suggest) {
            $form->addTagOpen('div')->id('qsearch__out')->addClass('ajax_qsearch JSpopup');
            $form->addTagClose('div');
        }
        $form->addTagClose('div');

        return $form->toHTML('QuickSearch');
    }

    // ------------------------------------------------------------------
    // Content card: table of contents, page icons and page info

    /**
     * Table of contents items of the current page (or of an admin plugin)
     *
     * Same logic as tpl_toc() in the core (page metadata, tocminheads, ~~NOTOC~~, TPL_TOC_RENDER event), but it returns
     * data so that the template can build its own HTML (Bootstrap collapse or a menu in the top bar).
     *
     * @return array[] items in html_buildlist() format
     */
    public static function tocItems(): array
    {
        global $TOC, $ACT, $ID, $REV, $INFO, $conf;

        static $toc = null;
        if ($toc !== null) return $toc;

        $toc = [];
        if (is_array($TOC)) {
            $toc = $TOC;
        } elseif (($ACT === 'show' || str_starts_with((string) $ACT, 'export')) && !$REV && $INFO['exists']) {
            $meta = p_get_metadata($ID, '', METADATA_RENDER_USING_CACHE);
            $tocok = $meta['internal']['toc'] ?? true;
            $toc = $meta['description']['tableofcontents'] ?? null;
            if (!$tocok || !is_array($toc) || !$conf['tocminheads'] || count($toc) < $conf['tocminheads']) {
                $toc = [];
            }
        } elseif ($ACT === 'admin') {
            if ($plugin = plugin_getRequestAdminPlugin()) {
                $toc = $plugin->getTOC();
                $TOC = $toc;
            }
        }

        \dokuwiki\Extension\Event::createAndTrigger('TPL_TOC_RENDER', $toc, null, false);
        return $toc;
    }

    /**
     * Table of contents in the content card (tocLayout = default): a toggle button and a collapsible list (Bootstrap collapse)
     *
     * Options: tocCollapsed (collapsed by default), tocAffix (sticky while scrolling), tocCollapseOnScroll and
     * tocCollapseSubSections (handled in script.js through data-* attributes). Without JS the list is always expanded (CSS).
     *
     * @return string HTML or '' (no table of contents, tocLayout = navbar)
     */
    public static function toc(): string
    {
        global $lang;

        if (tpl_getConf('tocLayout') === 'navbar') return '';
        $toc = self::tocItems();
        if ($toc === []) return '';

        $collapsed = (bool) tpl_getConf('tocCollapsed');
        $attrs = [
            'id' => 'dw__toc',
            'class' => 'wi-toc' . (tpl_getConf('tocAffix') ? ' wi-toc-affix' : ''),
            'aria-label' => $lang['toc'],
        ];
        if (tpl_getConf('tocCollapseOnScroll')) $attrs['data-wi-toc-autoclose'] = '1';
        if (tpl_getConf('tocCollapseSubSections')) $attrs['data-wi-toc-subsections'] = tpl_getLang('toc_subsections');

        return '<nav ' . buildAttributes($attrs) . '>'
            . '<button type="button" class="wi-toc-toggle' . ($collapsed ? ' collapsed' : '') . '"'
            . ' data-bs-toggle="collapse" data-bs-target="#wi-toc-body" aria-controls="wi-toc-body"'
            . ' aria-expanded="' . ($collapsed ? 'false' : 'true') . '">'
            . '<i class="bi bi-list-ul" aria-hidden="true"></i><span>' . hsc($lang['toc']) . '</span>'
            . '<i class="bi bi-chevron-down wi-toc-chevron" aria-hidden="true"></i></button>'
            . '<div id="wi-toc-body" class="collapse' . ($collapsed ? '' : ' show') . '">'
            . '<div class="wi-toc-body">'
            . html_buildlist($toc, 'toc', 'html_list_toc', 'html_li_default', true)
            . '</div></div></nav>';
    }

    /**
     * Table of contents as a menu in the top bar (tocLayout = navbar)
     *
     * @return string HTML or ''
     */
    public static function tocDropdown(): string
    {
        global $lang;

        if (tpl_getConf('tocLayout') !== 'navbar') return '';
        $toc = self::tocItems();
        if ($toc === []) return '';

        return '<div class="dropdown wi-toc-dropdown">'
            . '<button type="button" class="wi-icon-btn" data-bs-toggle="dropdown" aria-expanded="false"'
            . ' title="' . hsc($lang['toc']) . '">'
            . '<i class="bi bi-list-ul" aria-hidden="true"></i>'
            . '<span class="d-none d-xxl-inline">' . hsc($lang['toc']) . '</span></button>'
            . '<div class="dropdown-menu dropdown-menu-end wi-dropdown wi-toc-menu">'
            . html_buildlist($toc, 'toc', 'html_list_toc', 'html_li_default', true)
            . '</div></div>';
    }

    /**
     * Page ID in the content card (showPageId)
     *
     * @return string HTML or ''
     */
    public static function pageId(): string
    {
        global $ID, $ACT;
        if (!tpl_getConf('showPageId') || $ACT !== 'show') return '';
        return '<span class="wi-page-id" title="' . hsc(tpl_getLang('page_id')) . '">' . hsc($ID) . '</span>';
    }

    /**
     * Icons next to the page content (showPageIcons, pageIcons): RSS feed, e-mail, permalink, print, help
     *
     * The social-share value (carried over from bootstrap3) is ignored: the template has no links to social networks.
     * The e-mail link is a plain mailto: (no JS).
     *
     * @return string HTML or ''
     */
    public static function pageIcons(): string
    {
        global $ID, $INFO, $ACT;

        if (!tpl_getConf('showPageIcons') || $ACT !== 'show' || !$INFO['exists']) return '';

        $icons = self::confList('pageIcons');
        $html = '';
        foreach ($icons as $icon) {
            switch ($icon) {
                case 'feed':
                    $ns = (string) getNS($ID);
                    $href = DOKU_BASE . 'feed.php' . ($ns !== '' ? '?ns=' . rawurlencode($ns) : '');
                    $html .= self::iconLink($href, 'bi-rss', tpl_getLang('icon_feed'));
                    break;
                case 'send-mail':
                    // tpl_pagetitle() returns text passed through hsc(): the mailto: URL needs plain text
                    $title = htmlspecialchars_decode(tpl_pagetitle($ID, true), ENT_QUOTES);
                    $href = 'mailto:?subject=' . rawurlencode($title)
                        . '&body=' . rawurlencode($title . "\n" . wl($ID, '', true, '&'));
                    $html .= self::iconLink($href, 'bi-envelope', tpl_getLang('icon_send_mail'));
                    break;
                case 'permalink':
                    $href = wl($ID, ['rev' => $INFO['lastmod']], true, '&');
                    $html .= self::iconLink($href, 'bi-link-45deg', tpl_getLang('icon_permalink'));
                    break;
                case 'print':
                    $html .= '<button type="button" class="wi-icon-btn" data-wi-action="print"'
                        . ' title="' . hsc(tpl_getLang('icon_print')) . '">'
                        . '<i class="bi bi-printer" aria-hidden="true"></i>'
                        . '<span class="visually-hidden">' . hsc(tpl_getLang('icon_print')) . '</span></button>';
                    break;
                case 'help':
                    $help = page_findnearest('help');
                    if ($help) {
                        $html .= self::iconLink(wl($help, '', false, '&'), 'bi-question-circle', tpl_getLang('icon_help'));
                    }
                    break;
            }
        }
        return $html;
    }

    /**
     * Link styled as a button, with an icon and a hidden label
     *
     * @param string $href URL without hsc()
     * @param string $icon Bootstrap Icons class
     * @param string $label label
     */
    protected static function iconLink(string $href, string $icon, string $label): string
    {
        return '<a class="wi-icon-btn" href="' . hsc($href) . '" title="' . hsc($label) . '">'
            . '<i class="bi ' . $icon . '" aria-hidden="true"></i>'
            . '<span class="visually-hidden">' . hsc($label) . '</span></a>';
    }

    /**
     * Page info below the content (showPageInfo, pageInfo, pageInfoDateFormat), as in bootstrap3
     *
     * @return string HTML or ''
     */
    public static function pageInfo(): string
    {
        global $conf, $lang, $INFO, $ID, $ACT;

        if (!tpl_getConf('showPageInfo') || $ACT !== 'show' || !$INFO['exists'] || !auth_quickaclcheck($ID)) {
            return '';
        }

        $show = self::confList('pageInfo');
        $items = [];

        if (in_array('filename', $show)) {
            $fn = $INFO['filepath'];
            if (!$conf['fullpath']) {
                $dir = $INFO['rev'] ? $conf['olddir'] : $conf['datadir'];
                $fn = str_replace(fullpath($dir) . '/', '', $fn);
            }
            $fn = utf8_decodeFN($fn);
            $full = $fn;
            if (!in_array('extension', $show)) $fn = str_replace(['.txt.gz', '.txt'], '', $fn);
            $items[] = '<i class="bi bi-file-earmark-text" aria-hidden="true"></i> '
                . '<bdi title="' . hsc($full) . '">' . hsc($fn) . '</bdi>';
        }

        if (in_array('date', $show)) {
            $date = tpl_getConf('pageInfoDateFormat') === 'dformat'
                ? dformat($INFO['lastmod'])
                : datetime_h($INFO['lastmod']);
            $items[] = '<i class="bi bi-calendar3" aria-hidden="true"></i> ' . hsc(rtrim($lang['lastmod'], ':')) . ' '
                . '<time datetime="' . date(DATE_ATOM, $INFO['lastmod']) . '" title="' . hsc(dformat($INFO['lastmod'])) . '">'
                . hsc($date) . '</time>';
        }

        if (in_array('editor', $show)) {
            $items[] = $INFO['editor']
                ? hsc($lang['by']) . ' <bdi>' . editorinfo($INFO['editor']) . '</bdi>'
                : '(' . hsc($lang['external_edit']) . ')';
        }

        if ($INFO['locked'] && in_array('locked', $show)) {
            $items[] = '<i class="bi bi-lock" aria-hidden="true"></i> ' . hsc($lang['lockedby']) . ' '
                . '<bdi>' . editorinfo($INFO['locked']) . '</bdi>';
        }

        if ($items === []) return '';
        return '<div class="wi-page-info docInfo"><ul class="list-inline mb-0"><li class="list-inline-item">'
            . implode('</li><li class="list-inline-item">', $items) . '</li></ul></div>';
    }

    // ------------------------------------------------------------------
    // Page content (css/content.css)

    /** Allowed values of tableStyle (same as in bootstrap3) */
    public const TABLE_STYLES = ['striped', 'bordered', 'hover', 'condensed', 'responsive'];

    /**
     * Classes for #dokuwiki__site from the content options: table appearance (tableStyle, tableFullWidth)
     *
     * The template does not process the page HTML, so tables are styled through classes on their ancestor:
     * wi-tables-striped, wi-tables-bordered, wi-tables-hover, wi-tables-condensed, wi-tables-responsive, wi-tables-full.
     *
     * @return string space separated classes with a leading space, or ''
     */
    public static function contentClasses(): string
    {
        $classes = '';
        foreach (array_intersect(self::TABLE_STYLES, self::confList('tableStyle')) as $style) {
            $classes .= ' wi-tables-' . $style;
        }
        if (tpl_getConf('tableFullWidth')) $classes .= ' wi-tables-full';
        return $classes;
    }

    /**
     * data-* attributes of the content card with settings for script.js (page view only)
     *
     * - data-wi-anchors: heading anchors (useAnchorJS), the value is the label for screen readers,
     * - data-wi-collapsible: collapsible level 2 sections on phones (collapsibleSections), the value is the button label.
     *
     * @return string attributes with a leading space or ''
     */
    public static function contentData(): string
    {
        global $ACT;
        if ($ACT !== 'show') return '';
        $attrs = '';
        if (tpl_getConf('useAnchorJS')) {
            $attrs .= ' data-wi-anchors="' . hsc(tpl_getLang('anchor_link')) . '"';
        }
        if (tpl_getConf('collapsibleSections')) {
            $attrs .= ' data-wi-collapsible="' . hsc(tpl_getLang('section_toggle')) . '"';
        }
        return $attrs;
    }

    /**
     * "Back to top" button in the bottom right corner (backToTop option)
     *
     * A link to #dokuwiki__top (like "Back to top" in the page menu). script.js shows it after scrolling by the height of the
     * window and scrolls smoothly (not with prefers-reduced-motion). Hidden without JS.
     * Not shown in edit and preview mode, where it would cover the form buttons.
     *
     * @return string HTML or ''
     */
    public static function backToTop(): string
    {
        global $ACT, $lang;
        if (!tpl_getConf('backToTop') || in_array(act_clean($ACT), ['edit', 'preview', 'draft'], true)) return '';
        return '<a href="#dokuwiki__top" class="wi-to-top" data-wi-to-top title="' . hsc($lang['btn_top']) . '">'
            . '<i class="bi bi-arrow-up" aria-hidden="true"></i>'
            . '<span class="visually-hidden">' . hsc($lang['btn_top']) . '</span></a>';
    }

    /** Maximum number of suggestions on a page that does not exist (Template::missingPage()) */
    public const MISSING_PAGE_SUGGESTIONS = 8;

    /**
     * Help below the "This topic does not exist yet" message
     *
     * For outdated links on other sites and typos in URLs: pages with a similar name (first those whose name contains the
     * requested name; if there are none, pages with its words), a button that searches for the name and a link to the home
     * page. The core page index lookup (MetadataSearch::pageLookup()) skips hidden pages and pages without read permission.
     * The core sends status 404 for such a page.
     *
     * @return string HTML or '' (the page exists, another action or an old revision)
     */
    public static function missingPage(): string
    {
        global $ACT, $INFO, $ID, $REV;
        if ($ACT !== 'show' || !empty($INFO['exists']) || $REV || $ID === '') return '';

        $name = noNS($ID);
        $titles = self::lookupPages($name);
        $scores = array_fill_keys(array_keys($titles), 10);
        if (!$titles) {
            $words = array_unique(preg_split('/[-_.]+/', $name, -1, PREG_SPLIT_NO_EMPTY));
            foreach (array_slice($words, 0, 5) as $word) {
                if (strlen($word) < 3 && !ctype_digit($word)) continue;
                foreach (self::lookupPages($word) as $page => $title) {
                    $titles[$page] = $title;
                    $scores[$page] = ($scores[$page] ?? 0) + 1;
                }
            }
        }
        unset($titles[$ID], $scores[$ID]);
        // more matching words first, then the same namespace, then the name closest to the requested one
        $ns = getNS($ID);
        $order = [];
        foreach ($scores as $page => $score) {
            $order[$page] = [-$score, getNS($page) === $ns ? 0 : 1, levenshtein(noNS($page), $name), $page];
        }
        uasort($order, static fn($a, $b) => $a <=> $b);
        $pages = array_slice(array_keys($order), 0, self::MISSING_PAGE_SUGGESTIONS);

        $html = '<section class="wi-missing" aria-labelledby="wi-missing-title">'
            . '<h2 id="wi-missing-title">' . hsc(tpl_getLang($pages ? 'missing_similar' : 'missing_none')) . '</h2>';
        if ($pages) {
            $html .= '<ul class="wi-missing-list">';
            foreach ($pages as $page) {
                $title = trim((string) ($titles[$page] ?? '')) ?: noNS($page);
                $html .= '<li><a href="' . wl($page) . '" class="wikilink1">' . hsc($title) . '</a>'
                    . ' <span class="wi-missing-id">' . hsc($page) . '</span></li>';
            }
            $html .= '</ul>';
        }
        $query = trim(str_replace(['-', '_', '.'], ' ', $name));
        $html .= '<p class="wi-missing-actions">'
            . '<a class="btn btn-primary wi-btn" href="' . wl('', ['do' => 'search', 'q' => $query]) . '">'
            . '<i class="bi bi-search" aria-hidden="true"></i> '
            . hsc(sprintf(tpl_getLang('missing_search'), $query)) . '</a> '
            . '<a class="btn btn-outline-secondary wi-btn" href="' . wl() . '">'
            . '<i class="bi bi-house" aria-hidden="true"></i> ' . hsc(tpl_getLang('home')) . '</a>'
            . '</p></section>';
        return $html;
    }

    /**
     * Pages whose name (without the namespace) contains the text
     *
     * @return string[] page ID => first heading
     */
    protected static function lookupPages(string $text): array
    {
        if (class_exists(MetadataSearch::class)) {
            return (new MetadataSearch())->pageLookup($text);
        }
        return ft_pageLookup($text); // DokuWiki older than 2026-04-07
    }

    /**
     * Early loading of wiki pages (prefetchLinks option)
     *
     * Speculation Rules (Chrome, Edge, Opera; other browsers ignore the tag): with "moderate" eagerness the browser fetches a
     * page after the pointer rests on a link for about 200 ms or on touch, and a click opens it from memory. Only "prefetch"
     * (just the HTML document, no scripts are run, so JS statistics do not count a visit) and only links to pages of this
     * wiki: no parameters (do=, rev=, logout, sectok), no files from lib/, _media, _detail and _export, no missing pages
     * (wikilink2), no rel="nofollow", download or new tabs. Without nice URLs (userewrite = 0) pages have ?id= in the URL,
     * so only links to existing pages (wikilink1) with a single parameter are used.
     * Disabled when the trace of visited pages is on (breadcrumbs > 0): prefetching is a regular doku.php request, which
     * would add pages that were only pointed at (the core does it before the template runs).
     */
    protected static function printSpeculationRules(): void
    {
        global $ACT, $conf;
        if (!tpl_getConf('prefetchLinks') || $conf['breadcrumbs'] || !in_array(act_clean($ACT), ['show', 'search'], true)) {
            return;
        }

        $skip = '[rel~="nofollow"], [download], [target="_blank"], .wikilink2, [href*="/lib/"], [href*="/_media/"],'
            . ' [href*="/_detail/"], [href*="/_export/"], [href*="do="], [href*="rev="]';
        $where = [['href_matches' => DOKU_BASE . '*']];
        if ($conf['userewrite']) {
            $skip .= ', [href*="?"]';
        } else {
            $where[] = ['selector_matches' => 'a.wikilink1'];
            $skip .= ', [href*="&"]';
        }
        $where[] = ['not' => ['selector_matches' => $skip]];
        $rules = ['prefetch' => [['where' => ['and' => $where], 'eagerness' => 'moderate']]];
        echo '<script type="speculationrules">'
            . json_encode($rules, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
            . '</script>' . NL;
    }

    /**
     * Page type in the Schema.org microdata (schemaOrgType)
     *
     * As in bootstrap3: when the semantic plugin is installed, the type comes from it (its default type or the type set on
     * the page); the template option works without the plugin. A value that is not a type name (letters only) becomes Article.
     */
    public static function schemaOrgType(): string
    {
        $type = (string) tpl_getConf('schemaOrgType');
        /** @var \helper_plugin_semantic|null $semantic */
        $semantic = plugin_load('helper', 'semantic');
        if ($semantic && method_exists($semantic, 'getSchemaOrgType')) {
            $type = (string) $semantic->getSchemaOrgType();
        }
        // the semantic plugin accepts any type, so allow only a type name made of letters (itemtype attribute)
        return preg_match('/^[A-Za-z]+$/', $type) ? $type : 'Article';
    }

    /**
     * Schema.org microdata attributes of the content card (page view only, like itemscope in bootstrap3)
     *
     * @return string attributes with a leading space or ''
     */
    public static function schemaOrgAttrs(): string
    {
        global $ACT;
        if ($ACT !== 'show') return '';
        return ' itemscope itemtype="https://schema.org/' . hsc(self::schemaOrgType()) . '"';
    }

    // ------------------------------------------------------------------
    // Footer (tpl/footer.php)

    /**
     * Logo, name and tagline of the wiki in the footer (showWikiInfo)
     *
     * @return string HTML or ''
     */
    public static function footerWikiInfo(): string
    {
        global $conf;

        if (!tpl_getConf('showWikiInfo')) return '';
        $logo = self::logoUrl();
        $tagline = trim(strip_tags((string) $conf['tagline']));

        return '<div class="wi-footer-brand">'
            . ($logo !== '' ? '<img src="' . $logo . '" width="32" height="32" alt="">' : '')
            . '<div><span class="wi-footer-title">' . hsc(strip_tags($conf['title'])) . '</span>'
            . ($tagline !== '' ? '<span class="wi-footer-tagline">' . hsc($tagline) . '</span>' : '')
            . '</div></div>';
    }

    /**
     * Footer links: DokuWiki (showBadges) and login for visitors who are not logged in (showLoginOnFooter)
     *
     * @return string <li> elements or ''
     */
    public static function footerLinks(): string
    {
        global $conf;

        $html = '';
        if (tpl_getConf('showLoginOnFooter') && !self::isLoggedIn()) {
            try {
                $login = new Login();
                $attr = $login->getLinkAttributes(false);
                $attr['class'] = 'wi-footer-login';
                $html .= '<li><a ' . buildAttributes($attr) . '>'
                    . '<i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> ' . hsc($login->getLabel()) . '</a></li>';
            } catch (\RuntimeException) {
                // login disabled (disableactions)
            }
        }
        if (tpl_getConf('showBadges')) {
            $target = (string) ($conf['target']['extern'] ?? '');
            $html .= '<li><a href="https://www.dokuwiki.org/" title="' . hsc(tpl_getLang('driven_by')) . '"'
                . ($target !== '' ? ' target="' . hsc($target) . '" rel="noopener"' : '')
                . '>DokuWiki</a></li>';
        }
        return $html;
    }
}
