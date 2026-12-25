<?php

namespace dokuwiki\template\bootstrap5;

use dokuwiki\Cache\Cache;
use dokuwiki\Menu\AbstractMenu;
use dokuwiki\Menu\DetailMenu;
use dokuwiki\Menu\PageMenu;
use dokuwiki\Menu\SiteMenu;
use dokuwiki\Menu\UserMenu;
use dokuwiki\plugin\extension\Exception as ExtensionException;
use dokuwiki\plugin\extension\Local;
use dokuwiki\plugin\extension\Repository;

/**
 * Tools, user and admin menus in the top bar and the edit button
 *
 * Menu items come from the core classes \dokuwiki\Menu\* (including the MENU_ITEMS_ASSEMBLY event, so items added by
 * plugins work too). The template changes only their look: Bootstrap 5 dropdowns and Bootstrap Icons.
 * Options as in bootstrap3.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */
class Tools
{
    /** Icons for the core menu item types. Other types (e.g. from plugins) use the SVG icon of the item. */
    protected const ICONS = [
        'login'        => 'bi-box-arrow-in-right',
        'logout'       => 'bi-box-arrow-right',
        'register'     => 'bi-person-plus',
        'profile'      => 'bi-person-gear',
        'admin'        => 'bi-gear',
        'recent'       => 'bi-clock-history',
        'media'        => 'bi-images',
        'index'        => 'bi-diagram-3',
        'edit'         => 'bi-pencil',
        'create'       => 'bi-file-earmark-plus',
        'draft'        => 'bi-file-earmark-text',
        'show'         => 'bi-file-earmark',
        'source'       => 'bi-code-slash',
        'revert'       => 'bi-arrow-counterclockwise',
        'revs'         => 'bi-journal-text',
        'backlink'     => 'bi-link-45deg',
        'subscribe'    => 'bi-envelope',
        'top'          => 'bi-arrow-up',
        'mediaManager' => 'bi-images',
        'img_backto'   => 'bi-arrow-left',
        'discussion'   => 'bi-chat-left-text',
        'article'      => 'bi-file-earmark-text',
        'userhome'     => 'bi-house-door',
        'extensions'   => 'bi-puzzle',
    ];

    /** "Edit" item types (\dokuwiki\Menu\Item\Edit changes its type depending on the state of the page) */
    protected const EDIT_TYPES = ['edit', 'create', 'draft', 'source'];

    // ------------------------------------------------------------------
    // Tools menu (showTools, individualTools, showIndividualTool)

    /**
     * Tools menu in the top bar: a single one (wrench icon) or a separate one for each group
     *
     * @return string HTML or ''
     */
    public static function toolsMenu(): string
    {
        global $lang;

        if (!Template::isVisible('showTools')) return '';
        $sections = self::sections();
        if ($sections === []) return '';
        $labels = Template::confList('navbarLabels');

        if (tpl_getConf('individualTools')) {
            $html = '';
            foreach (Template::confList('showIndividualTool') as $key) {
                if (!isset($sections[$key])) continue;
                $section = $sections[$key];
                $html .= self::dropdown(
                    'wi-tools-' . $key,
                    '<i class="bi ' . $section['icon'] . '" aria-hidden="true"></i>',
                    $section['label'],
                    in_array($key, $labels, true),
                    self::sectionHtml($key, $section)
                );
            }
            return $html;
        }

        $parts = [];
        foreach ($sections as $key => $section) {
            $parts[] = self::sectionHtml($key, $section);
        }
        // theme choice on phones (from 576 px it has its own button in the bar, themeSwitcher()); the divider is in the same
        // part so that it does not remain at the bottom of the menu from 576 px up
        $theme = '';
        if (self::themeInToolsMenu()) {
            $theme = '<div class="wi-theme-section d-sm-none"><hr class="dropdown-divider">'
                . '<p class="dropdown-header" id="wi-menu-theme">' . hsc(tpl_getLang('theme')) . '</p>'
                . self::themeList(' aria-labelledby="wi-menu-theme"') . '</div>';
        }
        return self::dropdown(
            'wi-tools',
            '<i class="bi bi-wrench" aria-hidden="true"></i>',
            $lang['tools'],
            in_array('tools', $labels, true),
            implode('<hr class="dropdown-divider">', $parts) . $theme
        );
    }

    /**
     * Groups of the tools menu: user (only when not logged in), site, page (showPageTools)
     *
     * Logged-in users have their tools in the user menu (userMenu()), so they are not repeated here.
     *
     * @return array[] group key => [label, icon, items]; only groups with items
     */
    protected static function sections(): array
    {
        global $lang;
        static $cache = null; // toolsMenu() and themeInToolsMenu(): build the core menus once per page
        if ($cache !== null) return $cache;

        $sections = [];
        if (!Template::isLoggedIn()) {
            $sections['user'] = [
                'label' => $lang['user_tools'],
                'icon'  => 'bi-person',
                'items' => self::menuItems(new UserMenu()),
            ];
        }
        $sections['site'] = [
            'label' => $lang['site_tools'],
            'icon'  => 'bi-compass',
            'items' => self::menuItems(new SiteMenu()),
        ];
        // in detail.php the file tools (back to the page, media manager) are always shown: this is navigation, not editing
        if (defined('DOKU_MEDIADETAIL') || Template::isVisible('showPageTools')) {
            $sections['page'] = [
                'label' => $lang['page_tools'],
                'icon'  => 'bi-file-earmark-text',
                'items' => self::pageItems(),
            ];
        }

        return $cache = array_filter($sections, static fn($section) => $section['items'] !== []);
    }

    /**
     * Page tools: the page menu (or the file menu in detail.php) and the discussion link
     *
     * @return array[]
     */
    protected static function pageItems(): array
    {
        if (defined('DOKU_MEDIADETAIL')) return self::menuItems(new DetailMenu());

        $items = self::menuItems(new PageMenu());
        foreach ($items as $i => $item) {
            // the edit button in the content card uses the same access key
            if (in_array($item['type'], self::EDIT_TYPES, true) && self::editButton() !== '') {
                unset($items[$i]['attr']['accesskey']);
            }
        }

        $discussion = self::discussionItem();
        if ($discussion !== null) {
            // after the "edit" item, as in bootstrap3
            $pos = ($items !== [] && in_array($items[0]['type'], [...self::EDIT_TYPES, 'show'], true)) ? 1 : 0;
            array_splice($items, $pos, 0, [$discussion]);
        }
        return $items;
    }

    /**
     * Link to the discussion page or back to the article (showDiscussion, discussionPage)
     *
     * A discussionPage with @ID@ (e.g. discussion:@ID@) gives every page its own discussion. Without @ID@ there is one
     * common discussion page.
     *
     * @return array|null menu item or null
     */
    protected static function discussionItem(): ?array
    {
        global $ID;

        $pattern = trim((string) tpl_getConf('discussionPage'));
        if (!tpl_getConf('showDiscussion') || $pattern === '') return null;

        if (!str_contains($pattern, '@ID@')) {
            $target = cleanID($pattern);
            if ($target === '' || $target === $ID) return null;
            return self::linkItem('discussion', tpl_getLang('discussion'), wl($target, '', false, '&'));
        }

        [$prefix, $suffix] = explode('@ID@', $pattern, 2);
        $isDiscussion = strlen($ID) > strlen($prefix . $suffix)
            && ($prefix === '' || str_starts_with($ID, $prefix))
            && ($suffix === '' || str_ends_with($ID, $suffix));

        if ($isDiscussion) {
            $article = cleanID(substr($ID, strlen($prefix), strlen($ID) - strlen($prefix) - strlen($suffix)));
            if ($article === '') return null;
            return self::linkItem('article', tpl_getLang('back_to_article'), wl($article, '', false, '&'));
        }

        $target = cleanID(str_replace('@ID@', $ID, $pattern));
        return self::linkItem('discussion', tpl_getLang('discussion'), wl($target, '', false, '&'));
    }

    // ------------------------------------------------------------------
    // Login and register buttons (hideLoginLink, navbarLabels)

    /**
     * Register and login buttons in the top bar for visitors who are not logged in
     *
     * hideLoginLink hides only the login button in the bar, as in bootstrap3. Login stays available in the tools menu
     * (user group) and in the footer (showLoginOnFooter).
     *
     * @return string HTML or ''
     */
    public static function loginButtons(): string
    {
        if (Template::isLoggedIn()) return '';

        $labels = Template::confList('navbarLabels');
        $html = '';
        foreach (self::menuItems(new UserMenu()) as $item) {
            $type = $item['type'];
            if ($type === 'login' && tpl_getConf('hideLoginLink')) continue;
            if ($type !== 'login' && $type !== 'register') continue;

            $attr = $item['attr'];
            $attr['class'] = 'wi-icon-btn wi-btn-' . $type;
            $html .= '<a ' . buildAttributes($attr) . '>' . self::icon($item)
                . '<span class="' . (in_array($type, $labels, true) ? 'wi-btn-label' : 'visually-hidden') . '">'
                . hsc($item['label']) . '</span></a>';
        }
        return $html;
    }

    // ------------------------------------------------------------------
    // User menu (useAvatar, showUserHomeLink, notifyExtensionsUpdate)

    /**
     * Menu of the logged-in user: account details, home page, profile, administration, logout
     *
     * @return string HTML or ''
     */
    public static function userMenu(): string
    {
        global $INFO, $INPUT, $lang;

        if (!Template::isLoggedIn()) return '';

        $user = $INPUT->server->str('REMOTE_USER');
        $info = $INFO['userinfo'] ?? [];
        $name = trim((string) ($info['name'] ?? ''));
        if ($name === '') $name = $user;
        $mail = (string) ($info['mail'] ?? '');

        if (!empty($INFO['isadmin'])) {
            $role = tpl_getLang('role_admin');
        } elseif (!empty($INFO['ismanager'])) {
            $role = tpl_getLang('role_manager');
        } else {
            $role = tpl_getLang('role_user');
        }
        $groups = implode(', ', (array) ($info['grps'] ?? []));

        $card = '<div class="wi-user-card">'
            . self::avatar($mail, 48, 'wi-avatar-lg')
            . '<div class="wi-user-card-text">'
            . '<strong class="wi-user-name">' . hsc($name) . '</strong>'
            . '<span class="wi-user-login"><bdi>' . hsc($user) . '</bdi></span>'
            . ($mail !== '' ? '<span class="wi-user-mail">' . hsc($mail) . '</span>' : '')
            . '<span class="wi-role-badge"'
            . ($groups !== '' ? ' title="' . hsc(tpl_getLang('user_groups') . ': ' . $groups) . '"' : '')
            . '>' . hsc($role) . '</span>'
            . '</div></div>';

        $items = [];
        if (tpl_getConf('showUserHomeLink')) {
            $items[] = self::linkItem('userhome', tpl_getLang('user_home'), wl(self::userHomeId(), '', false, '&'));
        }
        $logout = [];
        foreach (self::menuItems(new UserMenu()) as $item) {
            if ($item['type'] === 'logout') {
                $logout[] = $item;
            } else {
                $items[] = $item;
            }
        }
        $update = self::extensionsUpdateItem();
        if ($update !== null) $items[] = $update;

        if ($items !== [] && $logout !== []) $items[] = ['type' => 'divider'];
        $items = [...$items, ...$logout];

        $menu = $card;
        if ($items !== []) {
            $menu .= '<hr class="dropdown-divider">' . self::listHtml($items, tpl_getLang('user_menu'));
        }

        $avatar = self::avatar($mail, 32, 'wi-avatar');
        if ($avatar === '') $avatar = '<i class="bi bi-person-circle" aria-hidden="true"></i>';

        return self::dropdown(
            'wi-user',
            $avatar,
            $name,
            in_array('profile', Template::confList('navbarLabels'), true),
            $menu,
            'wi-user-btn',
            'wi-user-menu'
        );
    }

    /**
     * Avatar from Gravatar or Libravatar (useAvatar), loaded through fetch.php as in bootstrap3
     *
     * The service receives a SHA-256 hash of the e-mail address. When $conf['fetchsize'] is greater than zero, DokuWiki
     * downloads the image on the server and the browser does not contact the service; with 0 fetch.php redirects to it.
     *
     * @param string $mail e-mail address of the user
     * @param int $size size in CSS pixels
     * @param string $class image class
     * @return string <img> or '' (avatars disabled, no address)
     */
    protected static function avatar(string $mail, int $size, string $class): string
    {
        $provider = tpl_getConf('useAvatar');
        if ($mail === '' || !in_array($provider, ['gravatar', 'libravatar'], true)) return '';

        $base = rtrim(trim((string) tpl_getConf($provider === 'gravatar' ? 'gravatarURL' : 'libravatarURL')), '/');
        if (!preg_match('#^https?://#i', $base)) return '';

        $px = $size * 2; // high-density screens
        $url = $base . '/' . hash('sha256', strtolower(trim($mail))) . '?s=' . $px . '&d=mp&r=g&.jpg';
        $src = ml($url, ['cache' => 'recache', 'w' => $px, 'h' => $px]);

        return '<img class="' . $class . '" src="' . $src . '" width="' . $size . '" height="' . $size . '" alt="">';
    }

    /**
     * ID of the user home page ("user" interwiki shortcut, as in bootstrap3)
     */
    protected static function userHomeId(): string
    {
        global $INPUT;
        $interwiki = getInterwiki();
        $pattern = $interwiki['user'] ?? ':user:{NAME}';
        return cleanID(str_replace('{NAME}', $INPUT->server->str('REMOTE_USER'), $pattern));
    }

    /**
     * Information for administrators about updates of enabled extensions (notifyExtensionsUpdate)
     *
     * @return array|null menu item or null
     */
    protected static function extensionsUpdateItem(): ?array
    {
        global $INFO, $ID;

        if (empty($INFO['isadmin']) || !tpl_getConf('notifyExtensionsUpdate')) return null;
        if (!class_exists(Local::class) || plugin_isdisabled('extension')) return null;

        $names = self::extensionsWithUpdate();
        if ($names === []) return null;

        $item = self::linkItem(
            'extensions',
            tpl_getLang('extensions_update'),
            wl($ID, ['do' => 'admin', 'page' => 'extension'], false, '&')
        );
        $item['attr']['title'] = implode(', ', $names);
        $item['badge'] = (string) count($names);
        return $item;
    }

    /**
     * Names of enabled extensions with an available update, cached by the template for one day
     *
     * The extension manager asks dokuwiki.org about every extension missing from its repository on each call, so without this
     * cache every page opened by an administrator would wait for the server. The result (also a connection error, as an empty
     * list) is kept for a day. The cache key depends on the list of plugins, so installing or removing a plugin refreshes the
     * result; so does ?purge.
     *
     * @return string[]
     */
    protected static function extensionsWithUpdate(): array
    {
        $cache = new Cache('wi_extensions_update' . implode(',', plugin_list()), '.wiext');
        if ($cache->useCache(['age' => 86400])) {
            $names = json_decode((string) $cache->retrieveCache(), true);
            return is_array($names) ? $names : [];
        }

        $names = [];
        try {
            $extensions = (new Local())->getExtensions();
            Repository::getInstance()->initExtensions(array_keys($extensions));
            foreach ($extensions as $extension) {
                if ($extension->isEnabled() && $extension->isUpdateAvailable()) {
                    $names[] = $extension->getDisplayName();
                }
            }
        } catch (ExtensionException) {
            $names = []; // no connection: next attempt after a day
        }
        sort($names);
        $cache->storeCache(json_encode($names));
        return $names;
    }

    // ------------------------------------------------------------------
    // Administration menu (showAdminMenu)

    /**
     * Administration menu in the top bar for administrators and managers (showAdminMenu)
     *
     * @return string HTML or ''
     */
    public static function adminMenu(): string
    {
        global $INFO, $ID, $ACT, $INPUT, $lang;

        if (!tpl_getConf('showAdminMenu') || !Template::isLoggedIn()) return '';
        if (empty($INFO['isadmin']) && empty($INFO['ismanager'])) return '';
        if (!actionOK('admin')) return '';

        $groups = (new AdminList())->getGroups();
        $sections = [
            'tasks'   => [tpl_getLang('admin_tasks'), [...$groups['admin'], ...$groups['manager']]],
            'plugins' => [tpl_getLang('admin_plugins'), $groups['other']],
        ];

        $parts = [];
        foreach ($sections as $key => [$label, $plugins]) {
            $items = [];
            foreach ($plugins as $plugin) {
                $prompt = trim(strip_tags((string) $plugin['prompt']));
                if ($prompt === '') continue;
                $item = self::linkItem(
                    'admin_' . $plugin['plugin'],
                    // getMenuText() may already contain HTML entities
                    htmlspecialchars_decode($prompt, ENT_QUOTES),
                    wl($ID, ['do' => 'admin', 'page' => $plugin['plugin']], false, '&')
                );
                $item['svg'] = (string) $plugin['icon'];
                $item['active'] = $ACT === 'admin' && $INPUT->str('page') === $plugin['plugin'];
                $items[] = $item;
            }
            if ($items !== []) {
                $parts[] = self::sectionHtml('admin-' . $key, ['label' => $label, 'items' => $items]);
            }
        }
        if ($parts === []) return '';

        return self::dropdown(
            'wi-admin',
            '<i class="bi bi-gear" aria-hidden="true"></i>',
            $lang['btn_admin'],
            in_array('admin', Template::confList('navbarLabels'), true),
            implode('<hr class="dropdown-divider">', $parts),
            '',
            'wi-admin-menu',
            'wi-admin-dropdown'
        );
    }

    // ------------------------------------------------------------------
    // Light / dark theme switcher

    /** Icons of the theme switcher: choice => Bootstrap Icons class */
    public const THEME_ICONS = [
        'light' => 'bi-sun',
        'dark'  => 'bi-moon-stars',
        'auto'  => 'bi-circle-half',
    ];

    /**
     * Theme switcher in the top bar (themeSwitcher): a menu with three items (light, dark, auto)
     *
     * The HTML shows the choice from the defaultTheme option. script.js marks the choice from localStorage (data-wi-theme on
     * <html> is already set by the script in <head>), saves a new one and changes the icon and the name of the button.
     * Without JS the switcher is hidden (css/layout.css), as the choice could not be saved.
     * On phones (below 576 px) a fourth button does not fit next to the logo, so the choice is in the tools menu
     * (themeInToolsMenu()) and the button appears from 576 px up.
     */
    public static function themeSwitcher(): string
    {
        if (!Template::hasThemeSwitcher()) return '';
        $current = Template::defaultTheme();
        $label = tpl_getLang('theme');

        return self::dropdown(
            'wi-theme',
            '<i class="bi ' . self::THEME_ICONS[$current] . ' wi-theme-icon" aria-hidden="true"></i>',
            $label . ': ' . tpl_getLang('theme_' . $current),
            false,
            self::themeList(' aria-label="' . hsc($label) . '"'),
            'wi-theme-btn',
            'wi-theme-menu',
            'wi-theme-dropdown' . (self::themeInToolsMenu() ? ' d-none d-sm-block' : '')
        );
    }

    /**
     * Whether the theme choice is also in the tools menu (on phones): switcher enabled and a single tools menu
     * (with individualTools every group has its own button, so the switcher stays in the bar at any width)
     */
    protected static function themeInToolsMenu(): bool
    {
        static $result = null; // sections() builds the core menus (MENU_ITEMS_ASSEMBLY event): once per page
        if ($result === null) {
            $result = Template::hasThemeSwitcher() && Template::isVisible('showTools')
                && !tpl_getConf('individualTools') && self::sections() !== [];
        }
        return $result;
    }

    /**
     * List of theme choices (button in the bar and group in the tools menu); the defaultTheme option is marked as selected
     *
     * @param string $labelAttr attribute with the name of the list (aria-label or aria-labelledby), with a leading space
     */
    protected static function themeList(string $labelAttr): string
    {
        $current = Template::defaultTheme();
        $html = '<ul class="wi-dropdown-list wi-theme-list"' . $labelAttr
            . ' data-wi-theme-label="' . hsc(tpl_getLang('theme')) . '">';
        foreach (self::THEME_ICONS as $theme => $icon) {
            $active = $theme === $current;
            $html .= '<li><button type="button" class="dropdown-item' . ($active ? ' active' : '') . '"'
                . ' data-wi-theme-value="' . $theme . '" aria-pressed="' . ($active ? 'true' : 'false') . '">'
                . '<i class="bi ' . $icon . '" aria-hidden="true"></i>'
                . '<span class="wi-theme-name">' . hsc(tpl_getLang('theme_' . $theme)) . '</span>'
                . '<i class="bi bi-check2 wi-theme-check" aria-hidden="true"></i>'
                . '</button></li>';
        }
        return $html . '</ul>';
    }

    // ------------------------------------------------------------------
    // Edit button in the content card (showEditBtn)

    /**
     * Edit button ("Edit this page", "Create this page" or "Edit draft") in the toolbar of the content card
     *
     * Depends on the showEditBtn option and appears only in the page view.
     *
     * @return string HTML or ''
     */
    public static function editButton(): string
    {
        global $ACT;
        static $html = null;

        if ($html !== null) return $html;
        $html = '';
        if ($ACT !== 'show' || defined('DOKU_MEDIADETAIL') || !Template::isVisible('showEditBtn')) return $html;

        foreach (self::menuItems(new PageMenu()) as $item) {
            if (!in_array($item['type'], self::EDIT_TYPES, true)) continue;
            $attr = $item['attr'];
            $attr['class'] = 'wi-icon-btn wi-btn-edit';
            $html = '<a ' . buildAttributes($attr) . '>' . self::icon($item)
                . '<span class="wi-btn-edit-label">' . hsc($item['label']) . '</span></a>';
            break;
        }
        return $html;
    }

    // ------------------------------------------------------------------
    // HTML helpers

    /**
     * Core menu items as arrays [type, label, attr, svg, active]
     *
     * The result is cached per menu class: several parts of the bar need UserMenu and PageMenu (tools menu, login buttons,
     * edit button), and building a menu triggers MENU_ITEMS_ASSEMBLY every time.
     *
     * @return array[]
     */
    protected static function menuItems(AbstractMenu $menu): array
    {
        global $ACT;
        static $cache = [];

        $class = get_class($menu);
        if (isset($cache[$class])) return $cache[$class];

        $items = [];
        foreach ($menu->getItems() as $item) {
            $type = $item->getType();
            $items[] = [
                'type'   => $type,
                'label'  => $item->getLabel(),
                'attr'   => $item->getLinkAttributes(false),
                'svg'    => (string) $item->getSvg(),
                'active' => $type === $ACT || ($type === 'revs' && in_array($ACT, ['revisions', 'diff'], true)),
            ];
        }
        return $cache[$class] = $items;
    }

    /**
     * Menu item with a link (discussion, home page, updates, admin plugins)
     *
     * @param string $href URL without hsc()
     */
    protected static function linkItem(string $type, string $label, string $href): array
    {
        return [
            'type'   => $type,
            'label'  => $label,
            'attr'   => ['href' => $href, 'title' => $label, 'rel' => 'nofollow'],
            'svg'    => '',
            'active' => false,
        ];
    }

    /**
     * Item icon: Bootstrap Icons or, for unknown types, the SVG icon from the core or a plugin
     */
    protected static function icon(array $item): string
    {
        if (isset(self::ICONS[$item['type']])) {
            return '<i class="bi ' . self::ICONS[$item['type']] . '" aria-hidden="true"></i>';
        }
        $svg = $item['svg'] !== '' ? inlineSVG($item['svg']) : false;
        if ($svg) return '<span class="wi-menu-svg" aria-hidden="true">' . $svg . '</span>';
        return '<i class="bi bi-puzzle" aria-hidden="true"></i>';
    }

    /**
     * Menu group: a header and a list of items
     *
     * @param string $key group key (used in the header ID)
     * @param array $section [label, items]
     */
    protected static function sectionHtml(string $key, array $section): string
    {
        $id = 'wi-menu-' . $key;
        return '<p class="dropdown-header" id="' . $id . '">' . hsc($section['label']) . '</p>'
            . self::listHtml($section['items'], '', $id);
    }

    /**
     * List of dropdown menu items
     *
     * @param array[] $items items; an item with type = divider is a separator
     * @param string $label label of the list (aria-label) when it has no header
     * @param string $labelledBy ID of the list header
     */
    protected static function listHtml(array $items, string $label = '', string $labelledBy = ''): string
    {
        $html = '<ul class="wi-dropdown-list"'
            . ($labelledBy !== '' ? ' aria-labelledby="' . $labelledBy . '"' : ' aria-label="' . hsc($label) . '"')
            . '>';
        foreach ($items as $item) {
            if ($item['type'] === 'divider') {
                $html .= '<li><hr class="dropdown-divider"></li>';
                continue;
            }
            $attr = $item['attr'];
            $attr['class'] = 'dropdown-item' . ($item['active'] ? ' active' : '');
            if ($item['active']) $attr['aria-current'] = 'page';
            $html .= '<li><a ' . buildAttributes($attr) . '>' . self::icon($item)
                . '<span class="wi-dropdown-label">' . hsc($item['label']) . '</span>'
                . (isset($item['badge']) ? '<span class="wi-count-badge">' . hsc($item['badge']) . '</span>' : '')
                . '</a></li>';
        }
        return $html . '</ul>';
    }

    /**
     * Bootstrap 5 dropdown with an icon button in the top bar
     *
     * Without JS the menu opens on hover or when reached with the Tab key (css/layout.css).
     *
     * @param string $id button ID
     * @param string $iconHtml icon (HTML)
     * @param string $label button label
     * @param bool $showLabel label visible on wide screens (navbarLabels); otherwise only for screen readers
     * @param string $menuHtml menu content
     * @param string $btnClass additional button class
     * @param string $menuClass additional menu class
     * @param string $wrapClass additional class of the element that holds the button and the menu
     */
    protected static function dropdown(
        string $id,
        string $iconHtml,
        string $label,
        bool $showLabel,
        string $menuHtml,
        string $btnClass = '',
        string $menuClass = '',
        string $wrapClass = ''
    ): string {
        return '<div class="dropdown wi-header-dropdown' . ($wrapClass !== '' ? ' ' . $wrapClass : '') . '">'
            . '<button type="button" class="wi-icon-btn' . ($btnClass !== '' ? ' ' . $btnClass : '') . '"'
            . ' id="' . $id . '" data-bs-toggle="dropdown" aria-expanded="false" title="' . hsc($label) . '">'
            . $iconHtml
            . '<span class="' . ($showLabel ? 'wi-btn-label' : 'visually-hidden') . '">' . hsc($label) . '</span>'
            . '</button>'
            . '<div class="dropdown-menu dropdown-menu-end wi-dropdown' . ($menuClass !== '' ? ' ' . $menuClass : '') . '"'
            . ' aria-labelledby="' . $id . '">'
            . $menuHtml
            . '</div></div>';
    }
}
