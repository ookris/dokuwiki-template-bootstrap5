<?php

/**
 * bootstrap5 template: dark footer (wiki name, license, links, login, customFooterCode, footer.html)
 *
 * Included by main.php and detail.php (global scope: variable names must not shadow DokuWiki globals, e.g. $license).
 * The template has no links to external sites except DokuWiki (showBadges) and the content license.
 * Privacy policy, trademark notes and other links can be added with the customFooterCode option or conf/footer.html.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use dokuwiki\template\bootstrap5\Template;

if (!defined('DOKU_INC')) die();

$licenseHtml = tpl_license('', false, true, false);
$links = Template::footerLinks();

// Custom code of the administrator (customFooterCode) and conf/footer.html: wrapped only when they printed something
ob_start();
Template::printCustomCode('customFooterCode');
tpl_includeFile('footer.html');
$footerHtml = trim(ob_get_clean());

?>
<footer id="dokuwiki__footer" class="wi-footer">
    <div class="<?php echo Template::containerClass() ?> wi-footer-inner">
        <div class="wi-footer-main">
            <div class="wi-footer-about">
                <?php echo Template::footerWikiInfo() /* showWikiInfo */ ?>
                <?php if ($licenseHtml !== '') : ?>
                <p class="wi-footer-license"><?php echo $licenseHtml ?></p>
                <?php endif ?>
            </div>
            <?php if ($links !== '') : ?>
            <ul class="wi-footer-links">
                <?php echo $links ?>
            </ul>
            <?php endif ?>
        </div>
        <?php if ($footerHtml !== '') : ?>
        <div class="wi-footer-extra">
            <?php echo $footerHtml ?>
        </div>
        <?php endif ?>
    </div>
</footer>
