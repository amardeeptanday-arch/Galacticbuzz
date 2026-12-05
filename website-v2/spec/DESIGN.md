# Galactic Buzz v2: design spec

Owner: design and content lead. Audience: the theme builder.
Companion file: `CONTENT.md` holds every word of copy, in build order. This file holds everything visual. Where the two overlap, `CONTENT.md` wins on words and this file wins on layout.

Brand name in all visible text: **Galactic Buzz** (two words). Legal line: Galactic Buzz LLP. Domain: galacticbuzz.io.

---

## 0. Build notes the design depends on

These are not design choices, but the pages below assume them. They come from the brief.

1. **Pages and slugs.** `/` Home, `/services/`, `/who-we-serve/`, `/about/` (page title **Team**), `/join/` (title **Work with us**, new page; add it to `inc/setup.php`), `/contact/` (title **Get started**), `/find-a-partner/`, `/privacy-policy/`, `/terms/`, 404. Existing pages are never duplicated; on upgrade, rename the About page title to "Team" and the Contact page title to "Get started" only if they still have the v1 titles.
2. **Form recipients.** The Customizer field "Send form submissions to" must accept several addresses separated by commas, semicolons or new lines. Do not use `sanitize_email` on the whole string (that is the v1 bug). Split, `sanitize_email` each part, drop invalid ones, store the cleaned list joined by ", ", and pass an array to `wp_mail`. Seed: `amardeep@galacticbuzz.io, amit@galacticbuzz.io`.
3. **Forms** keep the v1 contract (labels collected automatically, `data-req`, `gb_hp` honeypot, `<p class="err" hidden>`, everything saved under **Leads** and emailed). Add form key `join` with label "Job application" to the `$forms` map in `inc/leads.php`. Form IDs: `#callForm`/`#callDone`, `#msgForm`/`#msgDone`, `#matchWiz`/`#briefDone`, new `#joinForm`/`#joinDone`.
4. **Customizer** gains a Stats section and extra testimonial fields (see `CONTENT.md` §11). Every stat and testimonial renders only when filled in.
5. **No new libraries.** Plain CSS with custom properties, small vanilla JS, inline SVG. No icon fonts, no animation libraries, no page builder.
6. **Honesty rule, enforced in markup.** Every product mock-up (or mock-up cluster) shows a visible "Example" pill. The compounding chart shows "Illustrative". Never crop or hide these labels at any breakpoint.

---

## 1. Design principles

1. **Your name, front and centre.** Every visual shows work happening on the client's own profile, domains and calendar ("Your profile", "yourfirm.com", "Your calendar"). Galactic Buzz is the team behind the scenes, never the sender.
2. **Show the machine, not the promise.** Explain each channel with a diagram or a product-style panel of how it is set up (domains, checks, briefs, approvals, reports). No vanity counters, no "X meetings guaranteed".
3. **Warm light, hard ink.** A warm near-white page, light yellow washes and one strong #FFD800 moment per page, with near-black type at high contrast. Yellow is a surface colour, never a text colour on light backgrounds.
4. **Calm studio, not a party.** Big confident headlines, one italic serif accent phrase per headline, lots of air, thin warm lines. No emoji, stickers, scribbles, gradients-for-fun or rotated gimmicks. The only tilt allowed is the two floating quote cards in the home hero.
5. **One idea per section.** Each section answers one question, in order. Headline, one line of support, one visual. Body copy is the exception, not the rule.
6. **Honest by construction.** Sample data is labelled "Example", charts are "Illustrative", client stats and testimonials come from the Customizer and disappear when empty. Nothing is invented.
7. **The lamp, used lightly.** The lamp logo appears in the nav, footer, favicon and 404. A soft yellow glow behind the hero visual is the only nod to "lighting up the pipeline". No light-bulb icons or puns in headlines.

---

## 2. Tokens

Put all tokens on `:root` in `assets/css/site.css`. The site is light only (no dark mode).

### 2.1 Colour

| Token | Hex | Use |
| --- | --- | --- |
| `--bg` | `#FFFDF6` | Page background (warm near-white). |
| `--bg-wash` | `#FFF6CC` | Light yellow wash: alternate sections, Galactic Buzz column in the comparison table, footer band. |
| `--surface` | `#FFFFFF` | Cards, mock-up frames, inputs. |
| `--surface-2` | `#FBF7EA` | Quiet inner panels inside cards and mock-ups (table heads, list rows). |
| `--yellow-100` | `#FFF0A8` | Chips, "Example" pill, avatar fills, selected rows. |
| `--yellow-300` | `#FFE45C` | Hover on yellow buttons, chart fills. |
| `--yellow` | `#FFD800` | Brand yellow (old site). Primary accent: CTA band, nav CTA, active step, progress, markers. |
| `--yellow-deep` | `#C99A00` | Chart strokes and dividers on yellow. Decorative only, never text. |
| `--logo-yellow` | `#F7C230` | Only inside the logo artwork. Never as a UI colour. |
| `--ink` | `#141414` | Headlines, body, primary buttons, nav pill, dark cards. |
| `--ink-2` | `#2B2618` | Hover on ink buttons; text on yellow where a softer black is wanted. |
| `--muted` | `#5E5749` | Secondary text, captions, labels. |
| `--line` | `#E9E1C8` | Hairlines, card borders, table rules. |
| `--line-strong` | `#CFC39F` | Hover borders, timeline connectors, chip borders. |
| `--line-input` | `#8C8371` | Input and select borders (meets 3:1 for UI components). |
| `--teal` | `#1F5A6B` | Logo teal. Minor accent: icons, "Replied" chip text, links inside mock-ups, the "Protected" chip. |
| `--teal-2` | `#2E7A8C` | Logo teal light. Decorative only (icon fills, chart secondary line). |
| `--teal-wash` | `#E3EFF1` | Background of teal chips. |
| `--red` | `#F23B2E` | Logo red cord. Decorative only: the 6px "live" dot, one accent stroke in the orchestration diagram. Never text, never error. |
| `--success` | `#0E7A45` | Success text and icons. |
| `--success-wash` | `#E2F3EA` | Success chip background ("Booked", "Pass"). |
| `--error` | `#B42318` | Form errors, "Risky" chips. |
| `--error-wash` | `#FDECEA` | Error chip and error field background. |
| `--on-ink` | `#FFFDF6` | Text on ink surfaces. |
| `--on-ink-muted` | `rgba(255,253,246,.72)` | Secondary text on ink. |

**Measured contrast (WCAG 2.x):**

| Pair | Ratio | Verdict |
| --- | --- | --- |
| ink on bg / wash / surface | 18.1 / 16.9 / 18.4 | AAA |
| ink on yellow #FFD800 | 13.2 | AAA |
| ink on yellow-100 | 16.0 | AAA |
| muted on bg / wash / surface | 7.0 / 6.6 / 7.2 | AAA |
| muted on yellow | 5.1 | AA (body) |
| teal on bg / wash | 7.6 / 7.1 | AAA |
| success on success-wash, bg | ≥ 4.7 | AA |
| error on bg / error-wash | 6.5 / ≥ 5.7 | AA |
| yellow text on ink (nav CTA inverse, dark card accents) | 13.2 | AAA |
| line-input on surface | 3.75 | Passes 3:1 for UI borders |
| white on yellow | 1.4 | **Forbidden** |
| red on bg | 3.8 | Not for text |

Rules: black or ink text on every yellow. Never white text on any yellow. Never yellow text on a light background. Teal-2 and red are never used for text.

### 2.2 Type

Google Fonts only. One request:

```
https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..800&family=Instrument+Serif:ital@1&family=JetBrains+Mono:wght@400;500&display=swap
```

| Role | Family | Weights / settings | Fallback |
| --- | --- | --- | --- |
| Display (H1, H2, stats, footer wordmark) | **Archivo** | 800, `font-stretch: 112%` (H1/H2), `125%` (stats, wordmark) | "Helvetica Neue", Arial, sans-serif |
| Text and UI | **Archivo** | 400, 500, 600, 700 at `font-stretch: 100%` | same |
| Accent (one phrase per headline) | **Instrument Serif** | Italic 400 | Georgia, "Times New Roman", serif |
| Data and labels (eyebrows, mock-up numbers, timestamps) | **JetBrains Mono** | 400, 500 | ui-monospace, Menlo, monospace |

Why: Archivo's width axis gives a heavy, slightly expanded grotesk that echoes the logo's bold caps and todayistheday's display face, while staying readable as body text. Instrument Serif italic is the uiwiki-style accent, but narrower and sharper, so it reads as editorial, not decorative. Mono carries the "product" feel in labels and mock-ups.

**Type scale**

| Token | Size | Line height | Tracking | Weight / stretch |
| --- | --- | --- | --- | --- |
| `--fs-display` (H1) | `clamp(2.75rem, 1.6rem + 4.6vw, 5.5rem)` (44 → 88px) | 0.98 | -0.035em | 800 / 112% |
| `--fs-h2` | `clamp(2rem, 1.35rem + 2.6vw, 3.5rem)` (32 → 56px) | 1.04 | -0.03em | 800 / 112% |
| `--fs-h3` | `clamp(1.25rem, 1.1rem + 0.6vw, 1.625rem)` (20 → 26px) | 1.2 | -0.015em | 700 / 100% |
| `--fs-h4` | `1.125rem` (18px) | 1.3 | -0.01em | 700 |
| `--fs-stat` | `clamp(2.5rem, 2rem + 2vw, 4rem)` (40 → 64px) | 1 | -0.03em | 800 / 125%, tabular-nums |
| `--fs-lead` | `clamp(1.125rem, 1.05rem + 0.35vw, 1.3125rem)` (18 → 21px) | 1.5 | 0 | 400, colour muted |
| `--fs-body` | `1.0625rem` (17px) | 1.6 | 0 | 400 |
| `--fs-small` | `0.9375rem` (15px) | 1.5 | 0 | 400 / 500 |
| `--fs-xs` | `0.8125rem` (13px) | 1.45 | 0.01em | 500 |
| `--fs-eyebrow` | `0.75rem` (12px), JetBrains Mono | 1.2 | 0.12em, uppercase | 500 |
| `--fs-nav` | `0.8125rem` (13px) | 1 | 0.08em, uppercase | 600 |
| `--fs-mock` | `0.8125rem` text, `0.75rem` mono | 1.4 | 0 | 400 / 500 |

**Rules**

- Headlines are sentence case. Uppercase is reserved for nav labels, eyebrows, button labels in the nav, and the footer wordmark.
- Accent phrase: wrap in `<em class="acc">`. Instrument Serif italic, 400, `font-size: 1.06em`, `letter-spacing: -0.01em`, same ink colour, no underline, no highlight. Max one per heading, 1 to 5 words, normally at the end. Never on body text, buttons or eyebrows.
- Measure: body 60–68ch; lead 52ch; H1 12–14ch per line (set `max-width: 14ch` on the hero H1 at desktop).
- Use `text-wrap: balance` on H1–H3 and `text-wrap: pretty` on paragraphs.
- Numbers in stats and mock-ups use `font-variant-numeric: tabular-nums`.
- Body text never smaller than 15px; mock-up micro text never smaller than 12px.
- No em-dash-heavy copy; no all-caps sentences.

### 2.3 Space, size, radius, elevation, motion

```
--space-1: 4px;  --space-2: 8px;  --space-3: 12px; --space-4: 16px;
--space-5: 20px; --space-6: 24px; --space-7: 32px; --space-8: 40px;
--space-9: 48px; --space-10: 64px; --space-11: 80px; --space-12: 96px; --space-13: 128px;

--max: 1200px;                                  /* content width */
--gutter: clamp(16px, 4vw, 32px);               /* side padding */
--sec: clamp(72px, 40px + 8vw, 144px);          /* section padding top and bottom */
--sec-tight: clamp(48px, 32px + 4vw, 80px);

--r-pill: 999px; --r-xl: 28px; --r-lg: 20px; --r-md: 14px; --r-sm: 10px; --r-xs: 6px;

--sh-1: 0 1px 2px rgba(47,34,7,.06), 0 1px 1px rgba(47,34,7,.04);
--sh-2: 0 2px 4px rgba(47,34,7,.05), 0 12px 28px -8px rgba(47,34,7,.14);
--sh-3: 0 4px 8px rgba(47,34,7,.05), 0 28px 60px -20px rgba(47,34,7,.28);
--sh-nav: 0 10px 30px -10px rgba(20,20,20,.45);

--ease: cubic-bezier(.2,.7,.2,1);
--dur-1: 150ms; --dur-2: 240ms; --dur-3: 400ms;
--focus: 0 0 0 3px var(--bg), 0 0 0 5px var(--ink);   /* focus ring on light */
--focus-on-ink: 0 0 0 3px var(--ink), 0 0 0 5px var(--yellow);
```

Shadows are tinted with the old brand brown (#2F2207) so they read warm, not grey.

---

## 3. Layout system

- **Container:** `.wrap { width: min(100% - 2*var(--gutter), var(--max)); margin-inline: auto; }`. Narrow variant `.wrap-narrow` max 820px for long text and FAQ.
- **Grid:** 12 columns, gap 24px (≥ 960px), 16px (< 960px). Most sections use 12, 6/6, 5/7 or 4/4/4 splits.
- **Section rhythm:** each `section` has `padding-block: var(--sec)`. Section header to content gap: 48px desktop, 32px mobile. Never stack two sections with the same background without a 1px `--line` rule between them.
- **Backgrounds, in order of use:**
  1. `--bg` (default).
  2. **Dotted grid** (hero of every page, 404): `background-image: radial-gradient(rgba(20,20,20,.09) 1px, transparent 1.3px); background-size: 22px 22px;` with `mask-image: linear-gradient(to bottom, #000 60%, transparent)` so it fades out before the next section. Plus a 1px vertical `--line` rule at each container edge on ≥ 1200px (as on todayistheday), also faded.
  3. `--bg-wash` for one or two mid-page sections per page (alternating, never adjacent).
  4. `--yellow` for the closing CTA band only (one per page).
  5. `--ink` only for small cards (the call brief card, the nav pill, the toast), never a full-width section.
- **Hero glow:** behind the hero visual only: `radial-gradient(closest-side, rgba(255,216,0,.38), rgba(255,216,0,0))`, 640px circle, centred on the visual, `pointer-events:none`.
- **Radii:** buttons, chips, nav: pill. Cards and mock-up frames: 20px. Inner panels: 14px. Inputs: 12px. Chips inside mock-ups: 6px.
- **Borders:** 1px `--line` on cards; 1px `--line-strong` on hover; 1.5px `--ink` on outline buttons.
- **Shadows:** cards `--sh-1` at rest, `--sh-2` on hover. Mock-up frames `--sh-3`. Floating quote cards `--sh-3`. Nav `--sh-nav`.
- **Icons:** inline SVG sprite (extend v1 `template-parts/sprite.php`), 24px grid, 1.5px stroke, round caps, `currentColor`. Default colour ink; teal inside channel cards. Needed new symbols: `i-linkedin` (simple "in" mark in a rounded square), `i-mail` (exists), `i-phone` (exists), `i-pen` (branding), `i-flow` (automation: three nodes and connectors), `i-check-circle`, `i-plus`, `i-copy`, `i-lock` (exists), `i-arrow-up-right`, `i-menu`, `i-close`, `i-lamp` (simplified line version of the logo lamp, 404 only).

---

## 4. Components

All interactive elements have a visible `:focus-visible` style (`--focus`, or `--focus-on-ink` on ink surfaces). Minimum touch target 44 × 44px.

### 4.1 Floating pill nav (`header.site-nav`)

**Desktop (≥ 960px)**
- `position: fixed; top: 16px; left: 50%; transform: translateX(-50%); z-index: 50;` width `min(920px, 100% - 32px)`.
- Pill: background `--ink`, radius pill, height 60px, padding 6px, `--sh-nav`. Layout: flex, `justify-content: space-between`, `align-items: center`.
- **Left: logo link** (`aria-label="Galactic Buzz home"`): logo icon 36px (round PNG/WebP from `logo-Logo-10.png`, trimmed, exported at 72px and 108px) + wordmark "GALACTIC BUZZ" in Archivo 800, 125% stretch, 13px, `letter-spacing: .04em`, `--on-ink`. Gap 10px. Padding-left 10px.
- **Centre: links** Services · Who we serve · Team · Work with us. Each: height 48px, padding 0 16px, radius pill, `--fs-nav`, colour `--on-ink-muted`. Hover: colour `--on-ink`, background `rgba(255,253,246,.08)`. Current page: background `--bg`, colour `--ink` (the white pill from todayistheday), `aria-current="page"`.
- **Right: CTA** "Book a call" → `/contact/#book`. Height 48px, padding 0 20px, radius pill, background `--yellow`, colour `--ink`, `--fs-nav`. Hover `--yellow-300`. Focus `--focus-on-ink`.
- Scroll state: after 24px of scroll add `.is-scrolled` (shadow deepens to `0 14px 40px -12px rgba(20,20,20,.55)`). The nav never hides on scroll.
- Page content starts below it: every hero has `padding-top: 120px` (desktop) / `96px` (mobile).

**Mobile and tablet (< 960px)**
- Same ink pill, width `100% - 32px`, top 12px, height 56px.
- Left: logo icon 32px + wordmark (wordmark hidden below 420px).
- Right: "Book a call" yellow pill (height 40px, padding 0 14px, 12px label) + menu button `#menuBtn` (44px circle, `rgba(255,253,246,.1)` background, `i-menu` icon in `--on-ink`, `aria-expanded`, `aria-controls="mnav"`).
- Panel `#mnav`: drops below the pill, 8px gap, same width, background `--bg`, radius 24px, border 1px `--line`, `--sh-3`, padding 12px. Links stacked: height 56px, Archivo 700 1.25rem, ink, separated by `--line` rules, each with a right arrow icon. Current page gets a 6px yellow dot before the label. Last item: full-width primary button "Book a call". Below it a small muted line: "hello@galacticbuzz.io".
- Open: opacity 0→1 and translateY(-8px→0) over `--dur-2`. The icon swaps to `i-close`. Escape and outside click close it, focus returns to `#menuBtn`, focus is trapped while open, body scroll is locked.

### 4.2 Buttons

| Variant | Background | Text | Border | Hover | Use |
| --- | --- | --- | --- | --- | --- |
| Primary | `--ink` | `--on-ink` | none | bg `--ink-2`, arrow moves 3px right | Main action on light and yellow backgrounds |
| Secondary (outline) | transparent | `--ink` | 1.5px `--ink` | bg `rgba(20,20,20,.05)` | Second action |
| Yellow | `--yellow` | `--ink` | none | bg `--yellow-300` | On ink surfaces only (nav CTA, call brief card) |
| On-yellow | Primary and Secondary are used unchanged on `--yellow`; outline border stays ink | | | Secondary hover bg `rgba(20,20,20,.08)` | CTA band |
| Text link | none | `--ink`, 600 | underline 1px, offset 4px | underline 2px | Inline "See how each channel is set up →" |

- Sizes: **lg** height 56px, padding 0 28px, 16px label; **md** 48px, 0 22px, 15px; **sm** 40px, 0 16px, 14px. Archivo 600, `letter-spacing: .005em`, sentence case (nav CTA is the uppercase exception).
- Icon: arrow (16px) after label, gap 10px. External links use `i-arrow-up-right`.
- Active: `translateY(1px)`. Disabled: opacity .45, `cursor: not-allowed`, no hover.
- Loading (form submit): label replaced by "Sending…" and a 16px spinner (2px ring); button keeps its width; `aria-busy="true"`.
- At < 420px, the two hero buttons are full width and stacked, gap 12px.

### 4.3 Eyebrow label

`<span class="eyebrow">`: JetBrains Mono 500, 12px, uppercase, 0.12em tracking, colour `--muted`. Preceded by an 8px square, radius 2px, fill `--yellow`, 1px border `--yellow-deep`, gap 10px. Optional index: "01 · LinkedIn outreach" (number in ink). On yellow backgrounds the square is ink.

### 4.4 Section header

Stack: eyebrow → H2 (16px gap) → lead (16px gap, max 52ch, muted). Left-aligned by default inside a 7-column span. Centred variant (proof, FAQ intro on mobile, CTA band): max-width 760px, centred text. Optional right-aligned text link on the same baseline as the H2 at ≥ 960px (e.g. "See every industry →").

### 4.5 Cards

- **Base card** `.card`: `--surface`, 1px `--line`, radius 20px, padding 28px (desktop) / 22px (mobile), `--sh-1`. If the whole card is a link: hover translateY(-2px), `--sh-2`, border `--line-strong`; focus ring on the card.
- **Wash card** `.card--wash`: background `--bg-wash`, no shadow, border `rgba(201,154,0,.25)`.
- **Ink card** `.card--ink`: background `--ink`, text `--on-ink`, muted `--on-ink-muted`, border none, `--sh-3`. Max one per section.
- **Channel card** (home system section): base card, 24px icon in a 44px rounded-square chip (`--yellow-100` bg, ink icon), H3, one line, then a 140px-tall mini visual area (`--surface-2` panel, radius 14px) and a text link "How it works →". Five in a row at ≥ 1200px (5 columns), 3 + 2 at 960–1199px, 2 columns at 600–959px, 1 column below.
- **Craft tile** (home craft section): base card, number "01" in mono muted, H3, two-line body, and a mini UI fragment (max height 120px) at the bottom on `--surface-2`.
- **Vertical card** (Who we serve): base card; top row 44px icon chip + H3; then a definition list (dt mono 11px uppercase muted: "Sells to", "Usually starts with"; dd 15px ink); channel chips; bottom panel `--bg-wash` radius 12px with mono label "AN ANGLE THAT WORKS · EXAMPLE" and the angle in 15px 600.

### 4.6 Product UI mock-up frame (`.mock`)

- `--surface`, 1px `--line`, radius 16px, `--sh-3`, overflow hidden.
- Top bar 40px: `--surface-2`, bottom border `--line`; left three 8px dots in `--line-strong`; title in JetBrains Mono 12px muted (e.g. "Messaging · your profile"); right the **Example pill**.
- **Example pill:** JetBrains Mono 500, 11px, uppercase, 0.08em, `--yellow-100` background, ink text, 1px `rgba(201,154,0,.45)` border, radius pill, padding 3px 8px. Text: "Example" (or "Illustrative" on the chart). Always visible, never truncated.
- Body: padding 16–20px, Archivo 13–14px, numbers in mono.
- **Status chips (inside mock-ups):** height 22px, padding 0 8px, radius 6px, 12px 600.
  - Warm: `--yellow-100` / ink. Replied: `--teal-wash` / `--teal`. Sent: `--surface-2` / `--muted`. Booked, Pass, Ready: `--success-wash` / `--success`. Risky, Removed: `--error-wash` / `--error`. Waiting for you: ink / `--yellow`.
- **Avatars in mock-ups:** 28–36px circles with initials (Archivo 700), fills `--yellow-100`, `--teal-wash`, `--surface-2`. No stock photos, no faces.
- Live dot: 6px `--red` circle with a 2px `rgba(242,59,46,.2)` ring, next to "Live" in mono. One per page max.
- Mock-ups are `aria-hidden="false"` but wrapped in `<figure>` with a `<figcaption class="sr-only">` describing them in one sentence, and the "Example" pill is real text.

### 4.7 Vertical wall and marquee (no client logos)

No client logos are used anywhere (none were provided). The "logo wall" slot from the references becomes a **vertical wall**:
- **Wall:** 4 × 2 grid (≥ 960px), 2 × 4 (< 960px). Each cell: height 88px, 1px `--line` borders forming a table-like grid (outer border radius 20px), centred row of 20px teal icon + vertical name in Archivo 700 16px ink. Hover (link to `/who-we-serve/#vertical-slug`): background `--bg-wash`.
- **Marquee ribbon** (home, under the hero): single line, height 56px, top and bottom 1px `--line`, items "icon + vertical name" separated by a 6px yellow square, Archivo 600 15px, muted. Content duplicated once for a gapless loop, the copy marked `aria-hidden="true"`. Edge fade via mask 64px each side.

### 4.8 Testimonial cards

- **Wall card** (`figure.quote`): base card, padding 28px. Top: metric (if set) as `--fs-stat` number at 40px + 14px muted label on one line ("8 · meetings, month 1"). Quote: Archivo 500, 19px, line-height 1.45, ink, curly quotes. Footer: 40px initials avatar (`--yellow-100`, ink initials), name 600 15px, company/role 14px muted. 3-up at ≥ 960px, stacked below.
- **Featured quote** (proof section, the Colin R. quote): spans full width, `--bg-wash` card, no shadow, quote in Archivo 800 112% at `--fs-h3` × 1.25 with the last clause in the serif accent ("conversations, not clicks."), attribution below.
- **Floating quote card** (home hero only, max 2): `--surface`, radius 16px, padding 16px 20px, max-width 280px, `--sh-3`, 1px `--line`. Content: short quote in Archivo 800 112% 18px sentence case, then a row: name 600 13px + role 13px muted. Rotation: card A `rotate(-3deg)`, card B `rotate(2.5deg)`. Hover/focus-within: `rotate(0)` and `--sh-2` over `--dur-3`. Below 1200px they lose rotation and absolute positioning and sit inline under the hero buttons as a 2-up row (1-up below 600px). Rendered only when the testimonial's "Short quote" Customizer field is filled.

### 4.9 Stat blocks

Row of up to 4 (`dl.stats`). Each: number `--fs-stat`, Archivo 800 125%, ink; label 15px muted, max 22ch, 8px below. Columns separated by 1px `--line` vertical rules at ≥ 960px; 2 × 2 grid with horizontal rules below. Each stat block is hidden when its value is empty; the row reflows. A tiny mono footnote under the row: "Figures provided by Galactic Buzz." (editable in Customizer, default as given).

### 4.10 Process / timeline component (`ol.timeline`)

- **Horizontal (≥ 960px):** 4 or 5 equal columns. A 2px `--line-strong` connector runs through the centre of the markers. Marker: 36px circle, `--ink` background, number in JetBrains Mono 500 13px `--yellow`. Above the marker: phase chip (mono 11px uppercase muted, e.g. "WEEK 1"). Below: H4 + 15px body (max 30ch). The "you" steps (where the client acts) get a small `--yellow-100` tag "You" next to the H4.
- **Highlighted step:** marker `--yellow` fill with ink number and a 4px `rgba(255,216,0,.35)` ring.
- **Vertical (< 960px):** connector on the left at x = 18px, markers left, content right with 16px gap, 32px between steps.
- Used for: services foundation process (4 steps), compounding phases (3), Team page client rhythm (5), Join hiring steps (4), Find a partner steps (3).

### 4.11 Comparison table (`table.compare`)

- Columns: criterion (40%), In-house BD hire, Typical agency, Galactic Buzz (20% each).
- Head row: 15px 700; the Galactic Buzz head cell shows the 20px logo icon + "Galactic Buzz".
- Galactic Buzz column: background `--bg-wash`, 2px `--yellow` top border on the head cell, radius 16px at the top and bottom of the column (use a positioned pseudo-element behind the column).
- Rows: 64px min height, 1px `--line` bottom rules, criterion 16px 600 ink.
- Cell marks: 22px icon + 14px text label (text always present, never icon-only):
  - **Yes:** circle `--yellow` with ink check, label in ink.
  - **Partly:** circle outline 1.5px `--line-strong` with a half fill `--line-strong`, label muted.
  - **No:** 14px dash in `--muted`, label muted.
- Last row ("How you pay") shows text only.
- **< 768px:** the table turns into stacked rows. Each row is a card (radius 14px, `--line` border): criterion as H4, then three lines "In-house hire · [mark + text]", "Agency · …", "Galactic Buzz · …", with the Galactic Buzz line on `--bg-wash`. Use real table markup with CSS (`display:block` per row) and keep `<th scope>` so screen readers keep the relationships.
- Footnote below in 13px muted (copy in `CONTENT.md`).

### 4.12 FAQ accordion

- `<details>` / `<summary>`, no JS needed except optional height transition.
- Layout: 5/7 split at ≥ 960px: header left (sticky at `top: 112px`), list right. Stacked below.
- Item: bottom border 1px `--line`. Summary: padding 22px 0, Archivo 600 18px, ink, flex row with a 32px circle on the right (1px `--line-strong` border, `i-plus` 16px). Open: circle fills `--yellow`, icon rotates 45° (becomes ×) over `--dur-2`. Hover: summary text underline offset 4px.
- Answer: 16px ink, line-height 1.6, max 62ch, padding 0 48px 22px 0.
- First item open by default. Output `FAQPage` JSON-LD from the same data.

### 4.13 Forms

- **Field:** label above (14px 600 ink, 8px gap). Input/select/textarea: height 52px (textarea min 140px, resize vertical), padding 0 16px, radius 12px, background `--surface`, 1px `--line-input` border, 16px text (prevents iOS zoom), placeholder `--muted` at 85%. Optional fields: label suffix "(optional)" in 400 muted. No asterisks.
- **States:** hover border `--ink-2`. Focus: border 1.5px `--ink` + `box-shadow: 0 0 0 4px rgba(255,216,0,.55)`. Error: border `--error`, background `--error-wash`, message 13px `--error` with 14px icon below the field, linked by `aria-describedby`, field gets `aria-invalid="true"`. Success state is per form, not per field.
- **Select:** native select, custom chevron SVG at right 16px, `appearance: none`.
- **Chips (checkbox / radio pills):** hidden native input + label. Height 40px, padding 0 16px, radius pill, 1px `--line-strong` border, `--surface` bg, 15px 500 ink. Hover border `--ink`. Checked: bg `--ink`, text `--on-ink`, 14px check icon before the label. Focus ring on the label via `:focus-visible + label`. Wrap with 8px gaps.
- **Picker cards** (Find a partner step 1, Join role): 2-col grid of 72px tall cards, radius 14px, icon chip + label; checked: 1.5px ink border + `--yellow-100` bg.
- **Checkbox (consent):** 20px custom box, radius 5px, 1.5px `--line-input` border; checked ink fill with `--yellow` check.
- **Rows:** 2-col grid at ≥ 600px (`.row2`), gap 16px. Field gap 20px.
- **Submit row:** primary button lg + 13px muted note on the right ("We reply within one working day."). On mobile the button is full width.
- **Form error summary:** `<p class="err">` at the top of the submit row: 14px, `--error`, `--error-wash` background, radius 10px, padding 12px 14px, `role="alert"`.
- **Success panel** (`#callDone`, `#msgDone`, `#joinDone`, `#briefDone`): replaces the form in place, same card size. Chip "Request sent" (success style), H3, one or two lines, and a numbered "What happens next" list (timeline component, vertical, small). Focus moves to the H3.
- **Multi-step (Find a partner `#matchWiz`):** top: three 4px progress bars (done `--ink`, current `--yellow`, todo `--line`), labels in mono 11px uppercase ("1 · NEED  2 · DETAILS  3 · CONTACT"). Body shows one `.wstep` at a time. Footer: Back (secondary sm, hidden on step 1), hint text, Continue (primary md; "Send brief" on the last step). Right column (≥ 960px): sticky summary card (`--bg-wash`, radius 20px) listing choices as they are made, plus three promise lines with checks. Without JS all steps show stacked (progressive enhancement).
- **Spam:** keep the `gb_hp` honeypot (visually hidden, `tabindex="-1"`).

### 4.14 Team cards (restyled v1 behaviour)

Keep the v1 markup contract (`button.tcard` with the data attributes, `#teamGrid`, `#profileModal`, `#profileBody`, `#cursorDot` optional). Restyle for the light theme:
- Card: aspect 4 / 5, radius 20px, 1px `--line`, `--surface`, overflow hidden, `--sh-1`.
- **Photo at rest:** `filter: grayscale(1) contrast(1.04) brightness(1.02)` plus a `--bg-wash` multiply overlay at 25% so the grid reads warm and consistent.
- **Hover / focus (pointer devices):** colour reveal (`grayscale(0)`, overlay to 0) over `--dur-3`; card tilts with the pointer (max 6°, `perspective: 900px`, transform eased, resets on leave); a yellow light follows the pointer (`radial-gradient(240px circle at var(--mx) var(--my), rgba(255,216,0,.32), transparent 60%)`, blend normal); shadow to `--sh-3`.
- **Name strip:** bottom, always visible: 12px inset, radius 14px, background `rgba(255,253,246,.94)`, backdrop blur 8px, padding 12px 14px. Name Archivo 700 16px, role 13px muted. On hover the strip grows upward to show a two-line bio excerpt and up to 3 "Ask me about" chips (`--yellow-100`, 12px).
- Top-left time-zone badge: mono 11px, `--surface` pill with `--line` border. Top-right LinkedIn chip: 28px rounded square, ink bg, "in" in `--on-ink`.
- **Placeholder portrait** (no photo yet): replace the v1 navy gradient with a linear gradient `--yellow-100` → `--yellow`, a 2px `rgba(20,20,20,.08)` orbit ellipse, and an ink silhouette at 12% opacity. Never shows a fake face.
- **Profile pop-up** (`<dialog id="profileModal">`): max-width 760px, radius 24px, `--surface`, `--sh-3`, backdrop `rgba(20,20,20,.45)`. 5/7 split: colour photo left (radius 16px), right: name (H3), role, time zone, full bio, "Ask me about" chips, LinkedIn button (secondary sm, `i-arrow-up-right`). Close button 40px circle top-right. Escape closes, focus trapped, returns to the card. Stacked on mobile (photo 4:3 on top).
- Touch devices: no tilt or cursor light; photos show in colour; tap opens the pop-up.
- Grid: 4 columns ≥ 1200px, 3 at 768–1199px, 2 below 768px (gap 16px).

### 4.15 Footer

- Background `--bg-wash`, top border 1px `rgba(201,154,0,.3)`. Padding-top 80px.
- Row 1 (5/7 split): left: logo icon 40px + wordmark, a one-line description (15px muted, max 34ch), primary button md "Book a call". Right: three link columns (Services, Company, More), each with a mono 11px uppercase heading and 15px ink links, 12px apart. Hover underline.
- Row 2: 1px `--line` rule, then 13px muted line: "© {year} Galactic Buzz LLP · galacticbuzz.io" left, "LinkedIn ↗" right.
- Row 3: the giant wordmark "GALACTIC BUZZ", Archivo 800, `font-stretch: 125%`, uppercase, `font-size: clamp(3rem, 14.5vw, 13.5rem)`, line-height .8, colour `rgba(20,20,20,.07)`, `aria-hidden="true"`, one line, centred, bottom cropped by 18% (`margin-bottom: -0.18em; overflow: hidden` on the footer).
- Mobile: columns stack to 2 × 2 grid; brand block on top.

### 4.16 Toast (`#toast`)

Fixed bottom 24px, centred, `--ink` bg, `--on-ink` text 14px 500, radius pill, padding 12px 18px, 16px `--yellow` check icon, `--sh-3`. `role="status"`, `aria-live="polite"`. Enters with translateY(12px→0) and opacity over `--dur-2`, stays 3.5s, leaves the same way. Messages: "Email copied", "Link copied". With reduced motion it appears and disappears without movement.

### 4.17 CTA band

Full-width section, `--yellow` background, padding `--sec-tight`. Centred: H2 (ink), lead in `--ink-2` (13:1), buttons: Primary + Secondary (outline ink). Right edge decoration on ≥ 960px: the two lamp shapes from the logo drawn as thin 1.5px ink line art (`i-lamp`), 160px tall, hanging from the top edge at 8% opacity. No logo bitmap on yellow.

### 4.18 404

Dotted-grid hero, centred. Logo icon at 96px (the real coloured lamp logo, on `--bg`). Eyebrow "404". H1 (copy in `CONTENT.md`). Lead. Primary "Go to the homepage" + Secondary "Get started". Below: a row of four text links (Services, Who we serve, Team, Work with us).

---

## 5. Imagery and visuals plan

No photo shoot. All visuals are code-built (HTML + CSS + inline SVG) mock-ups and diagrams, plus real team photos on the Team page. Rules for every mock-up:

- The sender is always the client: "Your name", "Your profile", "yourfirm.com", "Your calendar". Galactic Buzz never appears as the sender.
- Prospects are described by role, firm type and city (e.g. "Mark H. · Managing Partner, CPA firm · Denver"). First name + initial only. No company names, no client logos.
- Any number inside a mock-up is sample data and the frame carries the **Example** pill. The compounding chart carries **Illustrative** and has no y-axis numbers.
- Real client stats appear only in stat blocks and testimonial metrics, sourced from the Customizer.

### V1 · Home hero mosaic
Right half of the hero (columns 7–12), uiwiki-style masonry, built from five small mock-ups. CSS grid, 2 columns, gap 16px, `grid-auto-rows: 8px` with row spans for masonry heights; total visible height 560px with a bottom fade (`mask-image: linear-gradient(#000 80%, transparent)`). Soft hero glow behind. One Example pill on tile A's top bar and a caption under the mosaic in 13px muted: "Example views from a client workspace."
- **Tile A (col 1, tall, ~300px): LinkedIn thread.** Top bar "Messaging · your profile". Header row: avatar "MH", "Mark H.", "Managing Partner, CPA firm · Denver". Bubbles: outgoing (right, `--ink` bg, `--on-ink` text, radius 14px 14px 4px 14px): "Hi Mark, saw you're hiring two staff accountants before tax season. We take month-end close off CPA firms' plates. Worth a quick chat?". Incoming (left, `--surface-2`): "Timing's good. Thursday?". Status row: chip Warm + "Handed to you · notes attached".
- **Tile B (col 2, ~170px): Domain health.** Title "Email setup". Row 1: lock icon, "yourfirm.com", teal chip "Protected · no cold email". Rows 2–3: "tryyourfirm.com", "yourfirm-team.com", each with three tiny Pass chips "SPF", "DKIM", "DMARC" and a Ready chip.
- **Tile C (col 2, ink card, ~200px): Call brief.** Mono label "CALL BRIEF · TUE 10:30 CT" in `--yellow`. Lines (label mono muted / value on-ink): "Who: Operations Director, IT services firm · Austin"; "Last touch: Accepted your request · Day 5"; "Open with: Their new Dallas office". Example pill in yellow style.
- **Tile D (col 1, ~170px): Weekly report.** Title "This week". Three mini KPIs in mono: "Conversations 31", "Warm leads 6", "Meetings 4"; a 7-point sparkline in ink with the last point a yellow dot.
- **Tile E (col 2, ~120px): Profile headline, after.** Chip "After" (yellow-100). "Your name" 600; headline "Month-end close for US CPA firms, done by day 5". 

Mobile: the mosaic becomes a horizontal scroll-snap row under the hero copy (tiles 78% wide, max 300px, gap 12px, internal scroll only, `scroll-padding` = gutter, visible scrollbar hidden but keyboard scrollable with `tabindex="0"` and `aria-label="Example workflow views"`). Order A, C, B, D, E.

### V2 · Problem: "the CSV" vs "the conversation"
Two frames side by side (6/6), equal height 320px; stacked on mobile.
- **Left, muted:** frame titled "leads_final_v3.csv", greyed (`filter: saturate(0)`, text muted). Mono table of 6 rows × 4 cols (Name, Title, Company, Email) with values blurred to bars (`--line` rounded rectangles, no readable data), a footer line "2,000 rows · no context · no follow-up" and caption tag "What most agencies hand over".
- **Right, alive:** frame titled "Your inbox". A conversation card (avatar, "Mark H. replied", "Thursday works. Send the invite."), below it a handover note panel (`--bg-wash`): "Why now: hiring two staff accountants", "Asked about: month-end close in tax season", "Booked: Thu 11:00 MT on your calendar". Caption tag "What we hand over". Example pill.

### V3 · Who sees what
A three-part horizontal strip (stacked on mobile):
- Left card "Behind the scenes · our team": four chips with icons: Researchers, Writers, Callers, Client lead.
- Centre: an arrow connector (2px ink line with arrowhead), label in mono "works through".
- Right card (`--bg-wash`, 1.5px ink border) "What prospects see · your name": four rows with icons: "Your LinkedIn profile", "Email from your brand's domains", "Calls on behalf of your firm", "Meetings on your calendar".
No Example pill needed (no data); it is a diagram.

### V4 · Channel orchestration diagram (home, "The system")
A swim-lane diagram of one example prospect over 12 days.
- Frame: base card, padding 24px, title row "One prospect, 12 days" (H4) + Example pill.
- Lanes (rows, 64px each, separated by `--line`): LinkedIn, Email, Phone, Your calendar. Lane label column 140px with 20px icons.
- X axis: days 1–12 in mono 11px muted along the top.
- Six numbered nodes (28px circles, ink, mono number in `--yellow`) placed at: ① LinkedIn day 1, ② Email day 3, ③ LinkedIn day 5, ④ Phone day 8, ⑤ Email day 10, ⑥ Your calendar day 12. Node ⑥ is 36px, `--yellow` fill with an ink check.
- A single 2px ink path (SVG polyline with 8px rounded joins) connects ① → ⑥ moving between lanes, showing one continuous story. Between ④ and ⑤ the path is dashed to show "follow-up".
- Under the diagram: a 6-item ordered list (3 × 2 grid desktop, 1 column mobile) matching the node numbers with the copy from `CONTENT.md`.
- **< 960px:** lanes are dropped; the diagram becomes a vertical timeline (component 4.10) where each step shows the channel icon chip and "Day N" label. Same numbers, same copy.

### V5 · LinkedIn conversation, full (Services · LinkedIn)
Frame titled "Messaging · your profile", Example pill. Two-pane layout at ≥ 768px:
- Left pane (220px): inbox list of 4 rows with avatar initials, name + role, last line, and a status chip: "Mark H. · Managing Partner, CPA firm" Warm; "Jess R. · Head of Finance, SaaS" Replied ("Can you send a case study?"); "Dev K. · CTO, logistics" Connected ("Accepted your request"); "Amy L. · Founder, design studio" Sent ("Request sent · personal note").
- Right pane: the Mark H. thread in 4 bubbles: (1) connection note "Mark, enjoyed your post on staffing before tax season. Connecting with other Colorado firm owners." (2) "Thanks for connecting. Out of interest, how are you covering month-end close while you hire?" (3) Incoming "Stretched, honestly. Two open roles." (4) Outgoing "We take month-end close off CPA firms' plates, under your review. Worth 20 minutes Thursday?" (5) Incoming "Timing's good. Thursday?".
- Bottom bar (`--surface-2`): "Handover ready · brief sent to you" with chip Warm and a small "Researched by: Research · Written by: Writer · Approved messaging v2" mono line.
Mobile: only the thread pane, with a 2-row inbox preview above it.

### V6 · Email deliverability and domain setup panel (Services · Cold email)
Frame titled "Email setup · yourfirm", Example pill. Three blocks:
1. **Main domain** row on `--surface-2`: lock icon, "yourfirm.com", teal chip "Protected · never sends cold email".
2. **Sending domains** table (mono for values): columns Domain · Mailboxes · Authentication · Warm-up · Health.
   - "tryyourfirm.com" · 3 · chips SPF, DKIM, DMARC (Pass) · bar 100% "Ready" · chip "Healthy".
   - "yourfirm-team.com" · 3 · Pass ×3 · 100% "Ready" · "Healthy".
   - "getyourfirm.com" · 3 · Pass ×3 · bar 60% (`--yellow` fill on `--line` track) "Warming" · "—".
3. **Today's checks** row of four mini stat tiles: "Contacts this month · 7,420 verified", "Bounce rate · Within limit", "Blacklists · Clear", "Daily cap per mailbox · Set". The first value is mono; the others are status chips.
Mobile: the table collapses to one card per domain (domain name as title, the other columns as label/value pairs).

### V7 · Cold email pipeline diagram (Services · Cold email)
Eight connected stages in one row at ≥ 1200px (4 × 2 at 768–1199px, vertical list below): **Source → Verify → Research → Write → Approve → Send → Monitor → Hand over**. Each stage: 44px icon chip + label (Archivo 700 15px) + one-line caption (13px muted). Connectors: 1.5px `--line-strong` with small arrowheads. Stages where the client acts (**Approve**, **Hand over**) are highlighted: `--yellow-100` chip background, 1.5px ink border, and a "You" tag. No numbers, no Example pill (it is a diagram).
Next to it (or below on mobile), a small **list-quality bar**: one horizontal 100% bar split into three proportional segments labelled "Verified, used", "Invalid or risky, removed", "Existing clients, suppressed". Segment widths are illustrative; carry an "Illustrative" pill and no percentages.

### V8 · Call brief card + call log (Services · Cold calling)
- **Call brief** (ink card, 360px wide): mono header "CALL BRIEF" in `--yellow`, Example pill (yellow style). Fields (label mono 11px `--on-ink-muted`, value 14px `--on-ink`): "Prospect · Managing Partner, CPA firm · Austin, TX"; "Last touches · LinkedIn request accepted (Day 5) · Email sent (Day 3), no reply"; "Why now · Hiring two staff accountants"; "Open with · Their hiring post. Ask how they cover month-end in tax season."; "If they say 'We already outsource' · Ask what they'd change about it."; "Goal · 20-minute call with you this week."
- **Call log** (base mock frame "Call log · Tuesday", Example): 3 rows: "Managing Partner · Austin" → Booked "Wed 2pm CT"; "Ops Director · Tampa" → Replied-style chip "Call back Friday"; "CFO · Phoenix" → Sent-style chip "Voicemail · LinkedIn touch sent". 
Layout: brief overlaps the log by 32px on desktop (log offset right and down, brief on top with `--sh-3`). Stacked on mobile, no overlap.

### V9 · Profile before / after (Services · Branding & content)
Two LinkedIn-style profile header cards, stacked with 16px gap (side by side at ≥ 1200px), one Example pill on the pair.
- **Before:** banner 72px flat `--surface-2`; 64px avatar "YN" grey; "Your name"; headline "Director at Your Firm"; meta line muted "No posts in 8 months · Default banner · No Featured section". Chip "Before" (Sent style). Whole card at 70% saturation.
- **After:** banner 72px `--bg-wash` with mono text on it "MONTH-END CLOSE · US CPA FIRMS"; avatar "YN" on `--yellow-100`; "Your name"; headline "Month-end close for US CPA firms, done by day 5"; meta line "2 posts a week · Case study in Featured · Banner with proof". Chip "After" (Warm style). Full `--sh-3`.

### V10 · BD automation: pipeline board (Services · BD automation)
Frame titled "Your CRM · pipeline", Example pill. Five columns: New · Engaged · Warm · Meeting booked · Won (column header mono 11px + count chip). 1–2 cards per column (radius 10px, `--surface`, `--line`): initials avatar, role + firm type, a fit chip "Fit A" / "Fit B" (mono), source icons (LinkedIn/email/phone). Under the board, a strip of three **trigger rules** as pills with an arrow: "Replied → task for the writer, same day"; "Meeting booked → brief sent to you"; "No-show → follow-up scheduled". A small lock-style note at the end: "LinkedIn messages: always written by a person."
Mobile: columns become a horizontal scroll strip inside the frame (internal scroll only), triggers stack.

### V11 · Weekly visibility report (Home craft section, Services footer, Team page)
Frame titled "Weekly report · Week 6", Example pill, live dot + "Updated Monday" in mono.
- Row 1: three KPI tiles (mono numbers 28px): "Conversations started · 31", "Warm leads handed over · 6", "Meetings booked · 4". Under each a 12px muted delta "+5 vs last week".
- Row 2 (`#feed`): "Conversations this week" list, 4 visible rows: avatar initials · role + firm type · channel icon · last line in quotes · status chip. Rows: "Managing Partner, CPA firm · 'Thursday works.'" Booked; "Head of Data, fintech · 'Send me the migration example.'" Replied; "Founder, SaaS · 'Not this quarter. Try me in March.'" Sent-style "Not now · follow-up set"; "CTO, IT services · 'Who else have you done this for?'" Warm.
- Row 3: "What we're changing next" with two bullet lines: "Testing a tax-season angle for UK practices." "Adding calls for people who accepted but haven't replied."
- Footer mono 12px muted: "Sent every week · Same data in your CRM".
At ≥ 960px rows 1 and 3 sit in a left column (5/12) and the feed in the right (7/12).

### V12 · Compounding chart (Home and Services)
SVG, 100% width, 280px tall (220px mobile), inside a base card with an Illustrative pill and a legend.
- X axis: "Month 1" … "Month 6" (mono 12px muted). No y-axis numbers or gridline labels; three faint horizontal gridlines in `--line`.
- Series 1 "Network and conversations": area with `--yellow` fill at 45% opacity and 2px `--yellow-deep` stroke, rising on a gentle accelerating curve from month 1.
- Series 2 "Meetings": ink bars, 24px wide, none in month 1, small in month 2, growing each month after.
- Beneath the axis, three phase brackets (1px ink lines with end ticks) labelled "Warm-up" (M1), "First meetings" (M2), "Compounding" (M3–M6).
- Hovering or focusing a phase card above the chart highlights its months (others drop to 40% opacity).

### V13 · Approval queue (Home craft tile 4; Services foundation)
Small frame "Waiting for your approval", Example pill. Three rows, each: channel icon, title, version mono, two small buttons (Approve = primary sm, Comment = secondary sm; static, non-interactive, `tabindex="-1"`, `aria-hidden` on the buttons): "LinkedIn · Connection note" v2; "Email · Tax-season sequence (3 steps)" v1; "Calls · Talk track update" v3. Footer: "Nothing sends until you approve."

### V14 · Craft tile fragments (Home)
Each of the six craft tiles carries a fragment (max 120px tall, `--surface-2`, radius 12px):
1. Domains: one row "tryyourfirm.com" + SPF/DKIM/DMARC Pass chips + Ready chip.
2. Lists: the three-segment list-quality bar from V7 (Illustrative pill).
3. Research: a note card in mono: "Posted about staffing · Hiring 2 roles · Opened Denver office" with a highlighter-free ink tick per line.
4. Approval: the first row of V13.
5. Handover: a mini handover card "Warm · Mark H. · Thu 11:00 MT · notes attached".
6. Visibility: three mini KPIs from V11.
One Example pill on the craft grid header (right of the section H2 on desktop, under it on mobile) instead of six.

### V15 · Market clocks (Who we serve)
Four cards in a row (2 × 2 on mobile): United States (New York), United Kingdom (London), United Arab Emirates (Dubai), Australia (Sydney). Each: country name (H4), city in mono muted, live local time (Archivo 800 125% 40px, `HH:MM`, updated every 30s by JS with `Intl.DateTimeFormat` and the IANA zone; server-rendered fallback text "Local time"), and a status chip "Business hours" (success style) or "After hours" (Sent style) computed from Mon–Fri 09:00–18:00 local. These are real times, not Example data. `aria-live="off"`.

### V16 · Find a partner shortlist (Find a partner hero)
Keep the v1 mock structure, restyled with the `.mock` frame, title "Your shortlist", Example pill. Remove the invented firm names: use "Firm A", "Firm B", "Firm C" with initials chips "A", "B", "C". Request line: "Bookkeeping · QuickBooks Online" / "Dental group · Florida, USA". Each firm row: "India · 85 staff · 9 yrs" (A), "Philippines · 40 staff · 6 yrs" (B), "India · 120 staff · 12 yrs" (C); tags; a "Checked" teal chip with shield icon; fit score ring (40px, `--yellow` arc on `--line` track, mono number 92 / 88 / 85).

### Logo placement
- **Nav:** icon 36px (32px mobile) + live-text wordmark.
- **Favicon:** from `logo-cropped-Logo-2.png`: 32px PNG, 180px apple-touch-icon, 512px for the manifest. The circle sits on a transparent background.
- **Footer:** icon 40px + wordmark; giant text wordmark at the bottom.
- **404:** icon 96px.
- **Comparison table head:** icon 20px.
- **Open Graph image** (1200 × 630, static PNG built once): `--bg` with the dotted grid, logo icon 96px top-left, H1 text "Your embedded GTM team. Not an agency." in Archivo 800 with "Not an agency." in Instrument Serif italic, a `--yellow` 24px bar at the bottom.
- Never place the logo bitmap on `--yellow` (its circle disappears). Never recolour, stretch or add effects to it.

---

## 6. Motion

Global rule: **content is fully visible at rest, with or without JS.** No element starts at `opacity: 0`, off-screen or scaled to 0 waiting for scroll. No scroll-jacking, no parallax. Every animation respects `@media (prefers-reduced-motion: reduce)` as listed, and all looping motion pauses when off-screen (IntersectionObserver) and when the tab is hidden.

| # | Where | What | Timing | Reduced-motion fallback |
| --- | --- | --- | --- | --- |
| M1 | Home, vertical marquee under hero | Ribbon scrolls left continuously; pauses on hover and on focus within | 48s linear loop, `transform: translateX` | No movement; the list shows once, wrapped and centred (duplicate copy hidden) |
| M2 | Home hero floating quotes | Tilted card straightens to 0° and lifts on hover/focus | `--dur-3`, `--ease` | Instant change, no rotation transition |
| M3 | Home V4 orchestration | A 10px yellow dot travels along the path from node ① to ⑥; each node gets a 4px yellow ring as the dot reaches it; the matching list item below gets a `--bg-wash` background. All nodes and text stay visible throughout | 1.4s per segment, 2s pause at ⑥, loops while in view; stops after 3 loops | No dot, no highlight; static diagram |
| M4 | V11 weekly report feed `#feed` | Every 5s a new row slides in at the top of the list (height and opacity of the *new* row only) and the bottom row is removed. The four initial rows are in the HTML and visible without JS. Rows come from a fixed list of 8 Example rows | 360ms per insert, `--ease`; pauses on hover/focus and off-screen | No insertion; static four rows |
| M5 | V12 compounding chart | Hover/focus on a phase card dims other months | `--dur-2` opacity | Instant |
| M6 | Team cards | Colour reveal, pointer tilt (≤ 6°), yellow pointer light, strip grows | Colour `--dur-3`; tilt follows pointer with 120ms easing | Colour reveal only (instant), no tilt, no light |
| M7 | Cards, buttons, links | Lift 2px + shadow; arrow nudge 3px | `--dur-1` | Shadow change only |
| M8 | Nav | Shadow on scroll; mobile panel fade + 8px drop | `--dur-2` | Instant open/close |
| M9 | Services channel tab rail | Active pill background moves to the tab of the section in view | `--dur-2` | Instant |
| M10 | FAQ | Plus rotates to ×; answer height animates | `--dur-2` | Instant |
| M11 | Toast | Slide up 12px + fade | `--dur-2` | Fade only |

Nothing else animates. No counting-up numbers (values must read correctly at rest and in screenshots).

---

## 7. Responsive rules

Breakpoints (min-width): 600px, 768px, 960px, 1200px. Design targets: **390px**, **768px**, **1440px**. No horizontal page scroll at any width; the only horizontal scrollers are the hero mosaic strip on mobile and the CRM board inside its frame, both keyboard accessible.

| Element | 390px | 768px | 1440px |
| --- | --- | --- | --- |
| Gutter | 16px | 24px | 32px (container 1200px centred, 120px margins) |
| Nav | Pill 358px wide: icon, "Book a call" sm, menu button. No wordmark below 420px | Pill: icon + wordmark, "Book a call", menu button | Full pill 920px: logo + 4 links + CTA |
| Hero | Single column. H1 ≈ 44px. Buttons stacked full width. Floating quotes inline, flat, 1-up. Mosaic as snap-scroll strip | Single column, H1 ≈ 58px, buttons inline. Quotes 2-up flat. Mosaic as 2-column grid, 420px tall with fade | 6/6 split; H1 88px max; mosaic right; quotes floating and tilted |
| Section padding | 72px | ≈ 100px | 144px |
| Headers | Left aligned, H2 32px | H2 ≈ 42px | H2 56px |
| Card grids | 1 column | 2 columns | 3–5 columns per component spec |
| Channel cards (home) | 1 column | 2 columns (last centred) | 5 columns |
| Orchestration (V4) | Vertical timeline | Vertical timeline, 2-col list | Swim lanes |
| Comparison | Stacked row cards | Full table (fits 720px) | Full table |
| Stats | 2 × 2 | 4 in a row (smaller numbers) | 4 in a row with rules |
| Testimonials | Stacked | 2 + 1 | 3 in a row |
| Services channel sections | Text, then visual, then We/You | Text then visual (full width) | 5/7 split, visual alternates sides per channel |
| Services tab rail | Sticky below nav at top 76px; chips scroll horizontally inside the rail | Same, all chips fit | Sticky, all chips centred |
| Forms | 1 column, chips wrap, submit full width | 2-column rows | 2-column rows; wizard + sticky summary |
| Team grid | 2 columns | 3 columns | 4 columns |
| Footer | Brand block, then link columns 2 × 2 | Brand left, links right (3 cols) | 5/7 split |
| Footer wordmark | ≈ 56px | ≈ 110px | 208px |

Other rules: tap targets ≥ 44px; hover-only content (team bio) is also reachable by tap (opens the pop-up); `font-size` never below 12px; images use `width`/`height` attributes and `loading="lazy"` except the logo.

---

## 8. Per-page layout

Section IDs are given in brackets for anchors and links. Backgrounds: **B** = `--bg`, **D** = `--bg` + dotted grid, **W** = `--bg-wash`, **Y** = `--yellow`.

### 8.1 Home (`/`, `front-page.php`)

1. **Hero** [D] (`#top`). 12-col: copy in cols 1–6, mosaic V1 in cols 7–12. Copy stack: eyebrow → H1 (max 14ch) → lead (max 46ch) → buttons (Primary lg "Book a call", Secondary lg "See how it works" → `#system`) → 13px muted markets line. Floating quote cards (component 4.8): card A overlapping the mosaic's bottom-left edge (left −48px, bottom 56px), card B top-right of the mosaic (right −24px, top 24px). Hero glow behind the mosaic. Padding-top 140px, bottom 64px.
2. **Vertical marquee** [B, ruled top and bottom] (M1).
3. **Problem** [B] (`#problem`). Section header left (cols 1–7). Below: three short problem points in a 3-column row (each: mono label, H4, one line). Below that: V2 side by side. Caption line centred under V2.
4. **Embedded team** [W] (`#embedded`). Header (cols 1–7). V3 full width. Then a 6/6 "We do / You do" pair of cards (We do: base card with 6 check rows; You do: ink card with 3 rows and the "Your time" note). Then the comparison table (component 4.11) under its own H3, full width, footnote.
5. **The system** [B] (`#system`). Header. V4 full width. Then five channel cards (component 4.5, each with a mini visual: LinkedIn bubble pair; domain row with Pass chips; call brief snippet on ink; before/after headline pair; trigger pill). Text link under the grid "See how each channel is set up →" `/services/`.
6. **The craft** [W] (`#craft`). Header with Example pill aligned right. 3 × 2 grid of craft tiles (V14). Then a 5/7 split: left H3 + lead + 4 check lines about the weekly report; right V11 (M4).
7. **Compounding** [B] (`#compounding`). Header. Three phase cards in a row (timeline component, horizontal, phase chips "MONTH 1", "MONTH 2", "MONTH 3+"). V12 chart full width under them. A 15px muted note with a small icon under the chart.
8. **Proof** [B, ruled top] (`#proof`). Centred header. Stats row (4.9). Featured quote (Colin R.) full width. Then the other two testimonials 2-up. Whole section hidden if no stats and no testimonials; parts hidden individually when empty.
9. **Who we work with** [W] (`#who`). Header with right-aligned text link "See every industry →". Vertical wall (4.7). Under it, a row of four market chips (flag-free; text chips "United States", "United Kingdom", "UAE", "Australia").
10. **FAQ** [B] (`#faq`). 5/7 split, component 4.12.
11. **CTA band** [Y] (`#cta`). Component 4.17.
12. Footer.

### 8.2 Services (`/services/`, `page-services.php`)

1. **Hero** [D]. Centred, max 820px: eyebrow, H1, lead, then the **channel tab rail**: five pills (secondary sm style; active = ink) linking to `#linkedin`, `#cold-email`, `#cold-calling`, `#branding`, `#automation`. The rail becomes sticky (top 84px desktop / 76px mobile, `--bg` at 92% with backdrop blur, bottom `--line` rule) once the hero scrolls past (M9).
2. **Foundation** [B] (`#foundation`). Header left. Horizontal timeline, 4 steps (component 4.10), step 2 carries a "You" tag ("approve"), step 4 a "You" tag ("take the meeting"). To the right on ≥ 1200px (or below on smaller screens) V13 approval queue, 380px wide.
3. **Channel sections**, five of them, each with the same skeleton (alternate B and W backgrounds starting with B for LinkedIn; cold email gets W and double length):
   - Top: eyebrow with index ("01 · LinkedIn outreach"), H2, lead (cols 1–7).
   - Body 5/7 split (visual on the right for 01, 03, 05; on the left for 02 and 04): text column = "How we set it up" ordered list (numbered 01–06 in mono, H4 + one line each, 20px gap, thin `--line` rules between items). Visual column = the channel visual, sticky (`top: 140px`) on ≥ 1200px while the list scrolls.
   - Below: a 3-column row of "What's different" cards (small cards, each with a `i-check-circle` icon, H4 and one line).
   - Then a "We do / You do" strip: two side-by-side panels (We do: `--surface` card; You do: `--yellow-100` card with ink text), each a short list.
   - Fact chips row (mono 12px, `--line-strong` border pills) under the H2 where copy provides them.
   - **Cold email** (`#cold-email`) runs longer: its "How we set it up" list is split into four sub-groups with H3 subheads (The sending system, The list, The writing, The watch), V6 sits next to the first two groups and V7 spans full width between "The list" and "The writing". The 5,000–10,000 stat (client to confirm) sits as a single stat block next to the H2.
   - Visuals: LinkedIn V5; Cold email V6 + V7; Cold calling V8; Branding V9; BD automation V10.
4. **Every engagement includes** [W] (`#included`). 5/7: left header + 5 check rows; right V11 report (static, no M4 on this page).
5. **Compounding reminder** [B]. Compact: H3 + one line + V12 chart at 220px height. Link to home `#compounding` not needed.
6. **CTA band** [Y].

### 8.3 Who we serve (`/who-we-serve/`, `page-who-we-serve.php`)

1. **Hero** [D]. Left-aligned copy (cols 1–7); right (cols 8–12): the vertical wall in compact 2 × 4 form acting as a jump menu to the cards below.
2. **Verticals** [B] (`#verticals`). Intro line, then 8 vertical cards (4.5) in a 2-column grid (≥ 768px), each with `id` = slug (`offshore-accounting`, `it-services`, `saas`, `fractional-cfo`, `design-studios`, `data-engineering`, `ai-ml`, `proptech`). The first card (Offshore accounting) spans full width with an extra line about the accounting roots (copy provided).
3. **Markets** [W] (`#markets`). Header. V15 four clocks. Under them, a 3-column row of "What we adjust per market" points.
4. **Not listed?** [B]. Single centred card (max 760px): H3, one line, secondary button to `/contact/#message`.
5. **CTA band** [Y].

### 8.4 Team (`/about/`, `page-about.php`, page title "Team")

1. **Hero** [D]. Left copy (cols 1–7); right (cols 8–12) a stat stack of two stat blocks (Customizer stat 3 "17 specialists" and stat 4 "60+ B2B clients"), each in a base card. Hidden if empty.
2. **Story** [B] (`#story`). 5/7: left eyebrow + H2; right two short paragraphs.
3. **Principles** [W] (`#principles`). Header. 3 × 2 grid of base cards: number in mono, H3, one line.
4. **Team grid** [B] (`#team`, keep `#teamGrid`). Header, then the grid (4.14). Empty state (no members): a single wash card "Team profiles are on their way." (copy provided).
5. **How we work with clients** [W] (`#rhythm`). Header. Horizontal timeline of 5 steps. Under it, V11 at reduced width (max 860px, centred).
6. **Two doors** [B]. Two cards side by side: "For clients" (base card, primary button) and "For candidates" (ink card, yellow button).
7. **CTA band** [Y] is omitted here (the two doors replace it).

### 8.5 Work with us (`/join/`, new `page-join.php`)

1. **Hero** [D]. Left copy (cols 1–7) with two buttons (Primary "See open roles" → `#roles`, Secondary "Apply now" → `#apply`). Right (cols 8–12): a small mock frame "Your first week" (Example) listing 4 checklist rows (copy provided).
2. **What it's like** [B] (`#culture`). Header. 2 × 2 grid of base cards.
3. **Roles** [W] (`#roles`). Header, then five role rows. Each row is a base card with a 3-column internal layout at ≥ 960px (role name / what you'll do / what we look for; stacked below 960px) and a text link "Apply for this role →" that jumps to `#apply` and preselects that role's chip (link carries `data-role="research"` etc.; JS checks the chip; without JS it just jumps). Do not show contract type, location or salary chips (none confirmed). Build the role list as one PHP array (`gb_roles()` in `inc/content.php`) so the client can edit it in one place.
4. **How hiring works** [B] (`#hiring`). Horizontal timeline, 4 steps.
5. **Apply** [W] (`#apply`). 7/5 split: left the form `#joinForm` in a base card; right a sticky ink card with "What we look for" bullets and the email fallback line.
6. No CTA band; the footer follows.

### 8.6 Get started (`/contact/`, `page-contact.php`, title "Get started")

1. **Hero** [D]. Centred H1 + lead. Under it, three route cards in a row (link cards): Book a call (`#book`, ink card with yellow arrow), Send a message (`#message`), Hiring a vendor? (`/find-a-partner/`, wash card).
2. **Book** [B] (`#book`). 5/7: left H2 + lead + "Bring to the call" list (3 checks); right: if Customizer `booking_url` is set, a Calendly inline embed in a mock-style frame (no Example pill; title "Book a time", 680px tall, `loading="lazy"`), with a 13px line under it "Can't find a time? Send a message →". If not set, the `#callForm` fallback form (fields in `CONTENT.md`).
3. **Message** [W] (`#message`). 7/5: left `#msgForm` in a base card; right the **Contact details** card (`--surface`): email with a Copy button (toast "Email copied"), two phone / WhatsApp numbers as `tel:` links, LinkedIn, hours, reply-time line. Each row: mono label, value 16px.
4. **Find a partner strip** [B]. A single wash card full width: H3 + line + secondary button.
5. Footer (no CTA band on this page).

### 8.7 Find a partner (`/find-a-partner/`, `page-find-a-partner.php`)

Not in the main nav. Linked from the footer ("More") and from Get started. Keep the v1 structure, restyled and tightened:
1. **Hero** [D]. 6/6: left eyebrow, H1, lead, the "sentence form" (`#heroBrief`: inline selects styled as underlined ink text with chevrons, 1.25rem, and a primary button "Start my brief"); right V16.
2. **How it works** [B]. Horizontal timeline, 3 steps.
3. **What we cover** [W]. 4 category cards (2 × 2), each with icon chip, H3, service chips, mono 12px note line. Then a full-width "How we check every firm" card with 4 check items in a 2 × 2 grid, and a small wash card "Free for buyers" with one line.
4. **Brief** [B] (`#brief`). Wizard `#matchWiz` + sticky summary (4.13). Success `#briefDone`.
5. **FAQ** [W]. 4 questions, component 4.12.
6. Footer (no CTA band).

### 8.8 404 (`404.php`)
Component 4.18. Single section [D], min-height 70vh, content centred vertically.

### 8.9 Generic page (`page.php`: Privacy, Terms)
Hero [D] with H1 only (no accent), then `.wrap-narrow` content with styled `h2` (`--fs-h3`), `p`, `ul`, `a` (ink, underlined). No CTA band.

---

## 9. Accessibility checklist (build must pass)

- One H1 per page; headings in order; the accent `<em>` is inside the heading text so it reads naturally.
- Skip link "Skip to content" (visible on focus, top-left, ink pill).
- All colour pairs as in §2.1; never rely on colour alone (chips have text, comparison marks have text).
- Focus visible everywhere; nav panel and dialogs trap focus and restore it.
- Forms: real labels, `aria-describedby` for help and errors, `autocomplete` attributes, error summary with `role="alert"`.
- Motion as §6 with reduced-motion fallbacks; loops pause off-screen.
- Mock-ups: wrapped in `<figure>` with a short `sr-only` caption; decorative SVGs `aria-hidden="true"`.
- Lighthouse targets on mobile: Accessibility ≥ 95, Performance ≥ 90 (fonts preconnected, one CSS file, JS deferred, no layout shift from fonts: `font-display: swap` plus `size-adjust`-free fallbacks set with matching line-heights).
