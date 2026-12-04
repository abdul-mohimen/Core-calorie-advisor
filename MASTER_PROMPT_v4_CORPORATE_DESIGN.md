# CORE CALORIE ADVISOR — MASTER PROMPT v4 (CORPORATE / PROFESSIONAL DESIGN PASS)

**Scope:** design-only. Fonts, colors, imagery, cards, spacing, motion, copy tone — har portal.
**Not in scope:** business logic, routes, DB schema, 3D engine mechanics, security, payments. Agar
koi cheez behtar dikhne ke liye code-structure change maangti hai (class rename, markup wrap), wo
theek hai — lekin **koi feature add/remove/rewire nahi**.
Ye document `MASTER_PROMPT_v3_PREMIUM.md` ke Phase B, C aur N ko **supersede** karta hai jahan wo
visual/brand direction se related hain. Baaki phases (D, E, F, G, H, J, K, L, M — 3D engine, security,
dead-weight, wiring) waise hi rehte hain, unse koi tasalluq nahi.

---

## 0. SABSE PEHLE — EK BADA DECISION FLAG KARNA ZAROORI HAI

Aapne "Corporate / Professional" style choose kiya hai. Maine `_audit/styleguide-desktop-dark.png`,
`_audit/after/phase9/home-dark.png`, aur `_audit/after/phase10/admin-dashboard-dark.png` dekhe —
current design **deliberately esports/gaming-coded** hai:

- Dark base (`#0F1115`) + saturated neon orange (`#FF6B1A`) used as the headline color, not just accent
- Display font = **Russo One** (heavy condensed gaming face) + **Rajdhani** (tech/HUD face)
- Homepage hero: `index.php:55` → `<h1>Master Your <span class="grad-text">Calories.</span></h1>`
  over a dark industrial-gym photo, with a "Live 3D Coach" avatar panel
- Admin dashboard headline: `admin/dashboard.php:29` → `Platform <span class="grad">Command Center</span> ⚡`
- Logo (`assets/brand/logo-full.svg`): fire-gradient flame icon, "Russo One" wordmark, tagline
  "ADVISOR · PERFORMANCE INTELLIGENCE" in a tracked-out middot format
- 2.6-second "ember → ignite → shockwave" intro cinematic on every first visit (`includes/intro.php`)

Iska matlab: "Corporate/Professional" ek **cosmetic tweak nahi, ek direction reversal** hai. Ye poori
tarah legitimate hai — is platform me doctor consultations, patient records, aur Stripe payments hain,
jahan trust/credibility ek gaming aesthetic se zyada matter karti hai. Reference bhi isi taraf ishaara
karta hai (Dribbble "CoreFit — Modern Fitness Website Design" clean, editorial, restrained fitness-site
trend follow karta hai, gaming-HUD nahi).

**Is document ka poora design system isi pivot par bana hai: esports/gym-bro → confident health-tech
corporate.** Agar ye galat assumption hai — agar aapko sirf orange/dark ko thoda "polish" karna tha,
poori esports identity (flame, ignite intro, 3D coach framing) rakhte hue — to Section 12 ke Open
Questions se pehle ruk kar bata dijiye. Warna is prompt ko as-is le kar implementation shuru ki ja
sakti hai.

---

## 1. FORENSIC FINDINGS (jo maine actually padha, path:line ke saath)

| # | Finding | Evidence |
|---|---|---|
| 1 | Design tokens defined but 27 of them referenced-yet-undefined elsewhere (README's own audit) | `README.md` Phase 4 row — 575 `var()` refs → 27 undefined tokens, "the actual cause of unreadable text" |
| 2 | Hardcoded hex bypassing the token system | 520 site-wide (README audit) |
| 3 | Inline `style=""` attributes | **651** counted directly (`grep -ro 'style="' -r .`) — higher than README's last count of 596/267, so this grew, not shrank |
| 4 | Two styling systems fighting each other | Tailwind CDN still `<script>`-loaded in `config/config.php` and `includes/header.php`, alongside the `.cca-*` token system |
| 5 | Flat elevation hierarchy | `shadow-xl` used 11× — "ye hierarchy khatam kar deta hai" already self-diagnosed in v3 Phase N |
| 6 | Heavy uppercase reliance | `text-transform: uppercase` appears 68× across `assets/css/*.css` |
| 7 | Single-word gradient-accent headline (generic AI-design tell) | `index.php:55`, repeated at `admin/dashboard.php:29` via `.grad` / `.grad-text` |
| 8 | Eyebrow-label pattern above headings | `index.php:54` `<span class="eyebrow">Precision nutrition meets 3D coaching.</span>` |
| 9 | Old product name still shipping | `auth/login.php:44`, `auth/register.php:55` (per README) — nav also literally renders "CORECALORIE" as one word in the screenshots, not "Core Calorie Advisor" |
| 10 | Portal identity-color system already exists and is genuinely good bones | `assets/css/layout.css:168-172` — admin=info(blue), doctor=success(green), patient=violet, trainer=cyan, member=primary(orange). **Keep this pattern, refine the hues.** |
| 11 | Logo tagline uses a middot meta-string | `logo-full.svg:16` → `"ADVISOR · PERFORMANCE INTELLIGENCE"` |
| 12 | Video-heavy hero assets | `assets/videos/` = 153MB (`hero-loop.mp4`, `hero-loop-mobile.mp4`, gym b-roll) — flag for reshoot/compression, not this pass's job to re-encode, but new hero direction (§5.1) doesn't require autoplaying video |

---

## 2. DESIGN PLAN — TOKENS

### 2.1 Color (6 core + 5 portal accents — every value is a decision, not a default)

| Token | Hex | Role |
|---|---|---|
| `--ink` | `#12161C` | Dark neutral — text on light, dark-mode surface base |
| `--paper` | `#F5F7FA` | Light neutral — page background (cool, not the cliché warm-cream) |
| `--pine` | `#1F5F4E` | **New primary/brand anchor** — trust, primary buttons, links, nav |
| `--ember` | `#E85D2C` | Heritage accent, refined from `#FF6B1A` — energy moments only: streaks, one CTA per view, not headlines |
| `--slate` | `#5B6472` | Mid neutral — secondary text, borders |
| `--mist` | `#E7EBEF` | Light neutral — card hairlines/dividers on paper bg |

Semantic (functional, reuse portal hues where the meaning overlaps):
`--success: #1F9D6F` (shares family with Doctor accent — both mean "healthy/good")
`--warning: #D99A3D` · `--danger: #D6483F` · `--info: #3771C8` (shares family with Admin accent)

Portal identity (same pattern as today, hues refined out of neon territory):

| Portal | Accent | Hex |
|---|---|---|
| Member | Ember | `#E85D2C` |
| Trainer | Amber | `#C17A22` |
| Doctor | Clinical | `#1F9D6F` |
| Patient | Violet | `#6E58A8` |
| Admin | Steel | `#3771C8` |

**Why this over keeping neon orange everywhere:** orange stops being legible as "special" the moment
it's also the h1 color, the badge color, and the button color. Pulled back to ~10% of the palette's
visual weight, it reads as an intentional signature instead of the whole personality.

**Why not warm-cream+serif or navy+neon-green (the two most common AI-redesign defaults):** neither
fits a platform that's simultaneously a coaching product and a clinical one — Pine reads as vitality
without slipping into a purely medical, sterile blue/white anywhere.

### 2.2 Typography

Drop: `Russo One`, `Rajdhani`, `JetBrains Mono` (3 font files removed).
Keep: `Manrope` — already loaded, already doing the body-text job well.
Add: **`Bricolage Grotesque`** for display — headings, hero numbers, dashboard stats, nav wordmark.
It has enough personality (slightly warm, confident terminals) to carry a hero headline without
reaching for the condensed-gaming-face or the generic-grotesque-default (Inter/Helvetica) options
BRAND.md floated. Net effect: **fewer font files loaded than today**, not more.

Modular scale, 1.25 ratio, 16px base:

```
--text-sm    13px   Manrope 400   — meta, timestamps, helper text
--text-base  16px   Manrope 400   — body
--text-lg    20px   Manrope 500   — lead paragraphs, card titles
--text-h4    25px   Bricolage 600 — section headings
--text-h3    31px   Bricolage 600 — portal page titles
--text-h2    39px   Bricolage 600 — marketing section headers
--text-h1    49px   Bricolage 700 — hero headline, dashboard hero numbers
```

Sentence case for all UI copy, headings, buttons, badges. Remove the 68 `uppercase` transforms except
where a label is genuinely a short system tag (e.g. a 2-letter status chip) — even then prefer
sentence case with a colored dot/icon over shouting in caps.

### 2.3 Layout concepts

**Marketing hero — replace the "big claim + stat wall + dark photo" default:**
```
┌─────────────────────────────────────────────┐
│  logo    Home Workouts Nutrition Trainers    │  ← nav, paper bg, hairline bottom border
├─────────────────────────────────────────────┤
│                                               │
│   A calorie plan a doctor would               │  ← left-aligned, h1, sentence case,
│   actually sign off on.                       │    no single-word color accent
│                                               │
│   Track meals, train with a live 3D coach,    │  ← 1 supporting sentence, --text-lg
│   and loop in a trainer or doctor when you    │
│   want a second opinion.                      │
│                                               │
│   [ Start free ]  [ See how it works ]        │  ← 1 primary (Pine), 1 ghost — no arrow suffix
│                                               │
├──────────────────┬────────────────────────────┤
│  quiet stat row: 120+ workouts · 50k members  │  ← --text-sm, --slate, single line, no icons-in-boxes
└──────────────────┴────────────────────────────┘
        [ 3D coach panel sits right-aligned, in a bordered card, well-lit
          neutral studio background — not the dark industrial gym photo ]
```
Left-aligned, not centered — a coaching/advisory product reads more credible left-aligned with real
sentence structure than centered-and-punchy like a game launch page. One accent color moment: the
primary button. Everything else in Ink/Slate/Paper.

**Portal dashboard — replace "Command Center" energy with a status brief:**
```
Good morning, [name].                    ← Bricolage h3, sentence case, human
Here's where things stand today.         ← --text-lg, --slate

[ stat ]  [ stat ]  [ stat ]  [ stat ]    ← flat elevation, tiered per §3
─────────────────────────────────────
[ quick actions ]        [ activity/queue ]
```
No "⚡", no "Command Center", no gradient span. A dashboard's job is to be scanned in 3 seconds, not
to feel like a boss-battle screen.

### 2.4 Motion

One easing token (`cubic-bezier(0.32,0.72,0.28,1)` — already used in `intro.php`, keep it, it's a good
curve), 3 durations (120/240/420ms). Scroll reveals: one 60ms-stagger pass per section, not per card,
not on every scroll re-entry. Replace the 2.6s ember/ignite/shockwave intro cinematic with either
nothing (fastest, most professional default) or a single ≤600ms wordmark fade-and-settle — no bloom,
no embers, no shockwave. This single change also removes the "once per session" `sessionStorage` logic
complexity for something a returning professional user will find tiresome on visit #2 anyway.

### 2.5 Imagery

Replace dark industrial-gym stock photography and the tight-suit 3D-avatar close-up as the hero's
main visual weight with: real, well-lit photography of people training and consulting (varied ages/
bodies — this product's users include patients and doctors, not only gym-goers), used at normal
exposure, not moodily darkened. The 3D coach stays (it's a functional differentiator, not a design
call) but gets a calmer frame: neutral studio backdrop, soft even lighting, presented in a bordered
card rather than floating over a busy photo. Icons: one consistent outline icon set, single stroke
weight, no mixed filled/outline styles.

---

## 3. COMPONENTS

**Elevation — 3 tiers, replacing `shadow-xl` everywhere:**
- `flat` — inline content blocks, table rows. No shadow, `1px solid var(--mist)` border only.
- `raised` — default card. `0 2px 8px rgba(18,22,28,0.06)`, `var(--mist)` border.
- `floating` — modals, dropdowns, the one "featured" card on a page. `0 12px 32px rgba(18,22,28,0.12)`.

Every card on a given page picks exactly one tier. A dashboard's stat cards are `flat`; the one card
you want someone to act on is `raised`; nothing needs `floating` outside of overlays.

**Buttons:** primary (Pine fill), secondary (outline, Ink text), ghost (text-only). One primary button
visible per view — the current pattern of orange-filled buttons stacked next to each other (see
`START TRAINING` + `GO PRO` both bidding for attention on the homepage) goes away. No arrow-suffix
convention on CTA text.

**Badges/status pills:** sentence case, colored dot + label instead of solid-color all-caps chip
(`ON TRACK`, `PRO TOOL`, `INTENSE` → `On track`, `Pro tool`, `Intense`, each with a small dot in the
relevant semantic/portal hue instead of a loud filled background).

**Forms:** keep current validation behavior (functionality freeze), restyle borders/focus rings to
`--pine` focus outline at 2px, error state uses `--danger` text + icon, not just a red border.

**Empty & loading states:** every list/table gets a real empty state (one line + one action), per
v3's own Phase N item — this pass actually designs them instead of leaving them blank. Loading =
skeleton shimmer using `--mist`, not spinners.

**Tables (admin user-management, exercise-library, appointments-master):** hairline row dividers
(`--mist`), no zebra-striping, right-align numeric columns, sentence-case column headers (not caps).

---

## 4. BRAND MARK — REFINE, DON'T REPLACE

Keep the ring (core/progress) + flame (calorie/energy) concept — it's a genuinely good idea, it's just
executed in gaming-gradient orange-red-yellow right now. Refine:
- Flame shape rendered in a single `--ember` fill or a two-stop `--ember`→`--pine`-tinted-dark gradient
  instead of the red→orange→yellow fire gradient
- Wordmark reset in `Bricolage Grotesque` (drop Russo One) — check optical alignment again once the
  face changes, letterforms will sit differently
- Drop the `"ADVISOR · PERFORMANCE INTELLIGENCE"` middot tagline entirely, or replace with a plain
  sentence-case line with no middot separator, only if a tagline is wanted at all
- Fix the name: full wordmark should render **Core Calorie Advisor**, not "Core Calorie" + a separate
  tagline standing in for the third word — this also resolves the README's "old name still shipping"
  item for the two files it named
- Re-verify at 16/24/48/128/512px per BRAND.md's own minimum-size rule once weight changes

---

## 5. PORTAL-BY-PORTAL DIRECTION

### 5.1 Marketing site (`index.php`, `pages/about.php`, `features.php`, `pricing.php`, `contact.php`,
`faq.php`, `trainers.php`, `community.php`, `endorsements.php`)
New hero per §2.3. Drop the eyebrow-label + gradient-span pattern site-wide (it appears beyond just
the homepage — grep `class="eyebrow"` and `grad-text|class="grad"` across `pages/*.php` before
declaring this done). Pricing cards: keep functionality (plan comparison, PRO gating), restyle to the
new elevation tiers — currently-identical rounded-shadow cards become one `raised` recommended-plan
card + `flat` cards for the rest.

### 5.2 Auth (`auth/login.php`, `register.php`, `forgot-password.php`)
Simplify: centered `raised` card on `--paper`, no dark gym photo backdrop needed here — this is a
utility screen, not a marketing moment. Fix the old-name string at `login.php:44` and `register.php:55`
while touching these files (copy fix, not logic).

### 5.3 Core app pages (`pages/workouts.php`, `nutrition.php`, `calculators.php`, `player.php`,
`scanner-body.php`, `scanner-food.php`, `shop.php`, `cart.php`, `checkout*.php`)
Highest inline-style concentration per the audit (340 hex + 267 inline in `pages/` alone) — this is
where the token migration has the most work. Card grids (workout cards, shop cards) move to the
3-tier elevation system; keep the workout player's timer/rest mechanics untouched, restyle its chrome
only (ring color → `--pine`/`--ember` instead of pure orange-on-black).

### 5.4 Member portal (`member/*.php`)
Accent = Ember. Dashboard greeting per §2.3's status-brief pattern instead of a hero banner. Diet
planner and appointments keep current layout structure, get new tokens.

### 5.5 Trainer portal (`trainer/*.php`)
Accent = Amber. Routine-creator and earnings/payouts are data-entry-heavy — prioritize the table and
form restyle here over decorative elements.

### 5.6 Doctor portal (`doctor/*.php`)
Accent = Clinical green. This is the portal where "corporate/professional" matters most literally —
consultations and patient-queue screens should read closer to a calm clinical tool than a gym app.
Lowest visual noise of all five portals: fewer accent moments, more `--ink`/`--slate` text hierarchy.

### 5.7 Patient portal (`patient/*.php`)
Accent = Violet. Vitals-log and prescriptions are sensitive-feeling content even without real medical
claims attached — same restraint as the doctor portal.

### 5.8 Admin portal (`admin/*.php`)
Accent = Steel. Kill `admin/dashboard.php:29`'s "Command Center ⚡" headline and gradient span first —
it's the single most gaming-coded string in the whole codebase. Revenue/monetization screens (Stripe)
should look like a finance tool: right-aligned numbers, `flat` tables, no decorative icons next to
dollar amounts.

---

## 6. WHAT THIS PASS EXPLICITLY DOES NOT TOUCH

- `.env`, credentials, DB schema, migrations
- CSRF/auth/session logic, role checks, API response shapes
- 3D engine internals (`titan-rig.js`, `titan3d.js`, `.glb` files) — Phase D/E/F's job, not this one
- Workout timing/rest logic, calculator formulas
- Stripe/checkout business logic
- Any new npm/composer/CDN dependency beyond the one font swap in §2.2 (which is a swap, not an
  addition — net fonts loaded goes down)

---

## 7. VERIFICATION PLAN

1. Regenerate `_audit/styleguide.html` → new `_audit/styleguide-desktop-{dark,light}-v4.png`,
   `-mobile-` too, same format as the existing ones, for direct before/after comparison.
2. `grep -rc "shadow-xl"` → 0. `grep -rc "text-transform:\s*uppercase"` → down from 68 to only
   genuine short-tag cases. `grep -ro 'style="' -r . | wc -l` → materially down from 651.
3. `grep -rln "cdn.tailwindcss\|tailwindcss.com"` → 0 files.
4. Contrast check every text/background pair at WCAG AA — the last round shipped a token bug that
   failed this (`--text-2` fixed in a comment in `style.css`); don't repeat that with the new tokens.
5. Cross-portal screenshot sweep: all 5 portal dashboards + marketing home + one auth page, light and
   dark, desktop and 375px mobile.
6. Confirm `auth/login.php:44` and `auth/register.php:55` render "Core Calorie Advisor", not the old name.

---

## 8. SUGGESTED EXECUTION ORDER

1. Tokens (`style.css` root variables) + font swap — everything downstream depends on this
2. Component layer (buttons, badges, cards, forms, tables, empty/loading states)
3. Marketing site + auth
4. Five portals (order doesn't matter much between them; doctor/patient share the most visual
   restraint so doing them back-to-back is efficient)
5. Brand mark refinement + intro cinematic replacement
6. Verification sweep (§7)

Follow `CLAUDE.md`'s existing phase-report format for each step (What I found / What I propose /
Files I will touch / Verification plan / Roman Urdu summary) — no reason to abandon a working
convention for this pass.

---

## 9. OPEN QUESTIONS (max 3)

1. **The big one from §0** — full pivot away from esports/gaming visual language (confirmed by your
   "Corporate/Professional" choice + the reference links), or keep the 3D-coach/gaming framing and
   only calm down the color/type? This document assumes the former.
2. Exact `--ember` value — keep brand-heritage `#FF6B1A` untouched for zero drift, or adopt the
   slightly deeper `#E85D2C` proposed in §2.1 for a less neon feel? Either works with the rest of
   this system.
3. `assets/videos/` hero loops (153MB) — reshoot/re-edit to match the new calmer imagery direction,
   or keep the current footage and just remove the dark-overlay treatment around it? Reshooting is
   outside a pure design-token pass; flagging so it doesn't get silently dropped or silently done.

---

## Roman Urdu summary

Zip mila, poora project padha — ye ek PHP fitness+health platform hai jisme 5 portals hain (member,
trainer, doctor, patient, admin), aur already ek `MASTER_PROMPT_v3` maujood hai jo esports/gaming
identity ke around bana hai (dark, neon orange, Russo One font, ignite intro, 3D coach). Aapne
"Corporate/Professional" style chuna, jo asal me is poori esports identity se ek bada shift hai —
maine wo tension Section 0 me clearly likh diya hai, silently override nahi kiya. Naya system: 6
core colors (Pine=naya trust anchor, Ember=refined heritage orange, Ink/Paper/Slate/Mist=neutrals) +
5 portal accent colors, do fonts (Bricolage Grotesque headings + Manrope body — Russo One/Rajdhani/
mono hata diye), 3-tier card elevation (abhi har jagah `shadow-xl` hai), aur har portal ke liye alag
direction likh di hai. Functionality, 3D engine, security — kuch bhi nahi chheda, sirf visual layer.
Section 9 me 3 open questions hain, khaas kar #1 — please confirm karein ke ye pivot hi chahiye.
