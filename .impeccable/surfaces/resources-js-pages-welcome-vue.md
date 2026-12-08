---
version: 1
slug: "resources-js-pages-welcome-vue"
primary_target: "resources/js/Pages/Welcome.vue"
related_targets: ["resources/js/Layouts/Public.vue"]
---

## Scope

Public pages of Le Bon Poste: home first, then roles, role page, companies, company page, talent, blog, about, contact, legal, error, and the sign-in pages. Visitor mode: Persuade on the home page; Operate on roles search; Read on blog and legal. The workspace under /app is out of scope.

## Audience and job

People in Tunisia looking for a job or an internship (students, graduates, working people) and companies in Tunisia hiring. The action: search roles; then sign up to apply. Companies: post a role.

## Proof and content

Real listings, company logos, open counts and blog posts from the database. A few Codex scenes for mood, never shown as real users, staff or offices. No invented numbers or quotes.

## Constraints

Cobalt stays the brand colour; logo from public/brand. English and French. Copy is Tunisia first and doesn't say IT only. No shadows, no one-sided bars, no eyebrow labels. Fonts self-hosted. The home hero board and the closing board run the full width of the window (owner, 7 December 2026).

## Direction contract

THESIS: The home page is the glass-cased notice board of a Tunisian engineering school (ENIT, INSAT, ISG), where PFE subjects and internships are pinned: one white sheet per role, newest first, read sheet by sheet. It refuses the category default of a centred headline on a navy band over a row of equal job cards.

OWN-WORLD: A cobalt #0047FF felt board with faint pin holes, held in a deep ink #0B1B4A frame; white paper sheets with near-square 3px corners, each held by a red #E63B2E push pin (big sheets take two); a yellow #FFE14D highlighter drawn under the key words, and yellow sticky notes for counts; deep ink type; ice #F2F6FF and white for the sections off the board. Archivo: expanded heavy for display like a printed notice, normal width for text. Flat surfaces, no shadows; small fixed tilts on pinned sheets only, never on the long-text sheet.

STORY: A visitor in Tunisia sees real roles pinned up right now, searches by job, company or skill, learns each role says its source and who can apply, and signs up to apply. A company sees it can post a role.

FIRST VIEWPORT: White nav, then a full-width cobalt board filling the screen. The biggest sheet, held by two pins, carries the h1 with the place highlighted, one line and the working search (field, type, Search button: the primary action) with popular-search tabs; three real role sheets pinned beside it; a printed Codex photo pinned up; a yellow sticky note with the live open count; a flyer with tear-off strips for companies to post a role. Signature: on load the sheets are pinned up one by one (visible by default, transform only, ease-out-expo); hovering a role sheet lifts it 2px and draws the highlighter under its title.

FORM: Faculty notice board, the pick from the first round, chosen by the owner after a safer re-roll, seed:e1cff84671f7936c.

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
