<?php

/**
 * bootstrap5 template: configuration manager descriptions (en)
 *
 * @license GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

$na = ['never' => 'Never', 'logged' => 'When logged in', 'always' => 'Always'];

// Browser title
$lang['browserTitle']             = 'Browser window title. <code>@TITLE@</code> is the page title, <code>@WIKI@</code> the wiki name (<code>title</code> option).';
$lang['browserTitleShowNS']       = 'Add the names of parent namespaces to the window title.';
$lang['browserTitleCharSepNS']    = 'Separator between namespace names in the window title.';
$lang['browserTitleOrderNS']      = 'Order of namespace names in the window title.';
$lang['browserTitleOrderNS_o_normal']  = 'Page first, then parent namespaces (Windows 10 - Windows Desktop)';
$lang['browserTitleOrderNS_o_reverse'] = 'Parent namespaces first, then page (Windows Desktop - Windows 10)';

// Layout
$lang['fluidContainer']           = 'Full-width content (instead of a fixed layout width).';
$lang['fluidContainerBtn']        = 'Show a button in the top bar that toggles the page width.';
$lang['fixedTopNavbar']           = 'Keep the top bar fixed at the top of the window while scrolling.';
$lang['sidebarPosition']          = 'Sidebar position (<code>sidebar</code> option).';
$lang['sidebarPosition_o_left']   = 'Left';
$lang['sidebarPosition_o_right']  = 'Right';
$lang['sidebarShowPageTitle']     = 'Show the title of the sidebar page.';
$lang['rightSidebar']             = 'Wiki page with the right sidebar. Empty disables it. Works when the sidebar is on the left.';
$lang['sidebarOnNavbar']          = 'On phones, show the sidebar contents in the top bar menu.';
$lang['offcanvasShowNavbar']      = 'On phones, also show the top bar links (<code>navbar</code> page) in that menu above the sidebar. Turn off when the sidebar already has the same links. On pages without a sidebar the top bar links are always shown.';
$lang['collapsibleSections']      = 'On phones, collapse 2nd level sections.';

// Light and dark theme
$lang['defaultTheme']             = 'Page theme for visitors who have not chosen one in the theme switcher. Colours of both themes: style manager (styling plugin), “Dark theme” fields.';
$lang['defaultTheme_o_auto']      = 'Automatic (follows the visitor’s system)';
$lang['defaultTheme_o_light']     = 'Light';
$lang['defaultTheme_o_dark']      = 'Dark';
$lang['themeSwitcher']            = 'Show the theme switcher (light, dark, automatic) in the top bar. The choice is kept in the visitor’s browser (localStorage, no cookies). With the switcher off, everyone sees the theme from <code>defaultTheme</code>.';

// Top bar
$lang['showNavbar']               = 'Show the menu from the <code>navbar</code> wiki page (a list of links) in the top bar.';
$lang['showNavbar_o_logged']      = 'When logged in';
$lang['showNavbar_o_always']      = 'Always';
$lang['showSearchForm']           = 'Show the search form in the top bar.';
$lang['disableSearchSuggest']     = 'Disable search suggestions.';
$lang['showHomePageLink']         = 'Show a home page link in the top bar.';
$lang['homePageURL']              = 'Custom URL for home page links. Empty: the wiki start page.';
$lang['showUserHomeLink']         = 'Show a link to the home page of the logged-in user.';
$lang['hideLoginLink']            = 'Hide the login button in the top bar (useful with <code>showLoginOnFooter</code>). Login stays in the tools menu.';
$lang['showLoginOnFooter']        = 'Show a small login link in the footer.';
$lang['navbarLabels']             = 'Top bar buttons with a text label (unchecked: icon only).';
$lang['navbarLabels_login']       = 'Login';
$lang['navbarLabels_register']    = 'Register';
$lang['navbarLabels_admin']       = 'Admin';
$lang['navbarLabels_tools']       = 'Tools';
$lang['navbarLabels_user']        = 'User tools';
$lang['navbarLabels_site']        = 'Site tools';
$lang['navbarLabels_page']        = 'Page tools';
$lang['navbarLabels_profile']     = 'Profile (name next to the logged-in user menu)';
$lang['navbarLabels_other']       = 'Other (not used by this template)';
$lang['showTools']                = 'Show the tools menu in the top bar.';
$lang['individualTools']          = 'Separate tools menus (user, site, page) instead of one.';
$lang['showIndividualTool']       = 'Separate tools menus to show (when <code>individualTools</code> is on).';
$lang['showIndividualTool_user']  = 'User tools';
$lang['showIndividualTool_site']  = 'Site tools';
$lang['showIndividualTool_page']  = 'Page tools';
$lang['showAdminMenu']            = 'Show the admin menu in the top bar.';
$lang['notifyExtensionsUpdate']   = 'Tell admins about available extension updates.';

// Page tools
$lang['showEditBtn']              = 'Show the page edit button in the bar above the content (page view only).';
$lang['showPageTools']            = 'Show the “Page tools” group in the tools menu (edit, revisions, backlinks, discussion, back to top).';

// Page info
$lang['showPageInfo']             = 'Show page information below the content.';
$lang['pageInfo']                 = 'Page information items.';
$lang['pageInfo_filename']        = 'File name';
$lang['pageInfo_extension']       = 'File extension';
$lang['pageInfo_date']            = 'Last change date';
$lang['pageInfo_editor']          = 'Last editor';
$lang['pageInfo_locked']          = 'Edit lock';
$lang['pageInfoDateFormat']       = 'Date format of the page information.';
$lang['pageInfoDateFormat_o_dformat'] = 'DokuWiki format (<code>dformat</code> option)';
$lang['pageInfoDateFormat_o_human']   = 'Human readable (e.g. “2 days ago”)';
$lang['showPageId']               = 'Show the page ID (e.g. <code>wiki:syntax</code>).';
$lang['showWikiInfo']             = 'Show the wiki name, logo and tagline in the footer (<code>title</code> and <code>tagline</code> options).';
$lang['showBadges']               = 'Show badges in the footer (license, DokuWiki).';

// Page icons
$lang['showPageIcons']            = 'Show icons next to the page content.';
$lang['pageIcons']                = 'Icons to show.';
$lang['pageIcons_feed']           = 'RSS feed';
$lang['pageIcons_send-mail']      = 'Send link by e-mail';
$lang['pageIcons_permalink']      = 'Permalink';
$lang['pageIcons_print']          = 'Print';
$lang['pageIcons_help']           = 'Help';
$lang['pageIcons_other']          = 'Other (ignored, e.g. <code>social-share</code> copied from bootstrap3)';

// Table of contents
$lang['tocCollapsed']             = 'Collapse the table of contents by default.';
$lang['tocAffix']                 = 'Keep the table of contents fixed while scrolling.';
$lang['tocCollapseOnScroll']      = 'Collapse the table of contents while scrolling.';
$lang['tocCollapseSubSections']   = 'Collapse subsections in the table of contents.';
$lang['tocLayout']                = 'Table of contents position.';
$lang['tocLayout_o_default']      = 'In the page content';
$lang['tocLayout_o_navbar']       = 'In the top bar';

// Content
$lang['tableStyle']               = 'Look of content tables.';
$lang['tableStyle_striped']       = 'Striped rows';
$lang['tableStyle_bordered']      = 'Cell borders';
$lang['tableStyle_hover']         = 'Highlight row on hover';
$lang['tableStyle_condensed']     = 'Compact spacing';
$lang['tableStyle_responsive']    = 'Scroll wide tables on phones';
$lang['tableFullWidth']           = 'Full-width tables.';
$lang['useAnchorJS']              = 'Show section links (anchors) next to headings.';

// Performance
$lang['iconSubset']               = 'Use a subset of Bootstrap Icons (icons used by the template and the bs5wrapper plugin, about 10 KB instead of 220 KB). The template loads the full set by itself on pages with an icon outside the subset, when editing and in preview. Off: always the full set.';
$lang['prefetchLinks']            = 'Prefetch wiki pages (Speculation Rules, Chrome and Edge): a page is fetched after the pointer rests on a link for a moment or on touch, so it opens almost at once. Only the HTML document, no scripts (visitor statistics in JS do not count such a fetch), only pages of this wiki without URL parameters. Each prefetch is one request to the server, even if the reader does not click. Off while the trace of visited pages (<code>breadcrumbs</code>) is enabled.';
$lang['backToTop']                = '"Back to top" button in the bottom right corner, shown after scrolling down by the window height (not when editing or in preview).';

// SEO
$lang['schemaOrgType']            = 'Page type in the Schema.org data.';

// Discussion
$lang['showDiscussion']           = 'Show a discussion page link in the tools.';
$lang['discussionPage']           = 'Discussion page. <code>@ID@</code> is the current page ID. Empty disables the link.';

// Avatars
$lang['useAvatar']                = 'Avatar of the logged-in user in the top bar. “Off”: an icon instead of a photo, no connections to avatar services. With Gravatar and Libravatar the service receives a hash of the e-mail address and the browser loads the image from it (unless <code>fetchsize</code> is above zero, then the server fetches it).';
$lang['useAvatar_o_off']          = 'Off';
$lang['useAvatar_o_gravatar']     = 'Gravatar';
$lang['useAvatar_o_libravatar']   = 'Libravatar';
$lang['gravatarURL']              = 'Gravatar service URL.';
$lang['libravatarURL']            = 'Libravatar (or compatible) service URL.';

// Custom code
$lang['customHeadCode']           = 'Custom HTML code at the end of the <code>&lt;head&gt;</code> section (e.g. statistics, ads, verification tags). Put a cookie consent banner first, before any code that requires consent. The code is output unchanged.';
$lang['customFooterCode']         = 'Custom HTML content in the footer. Enter each <code>&lt;a&gt;</code> link on its own line: they are shown in one row, separated by the character from the next option. An empty line starts a new row. Any other code is output unchanged.';
$lang['footerLinkSeparator']      = 'Character between the footer links, e.g. <code>|</code>, <code>·</code> or <code>•</code>. Empty: just a space.';
$lang['customBodyEndCode']        = 'Custom scripts right before <code>&lt;/body&gt;</code>. The code is output unchanged.';
$lang['customCodeSkipForAdmin']   = 'Do not output the custom code for logged-in admins (statistics will not count their visits). Test the code after logging out.';

// "never / when logged in / always" labels
foreach (['showSearchForm', 'showTools', 'showEditBtn', 'showPageTools'] as $key) {
    foreach ($na as $value => $label) {
        $lang[$key . '_o_' . $value] = $label;
    }
}
unset($na, $key, $value, $label);
