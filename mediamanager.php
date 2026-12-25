<?php

/**
 * bootstrap5 template: media manager window (popup)
 *
 * Based on the dokuwiki template. Styles: css/media.css.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use dokuwiki\template\bootstrap5\Template;

if (!defined('DOKU_INC')) die();

?><!DOCTYPE html>
<html lang="<?php echo hsc($conf['lang']) ?>" dir="<?php echo hsc($lang['direction']) ?>"<?php echo Template::htmlAttrs() /* theme */ ?> class="popup no-js">
<head>
<?php Template::printHead(Template::browserTitle($lang['mediaselect'])) ?>
</head>
<body data-bs-no-jquery>
<div id="media__manager" class="dokuwiki">
    <nav id="mediamgr__aside" aria-label="<?php echo hsc($lang['mediaselect']) ?>">
        <div class="pad">
            <h1><?php echo hsc($lang['mediaselect']) ?></h1>

            <?php /* keep the ID: DokuWiki scripts add elements here */ ?>
            <div id="media__opts"></div>

            <?php tpl_mediaTree() ?>
        </div>
    </nav>

    <main id="mediamgr__content">
        <div class="pad">
            <?php html_msgarea() /* in the content column: #media__manager consists of two columns (flex) */ ?>
            <?php tpl_mediaContent() ?>
        </div>
    </main>
</div>
<?php /* window without a footer: customFooterCode (visible content) is not used here */ ?>
<?php Template::printCustomCode('customBodyEndCode') ?>
</body>
</html>
