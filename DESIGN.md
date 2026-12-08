---
name: Le Bon Poste
description: A cobalt notice board in a deep ink frame, where each role is a white paper sheet held by a red pin.
colors:
  brand-cobalt: "#0047FF"
  brand-cobalt-dark: "#003AD6"
  ink-deep: "#0B1B4A"
  marker-yellow: "#FFE14D"
  pin-red: "#E63B2E"
  ice: "#EEF3FF"
  rule: "#DFE6F5"
  paper: "#FFFFFF"
  subtle: "#656D80"
  mist: "#D6DEF5"
typography:
  display:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(40px, 6vw, 92px)"
    fontWeight: 800
    lineHeight: 0.98
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "clamp(30px, 3.3vw, 48px)"
    fontWeight: 800
    lineHeight: 1.06
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "17px"
    fontWeight: 600
    lineHeight: 1.35
  body:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Archivo, ui-sans-serif, system-ui, sans-serif"
    fontSize: "13.5px"
    fontWeight: 500
    lineHeight: 1.4
rounded:
  sheet: "3px"
  note: "2px"
  print: "2px"
spacing:
  sheet-pad: "20px"
  board-gap: "26px"
  board-pad: "44px"
components:
  button-primary:
    backgroundColor: "{colors.brand-cobalt}"
    textColor: "{colors.paper}"
    typography: "{typography.label}"
    rounded: "{rounded.sheet}"
    padding: "13px 30px"
  button-primary-hover:
    backgroundColor: "{colors.brand-cobalt-dark}"
    textColor: "{colors.paper}"
  button-secondary:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "13px 30px"
  button-secondary-hover:
    backgroundColor: "{colors.brand-cobalt}"
    textColor: "{colors.paper}"
  button-marker:
    backgroundColor: "{colors.marker-yellow}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "13px 30px"
  sheet:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "24px 20px 20px"
  sticky-note:
    backgroundColor: "{colors.marker-yellow}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.note}"
    padding: "20px"
  field:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    height: "52px"
  chip:
    backgroundColor: "{colors.ice}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    height: "40px"
  form-sheet:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "48px 44px 40px"
  choice:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "16px"
  choice-selected:
    backgroundColor: "{colors.brand-cobalt}"
    textColor: "{colors.paper}"
  button-quiet:
    backgroundColor: "transparent"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    height: "40px"
  card:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "28px"
  tag:
    backgroundColor: "{colors.ice}"
    textColor: "{colors.ink-deep}"
    rounded: "{rounded.sheet}"
    padding: "4px 9px"
  sidebar:
    backgroundColor: "{colors.ink-deep}"
    textColor: "{colors.paper}"
    width: "248px"
---

# Design System: Le Bon Poste

This file covers the whole product: the public pages, the sign-in pages and the signed-in workspace under `/app` (owner, 7 December 2026). They share one set of tokens and one set of components (see Shared Components). `design/DESIGN.md` described the old workspace look and is kept only as history.

## Overview

**Creative North Star: "The Faculty Notice Board"**

The home page is the glass-cased notice board of a Tunisian engineering school, where PFE subjects and internships get pinned up. Each role is one white sheet, read sheet by sheet. The page refuses the usual job board layout: a centred headline on a navy band over a row of equal cards.

The board is cobalt felt with faint old pin holes, held in a deep ink frame. Paper sheets sit on it with small corners and a red push pin each. A yellow highlighter marks key words. Yellow sticky notes carry counts. Off the board, sections are white or ice, and the footer is deep ink. Everything is flat. Depth comes from overlap, tilt and the frame, never from shadows.

The voice is plain and local. Photos are generated scenes of people at work in Tunisia, pinned up as prints. They are never shown as real users, staff or offices.

**Key Characteristics:**
- A full-width cobalt board opens the home page and closes it; both run the whole window width.
- One paper sheet per role, pinned, with a small fixed tilt when in a row.
- Archivo: expanded and heavy for display, normal width for text.
- Yellow is for the highlighter and sticky notes only.
- Flat surfaces. No shadows, no glows, no one-sided accent borders.
- Sentence-case buttons with 3px corners.

## Colors

A saturated cobalt board, deep ink for frame and type, white paper, and two small touches of office colour: yellow marker and red pin.

### Primary
- **Board Cobalt** (#0047FF): the felt of the board, primary buttons, links and active states. It stays the brand colour on every public page. Hover darkens to **Cobalt Dark** (#003AD6).

### Secondary
- **Marker Yellow** (#FFE14D): the highlighter under key words and the sticky notes for counts. The marker button uses it on dark boards. On dark bands the `.accent` text turns this yellow.

### Tertiary
- **Pin Red** (#E63B2E): push pins only. Never text, never buttons.

### Neutral
- **Deep Ink** (#0B1B4A): the board frame (12px border), all type on paper, the footer, and field borders at 45% strength.
- **Paper White** (#FFFFFF): sheets, header, the page itself.
- **Ice** (#EEF3FF): light section bands, chips, small tags on sheets.
- **Rule Blue** (#DFE6F5): hairlines, card borders, the header rule once the page scrolls.
- **Subtle Slate** (#656D80): secondary text on white. On paper, secondary text is deep ink at 60 to 75% opacity.
- **Mist** (#D6DEF5): text on cobalt bands.

### Named Rules
**The Felt and Frame Rule.** Cobalt is the board and the action colour. Deep ink frames it. Do not put cobalt text on the board or the board's dots on anything but cobalt.

**The Yellow Is Office Supplies Rule.** Yellow is a marker stroke or a sticky note. It is never a button fill on white, a background band, or a status colour.

**The No Cream Rule.** Paper is pure white. No cream, beige or ivory anywhere.

## Typography

**Display Font:** Archivo (with ui-sans-serif, system-ui), variable weight 100 to 900 and width 62% to 125%, self-hosted
**Body Font:** Archivo at normal width
Archivo is the only font on every page, the workspace included. Poppins is no longer loaded. Resumes and letters keep their own document fonts.

**Character:** Archivo expanded (118% width) at weight 800 reads like a printed notice heading: wide, heavy and direct. Body text is the same family at normal width, calm and readable.

### Hierarchy
- **Display** (800, clamp(40px, 6vw, 92px), 0.98, 118% width, -0.025em): the home page title on the big sheet. The title is also sized to its sheet with container units (`clamp(34px, 15cqi, 84px)`) so the longest word fits.
- **Headline** (800, clamp(30px, 3.3vw, 48px), 1.06, 118% width): section titles. Inner page titles use clamp(34px, 4.4vw, 60px) at 1.04.
- **Title** (600, 17px, 1.35): a role's title on its sheet, up to three lines.
- **Body** (400, 17 to 18px, 1.6): lead text and descriptions. Keep lines to about 560 to 600px.
- **Label** (500 to 600, 13.5 to 15.5px, no tracking): buttons, tags, dates, places. Always sentence case.

### Named Rules
**The Sentence Case Rule.** No uppercase and no letter spacing anywhere: buttons, tags, table headings and small labels are all sentence case.

**The Highlighter Rule.** Key words in a title get a yellow stroke (`.marker`, 56% to 92% of the line height). A role title draws it in on hover (`.marker-draw`, 420ms). Use it on one phrase per title at most.

## Layout

The home page opens with a full-width board that fills the first screen below the white header (minimum height `clamp(620px, 100svh - 76px, 980px)`). It is a 3-column grid (1.35fr, 1fr, 1fr) with 26px gaps and 44px padding: the big head sheet spans the left column; three role sheets, a photo print, a sticky note and the flyer fill the other two.

At 1100px and under it becomes two columns with the head sheet on top. At 640px and under it is one column showing the head, the count, one role and the flyer; the other role sheets and the photo are hidden.

The closing board is a full-width cobalt band that sits flush on the footer, with one white sheet (max 760px) and a small pinned decoration on the right (hidden under 1024px). Inner pages open on a cobalt band with two pinned notes on the right. The page content width is 1216px, centred, with section spacing on a generous rhythm. Sign-in pages split the window: a sticky cobalt board panel on the left (0.9fr) and an ice wall on the right (1.1fr), where the form sits on one white form sheet held by two pins. The sheet is 460px wide for log in and the password pages and 600px for sign-up, and it never tilts. Under 900px the board panel hides, the header turns deep ink and the sheet fills the width; under 540px it keeps a 16px ice margin and its side padding drops to 20px.

Sheets in a `.pinned-row` tilt in a repeating set of fixed angles (-1deg, 0.8deg, -0.5deg, 1.1deg). Board items use their own small tilts (-1.6deg to 1.4deg).

## Workspace

The workspace is where people get things done (Operate mode), so the board shows up once and everything else is quiet paper on ice.

- **Shell:** a 248px deep ink sidebar on the left with the white wordmark, links in white at 75% (white on hover, white at 10% behind), and the current page as a cobalt fill with white text. Group names (like Admin) are 12.5px white at 50%. Counts are small marker-yellow tags with deep ink text. Under 900px the sidebar becomes a drawer over a deep ink scrim at 50%.
- **Top bar:** white, 64px, a Rule Blue hairline under it: the search field, the language menu, credits, notifications and the account menu.
- **Page:** ice background, content up to 1200px wide with 32px side padding (20px on phones).
- **Page header:** the title in display type (800, 118% wide, clamp 28px to 40px, deep ink), one plain line under it in deep ink at 70%, actions on the right. No label above the title.
- **Dashboard:** opens on a contained board: cobalt felt in an 8px deep ink frame, a white sheet held by two pins with the welcome and the main actions, and yellow sticky notes with the counts (applications, interviews, saved roles or open roles). It is the only workspace page with pins or tilts.
- **Cards:** white paper, 3px corners, no border on ice, 28px padding (20px on phones). A card title is 20px at weight 700. Parts inside a card are split by Rule Blue hairlines.
- **Lists and tables:** rows split by Rule Blue hairlines, ice on hover. Column headings are 13px deep ink at 60%, sentence case.
- **Menus and popovers:** white, 3px corners, a 1px deep ink border at 15%, no shadow.
- **Notices:** a tint with an icon (ice, green-50, amber-50 or red-50) and dark text of the same hue. Never a coloured side bar.
- **Empty states:** a 48px ice square with an icon, a short title, one line and at most one button.
- **Dialogs:** a white sheet with 3px corners over deep ink at 50%.

## Shared Components

**The One Component Rule.** Every job has one component, used on every page, public, sign-in and workspace alike. Never write a second button, field or tag; change the shared one instead (owner, 7 December 2026).

| Job | Component | Notes |
|---|---|---|
| Buttons and button-looking links | `Components/Ui/Button.vue` | `variant`: primary, secondary, light, ghost, marker, danger, quiet. `size`: md or sm. `square` for icon-only buttons (with an `aria-label`). `block` for full width. `href` makes it a link (`external` for other sites). |
| Labelled form controls | `Components/Ui/Field.vue` | input, select or textarea with label, hint, error, "optional" and password reveal. Raw controls that cannot use it take the same `.fld` class. |
| Checkboxes | `Components/Ui/Checkbox.vue` | 18px, 3px corners, cobalt when checked. |
| White surfaces | `Components/Ui/Card.vue` | Paper card; `href` makes it a linked card that lifts 2px. |
| Tags, badges and statuses | `Components/Ui/Tag.vue` | `tone`: neutral, brand, success, warning, danger, marker. `StatusPill` uses it. |
| Page titles | `Components/Ui/PageHeader.vue` | The workspace header; public inner pages use its `board` form (the cobalt band with pinned notes). |
| Menus, pagination, logos | `Ui/Menu.vue`, `Ui/Pagination.vue`, `Ui/CompanyLogo.vue` | |

Styles for these live in one place each: `.cta` (buttons), `.fld` and `.ck` (fields and checkboxes) in `resources/css/elements.css`. Pages never restyle them.

## Elevation & Depth

Flat. There are no shadows anywhere on these pages. Depth comes from layering paper on the felt, the thick ink frame, the red pin at the top of each sheet and a small tilt. State changes use a 2px lift and a colour change, never a shadow.

### Named Rules
**The No Shadow Rule.** Do not add box-shadow, drop-shadow or glows to any public surface. A hover lifts the sheet 2px (`translate`) and that is all.

**The Tilt Only on Short Text Rule.** Tilts are small and fixed. Sheets that hold long text (articles, forms, descriptions, the sign-in form) stay square.

## Shapes

Paper corners. Sheets, buttons, fields, chips and cards have a 3px radius (`--radius-sheet`). Sticky notes and photo prints have 2px. Pins are 16px circles with a light spot (a radial highlight, no shadow). The board frame is a square 12px deep ink border (8px on phones). Full circles appear only on pins and the FAQ toggle.

A print is a photo with a 10px white border. The tear-off strips on the flyer are six equal cells with dashed deep ink lines at 30% and vertical text.

## Components

### Buttons
- **Shape:** 3px corners, 13px 30px padding, 15.5px at weight 600, sentence case, no letter spacing. Small buttons use 13.5px.
- **Primary:** cobalt fill, white text. Hover darkens to Cobalt Dark and keeps white text.
- **Secondary:** white fill, Rule Blue border, deep ink text. Hover fills cobalt with white text.
- **Marker:** yellow fill and border, deep ink text. Hover turns a deeper yellow (#F2CF00). Used on dark boards.
- **On the closing sheet:** the light and ghost buttons passed in by pages are remapped to primary and secondary, because the sheet is white.
- No button turns clear on hover.

### Role Sheet
A white sheet with a pin at top centre. Top row: company logo (40px, 3px corners) and a small ice tag with the kind. Then the title (up to three lines, with the highlighter that draws on hover), company, posted date, place with a map pin icon and a small arrow. Hover or keyboard focus lifts it 2px.

### Sticky Note
Yellow, 2px corners, 20px padding. A big count in display type (60px) and one short line. It is a link and lifts 2px on hover.

### Photo Print
A pinned white frame with a 10px border around a generated photo. It is decorative and has empty alt text.

### Flyer
A pinned sheet with two lines of text (a question and the action, whose words draw a highlighter on hover) over six tear-off strips that repeat the site name. It links to posting a role.

### Inputs / Fields
- **Style:** 52px high, white, 3px corners, deep ink border at 45%, 15px text, icon on the left (18px).
- **Focus:** cobalt border and a 2px cobalt outline. No glow.
- **Search form on the head sheet:** a search field, a type select and a primary button in a grid, with ice chips for popular searches below.

### Sign-in Pages
- **Form sheet:** one white sheet on the ice wall, two pins, 3px corners, 48px 44px 40px padding (28px 20px on phones). Everything on the page lives on it: the heading, messages, the form and the switch line at the bottom.
- **Heading:** the title in display type (Archivo 800, 118% wide, clamp 32px to 44px, deep ink) with one key word under the highlighter, then one plain line at 16px in deep ink at 70%. No label above the title.
- **Fields:** the label sits above (14px, weight 600, deep ink); "optional" follows in deep ink at 55%. The input follows the field style (52px, white, 3px corners, deep ink border at 45%) without an icon. Hints sit below in 13px deep ink at 60%; errors replace the hint in red-700, and the input border turns red.
- **Password fields:** a 44px show or hide button inside the right edge, deep ink at 60%, ice on hover.
- **Choices** (the account type on sign-up): two square cards side by side, white with a Rule Blue border, an icon, a name and one line. The picked one fills cobalt with white text and a white check. Hover turns the border cobalt.
- **Checkboxes:** 18px squares with 3px corners and a deep ink border at 45%; checked fills cobalt with a white tick.
- **Section titles** inside the sign-up sheet: 20px at weight 700 over a Rule Blue hairline. No numbers or labels above them.
- **Messages:** success on green-50 with green-800 text, problems on red-50 with red-800 text, 3px corners, an icon on the left. Never a coloured side bar.
- **Main button:** the primary button at full width and 52px high, with an arrow.
- **Switch line:** "New here? Create an account" (or the reverse) centred under a Rule Blue hairline at the bottom of the sheet. Sign-up has a long form, so it puts "Already have an account? Log in" as one plain line under its heading instead.

### Chips
Ice fill, deep ink text, 3px corners, minimum height 40px, with a count in lighter text. Hover turns cobalt with white text.

### Navigation
A sticky white header. Links: Roles, Companies, Talent, Blog, About, then the language menu and "Get started" or "Dashboard". A rule line appears under it once the page scrolls. On small screens the links go into a native menu. The footer is deep ink with white text at 75%, turning white on hover.

### Pin-up Entrance
On load, sheets drop in 16px and settle (560ms, expo ease), one after another with a 60ms step. They are visible without the animation. Reduced motion turns it off, along with the highlighter draw.

## Do's and Don'ts

### Do:
- **Do** keep cobalt (#0047FF) as the brand colour for the board, primary buttons and links.
- **Do** give every sheet a red pin (`.pinned`), and two for large sheets (`.pinned-2`).
- **Do** use yellow only for the highlighter and sticky notes.
- **Do** let the home hero board and the closing board run the full window width.
- **Do** write buttons and small labels in sentence case.
- **Do** keep fonts self-hosted. A new font or script needs a privacy policy update first.
- **Do** keep photos as generated scenes, pinned as prints with empty alt text.
- **Do** turn every motion off under reduced motion.
- **Do** put every sign-in form on one pinned white sheet over the ice wall, with the same field, choice and checkbox look on every sign-in page.
- **Do** build every button with `Ui/Button`, every labelled field with `Ui/Field`, every tag with `Ui/Tag` and every white surface with `Ui/Card`, in the workspace and on public pages alike.

### Don't:
- **Don't** add shadows or glows.
- **Don't** add one-sided accent borders: no top stripes and no left bars. Use a tint or a solid fill.
- **Don't** put a small label (an eyebrow or kicker) above a title.
- **Don't** use cream, beige or ivory.
- **Don't** tilt sheets that hold long text.
- **Don't** present the photos as real users, staff, offices or partners.
- **Don't** open a page with a centred headline on a navy band over a row of equal cards.
- **Don't** use uppercase or letter-spaced text anywhere.
- **Don't** write a second version of a shared component, or restyle `.cta`, `.fld` or `.ck` from a page.
- **Don't** pin or tilt anything in the workspace except the dashboard board.
