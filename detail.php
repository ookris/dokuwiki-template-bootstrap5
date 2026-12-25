<?php

/**
 * bootstrap5 template: image details
 *
 * Top bar, breadcrumbs, content card, footer and custom code as in main.php, without the sidebar.
 * Styles: css/media.css.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use dokuwiki\Menu\Item\ImgBackto;
use dokuwiki\Search\MetadataSearch;
use dokuwiki\template\bootstrap5\Template;

if (!defined('DOKU_INC')) die();

// window title: IPTC headline of the image or its file name (plain text, hsc() in Template::browserTitle())
$imgTitle = trim((string) tpl_img_getTag('IPTC.Headline', $IMG));
if ($imgTitle === '') $imgTitle = noNS($IMG);

// top bar as in main.php; there is no sidebar, so the bar menu has its own offcanvas on phones
$mainMenu    = Template::mainMenu();
$offcanvasId = $mainMenu !== '' ? 'wi-offcanvas-nav' : '';

?><!DOCTYPE html>
<html lang="<?php echo hsc($conf['lang']) ?>" dir="<?php echo hsc($lang['direction']) ?>"<?php echo Template::htmlAttrs() /* theme */ ?> class="no-js">
<head>
<?php Template::printHead(Template::browserTitle($imgTitle)) ?>
</head>
<body id="dokuwiki__top" data-bs-no-jquery>
<div id="dokuwiki__site" class="<?php echo tpl_classes() ?>">
    <a class="visually-hidden-focusable wi-skip" href="#dokuwiki__content"><?php echo $lang['skip_to_content'] ?></a>

    <?php tpl_includeFile('header.html') ?>

    <?php include __DIR__ . '/tpl/header.php' /* file tools (DetailMenu) are in the tools menu */ ?>

    <div class="<?php echo Template::containerClass() ?> wi-layout" id="dokuwiki__detail">
        <?php echo Template::youAreHere() /* breadcrumbs of the page from which the image was opened ($ID) */ ?>

        <main id="dokuwiki__content" class="wi-main">
            <?php html_msgarea() ?>

            <article class="wi-page">
            <div class="page">
                <?php tpl_flush() ?>
                <?php tpl_includeFile('pageheader.html') ?>
                <!-- detail start -->
                <?php if ($ERROR) : ?>
                    <?php
                    // the core returns plain text ("File not found") or ready HTML (p_locale_xhtml('denied'))
                    echo str_contains($ERROR, '<') ? $ERROR : '<h1>' . hsc($ERROR) . '</h1>';
                    ?>
                <?php else : ?>
                    <?php if ($REV) echo p_locale_xhtml('showrev') ?>
                    <?php $backto = new ImgBackto() /* same as in the tools menu, here without the access key */ ?>
                    <p class="wi-detail-back">
                        <a href="<?php echo hsc($backto->getLink()) ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i>
                            <?php echo hsc($backto->getLabel()) ?></a>
                    </p>
                    <h1><?php echo nl2br(hsc(tpl_img_getTag('simple.title'))) ?></h1>

                    <div class="wi-detail">
                    <div class="wi-detail-image">
                        <?php tpl_img(900, 700) /* maximum width and height */ ?>
                    </div>

                    <div class="img_detail">
                        <?php tpl_img_meta() ?>
                        <dl>
                            <dt><?php echo $lang['reference'] ?>:</dt>
                            <?php
                            $mediaUsage = (new MetadataSearch())->mediause($IMG);
                            if ($mediaUsage !== []) {
                                foreach ($mediaUsage as $path) {
                                    echo '<dd>' . html_wikilink($path) . '</dd>';
                                }
                            } else {
                                echo '<dd>' . $lang['nothingfound'] . '</dd>';
                            }
                            ?>
                        </dl>
                        <p><?php echo $lang['media_acl_warning'] ?></p>
                    </div>
                    </div>
                <?php endif ?>
                <!-- detail stop -->
                <?php tpl_includeFile('pagefooter.html') ?>
                <?php tpl_flush() ?>
            </div>
            </article>
        </main>
    </div>

    <?php if ($offcanvasId !== '') include __DIR__ . '/tpl/offcanvas-nav.php' ?>

    <?php include __DIR__ . '/tpl/footer.php' /* dark footer with customFooterCode and conf/footer.html */ ?>
</div>
<?php Template::printCustomCode('customBodyEndCode') ?>
</body>
</html>
