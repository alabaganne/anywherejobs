# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Candidates in Tunisia:** students looking for an internship or a PFE project, new graduates and working people looking for a job, in Tunisia or remote from Tunisia. They read French and English, search on their phone as often as on a laptop, and compare us with Tanitjobs, Keejob and LinkedIn.
- **Companies in Tunisia:** HR people and founders who want to post a role, read applications and message candidates without paying a recruiter.

## Product Purpose

Le Bon Poste is a job board: people find jobs and internships, apply, and keep track of every application; companies post roles and review candidates. Success is a visitor who finds a role that fits, signs up to apply, and comes back.

## Positioning

Every listing says plainly who can apply, where, where it came from and when it was posted, and marks what its source leaves out as unknown. Candidates get a CV and cover letter written for each role from their own profile (AI, with credits). Companies are only called verified when their own website was checked.

## Operating Context

- Listings come from company posts and from employers' own job boards imported every day (at most 25 new ones a day).
- English and French on every page; French public pages live under `/fr`.
- Signed-in work happens in the workspace under `/app`; the public pages are the shop window and are indexed.

## Capabilities and Constraints

- Public pages: home, roles (search and filters), role page, companies, company page, talent directory and profile, blog, about, contact, privacy, terms, sign-in pages.
- Tunisia first, all fields in copy (owner, 7 December 2026): public pages speak to people and companies in Tunisia. Copy no longer says IT only, but imports are still IT only until the owner changes them, so copy never promises fields the listings don't have.
- Visitors browse and save without an account; they sign up before applying.
- Undecided: whether French becomes the main language, and whether listings from abroad stay.

## Brand Commitments

- Name: Le Bon Poste, set once in `config/app.php`; never typed into code or copy. French copy never puts de, à, d' or du right before it.
- Logo: a slanted script wordmark with a swoosh, cobalt on light and white on dark (`public/brand`). Cobalt stays the brand colour (owner, 7 December 2026).
- Voice: plain, everyday words. A listing is a "role" ("offre" in French), French uses « vous ».
- No shadows, no glows, no one-sided accent borders.
- No made-up numbers, testimonials, customers or live activity.
- Images: generated scenes may set the mood but are never shown as real users, staff, offices or partners.

## Evidence on Hand

- Real listings, companies (with logos stored on the site), open counts and blog posts come from the database.
- Mascots and scenes in `public/site-assets/`; generated article photos in `public/site-assets/landing-light-v1/`.
- No testimonials, press, user numbers or partner logos exist. Do not invent them.

## Product Principles

1. Show real listings, never sample ones.
2. Say what is known and mark what is not.
3. Free to browse, save and apply; only AI tasks cost credits.
4. Same page in English and French, written for each, not word for word.

## Accessibility & Inclusion

Keyboard reachable, visible focus, 44px tap targets, reduced motion respected, text contrast AA.
