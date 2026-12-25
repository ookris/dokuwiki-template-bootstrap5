<?php

/**
 * bootstrap5 template: top bar (logo, menu, search, tools, user and admin menus)
 *
 * Included by main.php and detail.php. Variables from the including file:
 *
 * @var string $mainMenu    menu HTML from the navbar wiki page (Template::mainMenu()) or ''
 * @var string $offcanvasId ID of the panel opened with the menu button on phones or ''
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use dokuwiki\template\bootstrap5\Template;
use dokuwiki\template\bootstrap5\Tools;

if (!defined('DOKU_INC')) die();

$logoUrl = Template::logoUrl();
$tagline = trim(strip_tags((string) $conf['tagline']));
$search  = Template::searchForm();
$tocMenu = Template::tocDropdown();

?>
<header id="dokuwiki__header" class="wi-header<?php echo tpl_getConf('fixedTopNavbar') ? ' wi-header-fixed' : '' ?>">
    <div class="<?php echo Template::containerClass() ?> wi-header-inner">
        <a class="wi-brand" href="<?php echo hsc(Template::homeUrl()) ?>" accesskey="h" title="[H]">
            <?php if ($logoUrl !== '') : ?>
            <img class="wi-brand-logo" src="<?php echo $logoUrl ?>" width="40" height="40" alt="">
            <?php endif ?>
            <span class="wi-brand-text">
                <span class="wi-brand-title"><?php echo hsc(strip_tags($conf['title'])) ?></span>
                <?php if ($tagline !== '') : ?>
                <span class="wi-brand-tagline"><?php echo hsc($tagline) ?></span>
                <?php endif ?>
            </span>
        </a>

        <?php if ($mainMenu !== '') : ?>
        <nav class="wi-mainnav d-none d-lg-block" aria-label="<?php echo hsc(tpl_getLang('main_menu')) ?>">
            <?php echo $mainMenu ?>
        </nav>
        <?php endif ?>

        <?php if ($search !== '') : ?>
        <div class="wi-header-search">
            <?php echo $search ?>
        </div>
        <?php endif ?>

        <div class="wi-header-actions">
            <?php echo $tocMenu /* table of contents in the bar when tocLayout = navbar */ ?>
            <?php echo Tools::toolsMenu() /* showTools, individualTools */ ?>
            <?php echo Tools::adminMenu() /* showAdminMenu */ ?>
            <?php echo Tools::userMenu() /* logged in: account, profile, logout */ ?>
            <?php echo Tools::loginButtons() /* not logged in: register, login (hideLoginLink) */ ?>
            <?php echo Tools::themeSwitcher() /* light, dark or auto theme (themeSwitcher) */ ?>

            <?php if (tpl_getConf('fluidContainerBtn')) : ?>
            <button type="button" class="wi-icon-btn d-none d-xl-inline-flex" data-wi-toggle="fluid"
                aria-pressed="<?php echo Template::isFluid() ? 'true' : 'false' ?>"
                title="<?php echo hsc(tpl_getLang('toggle_width')) ?>">
                <i class="bi bi-arrows-angle-expand" aria-hidden="true"></i>
                <span class="visually-hidden"><?php echo hsc(tpl_getLang('toggle_width')) ?></span>
            </button>
            <?php endif ?>

            <?php if ($offcanvasId !== '') : ?>
            <button type="button" class="wi-icon-btn wi-menu-toggle d-lg-none" data-bs-toggle="offcanvas"
                data-bs-target="#<?php echo hsc($offcanvasId) ?>" aria-controls="<?php echo hsc($offcanvasId) ?>">
                <i class="bi bi-list" aria-hidden="true"></i>
                <span class="wi-menu-toggle-label"><?php echo hsc(tpl_getLang('menu')) ?></span>
            </button>
            <?php endif ?>
        </div>
    </div>
</header>
