# GARUDA /stat

**A free WordPress statistics theme.** Living statistics pages, dated News reports, and Top 10 rankings in one system — publish a number once, with its source and date, and the homepage, cards, rankings, schema, and archives follow by themselves.

**Current version:** 1.0.70 · **Live demo:** [stat.garuda.website](https://stat.garuda.website/) · **By:** [Garuda Website](https://garuda.website/) · **Theme page:** [themes.garuda.website/themes/garuda-stat](https://themes.garuda.website/themes/garuda-stat/) · **Download:** [Releases](https://github.com/Dediariko/garuda-stat/releases)

![GARUDA /stat — WordPress statistics theme, live demo](https://themes.garuda.website/assets/garuda-stat-og-20261221.webp)

## Why this theme exists

Most statistics sites are piles of static articles. A figure is published, then copied into a homepage, a ranking table, a chart, and a PDF — and every copy drifts out of date on its own schedule.

GARUDA /stat treats a number as a record, not a sentence. Each figure lives in structured fields on an ordinary WordPress post. The theme renders that record everywhere it belongs: the hero of its statistics page, the homepage cards, the Top 10 table, the embed other sites paste into their articles, and the archived PDF edition. Update the record once and every surface agrees.

The design follows the data: dark navy, generous whitespace, hairline dividers, no capsules and no heavy boxes. Tables carry a rotating six-colour left accent. Links wear a dotted teal underline — the house mark. Everything is readable on a phone first, because that is where statistics get checked.

## The system

Three post types, one flow:

### News — where numbers are captured

A News post is a dated, investigative report: what changed, who published the figure, what the metric actually measures, and how it compares with competing numbers. Quotes and figures in the body link contextually to their original source. News can be backdated to the day the figure was announced, so the archive reads as history, not as a publishing log.

### Statistics — where numbers live

A Statistics page is the living home of one topic: hero figure, key-numbers table, data explorer, demographics and behaviour sections, FAQ, methodology note, and numbered References. When a newer figure arrives, the page updates and the previous year becomes a static archive edition with its own canonical URL and PDF — past editions are not duplicates; people still search by year, and old citations still land on the figure they cited.

### Top 10 — where numbers are ranked

Rankings only ever compare the same metric. Ad reach is never silently ranked against monthly users; different metrics sit in separately labelled groups. Numbers in the table link directly from the number itself to the cluster page that explains it, and cluster pages link back to every ranking that contains them.

### The link chain

Source mentions in pillar, cluster, and Top 10 bodies link internally to the News report that captured the figure. The News report links out to the original source. Readers get one hop to the evidence; the site keeps its authority at home.

## Features

- **Ordinary WordPress postings.** Statistics, News, pillars, and Top 10 pages are regular editor posts rendered by theme templates. No pasted HTML, no inline styles, no page-builder lock-in. Anyone who can write a post can publish a statistic.
- **Structured hero data.** Big number, unit, metric label, source, and date come from labelled dashboard fields with help text and examples — never from hand-written markup.
- **Automatic homepage.** Statistics cards, Number of the day, Recent news, Rising/falling, Top 10 rows, "What companies don't publish", and the hero statistics count all query published posts. Mark a post in the dashboard, set its order, and it appears; draft it and it disappears.
- **Bilingual without a plugin.** English and Indonesian are native: language and pair fields in the dashboard drive separate homepages, archives, number formatting, hreflang, and schema. The language switcher always lands on the paired article — never the other-language homepage — and if no pair exists, the other-language option does not appear at all.
- **Embeds that bring links home.** Every chart, table, and explorer carries a visible **Embed / Sematkan** button. The widget looks like the page it came from — same navy, same accents, same typography — with width, height, and theme choices and a live preview. Inside every embed, the article title links to the article and "by GARUDA /stat" links to the homepage. Free to cite, free to embed, and the attribution travels with the data.
- **PDF editions and online archive.** Each statistics and Top 10 page can carry dated editions, listed as mini cards at the top of the living page with year-over-year change calculated by the theme. Every edition links both ways out: an online archive page that stays indexable with its own canonical, and a comprehensive PDF of the full article. Inside the PDF, the title links back to the article and "by Garuda Website" links to the root homepage.
- **Annual archive editions.** Past years are full indexable pages with their own canonical, linked from edition cards on the living page, with a same-metric year-comparison chart rendered from the edition dataset.
- **Schema, handled by the system.** NewsArticle for News; Article plus FAQPage for statistics; Article plus ItemList for pillars and Top 10; WebSite plus Organization on the homepage; AboutPage, ContactPage, and WebPage for company and legal pages. Authors never write JSON.
- **SEO meta from post data.** Meta description, canonical, hreflang with x-default, Open Graph, and Twitter cards are generated from the post and its language pair. Share thumbnails are extreme close-up object images, 1200×630, set per page.
- **Dashboard that teaches.** Meta boxes with clear labels, examples, admin columns, language filters, a dashboard widget, dark editor styling, and block patterns for the key-numbers table, FAQ, methodology, References, and a complete statistics-page framework.
- **Mobile tables that explain themselves.** 3–4 column tables fit the phone proportionally; wide 6+ column non-ranking tables stack each row with the name full-width and values labelled by column name; ranking tables keep their rank grid. No horizontal scroll, no words broken letter by letter.
- **Numbered References** with hanging indent, linked to the official source pages.
- **CSV download + copy citation.** Under the key-figures table, a "Download CSV · Copy citation" block (dashboard meta per page) hands researchers the table as CSV — source and figure type named on every row — plus a ready-to-paste citation. The compilation is CC BY 4.0 with attribution to the page; Dataset schema points at the same file. A "Ready-to-paste citation" button also sits before the References. Top 10 and pillar pages carry the same block after their ranking tables — one ranking, one metric, source named on every row.
- **Share button, top and bottom.** Statistics, News, Top 10, and pillar articles carry a fine-line Share / Bagikan button after the title/meta and at the end of the article: Web Share API where available, copy-canonical-link fallback with a small status message, no animation.
- **Light and fast.** The whole theme is about 300 KB. Full-page anonymous cache with purge on save is built in. Measured in Chromium, mobile LCP 636–1,132 ms, CLS ≈ 0, INP 32–120 ms across homepage, statistics, News, and Top 10 — inside Core Web Vitals thresholds, including throttled Slow 4G.
- **Images that breathe.** News hero and body figures carry deliberate space above and below, captions muted and aligned with the text column — nothing touches the text.
- **Locked footer credit.** "© year GARUDA /stat by Garuda Website" is rendered by the theme and links to [garuda.website](https://garuda.website/). There is no setting to remove it.

## Shortcodes

| Shortcode | Renders |
|---|---|
| `[gstat_cards]` | Homepage statistics cards for the current language |
| `[gstat_top10]` | Top 10 rows marked for the homepage |
| `[gstat_number_of_day]` | Number of the day from the marked News post |
| `[gstat_recent_news]` | Latest News in the current language |
| `[gstat_rising_falling]` | Rising / falling figures from marked News |
| `[gstat_unpublished]` | "What companies don't publish" rows |
| `[gstat_stats_count]` | Count of published statistics pages |
| `[gstat_explorer]` | Data explorer with Info · Embed · Menu controls |
| `[gstat_top10_table]` | Ranked table from the page dataset |
| `[gstat_checklist]` | Fine-line interactive checklist |

## Installation

1. Download `garuda-stat-<version>.zip` from the [Releases](https://github.com/Dediariko/garuda-stat/releases) page.
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose the zip, install, and activate.
3. Set **Settings → General**: site title and tagline describe what the site is (for example, title `GARUDA /stat`, tagline `Statistics Website & Data Statistics`) — Google reads this to learn the site's topic.
4. Create Statistics and News posts from the dashboard menus. Fill the hero fields, mark homepage visibility, and publish. The homepage sections, schema, and meta follow automatically.

Requirements: WordPress 6.x or later, PHP 7.4 or later. No plugins required — bilingual handling, schema, cache, and embeds are theme-native.

## Customisation

**Appearance → Customize → Garuda /stat** controls the brand text in the logo, the small hero brand (`DATA /report` by default), its accent suffix, the cite button and citation name, the explorer controls, and the accent colour. Everything else — layout, tables, typography — is the house design and stays consistent across every page type, in both languages, on desktop and phone.

Content rules the theme assumes (the writing standard, not settings): verdict number first, short varied paragraphs, metric definitions stated beside figures, sources quoted in the body, and no narration of the editorial process. Audience pages show numbers and their meaning.

## Repository layout

```
style.css            Theme header and all front-end CSS
functions.php        Post types, shortcodes, homepage automation, embeds, cache
header.php           Transparent sticky header, two-line mobile menu
footer.php           Ecosystem footer with locked Garuda Website credit
front-page.php       Homepage (EN / ID)
page-home.php        Homepage template
page-pilar.php       Pillar template
page-top10.php       Top 10 template
single-statistik.php Statistics page
single-news.php      News report
archive.php         Archives
index.php            Fallback
editor-style.css     Dark editor styling
assets/              Front-end JavaScript (explorer, embed panel)
inc/                 Admin meta boxes, schema, advanced cache
screenshot.jpg       Theme screenshot
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md). Every change to the live theme is pushed here and released with a versioned zip; the version in `style.css`, the release tag, and [themes.garuda.website](https://themes.garuda.website/themes/garuda-stat/) are kept in sync.

## Licence

GNU General Public License v2 or later — see [LICENSE](LICENSE). The footer credit to Garuda Website is part of the theme and remains in place when the theme is used.

---

## Bahasa Indonesia

**GARUDA /stat adalah tema WordPress gratis untuk situs statistik.** Halaman statistik yang hidup, laporan News bertanggal, dan peringkat Top 10 dalam satu sistem — terbitkan angka sekali, lengkap dengan sumber dan tanggalnya, lalu homepage, kartu, peringkat, schema, dan arsip mengikuti sendiri.

Versi saat ini: 1.0.70 · Demo langsung: [stat.garuda.website](https://stat.garuda.website/) · Halaman tema: [themes.garuda.website/themes/garuda-stat](https://themes.garuda.website/themes/garuda-stat/)

Sistemnya tiga jenis posting, satu aliran. **News** menangkap angka: laporan investigasi bertanggal, kutipan dan angka di badan artikel menaut kontekstual ke sumber aslinya, tanggal bisa dimundurkan ke hari angka diumumkan. **Statistik** adalah rumah hidup angka itu: hero, tabel angka kunci, penjelajah data, demografi dan perilaku, FAQ, metodologi, Referensi bernomor; tahun lalu menjadi halaman arsip statis ber-canonical sendiri plus PDF, bukan duplikat. **Top 10** memeringkat hanya metrik yang sama — jangkauan iklan tidak pernah dicampur diam-diam dengan pengguna bulanan — dan angka di tabel menaut langsung dari angkanya ke halaman cluster.

Fitur utamanya: posting WordPress biasa tanpa HTML tempelan; data hero terstruktur dari kolom dashboard berlabel jelas; homepage otomatis (kartu statistik, Number of the day, Recent news, Naik/turun, baris Top 10, hitungan statistik); bilingual Inggris–Indonesia tanpa plugin, pengalih bahasa selalu ke artikel pasangannya dan hilang bila pasangan tidak ada; tombol **Sematkan** yang tampil di grafik, tabel, dan penjelajah, dengan widget yang tampilannya sama seperti halamannya dan atribusi dua tautan pulang — judul ke artikel, "by GARUDA /stat" ke homepage; edisi PDF komprehensif + halaman arsip online ber-canonical sendiri, tautan arsip tepat di dekat tautan PDF; unduh CSV tabel angka kunci + salin sitasi siap tempel (kompilasi CC BY 4.0, schema Dataset), termasuk halaman Top 10 dan pilar sesudah tabel peringkatnya; tombol Bagikan sesudah judul/meta dan di akhir artikel statistik, News, Top 10, dan pilar (Web Share API, cadangan salin tautan canonical); tabel lebar 6+ kolom non-peringkat di HP bertumpuk berlabel nama kolom, kata tidak pecah per huruf; ruang napas gambar hero News dan gambar badan; schema otomatis (NewsArticle, Article + FAQPage, Article + ItemList, WebSite + Organization); meta, hreflang, dan Open Graph dari data posting; tabel mobile berlabel kolom; tombol "Kutipan siap tempel"; cache halaman penuh bawaan dan lolos Core Web Vitals; kredit footer terkunci ke Garuda Website.

Instalasi: unduh zip dari halaman [Releases](https://github.com/Dediariko/garuda-stat/releases), lalu **Tampilan → Tema → Tambah Baru → Unggah Tema**. Atur judul situs dan deskripsi di **Pengaturan → Umum** agar Google tahu situs ini tentang apa. Kustomisasi merek, brand hero, tombol kutip, kendali penjelajah, dan warna aksen ada di **Tampilan → Sesuaikan → Garuda /stat**. Lisensi GPL v2 atau lebih baru.
