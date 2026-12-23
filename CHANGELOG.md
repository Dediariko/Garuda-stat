# Changelog

All notable changes to the GARUDA /stat theme are recorded here. The version in `style.css`, the GitHub release tag, and the theme page at [themes.garuda.website](https://themes.garuda.website/themes/garuda-stat/) are kept in sync. Live demo: [stat.garuda.website](https://stat.garuda.website/), by [Garuda Website](https://garuda.website/).

## 1.0.57 — 2026-12-23

- Mobile tables fit proportionally: 3-4 column tables use the full phone width with percentage column proportions instead of a minimum width that cut off the right columns; long words wrap cleanly, no horizontal swipe needed.
- Back-to-top button: fixed bottom-right, appears after scrolling, smooth scroll (respects prefers-reduced-motion), bilingual aria-label.
- Citation wording sweep: imperative "Cite this figure" / "Kutip angka ini" becomes "Ready-to-paste citation" / "Kutipan siap tempel", embed box becomes "Data ready to embed" / "Data siap disematkan", footer "Cited & Embedded" / "Dikutip & Disematkan" — important data worth citing, never an order.

## 1.0.56 — 2026-12-23

- Top 10 archives (EN /top-10/, ID /10-teratas/) show the first 10 rankings; the rest sit behind a no-JS "Read more" / "Baca selengkapnya" details toggle, links still present in the HTML for crawlers. Homepage Top 10 section unchanged.

## 1.0.55 — 2026-12-23

- Standard Garuda favicon bundled in theme assets (the exact same favicon-teal-32/192 and apple-touch-icon-teal files as Garuda Themes) and printed in wp_head; stays silent when a Site Icon is set in the dashboard so icons never double.

## 1.0.54 — 2026-12-23

- Dedicated Google News sitemap at /news-sitemap.xml: automatically lists News published in the last 48 hours only (news namespace, publication name/language, publication date, title), registered in robots.txt next to the main sitemap.

## 1.0.53 — 2026-12-23

- SEO foundation audit fixes: force HTTPS, legacy /id/news/, /id/statistics/ and /en/ redirects, self-referencing hreflang for unpaired Indonesian pages, statistics/News archives list every post (no hidden pagination orphans), complete Indonesian statistics index on /statistik/.

## 1.0.52 — 2026-12-22

- Long hero titles scale down proportionally so the desktop hero stays within one screen.

## 1.0.51 — 2026-12-22

- Desktop hero full one screen (owner-approved mockup): featured image fills the screen with a dark left gradient, title/description/figure left-aligned and proportional, teal rule with scroll cue. Article column narrowed to 720px on desktop; mobile hero unchanged.

## 1.0.50 — 2026-12-22

- Desktop fixes: Indonesian News archive at clean /berita/ URL with legacy links normalised, solid sticky header, narrow # table column, Y-axis labels on cluster explorer charts, single reference numbering, News title before hero image.

## 1.0.49 — 2026-12-22

- Mobile tables: 3–4 column tables now scroll left–right inside a proportional minimum-width wrapper instead of breaking words mid-syllable; 5–6 column and Top 10 tables keep their stacked mobile layout.

## 1.0.48 — 2026-12-21

First public release on GitHub.

- Footer rebuilt as a dark multi-column ecosystem footer: Explore, Ecosystem (Garuda Website, Garuda Blog, Garuda Themes, Garuda /stat), company, and legal groups, two columns on mobile, locked credit to Garuda Website.
- Mobile menu rules scoped to the header so they no longer inflate footer navigation.
- Automatic cache purge when the theme version changes.

## 1.0.46 — 2026-12-21

- Per-page share thumbnail (`og:image` / `twitter:image`, 1200×630) with dimensions and alt text; featured image unchanged.

## 1.0.45 — 2026-12-21

- Explorer detail lines render as separate paragraphs with consistent spacing, in the initial render and on chart interaction.
- Dotted teal link underline restored as the house mark.

## 1.0.42 — 2026-12-21

- Mobile stacked table cells carry their column label beside every value.

## 1.0.41 — 2026-12-21

- Embed widget display matched to the page design: dotted navy, logo, grouped metric titles, rotating accent ranking rows, two-link backlink attribution.

## 1.0.40 — 2026-12-21

- Hero toolbar removed from statistics, edition, pillar, and Top 10 heroes; embed remains on chart, table, and explorer.

## 1.0.39 — 2026-12-21

- About, Contact, and legal pages EN + ID with AboutPage / ContactPage / WebPage schema and footer navigation per language.

## 1.0.38 — 2026-12-21

- Embed priority: visible Embed / Sematkan button on chart, table, and explorer, with size and theme choices, live preview, and one-click copy.
- SEO and Core Web Vitals audit fixes: locked footer credit, full-page anonymous cache with purge on save, complete hreflang, Open Graph, and schema.

## 1.0.29 — 2026-12-21

- Annual edition cards and same-metric year-comparison chart rendered from the edition dataset; archive editions with PDF.

## 1.0.25 — 2026-12-21

- Full system audit fixes: homepage automation, language-pair switcher, numbered References, link chain, embed attribution.

## 1.0.22 — 2026-12-21

- Top 10 dataset system: same-metric ranking, numbers link to clusters, clusters link back.

## 1.0.21 — 2026-12-21

- Numbered References with hanging indent in News, statistics, and pillars, EN + ID.

## 1.0.19 — 2026-12-21

- Ten statistics clusters EN + ID, automatic homepage sections, PDF editions, two-way number links.

## 1.0.16 — 2026-12-21

- Explorer and table controls: Info, Menu, CSV download, cite, copy link, and embed with title-to-article and by-GARUDA-/stat-to-homepage attribution.

## 1.0.15 — 2026-12-21

- Top 10 homepage section, archives, and menu; mobile pillar table.

## 1.0.12 — 2026-12-21

- Compact metrics, official reference links, automatic schema, dashboard meta boxes, block patterns, bilingual pair fields.
