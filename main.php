<?php

/**
 * bootstrap5 template: page view
 *
 * Layout: top bar, breadcrumbs, sidebar with cards, content in a card, footer.
 * Parts shared with detail.php are in the tpl/ folder.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use dokuwiki\template\bootstrap5\Template;
use dokuwiki\template\bootstrap5\Tools;

if (!defined('DOKU_INC')) die();

$hasSidebar  = (bool) page_findnearest($conf['sidebar']);
$showSidebar = $hasSidebar && $ACT === 'show';
$mainMenu    = Template::mainMenu();

// Right sidebar (rightSidebar) only when the main sidebar is on the left, as in bootstrap3
$sidebarRight     = tpl_getConf('sidebarPosition') === 'right';
$rightSidebarPage = trim((string) tpl_getConf('rightSidebar'));
$showRightSidebar = $ACT === 'show' && !$sidebarRight && $rightSidebarPage !== ''
    && page_findnearest($rightSidebarPage);

$gridClass = 'wi-layout-grid';
if ($showSidebar) $gridClass .= ' wi-has-sidebar';
if ($showSidebar && $sidebarRight) $gridClass .= ' wi-sidebar-right';
if ($showRightSidebar) $gridClass .= ' wi-has-rightsidebar';

// On phones the sidebar is in the menu (offcanvas) together with the top bar menu (sidebarOnNavbar).
// Otherwise the top bar menu has its own offcanvas (tpl/offcanvas-nav.php).
$sidebarInOffcanvas = $showSidebar && tpl_getConf('sidebarOnNavbar');
$offcanvasId = $sidebarInOffcanvas ? 'dokuwiki__aside' : ($mainMenu !== '' ? 'wi-offcanvas-nav' : '');

?><!DOCTYPE html>
<html lang="<?php echo hsc($conf['lang']) ?>" dir="<?php echo hsc($lang['direction']) ?>"<?php echo Template::htmlAttrs() /* theme */ ?> class="no-js">
<head>
<?php Template::printHead(Template::browserTitle()) ?>
</head>
<body id="dokuwiki__top" data-bs-no-jquery><?php /* target of "Back to top" in the page menu */ ?>
<div id="dokuwiki__site" class="<?php echo tpl_classes() ?><?php echo $showSidebar ? ' showSidebar' : '' ?><?php echo Template::contentClasses() /* table appearance */ ?>">
    <a class="visually-hidden-focusable wi-skip" href="#dokuwiki__content"><?php echo $lang['skip_to_content'] ?></a>

    <?php /* include files from conf/; the template does not ship any */ ?>
    <?php tpl_includeFile('header.html') ?>

    <?php include __DIR__ . '/tpl/header.php' ?>

    <div class="<?php echo Template::containerClass() ?> wi-layout">
        <?php echo Template::youAreHere() ?>
        <?php echo Template::trace() ?>

        <div class="<?php echo $gridClass ?>">
            <?php if ($showSidebar) : ?>
            <aside id="dokuwiki__aside"
                class="wi-sidebar<?php echo $sidebarInOffcanvas ? ' offcanvas-lg offcanvas-start' : '' ?>"
                tabindex="-1" aria-label="<?php echo hsc($lang['sidebar']) ?>">
                <?php if ($sidebarInOffcanvas) : ?>
                <div class="offcanvas-header">
                    <h2 class="offcanvas-title"><?php echo hsc(Template::sidebarTitle()) ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        data-bs-target="#dokuwiki__aside" aria-label="<?php echo hsc(tpl_getLang('close')) ?>"></button>
                </div>
                <?php endif ?>
                <div class="offcanvas-body wi-sidebar-body">
                    <?php if ($sidebarInOffcanvas && $mainMenu !== '' && tpl_getConf('offcanvasShowNavbar')) : /* offcanvasShowNavbar */ ?>
                    <nav class="wi-mainnav-mobile d-lg-none" aria-label="<?php echo hsc(tpl_getLang('main_menu')) ?>">
                        <?php echo $mainMenu ?>
                    </nav>
                    <?php endif ?>
                    <?php tpl_flush() ?>
                    <?php tpl_includeFile('sidebarheader.html') ?>
                    <?php echo Template::includePage($conf['sidebar']) ?>
                    <?php tpl_includeFile('sidebarfooter.html') ?>
                </div>
            </aside>
            <?php endif ?>

            <main id="dokuwiki__content" class="wi-main">
                <?php html_msgarea() ?>

                <article class="wi-page"<?php echo Template::schemaOrgAttrs() . Template::contentData() ?>>
                    <?php
                    // table of contents before the card toolbar: it floats on the right, the toolbar and the content flow around it
                    echo Template::toc();
                    $pageId    = Template::pageId();
                    $pageIcons = Template::pageIcons();
                    $pageEdit  = Tools::editButton();
                    ?>
                    <?php if ($pageId !== '' || $pageIcons !== '' || $pageEdit !== '') : ?>
                    <div class="wi-page-toolbar">
                        <div class="wi-page-meta"><?php echo $pageId ?></div>
                        <div class="wi-page-actions"><?php echo $pageEdit . $pageIcons ?></div>
                    </div>
                    <?php endif ?>

                    <div class="page"<?php echo $ACT === 'show' ? ' itemprop="articleBody"' : '' ?>>
                        <?php tpl_flush() ?>
                        <?php tpl_includeFile('pageheader.html') ?>
                        <!-- wikipage start -->
                        <?php tpl_content(false) /* table of contents above, from Template::toc() */ ?>
                        <!-- wikipage stop -->
                        <?php echo Template::missingPage() /* missing page: similar pages, search */ ?>
                        <?php tpl_includeFile('pagefooter.html') ?>
                    </div>

                    <?php echo Template::pageInfo() ?>
                </article>

                <?php tpl_flush() ?>
            </main>

            <?php if ($showRightSidebar) : ?>
            <aside id="dokuwiki__rightaside" class="wi-sidebar wi-rightsidebar" aria-label="<?php echo hsc(tpl_getLang('right_sidebar')) ?>">
                <div class="wi-sidebar-body">
                    <?php echo Template::includePage($rightSidebarPage) ?>
                </div>
            </aside>
            <?php endif ?>
        </div>
    </div>

    <?php if ($offcanvasId === 'wi-offcanvas-nav') include __DIR__ . '/tpl/offcanvas-nav.php' ?>

    <?php include __DIR__ . '/tpl/footer.php' /* dark footer, includes conf/footer.html */ ?>
    <?php echo Template::backToTop() ?>
</div>
<div class="no"><?php tpl_indexerWebBug() /* DokuWiki housekeeping tasks, required in every template */ ?></div>
<?php Template::printCustomCode('customBodyEndCode') ?>
</body>
</html>
