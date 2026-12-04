# 2026 Visual Redesign — What Changed

Scope: **design tokens only.** No PHP business logic, database schema, auth, or
payment code was touched. Everything below flows through the existing
`--variable` architecture in `assets/css/style.css`, so it cascades to all 5
portals, every page, and the 3D trainer scene automatically.

## Color (`assets/css/style.css` `:root`)
| Token | Old | New |
|---|---|---|
| `--primary` | `#FF6B1A` | `#FF5722` *(now matches the value already documented in `BRAND.md` — resolves a pre-existing doc/implementation mismatch)* |
| `--primary-hover` | `#E85D00` | `#E64A19` |
| `--primary-hot` | `#FF3D00` | `#FF3B30` |
| `--bg` / `--bg2` / `--bg3` | `#0F1115` / `#16181D` / `#1E2128` | `#0D0F14` / `#151822` / `#1D212C` (slightly deeper) |
| `--accent-lime` *(new)* | — | `#C6FF3D`, text-safe variant `#4E6B14` on light |

All 226 hardcoded copies of the old orange (CSS, inline PHP styles, the 3D
scene lighting in `titan3d.js`/`player.js`, and the brand SVG logos) were
swept to match — nothing was left half-migrated. Every new/changed color was
run through a WCAG contrast check (dark bg + white, both themes) before
landing; see inline comments next to each `-text` token in `style.css`.

## Typography
- `--font-disp`: Russo One → **Bricolage Grotesque** (headlines, stat numbers)
- `--font-tech`: Rajdhani → **Space Grotesk** (nav, badges, labels, buttons)
- `--font-body`: Manrope — unchanged

Reasoning: the old pairing read as arcade/esports. Bricolage + Space Grotesk
keeps the bold, energetic feel but reads as modern fitness-SaaS instead —
closer to the reference direction (CoreFit / Phenomenon Studio-style).

## Cards & elevation
- `--card-radius`: 18px → 20px, new `--radius-xl` (30px) for hero-scale surfaces
- Card hover states: flat black shadow → shadow + soft warm glow
  (`color-mix(in srgb, var(--primary) 10%, transparent)`)

## Hero
- Headline gradient span: 2-stop orange→gold → 3-stop hot-red → primary → lime
- Bottom corner radius 24px → 28px

## Assets
- `assets/videos/hero-loop.mp4` was 4K @ 31 Mbps (**136 MB** — the single
  biggest performance problem on the homepage). Re-encoded to 1080p, audio
  stripped (the tag is `muted` anyway): **7.3 MB**, same visual quality in
  browser. This alone will meaningfully speed up the homepage's first load.
- Note for later: that video's baked-in footage carries an "Iron Industry
  Gymnasium" watermark in the corner (stock footage artifact, pre-existing —
  not something this pass introduced). Worth swapping the clip itself at some
  point.

## Not included in this zip
`.git/`, `_audit/`, `tmp/ui-preview/` were left out of the download (dev
history / stale pre-redesign screenshots / browser cache — ~290 MB combined,
none of it read by the running app). Your original upload still has all of
it if you need it.
