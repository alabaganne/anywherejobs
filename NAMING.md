# Naming

The product is **Le Bon Poste**, chosen by the owner on 7 December 2026 and renamed the same day. It was Anywhere Jobs before (6 November 2026) and Sudo Jobs before that (2 November). Everything from "Anywhere Jobs" down to "Rename to Sudo Jobs" is kept as history; the three rounds of name checks for the Tunisia rename are at the end.

## Le Bon Poste

**Why:** the site is being refocused on Tunisia, and the owner wanted a plain French name. It says "the right position", fits jobs and internships, and matches the owner's other project, Le Bon Bureau.

- **Written form:** "Le Bon Poste" in copy and titles (three words, the owner's choice); `lebonposte` in domains, handles and the ids that follow the name (the importer's `LeBonPosteBot/1.0`, the reserved username `lebonposte`).
- **Grammar:** the name starts with an article. French copy never puts de, à, d’ or du right before it; write « sur Le Bon Poste », « du site Le Bon Poste », « votre compte Le Bon Poste ». English writes "a Le Bon Poste account".
- **Logo:** the name in the same baseball-style script with a swoosh under it, and a script L icon (`public/brand/README.md`). The Anywhere Jobs logo files are kept in `public/brand/previous/`.
- **Sender:** still `anywherejobs@alabaganne.com` until a new sender is verified in Resend.
- **Domains** (checked 7 December 2026; a check is not a hold): lebonposte.tn and lebonposte.com.tn are free. lebonposte.com (registered 29 October 2025, no site) and lebonposte.fr (shows a student classifieds page in Dutch) are taken. The site will sit at lebonposte.alabaganne.com until the .tn is bought.

**Watch out for:** the name has leboncoin's shape, and leboncoin's owner has opposed "le bon…" names in France; "poste" also reads as La Poste Tunisienne; monposte.com is a live French job site that fits a CV to each listing. The facts and links are under "Tunisia rename shortlist" below. No trademark base was checked: do that before filing the name as a mark or aiming it at France.

## Rename to Le Bon Poste (done)

Done on 7 December 2026:

- `config/app.php` holds the new name, so pages, titles, emails, the manifest, structured data, AI prompts, the bot name and the reserved username follow it.
- New `wordmark.svg`, `wordmark-white.svg` and `logo.svg` in `public/brand`, same colours and sizes as before, and `brand:images` rebuilt the PNG icons, `favicon.ico`, the email wordmark and the share image.
- French lines that had « de » or « à » before the name were reworded (`config/site.php`, one blog label, and the About, Privacy, Terms and blog pages).
- Docs name the new product. The deploy guides keep the `anywherejobs` service user, paths and repository name, because the server and the GitHub repository still use them.

### Still to do (owner)

- Buy lebonposte.tn (and lebonposte.com.tn if wanted). Until then point lebonposte.alabaganne.com at the server; set `APP_URL`, the nginx `server_name` and the TLS certificate, and redirect anywherejobs.alabaganne.com to it.
- Remove any `APP_NAME` or `MAIL_FROM_NAME` line from the server's `.env`, because they override the name.
- Verify a sender for the new name in Resend and switch `MAIL_FROM_ADDRESS`.
- Google sign-in and Gmail: rename the app on the OAuth consent screen and add the new redirect URIs.
- Payments: set the store name and webhook URLs in Lemon Squeezy, Konnect and Flouci.
- Add the new address to Google Search Console and submit the sitemap.
- Claim `lebonposte` handles where you plan to post.
- Check the name in a trademark base (INNORPI for Tunisia; INPI and EUIPO if France matters).
- The share image and the page copy still say "IT internships and jobs worldwide": that changes with the Tunisia copy, not with the rename.

## Anywhere Jobs

**Why:** it says at once that people anywhere can find work, it matches the listings people in any country can apply to (`applicant_scope` `anywhere`) and the Open worldwide filter, it fits students and professionals, internships and jobs, and French speakers read it easily.

- **Written form:** "Anywhere Jobs" in copy and titles; `anywherejobs` in domains, handles and the few ids that follow the name (the importer's `AnywhereJobsBot/1.0`, the reserved username `anywherejobs`).
- **Logo:** the name in a baseball-style script with a swoosh, and a script A icon (`public/brand/README.md`).
- **Sender:** `anywherejobs@alabaganne.com` until an Anywhere Jobs domain is verified in Resend.

**Domains** (registry lookups on 6 November 2026; a check is not a hold, so register the ones you want soon):

| Domain | Status | Note |
|---|---|---|
| anywherejobs.io | Unregistered | |
| anywherejobs.dev | Unregistered | Browsers always load .dev over HTTPS |
| anywherejobs.app | Unregistered | |
| anywherejobs.net | Unregistered | |
| anywherejobs.com | Registered | Live site of AnywhereJobs, a recruiting firm in India that trains workers for jobs abroad; held since 2014, renewed to 2029 |
| getanywherejobs.com, anywhere-jobs.com, anywherejobshq.com | Unregistered | .com options |
| anywhere.jobs, anywherejobs.co, .ai, .tech, .careers | No DNS records | Registry not checked |

**Watch out for:** the AnywhereJobs firm above uses the same name for hiring abroad (trades and healthcare, not IT). Run a trademark search in the EU, the US and India before spending on the brand. "Anywhere" is common in remote job board names, so search traffic has to come from "IT jobs" words, not the name alone.

## Rename to Anywhere Jobs (done)

Done on 6 November 2026:

- `config/app.php` holds the new name, so pages, titles, emails, the manifest, structured data, AI prompts, the bot name and the reserved username follow it.
- New logo files in `public/brand`. `BrandLogo.vue` has a `wordmark` option, and the header, footer, sidebar, sign-in pages, error page, unsubscribe page, email header and share image show the wordmark instead of the icon and the name as text. `brand:images` now also writes `wordmark.png` for emails and `public/favicon.ico`.
- Sender `anywherejobs@alabaganne.com` in `.env.example` and the docs.
- Docs: "Sudo Jobs" and `sudojobs` are replaced everywhere except the history parts of this file; the VPS guides use the `anywherejobs` service user, paths and Supervisor names.
- On a machine set up earlier, remove `APP_NAME` and `MAIL_FROM_NAME` from `.env`, because they override the name.

### Still to do (owner)

- Buy the domain (anywherejobs.io or .dev as the main one, the others as backups), point DNS at the server, set `APP_URL`, nginx `server_name` and the TLS certificate.
- Verify the domain in Resend and switch `MAIL_FROM_ADDRESS`.
- Google sign-in and Gmail: rename the app on the OAuth consent screen and add the new redirect URIs.
- Payments: set the store name and webhook URLs in Lemon Squeezy, Konnect and Flouci.
- Add the domain to Google Search Console and submit the sitemap.
- Claim `anywherejobs` handles where you plan to post (LinkedIn, X, GitHub).
- Run a trademark search in the EU, the US and India.
- Optional: rename the project folder. The GitHub repository is already `alabaganne/anywherejobs` (renamed 6 November 2026; GitHub redirects the old `Nextward` links).

## Openworld Jobs (dropped)

Picked on 4 November 2026 because it says global at once and echoes the "Open worldwide" filter; openworldjobs.com, .dev, .app, .io and .net were unregistered (.net checked on 6 November). No job board used the name. Dropped on 6 November for Anywhere Jobs, before any rename: "open world" is a common video game term and the name is long.

## Changing the name

1. Set the new name in `config/app.php` (`'name' => env('APP_NAME', '...')`).
2. Redraw `public/brand/wordmark.svg` and `wordmark-white.svg`, which spell the name, and `logo.svg` if the first letter changes, then run `php artisan brand:images`. Keep the old files in `public/brand/previous/`.
3. Check the French copy around the name (an article or a vowel at the start changes « de », « d’ » and « à ») and "a" or "an" in English.
4. Update the docs that name the product (`AGENTS.md`, `README.md` and the others in the docs table).
5. Outside the code: the domain and `APP_URL`, the sender address (`MAIL_FROM_ADDRESS`), the Google sign-in app name, the payment store names, and social handles.

Code and copy never spell the name out, so nothing else changes. See `public/brand/README.md` for the logo.

## Why change

- "Nextward" doesn't say tech or jobs, and "ward" makes people think of hospitals.
- People don't hear it clearly: the logo packs already spell it "Nextwand".
- nextward.com is parked for sale and nextward.app is taken.

## Sudo Jobs

Anyone in IT knows `sudo`: developers, sysadmins, IT support, DevOps and security people. The name says "IT jobs" at once, it's short, and it reads the same in French.

- **Written form:** "Sudo Jobs" in copy and page titles; `sudojobs` in domains, handles and code.
- **Taglines to try:** "Root access to IT jobs", "sudo apply".
- **Weak spots:** design students may not get the joke; "Jobs" doesn't say internships (normal for job boards); the playful name means the rest of the site should look serious so employers trust it.
- **Similar names:** no site called Sudo Jobs was found. The closest is Sudo Inc, a small tech recruiter in Taipei with a student job board, running since 2014 ([Dealroom](https://app.dealroom.co/companies/sudo_inc)). Run a trademark search in the EU and the US before spending on the brand.

## Domains for Sudo Jobs

Checked on 2 November 2026 with each registry's lookup. A check is not a hold: register the ones you want soon.

| Domain | Status | Note |
|---|---|---|
| sudojobs.dev | Unregistered | First choice. Browsers always load .dev over HTTPS. |
| sudojobs.app | Unregistered | Backup, worth buying with .dev |
| sudojobs.careers | Unregistered | |
| getsudojobs.com | Unregistered | |
| sudo-jobs.com | Unregistered | |
| sudojobshq.com | Unregistered | |
| sudojobs.co | Not confirmed | No DNS records, registry not checked |
| sudojobs.com | Registered | Held since July 2019, renewed to July 2027, no website answers. You could ask the owner. |
| sudojobs.io | Registered | |
| sudojob.com | Registered | |
| sudo.dev | Registered | |

## Other names considered

"Unregistered" means the registry lookup found no registration on 2 November 2026.

### Round 1

| Name | Idea | Unregistered | Notes |
|---|---|---|---|
| Roleport | role + port: roles across borders | roleport.dev, roleport.app, roleport.io | roleport.com is parked |
| Devbound | "bound for" a dev career | devbound.dev, devbound.io | "dev" sounds like coders only |
| Techbound | same idea, wider | techbound.dev | more generic |
| Deployee | deploy + employee | deployee.dev, deployee.io | could sound like a staffing agency |
| Rolevia | role + via (a route) | rolevia.dev, rolevia.io | the least techy |

Dropped: Hirebound (a company already uses it), Itinera ("IT" hidden in "itinerary", but its .com, .dev, .io, .co and .app are taken), Hirestack and Careerstack (.com taken). Every short .com tried was taken.

### Round 2

| Name | Idea | Unregistered | Notes |
|---|---|---|---|
| Fennec | the desert fox: quick, big ears, travels far; a ready-made mascot | fennec.careers, fennecjobs.com, joinfennec.com, fennecjobs.dev | fennec.dev and getfennec.com are taken; once the code name for Firefox on Android |
| Cairn | a stack of stones marking a trail, same word in French | cairnjobs.com | Cairn.info is a well-known French academic site |
| Envol | French for "taking flight" | envoljobs.com, envol.dev | means nothing in English; envol.app is taken |
| Sudo Jobs | a developer in-joke | see above | picked |

Dropped because their good domains are taken: Deployed (deployed.dev), Landed, Escale (escale.dev, escale.app), Uplink (uplink.app), Waymark (waymark.io), Elan.

### Round 3

After Sudo Jobs was set aside. Clashes come from a web search of US results; no trademark databases were checked.

| Name | Idea | Unregistered | Notes |
|---|---|---|---|
| Octet Jobs | "octet" is byte in French and 8 bits in networking, spelled the same in both languages | octetjobs.com, .dev, .app, .io; joinoctet.com | English speakers may think of a music group; Octet Design Studio is a UI/UX agency in India |
| Newline Jobs | Enter in a terminal gives a new line; a new line on your CV | newlinejobs.com, .dev, .app, .io | close to newline.co, a developer course company |
| Await Jobs | `async/await`, and "your next role awaits" | awaitjobs.com, .dev, .app, .io | only developers get the joke; an AWAIT.AI trademark exists for AI software |
| Tilde | `~`, the home folder in every terminal prompt | tildehq.com, .dev, .app, .io; tildejobs.dev | many companies already use "Tilde"; says nothing about jobs |
| Trova | from "find" in Italian, close to French "trouver" | trova.dev; trovajobs.dev | no IT feel; trova.com is taken |
| Openworld Jobs | global, echoes the "Open worldwide" filter | openworldjobs.com, .dev, .app, .io | picked on 4 November, then dropped (see above) |
| Caret Jobs | the text cursor mark | caretjobs.com, .dev, .app, .io | crowded name, easy to misspell |
| Ping Jobs | `ping`, and "ping me" | pingjobs.dev, .app, .io | PingITJobs, a UK IT job board, exists |
| Init Jobs | `init`, the first process that starts a computer | initjobs.dev, .app, .io | INIT SE and ]init[ AG hire a lot under that name |
| Tera Jobs | terabyte, close to "terra" | terajobs.dev, .app, .io | sounds like TERRAJOBS, an HR brand |

Dropped: Grep Jobs (GrepJob.com is a job board for software engineers), Lynx Jobs (many recruiters use it), Metier (a French staffing agency), Async Jobs (remote-only job boards with that name exist), Batch Jobs (close to Batch, a Paris software company), Byte Jobs (generic), CLI Jobs (hard to say), and Cronjobs, Devboard, Stackjobs and Firstcommit (every domain taken).

### Round 4

Checked on 6 November 2026. .com, .net and .io come from registry lookups; "no DNS" means a .dev or .app with no DNS records, which is likely but not sure to be free.

| Name | Idea | Free | Notes |
|---|---|---|---|
| Packet Jobs | data packets reach any place on a network | packetjobs.com, .io, .net; .dev and .app no DNS | Packet was a cloud company Equinix bought |
| Hello World Jobs | every coder's first program, and "world" says global | helloworldjobs.io; .dev and .app no DNS | .com and .net taken; the phrase is too common to rank on |
| Next Hop | the next hop is where a packet goes next | nexthopjobs.com, .net; .dev no DNS | nexthop.dev, .app and .net taken; a networking startup is called Nexthop AI |
| Polyglot Jobs | a developer who knows many languages, on a site in two | polyglotjobs.com, .io, .net; .dev and .app no DNS | may sound like translator jobs |
| Exit Zero | `exit 0` means a command worked | exitzerojobs.com, .net | exitzero.dev, .app and .net taken; "exit" can sound like quitting |
| Root Jobs | root access, and roots that grow | rootjobs.net; .dev and .app no DNS | .com taken; "root" is rude slang in Australia |
| Fork Jobs | fork a repo to take your own path | forkjobs.net; .dev and .app no DNS | .com taken |
| Worldcode Jobs | code for the whole world | worldcodejobs.com, .net | worldcode.dev taken; flat |

Dropped: Prompt Jobs, Relocode, Devpassport, Hop Jobs and Boot Jobs (.com taken, or the wrong idea).

### Round 5

Checked the same way on 6 November 2026.

| Name | Idea | Free | Notes |
|---|---|---|---|
| Anywhere Jobs | people in any country can apply | see above | chosen |
| Jobyte | job + byte | jobyte.io, .net, getjobyte.com, joinjobyte.com; .dev and .app no DNS | jobyte.com is for sale on Afternic |
| Tern Jobs | the Arctic tern flies farther than any animal; "your turn" | ternjobs.com, .io, .net; .dev no DNS | tern.dev taken; few people know the bird; Tern is a bike brand |
| Next Stage Jobs | "stage" is an internship in French and a career step in English | nextstagejobs.com, .net; .dev no DNS | long |
| Alt Tab Jobs | Alt+Tab switches windows, like switching jobs | alttabjobs.com, .net; .dev no DNS | alttab.dev taken; AltTab is a known Mac app |
| Terminal Jobs | the terminal logo, and the airport terminal you leave from | terminaljobs.io, .net; .dev no DNS | .com taken; Terminal is a remote hiring company |
| Git Hired | "get hired" | githired.io | .com, .dev, .app and .net taken |
| Globyte | globe + byte | globyte.io, .net; .app no DNS | .com and .dev taken |
| Upstream Jobs | the main open source project, and moving up | upstreamjobs.io, .net; .dev no DNS | .com taken; common word |

Dropped: Pivot Jobs and Hexa Jobs (.com taken, weak idea).

## Rename to Sudo Jobs (done)

Done on 2 November 2026. "Nextward" appeared 697 times in 214 files. It now stays only in migrations, git history, the task briefs kept as history (`LANDING_PAGE_IMPLEMENTATION_PROMPT.md`, `OPPORTUNITY_FINDER_IMPLEMENTATION_PLAN.md`, `PUBLIC_PAGES_REDESIGN_PROMPT.md`), `output/`, the GitHub repository link, and where it keeps old things working (see below).

### Settled

- **Written form:** "Sudo Jobs" in copy and titles, `sudojobs` for domains, handles and ids that need the name.
- **Logo:** a terminal window with a `>_` prompt in white on a cobalt tile (`public/brand/logo.svg`), drawn after the owner's own artwork was tried and dropped. The old colourful symbol, the blue N mark, the Nextward wordmark and the misspelled `assets/nextwand-logo/` pack were removed. `php artisan brand:images` makes the PNG icons and the share image from it.
- **Sender:** `sudojobs@alabaganne.com` until a Sudo Jobs domain is verified in Resend.

### Neutral names in code

This is the third name, so code ids that carried the brand became neutral and a later rename only touches the copy:

| Before | Now |
|---|---|
| `config/nextward_public.php`, `config('nextward_public…')` | `config/site.php`, `config('site…')` |
| `NEXTWARD_SOCIAL_LINKS` | `SITE_SOCIAL_LINKS` |
| mail theme `nextward` | `site` (`resources/views/vendor/mail/html/themes/site.css`) |
| `public/brand/nextward/`, `Nextward-colorful-symbol.png` | `public/brand/`, `symbol.png` |
| `public/nextward-assets/` | `public/site-assets/` |
| `nextward:make-admin` | `app:make-admin` |
| `nextward.activity`, `nextward.cover-letter.*`, `nextward.kit-cv.*` (browser storage) | `site.activity`, `site.cover-letter.*`, `site.kit-cv.*` |
| `nextward:indexing:*` cache keys | `indexing:*` |
| `.cursor/rules/nextward.mdc` | `.cursor/rules/project.mdc` |

The importer's user agent is now `SudoJobsBot/1.0`, `package.json` is named `sudojobs`, and `sudojobs` replaced `nextward` among the reserved usernames.

### Kept on purpose

- `/brand/nextward/*` and `/nextward-assets/*` redirect to the new paths, so old emails and shared links still show their images.
- The old `nextward.activity` key is read once and moved, so guests keep their opened and saved roles.
- Sites' robots.txt rules for `nextwardbot` are still honoured.

### Servers set up before the rename

No server has run the site yet (the VPS guides were never applied), so nothing needs moving. On a machine set up earlier, rename `NEXTWARD_SOCIAL_LINKS` to `SITE_SOCIAL_LINKS` in `.env` and remove `APP_NAME` and `MAIL_FROM_NAME` from it. The session cookie (`site-session`) and cache prefix (`site-cache-`) no longer follow the name.

### Still to do (owner)

- Buy the domain (sudojobs.dev, and sudojobs.app as a backup), point DNS at the server, set `APP_URL`, nginx `server_name` and the TLS certificate.
- Verify the domain in Resend and switch `MAIL_FROM_ADDRESS`.
- Google sign-in and Gmail: rename the app on the OAuth consent screen and add the new redirect URIs.
- Payments: update the store name and webhook URLs in Lemon Squeezy, Konnect and Flouci.
- Add the new domain to Google Search Console and submit the sitemap.
- Claim `sudojobs` handles where you plan to post (LinkedIn, X, GitHub).
- Run a trademark search in the EU and the US.
- Optional: rename the project folder and the GitHub repository.

## Tunisia rename shortlist (28 November 2026)

The owner is refocusing the site on Tunisia: job seekers and students in Tunisia, and Tunisian companies posting roles. The first idea is **Le Bon Poste** (lebonposte.tn, on lebonposte.alabaganne.com first). Nothing is decided and nothing is bought. This section records the names looked at and what was found, so the choice can be made later.

How the checks were done, all on 28 November 2026:

- **.tn and .com.tn:** `whois -h whois.ati.tn <name>` (plain `whois <name>.tn` only returns the IANA page). Tested first on tanitjobs.tn, which answers "Domain status: Active", and on a nonsense name, which answers "NO OBJECT FOUND!". "Free" below means that second answer. A check is not a hold.
- **.com and .net:** `whois -h whois.verisign-grs.com <name>`, tested the same way.
- **.fr:** the registry did not answer from this machine, so every .fr is unknown.
- **Who uses the name:** a web search (US results only) and the home page of the matching domains. No trademark base (INNORPI, INPI, EUIPO, WIPO), no company register and no social network was checked.
- **How a word feels** in French or Tunisian Arabic is the writer's reading, not a survey. Test it on people before buying.

### Le Bon Poste

**What it says:** "the right position". The masculine "le poste" is the job, not the post office ("la poste"). It is a clear promise, it fits jobs and internships, and it matches the owner's other project, Le Bon Bureau.

**What works against it:**

- **It has leboncoin's shape.** Written in one word, lebonposte is leboncoin with the last word swapped, and leboncoin has a large jobs section ([24matins](https://www.24matins.fr/bon-coin-deuxieme-site-doffres-demploi-en-france-90482)). To a Tunisian reader it can look like a copy of the French classifieds site. What could be sourced about the name being defended, all of it in France:
  - Lyon court of appeal, 3 July 2014 (n° 13/08533): a filing of "Le Bon coût" for newspapers, leaflets and brochures was refused after Schibsted France, then owner of the Leboncoin.fr mark, opposed it. The court agreed with the trademark office and called the older mark's reputation exceptional ([case note](https://publications-prairial.fr/bacaly/index.php?id=1356)). The head of litigation at the French trademark office cites the same case in [Annales des Mines, November 2020](https://www.annales.org/ri/2020/ri-novembre-2020/2020-11-05.pdf).
  - 2014: the developer of lebonmail.com, an email alert tool for leboncoin listings, says leboncoin wrote to him about confusion with its brand and about its terms of use, and he took the brand out ([Hacker News](https://news.ycombinator.com/item?id=7737346)). The tool reused leboncoin's listings, so the name was not the only issue.
  - 2011: two WIPO domain cases, leboncoinannonces.com ([D2011-0891](https://www.wipo.int/amc/en/domains/decisions/text/2011/d2011-0891.html)) and lesbonscoins.com ([D2011-0953](https://www.wipo.int/amc/en/domains/decisions/text/2011/d2011-0953.html)), both handed to leboncoin's owner. Both copied the whole name, so they say little about "le bon" plus another word.
  - 20 November 2025: decision OP25-1891 of the French trademark office on Adevinta France's opposition to "LE COIN EPARGNE", based on the LE BON COIN mark ([Doctrine](https://www.doctrine.fr/d/INPI/2025/INPIO20251891)). The result was not read (paywall).
  - Not verified: a search summary of a LinkedIn post lists more decisions in Adevinta's favour in 2024 and 2025, against "LE BON DOC" (OP 24-4237), "LE BON CONSEIL POUR LE BON ACHAT" (OP 24-2779) and "LESBONSCONTACTS" (OP 24-1578). The decisions themselves were not found.
  
  Nothing was found about leboncoin acting in Tunisia, and whether its marks are protected in Tunisia was not checked. Adevinta, the group behind leboncoin, agreed to sell its Tunisian classifieds site, Tayara, in 2020 ([Online Marketplaces](https://www.onlinemarketplaces.com/articles/adevinta-sells-fincaraiz-avito-and-tayara/)). This is not a legal opinion: ask a trademark lawyer before filing "Le Bon Poste" as a mark or aiming it at France.
- **"Poste" is La Poste in Tunisia.** poste.tn belongs to the Office National des Postes (whois, created 2016), and its hiring contests are often in the news: 293 agents ([Webdo, 13 October 2026](https://www.webdo.tn/fr/actualite/national/poste-tunisienne-293-recrutements-et-une-academie-en-projet-dici-2030/405499/)) and about 400 more posts announced for December ([Tuniscope, 19 November 2026](https://www.tuniscope.com/article/445021/actualites/societe/la-poste-tunisienne-022709)). Someone who searches "poste recrutement" or hears "lebonposte.tn" may think of La Poste.
- **The other domains are going.** lebonposte.com was registered on 29 October 2025 (at IONOS; it shows what looks like the registrar's default page). [monposte.com](https://monposte.com/) is a live French job site that also adapts the CV to each role (registered 16 October 2026). bonposte.com is held since 2024 with no site.
- **It is long.** Ten letters and three words in a script wordmark, and on the phone it has to be spelled out ("le bon poste, in one word, poste with an e").
- **French only.** It means nothing in Arabic and nothing in it says Tunisia. English speakers read it without trouble.
- **Two "Le Bon" sites.** Next to Le Bon Bureau it looks like a family, which doubles the leboncoin echo and can mix the two up.

**Verdict:** usable, and the .tn is free, but not the best pick. The promise is clear; the shape is borrowed from a brand that defends it, and "poste" already has an owner in Tunisian minds and search results. It is kept in the shortlist as the fallback.

### Names checked

Domains are whois answers from 28 November 2026. Years are the registration year.

| Name | Domains | Meaning | Pros | Cons | Conflicts found |
|---|---|---|---|---|---|
| **Postuli** | postuli.tn free; postuli.com.tn free; postuli.net free; postuli.com taken (2020, parked at a domain marketplace) | "Postuler" (to apply) said the Tunisian way: "postuli" is "apply" | 7 letters, good in the script logo; the verb on every job ad; reads the same in French and English; built like names Tunisians know (Flouci, [Orientini](https://orientini.com/)); easy to spell on the phone | Speaks to candidates more than companies; no search word ("emploi", "job", "stage"), so it is a brand, not an exact match; the .com has to be bought | No site or company called Postuli found. Close names: postulo.tn, registered 17 November 2026, shows an OVH under-construction page; postulo.com (2022, not read); [Postulea](https://lespepitestech.com/startup-de-la-french-tech/postulea), a French CV tool; [Je Postule](https://github.com/StartupsFranceTravail/jepostule), a France Travail tool |
| **Recrutini** | recrutini.tn, .com.tn, .com and .net all free | "Recruit me": the French verb with the Tunisian "-ni" (me), like Orientini and Khademni | The only name here with every domain free; starts like "recrutement", a word people search; speaks to both sides; friendly | 9 letters; can sound like asking for a favour, which may sit badly with senior people; may be typed "recruteni" or "rekrutini" | None for the name. Same root: [ReKrute](https://www.rekrute.com/), a Moroccan job board that also covers Tunisia; [Recrutis](https://www.capterra.co.uk/software/1110816/Recrutis) (German recruiting software); [Recrutei](https://startupblink.com/startup/recrutei) (Brazil); recrute.tn is held since 2020, no site answered |
| **Bon Boulot** | bonboulot.tn free; bonboulot.com.tn free; bonboulot.com taken (2017, host's "site not installed" page); boulot.tn taken (2017, no site answered) | "A good job" and "well done!" in everyday French | Two meanings in one; warm; no "poste" problem; any French reader gets it | Casual word: fine for students, less for executives and HR; French only, nothing Tunisian; "bon" plus a word still nods at leboncoin, though without "le"; 9 letters | No job site with this name found. [BonJob](https://www.tendancehotellerie.fr/articles-breves/communique-de-presse/9015-article/bonjob-solution-mobile-de-recrutement) is a French hotel and restaurant hiring app |
| **Sahit** | sahit.tn free; sahit.com.tn free; sahit.net free; sahit.com taken (2004, site not read) | What Tunisians say for "well done" or "thanks for the work" (صحّيت) | 5 letters, the best fit for the script logo; fully Tunisian; nobody seems to use it | Says nothing about jobs to someone who does not speak Tunisian Arabic; no search word; written several ways (sahit, sa7it, sahhit); can be said with irony; English readers may misread it | None found |
| **Le Bon Poste** | lebonposte.tn free; lebonposte.com.tn free; lebonposte.com taken (29 October 2025) | "The right position" | Clear promise in French; matches Le Bon Bureau | See above | See above |
| Mon Poste, Bon Poste | monposte.tn free; bonposte.tn free; monposte.com and bonposte.com taken | "My position", "good position" | Shorter than Le Bon Poste; no "le bon" | "Mon Poste" sounds like a La Poste customer account; same "poste" problem | [monposte.com](https://monposte.com/) is a live French job site with CV tailoring |
| El Khedma | elkhedma.tn free; elkhedma.com.tn free; elkhedma.com for sale at a domain reseller | "The job" in Tunisian Arabic | The everyday word, everyone gets it | "kh" is hard for French and English readers; written many ways (khedma, khidma, 5edma); the root is crowded | [khedma.tn](https://www.khedma.tn/) is a live job listings site (held since 2012); khedmti.tn (2022) and khaddem.tn (2021) are held; [khademni.tn](https://www.khademni.tn/fr) is a marketplace for tradespeople (September 2026); [choghl.tn](https://www.choghl.tn/) is a live Arabic job site |
| Embauche | embauche.tn free; embauche.com.tn free; embauche.com taken (1999) | "Hiring" | Exact word, for both sides; a small help with clicks | Generic: hard to remember and to protect as a brand; likely searched less than "emploi" or "recrutement" (not measured); hard sounds for Arabic-first speakers | None found in Tunisia |
| Qui Recrute | quirecrute.tn free; quirecrute.com.tn free; quirecrute.com taken (2015, no site answered) | "Who is hiring?" | The question candidates ask; "recrute" is in it | 10 letters; a question as a name; French only | None found |
| Candidat | candidat.tn, candidats.tn and candidature.tn free; candidat.com.tn free; candidat.com taken (2000) | "Candidate", the site's own word for its users | Exact word | Generic; leaves companies out; also an election word | None found |
| Elyssa | elyssa.tn free; elyssa.com.tn free; elyssa.com taken (1999) | Elyssa (Dido), who founded Carthage | 6 letters, pretty in script, easy in three languages | Same idea as Tanitjobs (a Carthage figure), so it looks like a copy of the leader; says nothing about jobs; a common first name | No recruiter with this name found; other businesses were not checked |
| Bidaya | bidaya.tn free; bidaya.com.tn free; bidaya.com taken (2015) | "Beginning" (بداية) | Warm for students and first jobs; easy to say | Leaves experienced people out; no job word | [Bidaya](https://www.endatamweel.tn/wp-content/uploads/2017/04/Promoting-self-employment-among-youth-in-Tunisia.pdf) is Enda Tamweel's loan programme for young people starting a business in Tunisia |
| Tremplin | tremplin.tn free; tremplin.com.tn free; tremplin.com taken (2019) | "Springboard" | Clear picture for a first job or a career move | Hard to say and spell for Arabic-first speakers; a common word in France (uses not searched) | Not searched |
| Metier | metier.tn free; metier.com.tn free; metier.com taken | "Trade, profession" | 6 letters, exact word | Needs an accent; means a trade more than a job; dropped once already (Round 3) | [metier.com](https://metier.com/) is a leather goods brand |
| Jobna | jobna.tn free; jobna.com.tn free; jobna.com taken (2005) | "Our job" (job + Arabic "-na") | 5 letters; has "job" in it | Blends in with Jobi, Keejob and Farojob | Not searched |
| Blastek | blastek.tn free; blastek.com taken (2003) | "Your place" (blasa: a place, a spot, a position) | A nice line: your place is here | Slang; reads "blast-tech" in English | blassa.tn (2020) and blasa.tn (August 2026) are held by others, no site answered |
| Khobza | khobza.tn free; khobza.com taken (2010) | "Bread", slang for making a living | Funny, very Tunisian | Low-end feel; "khobziste" is an insult | Not searched |
| Job216, Emploi216 | job216.tn and emploi216.tn free | Job or emploi + Tunisia's country code | Says Tunisia; has a search word | Digits don't draw well in script and are slow to say | Not searched |

**Also free on .tn, and set aside:** tawdhif, wadhifa and wadifa (formal Arabic for hiring and job, spelled many ways), mahara ("skill"; [Mahara](https://mahara.org/) is an e-portfolio system), tamouh ("ambition"), wijha, ghodwa ("tomorrow", which also recalls "come back tomorrow"), aya (also a first name and the word for a Quran verse), behia, najem, bled (a put-down in France), maak, mefteh, mihna (can also be read as "ordeal"), khedemni, khaddemni, nekhdem, yekhdem, khedmi, hired, taff, echelon, demarri, embauchi, recruti, onrecrute, jepostule, postule, postuler, postes, stagiaire, stagepfe, monemploi, bonemploi, monmetier, premierposte, premierjob, bonjob, lebonjob, bonprofil, apourvoir, carthagejobs, tounsijobs, tunisjobs, jobek, jobtn.

**Taken on .tn:** poste (La Poste), emploi and forsati (Ministry of Employment), khedma, khidma, khedmti, khademni, khaddem, choghl, job, jobs, tnjobs, jobtunisie, stage, stagi, monstage (status "Pending cancel"), pfe, recrute, recrutement, recruter, travail, carriere, carrieres, macarriere, career, careers, talent, talents, offre, offres, cv, cdi, apply, work, hire, monjob, myjob, boulot, taf, posti, postulo, profil, guichet, avenir, essor, forsa, famma, tawa, mrigel, mrigla, behi, barcha, mezyena, lawej, nlawej, ija, dima, ebda, avanci, blassa, blasa, khotwa, massar, mehna, mihnati, kafaat, hirfa, sanaa, amal, najah, meftah, khomsa, dalil, bab, souk, medina, jasmin, yasmine, machmoum, byrsa, carthago, didon, hannibal, aslema (BIAT, a bank), mabrouk (Mabrouk Diffusion), tounsi, orientini, tayara.

Two things the lookups showed:

- **Live job sites on generic .tn names:** [jobs.tn](https://www.jobs.tn/), [job.tn](https://job.tn/), [khedma.tn](https://www.khedma.tn/), [choghl.tn](https://www.choghl.tn/), and [stage.tn](https://stage.tn/), an internship and first job board whose domain dates from June 2026.
- **Tunisian words go fast.** hirfa.tn (1 November), behi.tn and mrigla.tn (15 November), nlawej.tn (16 November) and postulo.tn (17 November) were all registered this month.

### Shortlist

1. **Postuli** (postuli.tn free). First pick.
2. **Recrutini** (.tn, .com.tn, .com and .net free). The safe second.
3. **Bon Boulot** (bonboulot.tn free, .com held with no site). The plain French option.
4. **Sahit** (sahit.tn free). The strongest brand, the least clear.
5. **Le Bon Poste** (lebonposte.tn free, .com taken). The fallback.

**Why Postuli:** it is the shortest name that still says what people come to do, it is a word every job ad already carries, said the way Tunisians say it, and its .tn and .com.tn were free on 28 November. Its weak spot is postulo.tn, registered eleven days earlier with nothing on it yet. Look at it again before buying; if it has become a job site, take Recrutini, which has nothing in its way.

### Before buying

- **Run the whois again the same day** (`whois -h whois.ati.tn postuli.tn`). Nothing above is reserved.
- **Open postulo.tn and postulo.com** and see what they are.
- **Say the name to five to ten people in Tunisia**, a student, a developer and someone in HR among them, on the phone, and ask them to type it. Ask what they think the site does.
- **Search the trademark bases:** INNORPI for Tunisia, INPI for France, and EUIPO or WIPO if the diaspora matters. None was searched here. For Le Bon Poste, ask a lawyer first.
- **Check the handles** on Facebook, Instagram, LinkedIn and TikTok. None was checked.
- **Who can register a .tn:** a company formed under Tunisian law, the holder of an international trademark registered in Tunisia, or an adult who is Tunisian or lives officially in Tunisia ([OVHcloud Tunisia](https://www.ovhcloud.com/fr-tn/domains/tld/tn/); [Idaraty](https://idaraty.tn/fr/procedures/obtention-dun-domaine-tn) says the same and that it takes about an hour). The registry is the Agence Tunisienne d'Internet; its naming charter is on registre.tn, which did not answer from this machine, so the charter itself was not read. The rules for .com.tn were not checked.
- **What it costs:** OVHcloud Tunisia lists .tn at 12.990 DT before tax for the first year (15.458 DT with tax) and 12 DT before tax a year after that (14.280 DT with tax), one year at a time. Bought from abroad it costs more (Netim lists $25.50 a year before tax). Other Tunisian registrars seen in the whois answers (Ooredoo, Oxahost, Topnet, VIP Domaine, ELB, Hexabyte) were not priced.
- **Buy the .tn and the .com.tn together**, they are cheap. For Postuli the .com is parked at a domain marketplace (price not looked up); for Recrutini the .com and .net were free.
- **Then follow "Changing the name" above.** The wordmark spells the name, so it has to be redrawn.

## Second round (7 December 2026)

The owner did not like Recrutini and asked about HiJob, HelloJob and Le Bon Travail. Checked the same way as above (`whois -h whois.ati.tn` for .tn, Verisign for .com, a US-only web search). Trademarks, social handles and .fr were not checked. Nothing is bought.

| Name | .tn | .com | What was found |
|---|---|---|---|
| **AlloJob** | free | taken (1999, shows a host's default page) | "Hello job" the way French speakers answer the phone, built like Allociné or Allo Docteur. Keeps "job", like Tanitjobs, Keejob and Farojob. 7 letters. No site with this name found. |
| **AhlaJob** | free | free | "Ahla" is the Tunisian hello and also "the nicest" in Arabic. Local and warm; means nothing to someone who does not speak Arabic. No site with this name found. |
| **HiJob** | free | taken (2002, the site answers "gone") | 5 letters. In lower case, hijob is one letter from "hijab", which will be noticed in Tunisia. [HIJOBS](https://apps.apple.com/ae/app/hijobs/id1229598768) is a Scottish recruitment company with an app. |
| **HelloJob** | taken (21 October 2026, no site yet) | taken (1998) | Not available. [hellojob.az](https://www.hellojob.az/vakansiya/junior-uiux-designer) is a job board in Azerbaijan, and the name sits close to [HelloWork](https://www.hellowork.com/news-hellowork/), the large French job site. |
| **Le Bon Travail** | free | free | "The right job" and "well done". No La Poste mix-up, but it keeps leboncoin's shape (see Le Bon Poste above) and is 13 letters in the script logo. No site with this name found. |
| **LeJob** | free | taken (2004) | 5 letters, everyday French. Generic, so harder to protect and to search for. |
| **SalutJob** | free | free | "Hi job" in French. Casual. |
| **Barcha Jobs** | free (barchajob.tn and barchajobs.tn) | free | "Lots of jobs" in Tunisian. Fun, but only works in Tunisia. |
| **OnRecrute** | free | taken (February 2026) | "We're hiring", the line on every hiring post. Speaks to companies first. |
| **Premier Poste** | free | free | "First job". Fits internships and graduates, shuts out experienced people. |
| **Postule** | free | taken (a Canadian company) | "Apply", plain French. |
| **LeBonJob** | free | taken (2025) | Mixes the two ideas; same leboncoin shape. |

Also free on .tn: tonjob, jobli, jobna, jobtounsi, tounsijob, yallajob, tawajob, carecrute, decroche, embauche, babjob, bonjob, yesjob, heyjob, dimajob, wadhifa, jobtn, job216, lebonemploi, bonemploi. Taken on .tn: monjob, myjob, topjob, khedma, khedmti, forsa, taf, aslema.

**Suggested order then:** AlloJob, then AhlaJob, then HiJob. The owner turned these down as too Tunisian or too generic.

## Third round: French names (7 December 2026)

The owner turned down the Tunisian-sounding names (AlloJob, AhlaJob, Barcha Jobs and the like), likes **Postule** and **Le Bon Poste**, plans to buy a .tn, and asked what France uses. Checked the same day: .tn with `whois -h whois.ati.tn`, .com at Verisign, .fr by DNS only (a name server means registered; the .fr registry did not answer, so "probably free" is not confirmed). Trademarks and social handles were not checked.

**How French job sites are named:** a word plus "job", "work" or "emploi" (HelloWork, Meteojob, Cadremploi, JobTeaser, StudentJob); "La Bonne…" for the public tools (La Bonne Boîte, La Bonne Alternance) next to leboncoin; and a plain verb for France Travail's tools ("Je Postule", "Je Recrute").

| Name | .tn | .fr | .com | Who uses it |
|---|---|---|---|---|
| **Postule** | free | registered | taken (2016) | No job board with this name found. postule.fr shows a WordPress site titled TalentView; postule.com is the careers site of Frontmatec. France Travail has a tool called [Je Postule](https://github.com/StartupsPoleEmploi/jepostule). postulez.tn is free too; postulo.tn was registered on 17 November 2026. |
| **Le Bon Poste** | free | registered | taken (2025) | lebonposte.fr shows a student classifieds page in Dutch; lebonposte.com has no site. [monposte.com](https://monposte.com/) is a live French site with job listings and a CV fitted to each one. See the first section for leboncoin and La Poste. |
| **Poste Clé** | free | probably free | free | "Key position". No site found on any of the three. |
| **À Pourvoir** | free | probably free | free | "To be filled", the words on every job ad. No site found. |
| **Premier Poste** | free | registered | free | [premierposte.fr](https://premierposte.fr/) is a French guide site about a first job. Speaks only to juniors. |
| **En Poste** | free | registered | taken (2005) | [enposte.fr](https://enposte.fr/) is a French service for executives between jobs. |
| **Le Bon Stage** | free | registered, no site | free | Internships only; leboncoin's shape. |
| **Le Bon Emploi** | free | registered | taken (2016) | [lebonemploi.fr](https://lebonemploi.fr/) uses it with a ® mark. Avoid. |
| **Métier** | free | registered | taken | Short keyword domain; generic. |
| **Embauche** | free | parked | taken (1999) | Keyword domain; the word is less used in Tunisia than "recrutement". |
| **Perle Rare** | free | registered | taken | What recruiters call the ideal candidate. Speaks to companies first. |

Also free on .tn: postulez, postuler, jepostule, bonposte, leposte, monposte, prochainposte, lebonjob, lebonmetier, lebonprofil, labonneoffre, onembauche, candidature, macandidature, candidat, tremplin, vocation, vivier, objectifcdi, premieremploi, premierpas, pleinemploi, vieactive, bonnepioche, labonnevoie, auboulot. Taken on .tn: leboncandidat, jerecrute, carriere, parcours, declic, cdi, trajectoire.

**Suggested:** Postule, with postulez.tn bought too so it redirects. It is shorter than Le Bon Poste, borrows nobody's shape and has no La Poste mix-up. Its weak spot is that it speaks to candidates more than to companies. **The owner chose Le Bon Poste** the same day.
