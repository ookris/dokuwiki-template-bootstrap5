<?php

/**
 * Types and allowed values of the bootstrap5 template options (configuration manager)
 *
 * Descriptions: lang/<language>/settings.php. The configuration manager gives a template a single section,
 * so the groups result only from the order of the options.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

$neverLoggedAlways = ['_choices' => ['never', 'logged', 'always']];

// Browser window title
$meta['browserTitle']           = ['string'];
$meta['browserTitleShowNS']     = ['onoff'];
$meta['browserTitleCharSepNS']  = ['multichoice', '_choices' => ['-', '|', ',', '/', '>']];
$meta['browserTitleOrderNS']    = ['multichoice', '_choices' => ['normal', 'reverse']];

// Layout
$meta['fluidContainer']         = ['onoff'];
$meta['fluidContainerBtn']      = ['onoff'];
$meta['fixedTopNavbar']         = ['onoff'];
$meta['sidebarPosition']        = ['multichoice', '_choices' => ['left', 'right']];
$meta['sidebarShowPageTitle']   = ['onoff'];
$meta['rightSidebar']           = ['string'];
$meta['sidebarOnNavbar']        = ['onoff'];
$meta['offcanvasShowNavbar']    = ['onoff'];
$meta['collapsibleSections']    = ['onoff'];

// Light and dark theme
$meta['defaultTheme']           = ['multichoice', '_choices' => ['auto', 'light', 'dark']];
$meta['themeSwitcher']          = ['onoff'];

// Top bar
$meta['showNavbar']             = ['multichoice', '_choices' => ['logged', 'always']];
$meta['showSearchForm']         = ['multichoice'] + $neverLoggedAlways;
$meta['disableSearchSuggest']   = ['onoff'];
$meta['showHomePageLink']       = ['onoff'];
$meta['homePageURL']            = ['string', '_caution' => 'warning'];
$meta['showUserHomeLink']       = ['onoff'];
$meta['hideLoginLink']          = ['onoff'];
$meta['showLoginOnFooter']      = ['onoff'];
$meta['navbarLabels']           = [
    'multicheckbox',
    '_choices' => ['login', 'register', 'admin', 'tools', 'user', 'site', 'page', 'profile'],
    '_other' => 'exists', // values from bootstrap3 without a meaning here (themes, expand) show up in the "other" field
];
$meta['showTools']              = ['multichoice'] + $neverLoggedAlways;
$meta['individualTools']        = ['onoff'];
$meta['showIndividualTool']     = ['multicheckbox', '_choices' => ['user', 'site', 'page'], '_other' => 'never'];
$meta['showAdminMenu']          = ['onoff'];
$meta['notifyExtensionsUpdate'] = ['onoff'];

// Page tools
$meta['showEditBtn']            = ['multichoice'] + $neverLoggedAlways;
$meta['showPageTools']          = ['multichoice'] + $neverLoggedAlways;

// Page info
$meta['showPageInfo']           = ['onoff'];
$meta['pageInfo']               = [
    'multicheckbox',
    '_choices' => ['filename', 'extension', 'date', 'editor', 'locked'],
    '_other' => 'never',
];
$meta['pageInfoDateFormat']     = ['multichoice', '_choices' => ['dformat', 'human']];
$meta['showPageId']             = ['onoff'];
$meta['showWikiInfo']           = ['onoff'];
$meta['showBadges']             = ['onoff'];

// Page icons (no "social-share"; a value carried over from bootstrap3 stays in the "other" field and is ignored)
$meta['showPageIcons']          = ['onoff'];
$meta['pageIcons']              = [
    'multicheckbox',
    '_choices' => ['feed', 'send-mail', 'permalink', 'print', 'help'],
    '_other' => 'exists',
];

// Table of contents
$meta['tocCollapsed']           = ['onoff'];
$meta['tocAffix']               = ['onoff'];
$meta['tocCollapseOnScroll']    = ['onoff'];
$meta['tocCollapseSubSections'] = ['onoff'];
$meta['tocLayout']              = ['multichoice', '_choices' => ['default', 'navbar']];

// Content
$meta['tableStyle']             = [
    'multicheckbox',
    '_choices' => ['striped', 'bordered', 'hover', 'condensed', 'responsive'],
    '_other' => 'never',
];
$meta['tableFullWidth']         = ['onoff'];
$meta['useAnchorJS']            = ['onoff'];

// Performance
$meta['iconSubset']             = ['onoff'];
$meta['prefetchLinks']          = ['onoff'];
$meta['backToTop']              = ['onoff'];

// SEO
$meta['schemaOrgType']          = [
    'multichoice',
    '_choices' => ['Article', 'NewsArticle', 'TechArticle', 'BlogPosting', 'Recipe'],
];

// Discussion
$meta['showDiscussion']         = ['onoff'];
$meta['discussionPage']         = ['string'];

// Avatars
$meta['useAvatar']              = ['multichoice', '_choices' => ['off', 'gravatar', 'libravatar']];
$meta['gravatarURL']            = ['string'];
$meta['libravatarURL']          = ['string'];

// Custom code. Type '' = multi-line field (the base Setting class).
// The code is sent to the page without filtering: only a superuser can change it.
$meta['customHeadCode']         = ['', '_caution' => 'security'];
$meta['customFooterCode']       = ['', '_caution' => 'security'];
$meta['footerLinkSeparator']    = ['string'];
$meta['customBodyEndCode']      = ['', '_caution' => 'security'];
$meta['customCodeSkipForAdmin'] = ['onoff'];
