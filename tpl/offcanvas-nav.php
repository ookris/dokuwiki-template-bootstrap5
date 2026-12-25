<?php

/**
 * bootstrap5 template: top bar menu on phones (offcanvas) when the sidebar is not in the menu
 *
 * Used when a page has no sidebar (e.g. editing, detail.php) or sidebarOnNavbar = 0.
 * When the sidebar is in the menu, the sidebar itself plays this role (main.php, #dokuwiki__aside).
 *
 * @var string $mainMenu menu HTML from the navbar wiki page
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

if (!defined('DOKU_INC')) die();

?>
<div id="wi-offcanvas-nav" class="offcanvas offcanvas-start wi-offcanvas d-lg-none" tabindex="-1"
    aria-labelledby="wi-offcanvas-nav-title">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="wi-offcanvas-nav-title"><?php echo hsc(tpl_getLang('menu')) ?></h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
            aria-label="<?php echo hsc(tpl_getLang('close')) ?>"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="wi-mainnav-mobile" aria-label="<?php echo hsc(tpl_getLang('main_menu')) ?>">
            <?php echo $mainMenu ?>
        </nav>
    </div>
</div>
