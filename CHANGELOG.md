# Changelog

All notable changes to the GARUDA /stat theme are recorded here. The version in `style.css`, the GitHub release tag, and the theme page at [themes.garuda.website](https://themes.garuda.website/themes/garuda-stat/) are kept in sync. Live demo: [stat.garuda.website](https://stat.garuda.website/), by [Garuda Website](https://garuda.website/).

## 1.0.106 — 2027-01-02

- Blok redirect jalur lama dipulihkan ke tema: awalan bahasa lama `/en/` dan `/id/` pada News dan statistik diarahkan 301 satu lompat ke jalur finalnya, jalur gambar schema lama dan `/wp-sitemap-archives-1.xml` diarahkan ke berkas yang hidup, dan arsip edisi terjadwal memakai 302 ke halaman induknya selama belum terbit. Sinkronisasi ini juga membawa perubahan live 1.0.103–1.0.105 ke repo: halaman penulis dengan tautan footer dan schema Person, `og:locale` dan `inLanguage` mengikuti bahasa halaman, Google Analytics dimuat tertunda di tingkat tema, dan hero tidak lagi setinggi viewport penuh.

## 1.0.102 — 2027-01-02

- IndexNow bawaan tema: kunci memakai opsi Yoast `index_now_key` bila ada (dibuat dan disimpan di sana bila kosong), berkas kunci fisik di root dibuat otomatis dengan fallback dinamis, dan News, statistik, serta page yang terbit atau berubah di-ping ke api.indexnow.org. Ping hanya bila hash judul+isi+excerpt berubah, jeda minimal 5 menit per pos, revisi dan autosave dilewati; hasil ping dicatat di postmeta.

## 1.0.101 — 2027-01-02

- Breadcrumb tampil News memakai `yoast_breadcrumb()` bila Yoast aktif, dengan tautan ID dilokalkan (Beranda/berita); statistik, pilar, dan Top 10 tetap tanpa breadcrumb tampil. Fitur Yoast dimaksimalkan di sisi konfigurasi: sitemap XML, schema, Open Graph/Twitter, cornerstone, internal linking, dan llms.txt.

## 1.0.100 — 2027-01-02

- Guard NewsArticle Yoast dipindah ke blok schema yang benar; preload hero News kembali jalan dan NewsArticle tidak ganda.

## 1.0.99 — 2027-01-02

- CPT statistik dan news mendukung author dan terdaftar di filter schema Article Yoast, agar Article/NewsArticle Yoast keluar valid.

## 1.0.98 — 2027-01-02

- BreadcrumbList News tidak lagi dikeluarkan tema bila Yoast aktif, mencegah schema breadcrumb ganda.

## 1.0.97 — 2027-01-02

- Yoast SEO sebagai fondasi standar: bila Yoast aktif, canonical, meta description, Open Graph/Twitter, schema dasar (WebSite/Organization/WebPage/Article/NewsArticle), dan sitemap.xml milik Yoast. Tema hanya mengeluarkan hreflang EN/ID, FAQ, ItemList, Dataset, breadcrumb News, dan news-sitemap, tanpa duplikat.

## 1.0.96 — 2027-01-02

- The main sitemap now lives at the standard `/sitemap.xml` path, served directly with HTTP 200 by the theme instead of redirecting to `/wp-sitemap.xml`. The index lists the same child sitemaps (pages, statistics, News, CPT archives) with a `lastmod` per child from the most recently modified post, `robots.txt` points to `/sitemap.xml`, and `/wp-sitemap.xml` stays alive.

## 1.0.95 — 2027-01-02

- The homepage Organization schema now always carries the GARUDA /stat 192px icon as its `logo` ImageObject (`/assets/favicon-teal-192.png`, width and height 192), and the WebSite `publisher` reference resolves to that same Organization on the English and Indonesian homepages. The same publisher logo is used consistently by article, page, archive, and Dataset schema instead of depending on an empty WordPress site-icon setting.

## 1.0.94 — 2027-01-01

- The favicon now follows the Garuda Themes pattern that already shows in search results: the same teal icon files are installed by the theme to the clean root path `/assets/` and declared with relative hrefs (`/assets/favicon-teal-32.png`, `/assets/favicon-teal-192.png`, `/assets/apple-touch-icon-teal.png`) instead of absolute `wp-content/themes/.../assets/` URLs. The root `favicon.ico` stays.

## 1.0.93 — 2026-12-31

- The embed attribution is the locked two-link form again: the full article title links back to its statistics page and “by GARUDA /stat” links home, both inside the widget and in the pilot page's copied credit line. The source line stays removed, the explorer kicker stays a single label, and the copied code still fits the iframe height to the widget so no empty space remains.

## 1.0.92 — 2026-12-31

- The embed widget carries no source line ("Sumber: StatCounter · …") and instead ends with one small visible GARUDA /stat link home. The copied embed code now fits its height to the widget: the widget posts its real height to the host page and a tiny guarded listener in the copied code sets the iframe height, so no empty space is left below the chart.

## 1.0.91 — 2026-12-31

- The explorer embed kicker is a single label. When the explorer eyebrow and title repeat their first word ("Penjelajah data · Penjelajah pangsa pencarian"), only the title shows.

## 1.0.90 — 2026-12-31

- The embed widget no longer carries an attribution line inside the iframe. The chart, figures, and linked full hero title stay; the small credit line outside the iframe in the copied code (pilot page) is unchanged, since that is the external embedder's backlink path.

## 1.0.89 — 2026-12-31

- Embed copy code is LiteSpeed-safe on every page: the copied iframe now carries `data-no-lazy="1"`, so a host site's lazy loader cannot blank its `src`. As a pilot, the Instagram statistics page also appends a small credit line below the iframe in the copied code, linking the page title back to the source page; the slug list is gated by the `gstat_embed_credit_slugs` filter while the pilot is measured.

## 1.0.86 — 2026-12-31

- Breadcrumb is News-only. Statistics, pillar, and Top 10 heroes no longer carry a breadcrumb above the brand line; the fine Beranda/Home — News — short-title trail stays on News articles, and the BreadcrumbList schema is emitted only where that visible trail exists.

## 1.0.85 — 2026-12-31

- Breadcrumb replaces the section label above the title. News and statistics pages no longer show a bare NEWS/STATISTIK tag (and News drops its separate back link); instead a fine breadcrumb — Beranda/Home, then News or Statistik/Statistics, then a short page title — sits above the heading, with dotted-underline links and phone-proportional sizing. Statistics heroes carry the breadcrumb above the brand line. The visible trail and the BreadcrumbList schema now share one source (`gstat_breadcrumb_crumbs()`), so the schema names and URLs always match what the reader sees.

## 1.0.84 — 2026-12-31

- Edition archive cards only appear once the archive itself is published. A live statistics page no longer links to its current-year archive edition before that archive is released the following year, and body links to scheduled archives are unlinked until publication; edition PDFs without an archive page are limited to previous years. The card and its PDF appear automatically once the archive goes live.

## 1.0.83 — 2026-12-30

- Table headers align left with their cell content. The last column header was right-aligned by an old rule while its text cells were left-aligned, so "BASIS DAN PERIODE" floated at the right edge above left-aligned basis text. All table headers are now left-aligned with the same padding as their cells. The same release guarantees three-column key-figures tables (Indikator / Angka / Basis) fit the phone screen: measured at 390px the table is 350px wide with columns 133.5 / 82 / 133.5px, after the public stylesheet had been served as an intermediate 1.0.82 from the edge cache and the table still swiped at 560px, pushing the indicator column off-screen.

## 1.0.82 — 2026-12-30

- Numeric columns stay narrow on phones. Headers like Tahun/Angka/Nilai/Persen/Perubahan and bare year headers (2022-2026) are marked `gstat-narrow-N` by the table filter and capped at 82px on phones, so a key-figures table (Indikator resmi / Angka / Basis dan periode) no longer gives its percent column 34% of a 560px swipe width while cutting the basis column off at the right edge. Three-column tables with a numeric column, four-column tables with two or more, and year-plus-values tables now fit the phone screen without swiping; the metric name and basis columns get the freed space.

## 1.0.81 — 2026-12-30

- Space after article tables is one scale again. The swipe wrapper `.gstat-tscroll` could stack three deep when stored content already carried a wrapper from an earlier render and the `the_content` filter wrapped it again, each layer adding 30px bottom margin plus 8px padding, on top of the 34px bottom margin of `figure.wp-block-table` — over 100px of empty space before the next paragraph. The filter is now idempotent (old wrappers are stripped before wrapping once, duplicate table classes are de-duplicated), table figures carry no margin of their own, and the distance from a table to the following paragraph is 18px, the same as paragraph spacing, with the swipe scrollbar inside that distance.

## 1.0.80 — 2026-12-30

- Rank columns stay narrow on phones. Rank detection in the `the_content` table filter no longer requires a `#` header: headers like "Peringkat 2025" / "Rank" / "Nomor", or a first column whose cells are all 1-3 digit numbers, now get the `gstat-hash-first` treatment. Before this, a 5-column province table gave its one-digit rank column 26% of an 840px swipe width (about 218px of empty space) and cut the province names off at the right edge. Rank columns are now 64px at every column count, the name column gets the largest share, 3-column rank+name+value tables fit the phone screen without swiping, and 4-5 column rank tables swipe minimally with names fully readable on the first screen.

## 1.0.79 — 2026-12-29

- Chapter lists ("01 Title — note", anchor links) now render as proper numbering: the number sits in its own left-aligned column outside the link, the chapter title stays a dotted-underline link, and the note plus wrapped lines align in the text column (grid, 38px number column, 34px on phones). A theme `the_content` filter transforms the manual chapter lists site-wide, so every statistics/pillar page with the pattern is aligned without content edits. The obsolete dequeue block for the deleted sticky-header mu-plugin is removed.

## 1.0.78 — 2026-12-29

- Locked site identity: the Indonesian tagline is now "Statistik Digital Indonesia & Dunia" and the English homepage title reads "GARUDA /stat – Digital Statistics: Indonesia & the World" via a `document_title_parts` filter, so the English homepage no longer inherits the Indonesian Settings tagline. The homepage WebSite schema gains a per-language `alternateName` with the same identity phrase. Homepage titles, meta descriptions, OG/Twitter, and the About identity sentences were updated to match in content.

## 1.0.77 — 2026-12-28

- Page resources that failed to load in Search Console are fixed at theme level. The hero image only displays on desktop (861px and up) but was downloaded with `fetchpriority="high"` on phones too, where it is `display:none`; it is now a `<picture>` whose source only matches desktop, with a matching media-limited preload, so mobile rendering no longer requests an image it never shows (News heroes, which display at every width, preload unconditionally). HTML responses now carry `Cache-Control: ... no-transform` on every path (fresh render, page-cache hit, early-cache drop-in, embed), which stops Cloudflare injecting its Web Analytics beacon script (`static.cloudflareinsights.com/beacon.min.js`) into the HTML at the edge; that third-party script was the other failed resource. Cache lifetimes are unchanged; Cloudflare RUM data collection stops as a consequence. A theme version change now also purges the page cache once so new markup and headers apply immediately.

## 1.0.76 — 2026-12-28

- Proportional spacing: one spacing scale for the key-figures table head, the CSV/citation block and the data explorer. The CSV note is no longer overridden by article paragraph styles (16px, zero top margin) that pressed it against the buttons; it now sits 14px below them at 13px. Table title sits 16px below the Embed tools on phones, subtitle 8px below the title and wraps in full instead of truncating with an ellipsis.

## 1.0.75 — 2026-12-28

- Edition PDF canonical: comprehensive edition PDFs contain the same content as their article, so Google indexed them as duplicates (PDF label in search results). Without any SEO plugin, the theme now intercepts PDF requests under uploads, finds the owning article from the edition meta (`_gstat_pdf_editions` / `_gstat_pdf_url` — the online archive edition page when present), and serves the unchanged file at the unchanged URL with a `Link: <article>; rel="canonical"` header, so duplicate signals consolidate to the HTML article. Range requests, HEAD, ETag/304 and inline display keep working; the PDF cache lifetime is moderated to one day so the canonical header can be refreshed.

## 1.0.74 — 2026-12-27

- Homepage statistics count animation is now fast: the orange number (e.g. 122 statistics pages) counts up with a requestAnimationFrame ease-out over about 900ms total instead of 90ms per number (about 11 seconds for 122). The final number is unchanged, `prefers-reduced-motion` shows it immediately, and the progress value is clamped so the count never flashes below zero. Version bumped twice the same day because the first 1.0.73 build was cached at the edge before the clamp fix, so 1.0.74 is the first fully verified release of this change; article hero count-ups (1800ms) are unchanged.

## 1.0.72 — 2026-12-27

- Wide tables on phones now scroll sideways at proportional widths instead of being forced to fit the screen: 3-column tables get a 560px minimum, 4-column 680px, 5-column 840px, 6-column ranking 900px and wide 6+ column tables 960px+ inside a touch-scroll wrapper with a thin scrollbar, so columns never narrow until words break letter by letter. This supersedes the fit-to-screen percentages and the stacked labelled blocks for 5–6 column tables; the page itself never scrolls sideways. Two-column tables, the #/statistic/value key-figures table and Top 10 cards still fit the screen because they never broke.

## 1.0.71 — 2026-12-27

- News sitemap discovery: `/news-sitemap.xml` is now listed in `robots.txt` only while it actually contains News from the last 48 hours (the same window the endpoint serves); while empty it stays unlisted so Search Console does not raise an empty-sitemap warning, and the endpoint itself remains available. Previously it was never listed, even when populated.
- Favicon declaration now matches Garuda Themes exactly: `type="image/png"` on the 32/192 icon links and `sizes="180x180"` on the apple-touch icon. Icon URLs and files unchanged (stable URL for Google).

## 1.0.70 — 2026-12-26

- Homepage Top 10 list now shows only the first 10 rows, with the rest behind a "Read more / Baca selengkapnya" toggle — the same `<details>` pattern (no JavaScript, links stay in the HTML for crawlers) the Top 10 archive already used. The `[gstat_top10]` shortcode default limit is now 10; `limit="0"` still shows every row where that is wanted.

## 1.0.69 — 2026-12-26

- Accessibility (PageSpeed desktop): the header menu now renders a valid `<ul><li>` list instead of orphan `<li>` items (the `items_wrap` no longer strips the `<ul>`; existing `display:contents` keeps the one-line menu look identical).
- Contrast: the palette purple accent `#8B5CF6` (4.47:1 on the dark background, below the 4.5:1 text threshold for table values) is lightened to `#A78BFA` (6.96:1) in the theme and swept through stored table accents and homepage card accent meta (78 posts, dates unchanged). The desktop hero gradient is darkened so text over the featured image stays readable, and the scroll cue arrow no longer fades to 55% opacity.

## 1.0.68 — 2026-12-26

- Footer credit link ("Garuda Website" in the © bar) now carries the signature dotted underline, so it is distinguishable inside the footer text by more than colour alone (PageSpeed/Lighthouse link-in-text-block). Hover and keyboard focus turn it orange. Credit text, destination, and locked footer unchanged.

## 1.0.67 — 2026-12-26

- Top 10 backlink paragraph on statistics pages now splits into several paragraphs when the ranking titles are long, so every paragraph stays within the ≤35-word standard (nine pages were at 36–52 words). Links and meaning unchanged.
- Homepage statistics count (`[gstat_stats_count]`) now counts living statistics pages correctly: edition archives are excluded, a living page whose edition meta points to itself still counts, and the annual umbrella (Digital Indonesia YYYY) stays a separate type. The homepage showed 120 while 122 living statistics pages were published.

## 1.0.66 — 2026-12-26

- Dataset CSV note wording shortened to the ≤35-word paragraph standard: the English key-figures note goes from 37 to 30 words and the English ranking note from 41 to 34 words (counting the dash as a token); Indonesian notes already fit (31 and 34 words) and are unchanged. Meaning kept: source and figure type or date named per row, Garuda /stat compilation CC BY 4.0 with attribution to the page, figures remain their sources' own. Edition-archive banner and note already fit the standard and are unchanged.

## 1.0.65 — 2026-12-26

- CSV download + copy citation for Top 10 and pillar pages: the ranking shortcode now carries a dataset insertion point after all metric groups, `_gstat_dataset_csv` is registered for pages, and the block plus Dataset schema render for ranking pages with ranking wording (one ranking, one metric; CC BY 4.0 compilation, figures remain their sources' own). Statistics pages unchanged.
- Share button on statistics, News, Top 10, and pillar articles: after the title/meta (inside the hero, under the caption) and at the end of the article. Fine-line minimal style with the dotted teal underline, Web Share API where available, copy-canonical-link fallback with a small status message, lightweight inline footer script, no animation.

## 1.0.64 — 2026-12-26

- News image spacing: the News hero image no longer touches the lead above or the body text below (hero margins 26px/34px, 22px/30px on phones); body figures get 34px margins (28px on phones) with a muted 13px caption set 10px under the image, aligned with the text column.

## 1.0.63 — 2026-12-26

- Wide-table mobile grid correction: the third value column of `gstat-wide` tables no longer collapses to a narrow strip on phones (grid-template-areas fix on top of 1.0.62).

## 1.0.62 — 2026-12-26

- Wide non-ranking tables (6+ columns without a `#` rank column, e.g. sector-by-year tables) get a `gstat-wide` class: first column 30% on desktop; on phones each row becomes a block with the name full-width and values labelled by column name in two columns — words no longer break letter by letter. Ranking tables and proportional 3–4 column tables unchanged.

## 1.0.61 — 2026-12-26

- Online edition archive: an explicit "Online archive / Arsip online" link sits right beside the "PDF edition / Edisi PDF" link at the foot of the edition card; the archive note names the online archive page plus the comprehensive PDF.
- Media mime allowance for comprehensive edition PDFs and dataset CSVs (`upload_mimes` + `wp_check_filetype_and_ext`).
- Dashboard dataset-edition field help aligned: page = online archive page URL, comprehensive PDF like the article itself.

## 1.0.60 — 2026-12-26

- CSV download + copy citation: a "Download CSV · Copy citation" / "Unduh CSV · Salin sitasi" block under the key-figures table, shown only when the `_gstat_dataset_csv` dashboard/REST meta holds the CSV URL. The CSV is generated from the page's own key-figures table (metric, value, unit, date, source, type, source_url); the GARUDA /stat compilation is licensed CC BY 4.0 with attribution to the page, underlying figures remain their sources' own.
- Dataset + DataDownload (`text/csv`) schema with the CC BY 4.0 licence from the same meta; the older citation button before References no longer doubles on dataset pages.

## 1.0.58–1.0.59 — 2026-12-25

No per-version work report survives for these two releases; the entries below are written from the file diff between 1.0.57 and the verified 1.0.59 backup, without inventing a split between them.

- Homepage schema guard: the article-schema hook skips the front page and the Indonesian homepage (`id`), whose WebSite + Organization schema belongs to the base schema hook — no duplicate schema on homepages.
- The News sitemap is no longer registered in robots.txt while it is empty (no News younger than 48 hours); the `/news-sitemap.xml` endpoint itself stays.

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
