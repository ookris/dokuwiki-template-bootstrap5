# Bootstrap 5 template for DokuWiki

A responsive DokuWiki template based on **Bootstrap 5.3**, with a light and a dark theme.

It is based on the [bootstrap3 template](https://www.dokuwiki.org/template:bootstrap3) by Giuseppe Di Terlizzi: the
configuration options keep their names and meaning, and the layout follows the same ideas. The code has been rewritten
for Bootstrap 5 and current DokuWiki releases. This is an independent project, not an official new version of bootstrap3.

## Screenshots

![Home page, light theme](https://raw.githubusercontent.com/ookris/dokuwiki-template-bootstrap5/main/.github/screenshots/01-home-light.png)

![Home page, dark theme](https://raw.githubusercontent.com/ookris/dokuwiki-template-bootstrap5/main/.github/screenshots/02-home-dark.png)

![Standard DokuWiki syntax: lists, table, quote, code, footnote](https://raw.githubusercontent.com/ookris/dokuwiki-template-bootstrap5/main/.github/screenshots/03-default-elements.png)

![Phone view: light theme, menu, dark theme](https://raw.githubusercontent.com/ookris/dokuwiki-template-bootstrap5/main/.github/screenshots/05-phone.png)

More screenshots (editor, media manager, dark theme):
[.github/screenshots](https://github.com/ookris/dokuwiki-template-bootstrap5/tree/main/.github/screenshots).
The panels, callouts and labels on the home page come from the
[bs5wrapper plugin](https://github.com/ookris/dokuwiki-plugin-bs5wrapper).

## Features

- light, dark and automatic theme (follows the system), with a switcher in the top bar,
- sticky top bar with a menu from a wiki page, search, tools, user and admin menus,
- left or right sidebar, optional second sidebar, off-canvas menu on phones,
- collapsible, sticky table of contents that highlights the current section,
- styled editor, diff, history, search, media manager, login and admin pages, separate print stylesheet,
- keyboard and screen reader support; pages stay readable without JavaScript,
- all colors can be changed with the *styling* plugin bundled with DokuWiki,
- Bootstrap, Bootstrap Icons and fonts are served from your own server, no CDN,
- English and Polish interface.

## Requirements

- DokuWiki 2026-07-14 "Mort" (the release it was developed and tested with),
- optional: the [bs5wrapper plugin](https://www.dokuwiki.org/plugin:bs5wrapper) for Bootstrap 5 components in pages.

## Installation

Use the Extension Manager, or unpack the archive into `lib/tpl/` so that the folder is called `bootstrap5`.
Then choose `bootstrap5` in the `template` option of the Configuration Manager.

## Setup

| What | How |
|---|---|
| Sidebar | wiki page `sidebar` (DokuWiki `sidebar` option), looked up through the namespaces |
| Right sidebar | wiki page `rightsidebar` (`rightSidebar` option), only when the main sidebar is on the left |
| Top bar menu | wiki page `navbar` with an unordered list of links |
| Logo | media file `wiki:logo.svg`, `wiki:logo.png`, `logo.svg` or `logo.png` |
| Help icon | wiki page `help` and the `help` value in `pageIcons` |
| Breadcrumbs | DokuWiki option `youarehere` |
| Colors | Admin → Template Style Settings, or `conf/tpl/bootstrap5/style.ini` |
| Include files | `meta.html`, `header.html`, `sidebarheader.html`, `sidebarfooter.html`, `pageheader.html`, `pagefooter.html`, `footer.html` in `conf/` |

Every option is described in the Configuration Manager. Options without a counterpart in bootstrap3:

| Option | Meaning |
|---|---|
| `defaultTheme`, `themeSwitcher` | default theme (auto, light, dark) and the switcher in the top bar |
| `offcanvasShowNavbar` | top bar links above the sidebar in the phone menu |
| `iconSubset` | small icon file; the full Bootstrap Icons set is loaded only on pages that need it |
| `prefetchLinks` | pages are fetched when the pointer rests on a link (Chrome, Edge, Opera) |
| `backToTop` | "Back to top" button |
| `customHeadCode`, `customFooterCode`, `customBodyEndCode` | custom HTML, e.g. analytics or footer links |
| `footerLinkSeparator`, `customCodeSkipForAdmin` | separator of links in `customFooterCode`; no custom code for administrators |

## Moving from bootstrap3

- Settings are stored per template, so enter them again (or copy the `$conf['tpl']['bootstrap3']` lines in
  `conf/local.php` to `$conf['tpl']['bootstrap5']`; unknown options are ignored).
- Not included: Bootswatch themes, landing pages, cookie banner, Google Analytics, social sharing buttons.
  Use the custom code options where needed.
- Bootstrap 3 classes in your own HTML have to be changed to Bootstrap 5.
- The bootswrapper plugin outputs Bootstrap 3 HTML. Replace it with bs5wrapper, which understands the same tags.

## External requests

The template itself loads nothing from other servers. Two options, both off by default, use external services:
`useAvatar` (Gravatar or Libravatar) and `notifyExtensionsUpdate` (asks dokuwiki.org, only for administrators).

## License and credits

GPL 2, see `LICENSE`. Authors: `AUTHORS.md`. Licenses of the bundled libraries and fonts: `assets/README.md`.
