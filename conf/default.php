<?php

/**
 * Default values of the bootstrap5 template options
 *
 * Options carried over from the bootstrap3 template keep their names and meaning.
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Browser window title
$conf['browserTitle']           = '@TITLE@ - @WIKI@';
$conf['browserTitleShowNS']     = 1;
$conf['browserTitleCharSepNS']  = '-';
$conf['browserTitleOrderNS']    = 'normal';

// Layout
$conf['fluidContainer']         = 0;
$conf['fluidContainerBtn']      = 1;
$conf['fixedTopNavbar']         = 1;
$conf['sidebarPosition']        = 'left';
$conf['sidebarShowPageTitle']   = 1;
$conf['rightSidebar']           = 'rightsidebar';
$conf['sidebarOnNavbar']        = 1;
$conf['offcanvasShowNavbar']    = 0; // phones: top bar links in the menu above the sidebar
$conf['collapsibleSections']    = 0;

// Light and dark theme
$conf['defaultTheme']           = 'auto'; // auto: follow the system theme of the visitor
$conf['themeSwitcher']          = 1;      // switcher in the top bar (the choice is kept in localStorage of the browser)

// Top bar
$conf['showNavbar']             = 'always';
$conf['showSearchForm']         = 'always';
$conf['disableSearchSuggest']   = 0;
$conf['showHomePageLink']       = 0;
$conf['homePageURL']            = '';
$conf['showUserHomeLink']       = 0;
$conf['hideLoginLink']          = 0;
$conf['showLoginOnFooter']      = 0;
$conf['navbarLabels']           = 'login,register';
$conf['showTools']              = 'always';
$conf['individualTools']        = 0;
$conf['showIndividualTool']     = 'site,page';
$conf['showAdminMenu']          = 0;
$conf['notifyExtensionsUpdate'] = 0;

// Page tools
$conf['showEditBtn']            = 'logged';
$conf['showPageTools']          = 'always';

// Page info
$conf['showPageInfo']           = 1;
$conf['pageInfo']               = 'filename,date,editor';
$conf['pageInfoDateFormat']     = 'human';
$conf['showPageId']             = 1;
$conf['showWikiInfo']           = 1; // name and tagline of the wiki in the footer
$conf['showBadges']             = 1;

// Page icons (no "social-share": the template has no links to social networks)
$conf['showPageIcons']          = 1;
$conf['pageIcons']              = 'feed,send-mail';

// Table of contents
$conf['tocCollapsed']           = 1;
$conf['tocAffix']               = 1;
$conf['tocCollapseOnScroll']    = 1;
$conf['tocCollapseSubSections'] = 1;
$conf['tocLayout']              = 'default';

// Content
$conf['tableStyle']             = 'striped,bordered,condensed,responsive';
$conf['tableFullWidth']         = 1;
$conf['useAnchorJS']            = 1;

// Performance
$conf['iconSubset']             = 1; // Bootstrap Icons subset, the full set is loaded only when needed
$conf['prefetchLinks']          = 1; // Speculation Rules: a page is fetched when the pointer rests on a link (Template::printSpeculationRules())
$conf['backToTop']              = 1; // "Back to top" button after scrolling down

// SEO
$conf['schemaOrgType']          = 'Article';

// Discussion
$conf['showDiscussion']         = 0;
$conf['discussionPage']         = 'discussion:@ID@';

// Avatars (only for logged-in users)
$conf['useAvatar']              = 'off';
$conf['gravatarURL']            = 'https://secure.gravatar.com/avatar';
$conf['libravatarURL']          = 'https://seccdn.libravatar.org/avatar';

// Custom code: empty by default, the template adds no code of its own
$conf['customHeadCode']         = '';
$conf['customFooterCode']       = '';
$conf['footerLinkSeparator']    = '|';
$conf['customBodyEndCode']      = '';
$conf['customCodeSkipForAdmin'] = 0;
