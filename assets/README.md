# Libraries and fonts of the bootstrap5 template

Local copies, no CDN.

| Folder | Package | Version | Files | License |
|---|---|---|---|---|
| `bootstrap/` | `bootstrap` | 5.3.9 | `bootstrap.min.css`, `bootstrap.bundle.min.js` (with Popper) | MIT (`LICENSE`) |
| `bootstrap-icons/` | `bootstrap-icons` | 1.13.2 | `bootstrap-icons.min.css`, `fonts/bootstrap-icons.woff2` | MIT (`LICENSE`) |
| `fonts/geist/` | `@fontsource-variable/geist` | 5.3.1 | `latin` and `latin-ext`, normal and italic | OFL 1.1 (`OFL.txt`) |
| `fonts/plus-jakarta-sans/` | `@fontsource-variable/plus-jakarta-sans` | 5.3.1 | `latin` and `latin-ext` | OFL 1.1 (`OFL.txt`) |
| `fonts/geist-mono/` | `@fontsource-variable/geist-mono` | 5.3.1 | `latin` and `latin-ext` | OFL 1.1 (`OFL.txt`) |

The source maps of Bootstrap are not included.

## Generated files

Created from the files above with fontTools:

- `fonts/*/*-pl-wght-*.woff2`: the 18 Polish letters cut out of `latin-ext`, so that Polish pages do not download the
  whole file,
- `bootstrap-icons/bootstrap-icons-subset.min.css`, `bootstrap-icons-subset.json` and
  `fonts/bootstrap-icons-subset.woff2`: icons used by the template and the bs5wrapper plugin. An icon used by the
  template code must be in the subset. Pages with other icons get the full set (`Template::iconStylesheet()`);
  the `iconSubset` option turns the subset off.

## Updating

After replacing the files change `BOOTSTRAP_VERSION` and `ICONS_VERSION` in `Template.php` (the `?v=` parameter
refreshes browser caches) and this table.
