# Keyword and competitor research for the Tunisia job board

Two rounds of research. The **7 December 2026 update** comes first: Google numbers bought from DataForSEO, covering employers, freelance and remote work, work abroad, Arabic, English, France and a blog plan. The **28 November 2026 study** follows it, from "Summary (28 November)" on: every number there was read that day in Ahrefs (Site Explorer and Keywords Explorer, country set to Tunisia). Nothing is estimated by hand; sums are plain additions and are marked as sums.

How to read the 28 November part:

- **Searches** = searches a month in Tunisia. **★** marks 1,000 or more.
- **Difficulty** = Ahrefs keyword difficulty (0 to 100). It only says how many links the ranking pages have. It does not say who ranks.
- **Domain rating** = Ahrefs score (0 to 100) for how strong a site's links are. It is shown in brackets after a domain, like `keejob.com (29)`.
- **Traffic potential** = visits a month the page ranked first gets from all its keywords.
- **†** = the number comes from a site's keyword list in Site Explorer, not from Keywords Explorer. The two tools sometimes differ a little for the same keyword (for example "offre d'emploi sousse": 2.1K and 2.2K).
- "Who ranks now" comes from a live Google search (Tunisia, French) run the same day in your Chrome, or from Ahrefs positions where said. Domain rating is only given for sites I opened in Ahrefs; the rest say "not checked".

**Limit hit:** the Ahrefs account (Starter plan) reached its monthly credit limit part way through. Keywords Explorer stopped; it resets on **28 December 2026**. What could not be checked is listed at the end. Ahrefs also says it will change its domain rating model on 1 December 2026, so those scores may move.

## Update, 7 December 2026: Google numbers, employers, abroad and France

Bought from DataForSEO on 7 December 2026 for about $1.55:

- the keywords eight Tunisian sites rank for in Google Tunisia (Tanitjobs, Keejob, Optioncarriere, Tunisietravail, Emploitunisie, ANETI, paie-tunisie.com, stage.tn), about 7,500 rows;
- Google keyword ideas for employer, job seeker, Arabic, abroad and IT seeds in Tunisia, and for "hire in Tunisia" seeds in France;
- Google volumes and difficulty for about 300 more phrasings, found through Google's free search suggestions;
- the Google top 10 for 75 searches in Tunisia and 16 in France (snapshots from 2026, mostly mid-year).

Everything bought is saved in `~/claude-memory/keywords/`: `raw/2026-12-07-lebonposte-*`, `serps/TN/`, `serps/FR/`, every keyword row in `volumes.jsonl`, and a short note in `notes/2026-12-07-lebonposte-keywords.md`. Look there before buying again.

How to read this part:

- **TN** = Google searches a month in Tunisia (Keyword Planner numbers). Google puts close spellings in one group and gives each the group's number: "freelance tunisie", "freelancer tunisie" and "tunisie freelance" all show 6,600, and that is one group, not three. Never add them up.
- Google's numbers for Tunisia run 2 to 4 times higher than Ahrefs' ("offre d'emploi sousse": Google 8,100, Ahrefs 2.1K). Use them to rank keywords against each other; Ahrefs is the better guess of real visits. Ahrefs numbers are in brackets where we have them.
- **Diff.** = DataForSEO difficulty (0 to 100). It reads lower than Ahrefs. "Who ranks now" (the Google top 10 in Tunisia) matters more.
- **FR** = Google searches a month in France.

### What changed

1. **Employers barely search for job sites.** In Tunisia "publier une offre d'emploi" gets about 10 searches a month, "recruter" 70, "cvthèque tunisie" 110, "site de recrutement tunisie" 140. In France, "publier une offre d'emploi gratuitement" is 70. Direct contact and ads will bring employers, not these searches.
2. **What employers do search is payroll and HR paperwork, and small Tunisian payroll sites own it.** jours fériés tunisie 2026 (5,400), smig tunisie (2,900), fiche de paie (2,400), attestation de travail (2,400), auto entrepreneur tunisie (1,900), salaire brut net (1,300), contrat de travail (1,000), contrat CIVP (1,000), simulateur paie tunisie (720). paie-tunisie.com is first for almost all of them; the rest of page 1 is smartpaie.tn, humanforcetunisie.com, lucapacioli.com.tn and samasys.com. Difficulty is 0 nearly everywhere. These pages reach company owners, HR staff and accountants, the people who post roles. Each should end with "Post a role for free". This is the search route to Tanitjobs' clients.
3. **Freelance and online work is the biggest open job seeker topic.** freelance tunisie (6,600, difficulty 0), travail en ligne tunisie (720), télétravail tunisie (720), remote jobs (1,000), remote jobs tunisia (480), paypal tunisie (720), upwork tunisie (320). Tanitjobs only ranks 5th to 9th, with its remote hub. Le Bon Poste's remote roles open to Tunisia fit it exactly.
4. **English searches are bigger than Ahrefs showed:** jobs in tunisia, jobs tunisia, job tunisia (one group, 3,600, difficulty 28), average salary in tunisia (590), english speaking jobs in tunisia (210). No Tunisian board has real English pages.
5. **Work abroad has room:** ausbildung en allemagne (480, difficulty 0, small sites rank), contrat de travail en france (480), travailler en france (480), contrat de travail en italie (320), offre d'emploi italie pour étranger (210). These match roles abroad open to people from Tunisia, but pages need real listings. "ausbildung" alone (5,400) is too hard (difficulty 70).
6. **Arabic templates are wide open:** شهادة عمل (work certificate, 880), مطلب شغل (application letter, 720), استقالة (resignation, 480), سيرة ذاتية (CV, 390), عقد عمل (work contract, 260). Page 1 is Pinterest, Scribd, Facebook and tiny sites.
7. **Several draft posts aim at words nobody searches.** "premier emploi jeune diplômé", "entretien de stage", "cv pour stage", "trouver un stage" and "plateforme de stage" show fewer than 10 searches a month. They need new main keywords before they go live (see Blog plan).
8. **France is a bonus, not a market.** French employers don't search for people in Tunisia (recruter en tunisie 20, développeur tunisie 10, offshore tunisie 10). French searches for student and work documents are huge (rapport de stage 12,100, fiche de poste 9,900, remote job 9,900, lettre de motivation stage 6,600, page de garde rapport de stage 3,600), but L'Étudiant, Scribbr, Canva and Hellowork hold page 1. Our French guides for Tunisia will pick up some French visits on the side. Easy French wins: salaire moyen tunisie (1,000 in France) and smig tunisie (320), where small sites rank.

### Top targets, by searches

Volume first, then difficulty and who ranks. Brand names, public exams and city pages are left out (cities are covered further down; Google gives offre d'emploi tunis 8,100, sousse 8,100, sfax 6,600).

| # | Keyword | TN | Diff. | Who ranks now | For | Page |
|---|---|---|---|---|---|---|
| 1 | freelance tunisie (also freelancer tunisie, tunisie freelance) | 6,600 | 0 | freelances.tn, tanitjobs.com, LinkedIn, freelancer.com, Facebook | Job seekers | Guide plus remote roles |
| 2 | jours fériés tunisie 2026 | 5,400 | 0 | paie-tunisie.com, demarches.tn, Facebook, publicholidays.africa | Employers and staff | Guide, updated each year |
| 3 | jobs in tunisia (jobs tunisia, job tunisia) | 3,600 | 28 | tanitjobs.com, tunisietravail.net, tunijobs.com, keejob.com, emploitunisie.com, bayt.com | Job seekers, English | English jobs page |
| 4 | smig tunisie (2026) | 2,900 | 0 | paie-tunisie.com, humanforcetunisie.com, smartpaie.tn, jurisitetunisie.com, ins.tn | Employers and staff | Guide |
| 5 | fiche de paie (fiche de paie tunisie 1,300) | 2,400 | 7 | paie-tunisie.com, humanforcetunisie.com, samasys.com, lucapacioli.com.tn | Employers | Template and guide |
| 6 | attestation de travail | 2,400 (2.7K) | 1 | code.travail.gouv.fr, paie-tunisie.com, legalstart.fr, legalplace.fr, Scribd | Employers and staff | Template, Word and PDF, French and Arabic |
| 7 | auto entrepreneur tunisie | 1,900 | 0 | autoentrepreneur.tn, emploi.nat.tn, flouci.com, finco.tn | Freelancers | Guide |
| 8 | rapport de stage | 1,600 (2.5K) | 0 | L'Étudiant, Scribd, Canva, Scribbr | Students | Update the PFE report post |
| 9 | salaire brut net (tunisie 1,000) | 1,300 | 0–28 | paie-tunisie.com, humanforcetunisie.com, smartpaie.tn, talent.com | Employers and staff | Calculator |
| 10 | contrat CIVP (civp 880, sivp 320) | 1,000 | 0 | emploi.nat.tn, emploi.gov.tn, paie-tunisie.com, proservy.com, idaraty.tn | Employers and graduates | Update the SIVP post |
| 11 | contrat de travail | 1,000 (1.4K) | 29 | French state sites, paie-tunisie.com, emploi.gov.tn | Employers | CDI and CDD templates, guide |
| 12 | pfe | 1,000 (500) | 0 | Slideshare, pfe.esprit.tn, school sites, Scribd | Students | PFE guide |
| 13 | attestation de stage | 1,000 (1.7K) | 0 | Le Figaro, Scribd, French ministry, Canva | Students and employers | Template |
| 14 | عروض شغل في تونس | 1,000 | 6 | emploi.nat.tn, Facebook, kedma.tn, bayt.com, almehan.tn | Job seekers, Arabic | Arabic jobs page |
| 15 | remote jobs, remote job | 1,000 | 12–25 | remote.com, LinkedIn, jobgether.com, weworkremotely.com | Job seekers | Remote roles page |
| 16 | salaire moyen tunisie (FR 1,000) | 1,000 (900) | 0 | deel.com, luko.eu, humanforcetunisie.com, paie-tunisie.com, tanitjobs.com | Both | Salary guide using pay from our listings |
| 17 | candidature spontanée | 880 | 0 | Bank and company careers pages, France Travail | Job seekers | Guide and letter template |
| 18 | شهادة عمل | 880 | 0 | Pinterest, Scribd, madrassatii.tn, Facebook | Employers and staff | Arabic template |
| 19 | offre d'emploi chauffeur | 880 (200) | 0 | optioncarriere.tn, tanitjobs.com, keejob.com | Job seekers | Role page, once there are listings |
| 20 | ingénieur informatique | 720 (900) | 0 | tanitjobs.com, esprit.tn, studi.com, hellowork.com | Job seekers | IT roles page |
| 21 | travail en ligne tunisie | 720 (400) | 10 | optioncarriere.tn, Indeed, tanitjobs.com, Jooble | Job seekers | Same as #1 |
| 22 | télétravail tunisie | 720 (200) | 0 | tanitjobs.com, optioncarriere.tn, Indeed, Jooble, keejob.com | Job seekers | Update the télétravail post |
| 23 | simulateur paie tunisie | 720 | 0 | paie-tunisie.com, samasys.com, humanforcetunisie.com, lucapacioli.com.tn, diwan.tn | Employers | Same calculator as #9 |
| 24 | cv ats (FR 18,100) | 720 (800) | 6 | enhancv.com, Canva, moncvparfait.fr, cvdesignr.com, Zety | Job seekers | CV check (AI feature) |
| 25 | lettre de démission | 720 | 6 | service-public.fr, legalplace.fr, code.travail.gouv.fr, hellowork.com | Staff | Template with Tunisian rules |
| 26 | مطلب شغل | 720 | 0 | mektabeti.com, Scribd, emploi.nat.tn, Facebook | Job seekers | Arabic template |
| 27 | paypal tunisie | 720 | 11 | paypal.com, news sites, Reddit, Facebook | Freelancers | Section of #1 |
| 28 | offre d'emploi comptable | 590 (150) | 0 | tanitjobs.com, optioncarriere.tn, comptajobs.tn | Job seekers | Role page, once there are listings |
| 29 | average salary in tunisia | 590 | 0 | Reddit, remotepeople.com, employsome.com, tradingeconomics.com | Both, English | English salary guide |
| 30 | ausbildung en allemagne | 480 | 0 | make-it-in-germany.com, mtravelbusiness.com, boosteno.com, malagasy-de.com | Job seekers | Abroad guide |
| 31 | contrat de travail en france | 480 | 9 | Indeed, French state sites | Job seekers | Abroad guide |
| 32 | alternance tunisie | 480 (300) | 0 | Indeed, alternance.tn, tanitjobs.com, esprit.tn | Students | Alternance page |
| 33 | attestation de salaire | 480 | 0 | paie-tunisie.com, cnss.tn, ameli.fr | Employers and staff | Template |
| 34 | recrutement tunisie, recruter en tunisie | 480 each | 18, 28 | recruter.tn, tanitjobs.com, tunisietravail.net, keejob.com | Employers | Employer page |
| 35 | استقالة | 480 | 0 | qoyod.com, daftra.com (Gulf accounting sites), Wikipedia | Staff | Arabic template |
| 36 | page de garde rapport de stage (FR 3,600) | 390 (600) | 0 | Canva, Scribbr, Pinterest | Students | Template |
| 37 | stage pfe | 390 (200) | 0 | hi-interns.com, tanitjobs.com, Facebook, optioncarriere.tn | Students | PFE guide |
| 38 | سيرة ذاتية | 390 | 27 | Canva, small Arabic CV sites | Job seekers | Arabic CV page |
| 39 | congé maternité tunisie | 320 | 0 | paie-tunisie.com, smartpaie.tn, pist.tn | Employers and staff | Guide |
| 40 | demande de congé (FR 1,600) | 320 (700) | 0 | French and Luxembourg sites | Staff | Template |

Not worth a page: déclaration cnss (1,600: people want cnss.tn), carte technologique (720: bank pages), augmentation salaire 2026 tunisie (880: news), attestation de non boursier (1,900: a university form), un jobs tunisia (1,600: UN sites), job bank canada (1,900: Canada's own site), ausbildung (5,400, difficulty 70), cv professionnel (3,600) and cv gratuit (2,900) (CV builders, difficulty 39 to 55), lettre de motivation (3,600, difficulty 23, French media).

### Employers

| Keyword | TN | Diff. | Note |
|---|---|---|---|
| jours fériés tunisie 2026 | 5,400 | 0 | Every year. paie-tunisie.com 1st |
| smig tunisie | 2,900 | 0 | smig tunisie 2026 is in the same group |
| fiche de paie | 2,400 | 7 | fiche de paie tunisie 1,300 |
| attestation de travail | 2,400 | 1 | attestation de travail tunisie 320, modèle attestation de travail 260 |
| salaire brut net | 1,300 | 28 | salaire brut net tunisie 1,000, difficulty 0 |
| contrat de travail | 1,000 | 29 | contrat cdi 480, contrat cdi tunisie 210, contrat de travail tunisie 170, contrat cdd tunisie 50 |
| contrat civp | 1,000 | 0 | civp 880, sivp 320, contrat karama 260 |
| simulateur paie tunisie | 720 | 0 | calcul salaire net tunisie 480 |
| attestation de salaire | 480 | 0 | |
| recrutement tunisie, recruter en tunisie | 480 each | 18, 28 | Boards rank; recruter.tn is 1st for the second |
| congé maternité tunisie | 320 | 0 | congé paternité tunisie 210 |
| taux cnss tunisie 2026, cotisation cnss | 210 each | 0 | |
| code du travail tunisie | 140 | 0 | |
| fiche de poste | 140 (FR 9,900) | 0 | An AI "write my job post" tool fits here |
| site de recrutement tunisie | 140 | 31 | |
| cvthèque tunisie | 110 | 0 | |
| indemnité de licenciement tunisie | 70 | 0 | |
| recruter | 70 | – | |
| cabinet de recrutement | 30 | – | |
| publier offre d'emploi, recruter un stagiaire, logiciel rh | 10 each | – | |

SMIG amounts, CNSS rates and public holidays change every year. They must come from the official texts (JORT, cnss.tn, emploi.gov.tn), with the source and date on the page.

### Job seekers: freelance, remote and abroad

| Keyword | TN | Diff. | Note |
|---|---|---|---|
| freelance tunisie | 6,600 | 0 | One group with freelancer tunisie, tunisie freelance, freelance en tunisie |
| freelance | 4,400 | 19 | |
| auto entrepreneur tunisie | 1,900 | 0 | The status freelancers register under |
| remote jobs, remote job | 1,000 | 12–25 | |
| télétravail | 880 | 0 | télétravail tunisie 720 |
| travail en ligne tunisie | 720 | 10 | travailler en ligne tunisie 720 |
| paypal tunisie | 720 | 11 | compte en devise tunisie 320, payoneer tunisie 210 |
| remote jobs tunisia | 480 | 0 | |
| upwork tunisie | 320 | 2 | Upwork owns page 1: a section, not a page |
| english speaking jobs in tunisia | 210 | 0 | |
| ausbildung en allemagne | 480 | 0 | ausbildung tunisie 210, ausbildung in germany 390 (difficulty 24) |
| contrat de travail en france | 480 | 9 | travailler en france 480 (difficulty 17) |
| contrat de travail en italie | 320 | 0 | offre d'emploi italie pour étranger 210 |
| salaire infirmier en allemagne | 210 | 0 | Outside IT |
| travailler au canada | 170 | 22 | contrat de travail canada 140 |
| offre d'emploi à l'étranger | 140 | 11 | emploi à l'étranger 50 |

### Job seekers: Arabic and English

| Keyword | TN | Diff. | Note |
|---|---|---|---|
| jobs in tunisia (job tunisia, jobs tunisia, tunisia jobs) | 3,600 | 28 | |
| عروض شغل في تونس | 1,000 | 6 | |
| شهادة عمل | 880 | 0 | |
| عروض شغل | 720 | 15 | |
| مطلب شغل | 720 | 0 | |
| بحث عن عمل | 590 | 6 | |
| عروض شغل بدون شهادة في تونس | 590 | 8 | Jobs with no diploma, outside IT |
| average salary in tunisia | 590 | 0 | |
| استقالة | 480 | 0 | |
| سيرة ذاتية | 390 | 27 | |
| عقد عمل | 260 | 0 | |

### France

| Keyword | FR | Diff. | Who ranks in France |
|---|---|---|---|
| lettre de motivation | 165,000 | 31 | Too hard |
| lettre de démission | 60,500 | 9 | service-public.fr, legalplace.fr (French rules; ours would be Tunisian) |
| cv ats | 18,100 | 4 | enhancv.com, Canva, moncvparfait.fr |
| rapport de stage | 12,100 | 0 | L'Étudiant, Scribbr, Canva, Scribd |
| fiche de poste | 9,900 | 0 | France Travail, HR sites |
| remote job | 9,900 | 0 | Welcome to the Jungle, Indeed, remotefr.com |
| lettre de motivation stage | 6,600 | 0 | Société Générale, Hellowork, studentjob.fr |
| rapport de stage exemple | 6,600 | 0 | Same as rapport de stage |
| page de garde rapport de stage | 3,600 | 0 | Canva, Scribbr, Compilatio |
| offre d'emploi télétravail | 2,900 | 2 | Hellowork, Indeed |
| cv étudiant | 2,400 | 0 | Ouest-France, cv.fr, Canva |
| attestation de stage | 1,900 | 0 | service-public.fr, legal template sites |
| remerciement rapport de stage | 1,900 | 0 | L'Étudiant, Adobe, mystudies.com |
| pfe | 1,900 | 0 | Wikipedia, schools |
| demande de congé | 1,600 | 0 | Le Figaro, Hellowork, Legalstart |
| salaire moyen tunisie | 1,000 | 0 | deel.com, journaldunet.com, okvoyage.com, combien-coute.net: winnable |
| introduction rapport de stage | 880 | 0 | L'Étudiant, Hellowork |
| smig tunisie | 320 | 0 | paie-tunisie.com, humanforcetunisie.com: winnable |
| freelance tunisie | 90 | – | |
| centre d'appel tunisie | 70 | 2 | |
| recruter en tunisie, recrutement tunisie | 20 | – | |
| développeur tunisie, offshore tunisie, nearshore tunisie | 10 | – | |

France pays off only through French pages we'd write for Tunisia anyway (internship report, internship letter, salaries). Don't write France-only pages.

### Blog plan

Existing posts and the keyword each should go after. Done on 7 December 2026 for the seven drafts marked "Done", which also got new slugs (old slug in brackets); they are still drafts to review before publishing.

| Post (French slug) | Aims at now | Searches | Change |
|---|---|---|---|
| stage-pfe-tunisie (draft) | stage pfe | stage pfe 390, pfe 1,000 | Done. Put "2027" in the title (PFE searches already say 2027) and link the PFE roles |
| rapport-de-stage-pfe (was rapport-de-stage-soutenance-pfe, draft) | rapport de stage pfe | rapport de stage 1,600 (FR 12,100), rapport pfe 390 | Done: "Rapport de stage PFE : plan, exemples et soutenance", with thank-you, introduction and conclusion examples. A Word template to download is still to do |
| contrat-civp-tunisie (was contrat-sivp-tunisie, draft) | contrat sivp | contrat civp 1,000, civp 880, sivp 320, contrat karama 260 | Done: leads with CIVP and adds the Karama contract from idaraty.tn |
| teletravail-depuis-la-tunisie (draft) | télétravail depuis la tunisie | télétravail tunisie 720, travail en ligne tunisie 720, remote jobs tunisia 480 | Done: "Télétravail et travail en ligne depuis la Tunisie", with a table of the four kinds of online work |
| lettre-de-motivation-stage (was lettre-de-motivation-stage-pfe, draft) | lettre de motivation stage pfe | lettre de motivation stage 50 (FR 6,600) | Done: "Lettre de motivation stage : exemples PFE, été et alternance". Most visits would come from France |
| cv-ats (was cv-pour-stage, draft) | cv pour stage | fewer than 10 | Done: "CV ATS : faire un CV qui passe les filtres, même sans expérience" (cv ats 720, FR 18,100), with the rules and a copy-and-paste test |
| entretien-d-embauche-questions (was entretien-de-stage-questions, draft) | entretien de stage | fewer than 10 | Done: "Entretien d'embauche : les questions posées et quoi répondre" (260, difficulty 33; FR "questions à poser en entretien" 720) |
| stage-ete-tunisie (draft) | stage d'été | stage d'été tunisie 210 | Keep |
| stage-informatique-tunisie (draft) | stage informatique tunisie | 50 | Keep, low priority. Link it from an IT roles page aimed at "ingénieur informatique" (720) |
| premier-emploi-jeune-diplome-tunisie (draft) | premier emploi | fewer than 10 | Low priority. Move its useful parts into the CIVP post and the "candidature spontanée" post |
| recruter-des-stagiaires-plus-vite (live) | recruter des stagiaires | 10 | Rewrite as the employer page for "recruter en tunisie" and "recrutement tunisie" (480 each): post a role for free, sort applicants |
| trouver-un-stage-etudiant, conseils-candidature-stage, bonne-plateforme-de-stage, comparer-des-offres-emploi, verifier-eligibilite-offre-remote-tunisie (live) | – | fewer than 10 | Leave them. Link them from the guides above; no more time on them |

New posts, one every 2 days, in this order (searches first, then how open page 1 looks):

| # | Post (French title) | Main keywords | TN | Brings |
|---|---|---|---|---|
| 1 | Freelance en Tunisie : statut, plateformes et paiement | freelance tunisie, auto entrepreneur tunisie, paypal tunisie, upwork tunisie | 6,600, 1,900, 720, 320 | Job seekers |
| 2 | Jours fériés en Tunisie 2026 et 2027 | jours fériés tunisie 2026 | 5,400 | Employers and staff |
| 3 | SMIG Tunisie 2026 : montants pour 40 h et 48 h | smig tunisie | 2,900 (FR 320) | Employers and staff |
| 4 | Attestation de travail : modèle Word et PDF, with an Arabic شهادة عمل version | attestation de travail, شهادة عمل | 2,400, 880 | Employers |
| 5 | Fiche de paie en Tunisie : modèle et lecture ligne par ligne | fiche de paie, fiche de paie tunisie | 2,400, 1,300 | Employers |
| 6 | Salaire brut en net en Tunisie : calculateur | salaire brut net tunisie, simulateur paie tunisie, calcul salaire net tunisie | 1,000, 720, 480 | Employers and staff. Needs a small calculator |
| 7 | Jobs in Tunisia (English) | jobs in tunisia, english speaking jobs in tunisia | 3,600, 210 | Job seekers. More a listing page than a post |
| 8 | Salaire moyen en Tunisie par métier, with an English version | salaire moyen tunisie, average salary in tunisia | 1,000, 590 (FR 1,000) | Both. Use the pay shown on our own listings, with the count |
| 9 | Contrat de travail en Tunisie : CDI, CDD et CIVP, modèles | contrat de travail, contrat cdi, contrat de travail tunisie | 1,000, 480, 170 | Employers |
| 10 | Candidature spontanée : lettre et email à copier | candidature spontanée | 880 | Job seekers |
| 11 | عروض شغل في تونس (Arabic jobs page) | عروض شغل في تونس, عروض شغل, بحث عن عمل | 1,000, 720, 590 | Job seekers. Needs Arabic pages |
| 12 | مطلب شغل : نموذج (Arabic application letter) | مطلب شغل | 720 | Job seekers |
| 13 | Lettre de démission : modèle et préavis en Tunisie, with an Arabic استقالة version | lettre de démission, استقالة | 720, 480 | Staff |
| 14 | Attestation de stage : modèle | attestation de stage | 1,000 (FR 1,900) | Students and employers |
| 15 | Ausbildung en Allemagne depuis la Tunisie | ausbildung en allemagne, ausbildung tunisie | 480, 210 | Job seekers abroad |
| 16 | Travailler en France ou en Italie depuis la Tunisie : contrat et visa | contrat de travail en france, travailler en france, contrat de travail en italie | 480, 480, 320 | Job seekers abroad |
| 17 | Attestation de salaire : modèle | attestation de salaire | 480 | Employers |
| 18 | Congé maternité et paternité en Tunisie | congé maternité tunisie, congé paternité tunisie | 320, 210 | Employers and staff |
| 19 | Page de garde de rapport de stage : modèles | page de garde rapport de stage | 390 (FR 3,600) | Students |
| 20 | Demande de congé : modèle | demande de congé | 320 (FR 1,600) | Staff |

Posts 1 to 5 were written on 8 December 2026 in French and English and are scheduled for 14, 18, 22, 26 and 28 December 2026, between the retargeted drafts (dates in `SEO.md`, Publishing calendar). The work certificate post gives the templates as text to copy; real Word and PDF files are still to do. Posts 6 to 20 are not written yet.

Every employer post ends with one clear line: post a role on Le Bon Poste for free. Every job seeker post links to the matching roles. Templates beat what ranks now only as real Word and PDF files with Tunisian wording. Posts 7 and 11 need English and Arabic listing pages; the city, internship and company pages in the page plan below still stand.

## Summary (28 November)

1. **Tanitjobs is strong on its name, not on links.** Domain rating 37, about 1.2K linking sites, about 52.5K search visits a month from Tunisia. 60% of that is people typing its name ("tanitjob" alone is 18K searches). Search visits that don't use its name: about 21K a month.
2. **The market is small.** The biggest job search that isn't a brand name is 2.3K a month ("offre d'emploi"). Brand names are far bigger: tanitjob 18K, aneti 16K, keejob 15K. Winning here means becoming a name people type, not only ranking pages.
3. **Small sites do rank.** emploitunisie.com (domain rating 7) and optioncarriere.tn (12) sit on page 1 for the city searches, and optioncarriere.tn is first for Zaghouan and Grombalia. A new site can get onto page 1.
4. **Best first bet: internships.** Tanitjobs' internship page had 18 listings on 28 November and still ranks first for "stage pfe tunisie" and "stage d'été tunisie". The rest of page 1 is Facebook groups and school pages.
5. **Second bet: Tunisian work documents.** "attestation de travail" (2.7K), "attestation de stage" (1.7K), "rapport de stage" (2.5K), "demande de stage" (600). Difficulty 0 to 7, and small sites are on page 1.
6. **Third bet: city pages.** 21 "offre d'emploi + city" searches with difficulty 0 add up to about 10,100 searches a month (sum). They need real listings in each city.
7. **Arabic is open.** "عروض شغل" (800, difficulty 2): Tanitjobs and Keejob rank with French pages. No big board has an Arabic page.
8. **IT only is too small for search.** The IT searches I found add up to about 2,500 a month (sum of five terms), against about 10,100 for the city searches alone.
9. **CV and cover letter searches are big but taken.** "cv canadien" 6.8K and "lettre de motivation" 6.5K have low difficulty, yet page 1 is Canva, Europass, Zety, Hellowork. Plan them for 12 months or more.
10. **Honest outlook:** Tanitjobs is not asleep. Its blog shows 8 posts dated 26 November 2026 alone, and it has pages for salaries, remote work and role plus city. Passing it overall within a year is unlikely. Passing it on internships, documents and Arabic in 6 to 12 months is realistic.

## Tanitjobs

### The numbers (Ahrefs, Tunisia)

| Measure | Value |
|---|---|
| Domain rating | 37 (up 3 in a month) |
| Linking sites (referring domains) | 1.2K now, 4.9K all time; 567 pass value ("followed") |
| Backlinks | 13.8K now, 2M all time |
| Keywords it ranks for in Tunisia | 2.3K on the overview, 2,791 in the keyword report; 1.1K in the top 3 |
| Search visits a month | 52.5K, worth about $2K |
| Split | Its own name: 31.5K. Everything else: 21K |
| By country | Tunisia 52.5K (99.5%), France 120, Slovenia 68, United States 17 |
| All visits, last 30 days (Ahrefs Traffic Explorer estimate) | 152K visits, 111K people, 882K page views, 5.81 pages a visit, 8 min 15 s a visit |
| Pages Ahrefs crawled | 73,156: 29,686 fine (40.6%), 37,788 client errors other than 404 (51.7%), 5,125 redirects |
| Pages that get search visits | 1,519 on the overview, 2,089 in the top pages report |

A warning on the 52.5K: Ahrefs showed about 19.9K on 27 November. The jump comes from one keyword, "tanitjob", being counted again that morning (+21,314 visits). The real figure is somewhere between the two.

### Which pages earn the visits

Ahrefs shows only the top 25 pages on this plan. They hold 82% of the search visits (sum).

| Page type | Share (sum) | Examples |
|---|---|---|
| Home page | 44.7% | 23,427 visits, 692 linking sites, ranks for its own name |
| City and governorate pages (10 of the 25) | 23.4% | Sousse 5,280 visits (10.1%), Sfax 3,220 (6.1%), Bizerte 938, Monastir 838, Nabeul 546, Tunis 504 |
| All jobs list `/jobs/` | 6.0% | 2,918 visits |
| Category pages (5) | 3.3% | call centres 395, banks 374, interior design 366, construction 309, internships 266 |
| Company pages (5) | 2.6% | Parashop 391, Transcom 300, Axelites 214, Ozeol 200 |
| Remote work hub | 1.0% | `/emploi/travail-remote-tunisie/`, 526 visits |
| Login page | 1.1% | 571 visits |

No blog post and no single job page is in the top 25. City pages do the work, and they have 0 to 2 linking sites each. They rank through the site's name and its internal links.

### Its top keywords in Tunisia

Its own name:

| Keyword | Searches | Position | Visits |
|---|---|---|---|
| tanitjob | ★ 18K | 1 | 21,314 |
| tanitjobs | ★ 2.1K | 1 | 2,382 |
| tanit job | ★ 1.5K | 1 | 1,645 |
| tanit | ★ 1.4K | 1 | 0 shown |
| tanit jobs | 250 | 1 | 210 |
| tanijob | 200 | 1 | 155 |

Not its name (top by visits):

| Keyword | Searches † | Difficulty | Position | Visits | Page |
|---|---|---|---|---|---|
| offre d'emploi sousse | ★ 2.2K | 0 | 1 | 3,753 | city |
| offre d'emploi sfax | ★ 2.1K | 0 | 1 | 1,729 | governorate |
| offre d'emploi bizerte | 600 | 0 | 1–2 | 576 | city |
| offre d'emploi nabeul | 400 | 0 | 1 | 426 | governorate |
| emploi monastir | 350 | 0 | 1 | 412 | governorate |
| emploi sousse | 400 | 0 | 1 | 406 | city |
| parashop | ★ 9.6K | 0 | 3 | 391 | company page |
| offre d'emploi tunisie | ★ 1.4K | 45 | 1–2 | 390 | `/jobs/` |
| keejob (a rival's name) | ★ 15K | 0 | 1 as shown by Ahrefs | 377 | `/jobs/` |
| emploi sfax | 300 | 0 | 1 | 350 | governorate |
| freelance | ★ 3.5K | 78 | 1–3 | 325 | remote hub |
| transcom tunisie | ★ 1.9K | 0 | 2–3 | 234 | company page |
| recrutement | ★ 1.8K | 56 | 1–3 | 154 | home |
| job tunisie | 450 | 61 | 2 | 136 | `/jobs/` |
| centre d'appel | 450 | 47 | 1–2 | 121 | category |
| jobs | ★ 1.1K | 2 | 1 | 113 | `/jobs/` |
| stage | 500 | 0 | 2 | 72 | category |
| salaire moyen tunisie | 900 | 0 | 1 | 61 | blog |
| عروض شغل | 800 | 2 | 1 | 59 | `/jobs/` |

Also ranked first with 0 visits shown: offre d'emploi (★ 2.3K, difficulty 48), offre d'emploi ariana (600), ingénieur informatique (900).

Where a position is a range like "1–3", Ahrefs showed two positions for the keyword (two of its results rank).

### Where Tanitjobs is weak

From the 250 biggest keywords it ranks for (the plan stops at 250 rows):

| Keyword | Searches † | Difficulty | Its position |
|---|---|---|---|
| concours tunisie | ★ 6.4K | 40 | 19 |
| freelancer | ★ 3.1K | 71 | 23 |
| marketing digital | ★ 2.5K | 26 | 17 |
| salaire | ★ 2.4K | 3 | 8 |
| autoentrepreneur | ★ 1.7K | 14 | 23 |
| graphic design | ★ 1.5K | 28 | 17 |
| freelance tunisie | ★ 1.4K | 1 | 5–6 |
| aide soignante | ★ 1.0K | 13 | 16 |
| remote jobs | 800 | 51 | 22 |
| génie civil | 700 | 0 | 7 |
| steg recrutement | 500 | 0 | 7–9 |
| remote jobs tunisia | 450 | 0 | 5 |
| عروض شغل في تونس في القطاع الخاص | 450 | 2 | 8 |
| bureau d'emploi sousse | 450 | 0 | 6 |
| bureau d'emploi sfax | 300 | 0 | 9–11 |
| offre d'emploi kelibia | 250 | 0 | 5–6 |
| télétravail tunisie | 200 | 0 | 5 |

Other gaps seen on the site and in Google:

- **Internships:** 18 listings in the internship category, out of 2,944 on the site. Some are not internships. No PFE page, no summer internship page, no alternance page.
- **Documents and CV:** not on Google's page 1 for rapport de stage, attestation de stage, attestation de travail, lettre de motivation, cv canadien or exemple de cv. It is 6th for "demande de stage" with its thin internship page.
- **Languages:** French only on the pages I opened. No English, no Arabic, no language tags.
- **Company pages are thin:** the Transcom page has 273 words and no structured data.
- **Expired jobs:** the address stays up but turns into a search page ("cette offre n'est plus disponible") with a generic title, pointing at `/jobs/`. The job's own text is gone.

### How Tanitjobs is built

| Thing | Pattern | Notes |
|---|---|---|
| Job | `/job/2074533/stagiaire-développement-web-et-ia-...-tunis/` | Title "Offre d'emploi {titre} \| {ville} \| Tanitjobs.com". JobPosting data, valid 30 days. |
| City | `/cities/jobs-in-sousse/` | Title "Offres d'emploi à Sousse — Recrutement et postes disponibles". 189 offers, about 2,300 words: links by role, by sector, by governorate, and a text about the city. |
| Governorate | `/states/jobs-in-sfax/` | Same layout. City and governorate pages compete with each other for the same search. |
| Category | `/categories/705/informatique-jobs/` | "Offres d'emploi Informatique Tunisie". |
| Role in a city | `/offres/chauffeur-sousse/` | "Offres d'emploi Chauffeur à Sousse", 6 offers, links to the same role in other cities. |
| Company | `/company/490579/transcom/` | "offres d'emploi Transcom Tunisie". Older `/entreprise/...html` pages too. |
| Topic hubs | `/emploi/travail-remote-tunisie/`, `/emploi/salaire-tunisie/`, `/emploi/electricite-tunisie/` | Long guide plus listings. |
| Blog | `/blog/1172/...` | 109 list pages. 8 posts dated 26/11/2026 and 2 dated 20/11/2026 on the first page. Sector guides ("Emploi X en Tunisie 2026"), salaries, labour law, work abroad. |
| Employers | `/aide-recruteur/publier-offre/` | Help page on posting a job. |
| Other | `/trainings/`, `/companies/` | Training list, company list. |

## The other Tunisian boards

| Site | Domain rating | Linking sites | Keywords (Tunisia) | Search visits a month | What earns it |
|---|---|---|---|---|---|
| emploi.nat.tn (ANETI, the state agency) | 56 | 954 | 881 | 31K | Home 58.7% from "aneti" (16K searches). Arabic job seeker page 1,815 visits. Pages for each "bureau d'emploi". |
| keejob.com | 29 | 1.1K | 968 | 29.9K | Home 70.9% from "keejob" (15K). Region pages: Sfax 1,201, Bizerte 622, Sousse 397. |
| optioncarriere.tn | 12 | 744 | 1.2K | 17.4K | Home 35.5% from its name (5.2K). Governorate pages: Sfax 1,071, Sousse 889, Zaghouan 837, Grombalia 488, Monastir 447, Bizerte 444. Keyword pages for remote work, part time, English. |
| tunisietravail.net | 29 (up 9) | 896 | 1.2K | 12K | Home 55.3% from "tunisie travail" (4.3K). Public exams category 702 visits. Sfax 464. Tags such as "stage pfe". |
| emploitunisie.com | 7 | 960 | 838 | 5.5K | Home 39.4%, first for "emploi tunisie" (1.3K, difficulty 45). Recruiter pages: Adecco 632. |
| farojob.net | 3.9 | 737 | 66 | 338 | Not a factor. |
| jobi.tn | 17 | 633 | 0 | 0 | Not a factor in search. |

Others Ahrefs lists as rivals of Tanitjobs in Tunisia: indeed.com (92) 19.8K visits, linkedin.com (99) 138.7K for all topics, bayt.com (75) 3.1K, tanqeeb.com (51) 1.4K, jooble.org (87) 824, trabajo.org (50) 494, tunijobs.com (10) 444, fabskill.com (18) 249.

What this shows:

- The boards that matter are **Keejob, Optioncarriere, Tunisietravail and the state agency**. Emploitunisie is small but ranks. Farojob and Jobi don't matter.
- A site with domain rating 12 gets 17.4K visits. Links are not the wall here.
- **A keyword in the domain helps.** emploitunisie.com (7) is first for "emploi tunisie". In Google I also saw stage.tn, alternance.tn and concourstunisie.com on page 1 for their words. A name like lebonposte.tn gets no such help.

## Keywords: job seekers

### General

| Keyword | Searches | Difficulty | Traffic potential | Intent | Who ranks now | Page to build | How soon |
|---|---|---|---|---|---|---|---|
| offre d'emploi | ★ 2.3K † | 48 | not shown | Find jobs | tanitjobs.com (37) 1st in Ahrefs | Home and jobs list | 12+ months |
| recrutement | ★ 1.8K † | 56 | not shown | Mixed: job seekers and employers | tanitjobs.com (37) 1–3 | Home | 12+ months |
| emploi | ★ 1.5K † | 49 | not shown | Find jobs | tanitjobs.com (37) 2–4 | Home | 12+ months |
| offre d'emploi tunisie | ★ 1.4K † | 45 | not shown | Find jobs | tanitjobs.com (37) 1–2, optioncarriere.tn (12) 9 | Jobs list | 12+ months |
| emploi tunisie | ★ 1.3K † | 45 | not shown | Find jobs | emploitunisie.com (7) 1, tanitjobs.com (37) 4 | Home | 12+ months |
| jobs | ★ 1.1K † | 2 | not shown | Find jobs, English | tanitjobs.com (37) 1 | English jobs page | 6–12 months |
| travail | ★ 1.0K (800 †) | 0 in Keywords Explorer, 42 † | 11K | Broad | tanitjobs.com (37) 4 | Home | 12+ months |
| job tunisie | 450 † | 61 | not shown | Find jobs | tanitjobs.com (37) 2 | Jobs list | 12+ months |
| travail en ligne tunisie | 400 | 0 | 40 | Remote and online work | tanitjobs.com (37), indeed.com (92), optioncarriere.tn (12), jooble.org (87), tunisiefreelance.tn, freelances.tn (not checked) | Remote work page | 6–12 months |
| travail tunisie | 350 † | 62 | not shown | Find jobs | tanitjobs.com (37) 2 | Jobs list | 12+ months |
| demande de travail | 350 † | 29 | not shown | Find jobs | tanitjobs.com (37) 1 | Jobs list | 12+ months |
| recrutement tunisie | 300 † | 34 | not shown | Mixed | tanitjobs.com (37) 2 | Home | 12+ months |
| alternance tunisie | 300 | 0 | 200 | Work-study | indeed.com (92), alternance.tn, esprit.tn, jooble.org (87), tanitjobs.com (37) with its plain jobs list, optioncarriere.tn (12), stage.tn | Alternance page | 3–6 months |
| alternance | 300 | 18 | 200 | Work-study | not checked | Same page | 6–12 months |
| travail en ligne | 250 | 0 | 250 | Online work | tanitjobs.com (37) 2nd in Ahrefs | Remote work page | 6–12 months |
| offre d'emploi autour de moi | 250 † | 46 | not shown | Jobs near me | tanitjobs.com (37) 1, emploi.nat.tn (56) 7 | City pages | 12+ months |
| télétravail tunisie | 200 † | 0 | not shown | Remote work | optioncarriere.tn (12) 1, tanitjobs.com (37) 5 | Remote work page | 6–12 months |
| part time job tunis | 200 | 0 | 150 | Part-time, English | optioncarriere.tn (12) 1 | Part-time filter page | 3–6 months |
| offre d'emploi télétravail | 100 | 0 | 70 | Remote work | not checked | Remote work page | 6–12 months |
| travail en ligne pour étudiant tunisie | 100 | 0 | 10 | Student jobs online | not checked | Guide for students | 3–6 months |

Don't chase these, they are other sites' names: tanitjob 18K, aneti 16K, keejob 15K, aneti international 11K, tunisie travail 7.1K, optioncarriere 5.2K, job bank 1.9K (Canada's job site), keep job 1.6K, tayara emploi 800, offre d'emploi tayara 600.

Traps: "emploi du temps" (★ 1.1K) is a school timetable. "pole emploi" (300) is the French state agency. "bureau d'emploi" (★ 1.0K, difficulty 3) and its city versions (Sfax 600, Sousse 400, Monastir 400, Nabeul 200) are people looking for the state employment office; ANETI is first. A short block with the office's address on each city page is enough.

### By city

All of these have difficulty 0. Second number is from Tanitjobs' keyword list where it differs.

| Keyword | Searches | Traffic potential | Who ranks now |
|---|---|---|---|
| offre d'emploi sousse | ★ 2.1K (2.2K †) | 800 | Google: tanitjobs.com (37), keejob.com (29), optioncarriere.tn (12), tanitjobs again, tunisietravail.net (29), emploitunisie.com (7), emploi.nat.tn (56), a Facebook group, TUI careers |
| offre d'emploi sfax | ★ 1.9K (2.1K †) | 2.0K | Google: tanitjobs.com (37), keejob.com (29), optioncarriere.tn (12), tanitjobs, emploitunisie.com (7), tunisietravail.net (29), tanitjobs, trabajo.org (50), tayara.tn |
| offre d'emploi monastir | 800 (300 †) | 150 | Ahrefs: tanitjobs 1–2, optioncarriere 2, keejob 3, emploitunisie 3 |
| offre d'emploi zaghouan | 600 (500 †) | 10 | Ahrefs: optioncarriere 1, keejob 2, tanitjobs 3 |
| offre d'emploi ariana | 600 | 400 | Google: tanitjobs, keejob, tanitjobs, optioncarriere, tunisietravail, tayara.tn, emploitunisie |
| offre d'emploi grombalia | 600 (450 †) | 600 | Ahrefs: optioncarriere 1, tanitjobs 2, keejob 3 |
| offre d'emploi bizerte | 500 (600 †) | 500 | Ahrefs: tanitjobs 1–2, keejob 2, optioncarriere 3, tunisietravail 4 |
| emploi bizerte | 500 (450 †) | 900 | Ahrefs: optioncarriere 1, tanitjobs 2–3, emploitunisie 8 |
| emploi nabeul | 500 (200 †) | 300 | Ahrefs: optioncarriere 1, tanitjobs 2 |
| offre d'emploi nabeul | 400 | 300 | Ahrefs: tanitjobs 1, optioncarriere 2 |
| offre d'emploi soliman | 400 (350 †) | 0 | Ahrefs: tanitjobs 1, emploitunisie 4 |
| offre d'emploi hammamet | 350 | 300 | not checked |
| offre d'emploi gabes | 350 | 30 | Ahrefs: tanitjobs 1, keejob 2, optioncarriere 3, tunisietravail 6 |
| emploi sousse | 350 (400 †) | 450 | Ahrefs: tanitjobs 1 |
| emploi sfax | 300 | 2.0K | Ahrefs: tanitjobs 1 |
| emploi monastir | 300 (350 †) | 800 | Ahrefs: tanitjobs 1 |
| recrutement bizerte | 300 (250 †) | 500 | Ahrefs: tanitjobs 1 |
| offre d'emploi jendouba | 250 (300 †) | 80 | Ahrefs: tanitjobs 1, optioncarriere 2, emploitunisie 7 |
| offres d'emploi sousse | 250 | 800 | Ahrefs: tanitjobs 1 |
| offre d'emploi enfidha | 200 | 20 | not checked |
| offre d'emploi djerba | 200 | 80 | Ahrefs: tanitjobs 1 |
| recrutement sfax | 200 (250 †) | 2.0K | Ahrefs: tanitjobs 1 |

At 150 a month: offre d'emploi mahdia, manouba, ben arous; the spellings "offre d emploi" and "offre emploi" for Sfax, Sousse, Nabeul, Monastir; offres d'emploi monastir; emploi kairouan †; emploi gabes †; recrutement zaghouan †. At 100: mourouj, bardo, hammam lif, kelibia (250 †), offres d'emploi nabeul, offre d'emploi kairouan †.

- **Sum:** the 21 "offre d'emploi + city" searches add up to about 10,100 a month.
- **Tunis is the hard one.** No Tunis search has low difficulty: "offre d emploi tunis" 100 † (difficulty 53), "recrutement tunis" 250 † (37). They overlap with the national searches.
- **Page:** one page per governorate and big city, with the open roles, the count, links to roles and sectors in that place, and the local employment office. One address per place: Tanitjobs has two (city and governorate) that fight each other.
- **How soon:** page 1 (places 5 to 10) in 3–6 months for the smaller places with fewer rivals: Zaghouan, Grombalia, Soliman, Hammamet, Enfidha, Djerba, Jendouba, Mahdia. Top 3 for Sousse and Sfax: 12+ months. A city page with no roles will not rank, so this depends on having listings there.

### By role and sector

Nearly all of these come from Tanitjobs' keyword list (†), with its position.

| Keyword | Searches | Difficulty | Tanitjobs' position | Note |
|---|---|---|---|---|
| ingénieur | ★ 1.2K † | 2 | 1 (one job page) | Broad word |
| aide soignante | ★ 1.0K † | 13 | 16 | Mostly "what is this job" |
| ingénieur informatique | 900 † | 0 | 1 (category) | IT |
| it tunisie | 900 † | 28 | 4 | IT |
| enseignant | 800 † | 1 | 1 | |
| barista | 800 † | 1 | 1 (one job page) | |
| génie civil | 700 † | 0 | 7 | |
| community manager | 600 † | 6 | 3 | |
| coach sportif | 600 † | 0 | 1 | |
| livreur | 500 † | 0 | 4 | |
| technicien | 450 † | 0 | 1 | |
| commercial | 450 † | 0 | 1 | |
| superviseur | 450 † | 0 | 2 | |
| centre d'appel | 450 † | 47 | 1–2 | Hard |
| ressources humaines | 450 † | 8 | 2 | |
| assistante administrative | 400 † | 0 | 1 | |
| secrétaire | 400 † | 2 | 1 | |
| comptable | 350 † | 3 | 3 | |
| développeur | 300 † | 19 | 1 (one job page) | IT |
| stagiaire | 300 † | 0 | 2 | |
| vendeuse, soudeur, designer graphique, assistante de direction, responsable commercial | 250 † each | 0–3 | 1–6 | |
| data analyst tunisie | 200 † | 0 | 1–3 | IT |
| ingenieur d'informatique | 200 † | 0 | 6 | IT |
| offre d'emploi chauffeur | 200 | 0 | not checked | Traffic potential 250 |
| offre d'emploi architecte d'intérieur | 200 | 0 | 1 | keejob 2, tunisietravail 3 |
| recrutement banque | 200 | 0 | 1 | Traffic potential 500 |
| offre d'emploi comptable | 150 | 0 | 1 | keejob 2 |
| offre d'emploi ingénieur génie civil | 100 | 0 | 1 | optioncarriere 1–2 |

For "emploi informatique tunisie" (searches not checked), Google shows: tanitjobs.com (37), keejob.com (29), optioncarriere.tn (12), tanitjobs, jooble.org (87), tunisietravail.net (29), emploitunisie.com (7), alzotech.com (not checked), indeed.com (92).

**IT against general.** The IT searches found are: ingénieur informatique 900, it tunisie 900, développeur 300, data analyst tunisie 200, ingenieur d'informatique 200. Sum: about 2,500 a month. The city searches alone are about 10,100. An IT-only board gives up most of the search demand. A general board with a strong IT section keeps both.

**Company names.** People search "company + recrutement", and difficulty is 0 almost every time:

| Keyword | Searches | Keyword | Searches |
|---|---|---|---|
| steg recrutement | 600 | stb recrutement | 300 |
| btl recrutement | 450 † | valeo tunisie recrutement | 300 † |
| transcom recrutement | 350 | leoni recrutement | 250 |
| draexlmaier recrutement | 300 | safran recrutement | 250 |
| safran tunisie recrutement | 300 | ubci recrutement | 250 † |
| zitouna recrutement | 300 | ey tunisie recrutement | 200 |
| banque zitouna recrutement | 300 | tunisair, amen bank, adp, qatar airways recrutement | 200 each |

The names alone are bigger: transcom tunisie 1.9K †, ey tunisie 1.6K †, vermeg 1.4K †, safran tunisie 1.3K †, sofrecom tunisie 1.3K †, leoni 1.0K †, almaviva tunisie 1.0K †. Tanitjobs ranks 2nd to 7th for most of them with thin company pages (16th for leoni). For "steg recrutement" Google shows the STEG exam site, a Tanitjobs hub, two government pages, Facebook, tunisietravail.net, optioncarriere.tn and LinkedIn.

Page: a real company page ("{Entreprise} recrutement : offres et comment postuler") with open roles, the careers link and how hiring works there. Page 1 in 3–6 months where the page has real roles; the company's own site keeps first place.

### Internships and PFE (projet de fin d'études, the final-year project)

| Keyword | Searches | Difficulty | Traffic potential | Intent | Who ranks now (Google unless said) | Page to build | How soon |
|---|---|---|---|---|---|---|---|
| rapport de stage | ★ 2.5K | 7 | 150 | How to write it, examples | slideshare.net, letudiant.fr, canva.com, scribd.com, scribbr.fr, two school PDFs (cdg27.fr, isetkf.rnu.tn), Facebook | Guide with a template to download | 6–12 months |
| attestation de stage | ★ 1.7K | 0 | 40 | Template | service-public.gouv.fr, scribd.com, canva.com, lefigaro.fr, edu-swap.com, slideshare.net, a university PDF | Template page, Word and PDF, Tunisian wording | 3–6 months |
| demande de stage | 600 | 0 | 30 | Template letter | scribd.com, edu-swap.com, fss.rnu.tn, fsb.rnu.tn, indeed.com (92), tanitjobs.com (37), hellowork.com (83), uj.rnu.tn | Template page with examples | 3–6 months |
| page de garde rapport de stage | 600 | 0 | 70 | Cover page template | not checked | Template page | 3–6 months |
| exemple de rapport de stage | 500 | 12 | 2.7K | Examples | not checked | Same guide as rapport de stage | 6–12 months |
| stage | 500 | 0 | 300 | Find an internship | tanitjobs.com (37) 2nd in Ahrefs | Internships hub | 6–12 months |
| pfe | 500 | 0 | 100 | Mixed: offers, topics, report | not checked | PFE page | 3–6 months |
| rapport de stage exemple | 450 | 11 | 2.3K | Examples | not checked | Same guide | 6–12 months |
| rapport de stage pdf | 400 | 1 | 30 | Download | not checked | Same guide | 6–12 months |
| remerciement pfe | 350 | 0 | 150 | Thank-you text for the report | not checked | Short page with examples | 3–6 months |
| stagiaire | 300 † | 0 | not shown | Find an internship | tanitjobs.com (37) 2 | Internships hub | 6–12 months |
| conclusion rapport de stage | 300 | 2 | 200 | Examples | not checked | Section of the guide | 6–12 months |
| contrat sivp / civp | 300 † each | 0 | not shown | What the state first-job contract is | emploi.nat.tn (56), tanitjobs.com (37), paie-tunisie.com, emploi.gov.tn, idaraty.tn, smartpaie.tn, proservy.com | Existing post, update it | 6–12 months |
| stage pfe | 200 † | not checked | not shown | Find a PFE | tunisietravail.net (29) 1st in Ahrefs | PFE page | 3–6 months |
| stage pfe tunisie | 100 | 0 | 450 | Find a PFE | tanitjobs.com (37) with 18 listings, a Facebook group, tunisietravail.net (29), essai.rnu.tn, stage.tn, 4c.tn, esprit.tn, trabajo.org (50), int.com.tn | PFE page | 3–6 months |
| stage d'été, stage d'été tunisie | 150 each | 0 | 450 | Summer internship | tanitjobs.com (37), 4c.tn, stage.tn, Facebook, insat.rnu.tn, trabajo.org (50), indeed.com (92), itgate-group.com | Summer internship page | 3–6 months |
| stage tunisie | 150 | 0 | 150 | Find an internship | tanitjobs.com (37) 1–2 | Internships hub | 6–12 months |
| lettre de motivation stage, lettre de motivation pour un stage | 150 each | 2–3 | 200–250 | Template | not checked | Existing post, update it | 6–12 months |
| convention de stage | 150 | 3 | 30 | Template, rules | not checked | Template page | 3–6 months |
| attestation de stage tunisie, attestation de stage exemple | 150 each | 0 | 10–250 | Template | not checked | Same template page | 3–6 months |
| rapport pfe, presentation pfe | 150 each | 0 | 80–150 | Report, slides | not checked | PFE guide | 3–6 months |
| page de garde pfe | 100 | 0 | 700 | Template | not checked | Template page | 3–6 months |

"stage ingénieur" did not show at 100 searches or more. The internship search numbers are small, but the pages that rank are weak, students come back every year, and it is what the product already does.

## Keywords: candidate tools and guides

### CV

| Keyword | Searches | Difficulty | Traffic potential | Intent | Who ranks now (Google) | Page to build | How soon |
|---|---|---|---|---|---|---|---|
| cv canadien | ★ 6.8K | 6 | 400 | CV in the Canadian format, to apply abroad | canva.com, guichetemplois.gc.ca, modeles-de-cv.com, ccv-cvc.ca, quebec.ca, zety.fr, cvcanadien.com, moncvparfait.fr (none checked) | Canadian theme in the CV builder, plus a guide | 12+ months |
| cv europass | ★ 1.5K | 2 | 1.5K | Wants the Europass site | not checked | Guide only | 12+ months |
| ats cv | ★ 1.0K | 7 | 350 | CV that passes screening software | not checked | Free CV check tool | 6–12 months |
| cv exemple | ★ 1.0K | 5 | 250 | Examples | see "exemple de cv" | CV examples page | 12+ months |
| ats cv test | 900 | 5 | 600 | Test a CV | not checked | Same tool | 6–12 months |
| cv ats | 800 | 4 | 0 | Same | not checked | Same tool | 6–12 months |
| exemple de cv | 700 | 8 | 3.7K | Examples | moncvparfait.fr, cv.fr, canva.com, modeles-de-cv.com, cvdesignr.com, adecco.com, hec.ca (none checked) | CV examples page | 12+ months |
| exemple cv | 600 | 10 | 3.3K | Examples | not checked | Same page | 12+ months |
| cv en anglais | 600 | 2 | 150 | English CV | not checked | Guide, uses the builder | 6–12 months |
| exemple de cv professionnel | 500 | 7 | 800 | Examples | not checked | Same examples page | 12+ months |
| cv en arabe | 350 | 9 | 350 | Arabic CV | not checked | Guide, the builder already does Arabic | 6–12 months |
| créer un cv | 250 | 0 | 0 | Make a CV | not checked | CV builder landing page | 6–12 months |
| cv canadien gratuit | 200 | 2 | 1.0K | Free Canadian CV | not checked | Same as cv canadien | 12+ months |
| modèle cv simple | 150 | 9 | 2.9K | Template | not checked | Examples page | 12+ months |
| cv tunisie, cv tunisien | 100 each | 0 | 150 | CV as done in Tunisia | not checked | Guide | 3–6 months |
| exemple de cv étudiant | 100 | 1 | 90 | Student CV | not checked | Existing post "cv pour stage" | 3–6 months |

Other tools' names, not to chase: flow cv 1.6K, cv flow 450, mon cv parfait 300, linkedin cv 300, europass cv gratuit 300.

### Cover letters

| Keyword | Searches | Difficulty | Traffic potential | Who ranks now (Google) | How soon |
|---|---|---|---|---|---|
| lettre de motivation | ★ 6.5K | 15 | 900 | canva.com, cvdesignr.com, lefigaro.fr, europass.europa.eu, wikipedia.org, hellowork.com (83), letudiant.fr, orientation.ch, zety.fr | 12+ months |
| exemple de lettre de motivation | ★ 1.2K | 6 | 100 | not checked | 12+ months |
| lettre de motivation exemple | 800 | 17 | 1.7K | not checked | 12+ months |
| lettre de motivation pour un emploi | 500 | 13 | 1.4K | not checked | 12+ months |
| lettre de motivation emploi | 300 | 7 | 2.7K | not checked | 12+ months |
| lettre de motivation master, lettre de motivation en anglais, lettre de motivation travail | 250 each | 0–10 | 50–1.4K | not checked | 6–12 months |
| lettre de motivation simple et courte | 150 | 7 | 800 | not checked | 6–12 months |
| demande d'emploi | 150 | 13 | 17K | not checked | 12+ months |

Page: the cover letter tool's landing page plus one examples page. The product already writes letters, so this is a matter of a public page.

### Work documents

| Keyword | Searches | Difficulty | Traffic potential | Intent | Who ranks now (Google) | Page to build | How soon |
|---|---|---|---|---|---|---|---|
| attestation de travail | ★ 2.7K | 0 | 1.3K | Template | paie-tunisie.com, code.travail.gouv.fr, scribd.com, legalplace.fr, diwan.tn, lentrepreneur.info, canva.com, djoblik.com (none checked) | Template page, Word and PDF, French and Arabic | 3–6 months |
| contrat de travail | ★ 1.4K | 1 | 90 | Template, rules | not checked | Template and short guide (CDI, CDD, CIVP) | 6–12 months |
| demande de congé | 700 | 0 | 200 | Template | not checked | Template page | 3–6 months |
| attestation de travail tunisie | 500 | 0 | 400 | Template | not checked | Same page as attestation de travail | 3–6 months |
| attestation de travail word | 450 | 0 | 350 | Download | not checked | Same page | 3–6 months |
| démission de travail | 350 | 0 | 10 | Resignation letter | not checked | Template page | 3–6 months |
| modèle attestation de travail, certificat de travail | 150 each | 0–4 | 500–600 | Template | not checked | Same page | 3–6 months |

These are used by employees and by small employers alike, so the page can point both ways: to the jobs and to posting a role.

### Salary

| Keyword | Searches | Difficulty | Intent | Who ranks now (Google) | Page to build | How soon |
|---|---|---|---|---|---|---|
| salaire | ★ 2.4K † | 3 | Broad | tanitjobs.com (37) 8th in Ahrefs | Salaries hub | 12+ months |
| salaire moyen tunisie | 900 † | 0 | Average pay | deel.com, tanitjobs.com (37), ins.tn, reddit.com, luko.eu, wise.com, openshores.co, tanitjobs again, paie-tunisie.com | Guide with sourced numbers | 6–12 months |
| autoentrepreneur | ★ 1.7K † | 14 | The self-employed status | emploi.nat.tn (56) 4th, tanitjobs.com (37) 23rd in Ahrefs | Guide | 6–12 months |
| calcul salaire net tunisie | not checked | not checked | Calculator | paie-tunisie.com, humanforcetunisie.com, smartpaie.tn, iberis.io, lucapacioli.com.tn, dfsk.tn, experta.tn, talent.com, swifto.io: all small tools | Gross to net calculator | Looks winnable, searches not checked |

Not checked at all: smig tunisie, salaire tunisie, entretien d'embauche. Only "how to prepare for a job interview" showed (150, difficulty 14).

## Keywords: employers

Search numbers for the employer seeds were not checked on 28 November (the credit limit hit before them); they are in the 7 December update above. What Google showed on 28 November:

| Search | Who ranks now (Google) | Reading |
|---|---|---|
| publier une offre d'emploi gratuitement tunisie | tunisietravail.net (29) with a tag page, tanitjobs.com (37) help page, emploitunisie.com (7), lookuptunisie.com, emploi.nat.tn (56) twice, keejob.com (29) home | No one has a real page for it. A clear "post a job for free" page can be on page 1 in 3–6 months. |
| cabinet de recrutement tunisie | staffing-tunisia.com, tanitjobs.com (37) blog post, humanforcetunisie.com, forcemanagement.net, artustunisie.com, lookuptunisie.com, crit-tunisie.net, brel-recrutement.tn | People want an agency. A list of agencies could rank but brings few employers who post. Low priority. |

From Ahrefs: "recrutement" ★ 1.8K † (difficulty 56, mixed intent), "adecco tunisie" 500 †, "recruitment" 200 † (difficulty 0), "michael page" 200 † (difficulty 61).

Employers will come more from the document templates, the company pages and direct contact than from search.

## Keywords: Arabic and English

| Keyword | Searches | Difficulty | Who ranks now | Page to build | How soon |
|---|---|---|---|---|---|
| العمل | ★ 3.8K † | not checked | emploi.nat.tn (56) 2nd in Ahrefs | Too broad to target | 12+ months |
| عروض شغل | 800 † | 2 | Google: emploi.nat.tn (56) Arabic page, tanitjobs.com (37) French page, kedma.tn, a Facebook page, emploi.rn.tn, almehan.tn, aneti-international.tn, keejob.com (29) French page, tanqeeb.com (51) | Arabic jobs page | 3–6 months |
| عمل | 500 † | 4 | tanitjobs.com (37) 1st in Ahrefs | Same page | 6–12 months |
| عروض شغل في تونس في القطاع الخاص | 450 † | 2 | tanitjobs.com (37) 8th | Same page, say "private sector" in it | 3–6 months |
| الوظائف | 350 † | 39 | tanitjobs.com (37) 5–7 | Same page | 12+ months |
| مواقع البحث عن عمل في تونس | 300 † | 34 | tanitjobs.com (37) 1st | Same page | 12+ months |
| jobs | ★ 1.1K † | 2 | tanitjobs.com (37) 1st | English jobs page | 6–12 months |
| linkedin jobs | 800 † | 7 | LinkedIn's name | Skip | Skip |
| remote jobs | 800 † | 51 | tanitjobs.com (37) 22nd | English remote page | 12+ months |
| remote jobs tunisia | 450 † | 0 | Google: tanitjobs.com (37), jobgether.com, tanqeeb.com (51), indeed.com (92), optioncarriere.tn (12), arc.dev, meetfrank.com, dynamitejobs.com | English remote page | 6–12 months |
| tunisia jobs | 400 † | 1 | tanitjobs.com (37) 1st | English jobs page | 6–12 months |
| jobs in english | 250 † | not checked | optioncarriere.tn (12) 1st | English jobs page | 3–6 months |
| jobs tunisia | 200 † | 52 | tanitjobs.com (37) 1st | English jobs page | 12+ months |

Not checked: وظائف تونس, خدمة, مناظرات. The site already has English pages, which no Tunisian board has. Arabic would be new.

## Public exams (concours)

| Keyword | Searches | Difficulty | Note |
|---|---|---|---|
| concours tunisie | ★ 6.4K † (2.2K in another Ahrefs report) | 40 | tunisietravail.net (29) 2nd, tanitjobs.com (37) 19th |
| concours | ★ 1.9K | 5 | Traffic potential 7.0K |
| concours steg | ★ 1.0K | 0 | Traffic potential 900 |
| concours stb, stb concours | 600 each | 0 | |
| concours douane | 450 | 5 | |
| steg concours | 350 | 0 | |
| concours sonede | 250 | 1 | |
| concours poste, concours cnss | 200 each | 0 | |
| concours banque | 150 † | not checked | tunisietravail.net (29) 1st |

Google for "concours tunisie": concourstunisie.com, concours.gov.tn (three times), tunisieconcours.tn, tunisietravail.net (29), a Facebook page, emploi.nat.tn (56).

Does it fit a private job board? The demand is real and Tunisietravail gets 702 visits a month from its exams category. But it is news: notices, deadlines, results, mostly in Arabic, with sites that do only that and the government's own portal. There is no employer who posts and nobody applies through us. It does not fit the core. If wanted later, one page that lists open exams with links to the official notices is the cheap version. Not in the first 3 months.

## The screenshot keywords

| Keyword | Your numbers | What Google shows in Tunisia | Verdict |
|---|---|---|---|
| comment faire un résumé | 450, difficulty 3 | merci-app.com, ikando.com, rilm.org (PDF), studentacademy.be, jenni.ai, espacefrancais.com, alloprof.qc.ca: all "how to summarise a text" | School and writing. Not CV. |
| résumé de texte | 350, difficulty 6 | quillbot.com, paraphraser.io, chatgpt.com, summarizer.org, scribbr.fr, digitiz.fr, resoomer.com, letudiant.fr, manus.im: text summary tools | AI summary tools. Not CV. |
| faire un résumé | 300, difficulty 3 | quillbot.com, decopy.ai, summarizer.org, scribbr.fr, smallppt.com, ilovepdf.com, jenni.ai, chatpdf.com | AI summary tools. Not CV. |
| ia résumé podcast | 200 | podsqueeze.com, notta.ai, mapify.so, screenapp.io, reddit.com, blogdumoderateur.com, gitmind.com, evernote.com, lynote.ai | Podcast summary tools. Not CV. |

All four are about summarising a text. Not one result on any of the four pages is about a CV or a job. In French, "résumé" is a summary; the job document is a "CV". I could not re-read these four in Ahrefs (credit limit), so the numbers are yours.

What people in Tunisia really type for a CV:

| Keyword | Searches | Difficulty |
|---|---|---|
| cv canadien | ★ 6.8K | 6 |
| cv europass | ★ 1.5K | 2 |
| ats cv | ★ 1.0K | 7 |
| cv exemple | ★ 1.0K | 5 |
| ats cv test | 900 | 5 |
| exemple de cv | 700 | 8 |
| cv en anglais | 600 | 2 |
| exemple cv | 600 | 10 |
| exemple de cv professionnel | 500 | 7 |
| cv en arabe | 350 | 9 |
| créer un cv | 250 | 0 |
| modèle cv simple | 150 | 9 |

## Google results check: what is winnable

29 searches checked in Google (Tunisia, French) on 28 November 2026: the 25 below and the four screenshot keywords. One more row (the small cities) uses Ahrefs positions and says so.

| Search | Searches | Page 1 is mostly | Page type that ranks | Winnable |
|---|---|---|---|---|
| stage pfe tunisie | 100 (potential 450) | Tanitjobs with 18 listings, Facebook, school sites, stage.tn | Listing page | **3–6 months** |
| stage d'été tunisie | 150 (potential 450) | Tanitjobs, 4c.tn, stage.tn, Facebook, a school, a training company | Listing page | **3–6 months** |
| alternance tunisie | 300 | Indeed, alternance.tn, a school, Jooble, a plain Tanitjobs list | Listing page | **3–6 months** |
| attestation de stage | 1.7K | French state site, Scribd, Canva, edu-swap.com, slides, a PDF | Template, PDF | **3–6 months** with Tunisian wording |
| demande de stage | 600 | Scribd, edu-swap.com, three university pages, Tanitjobs' thin page | Template, form | **3–6 months** |
| attestation de travail | 2.7K | paie-tunisie.com, diwan.tn, lentrepreneur.info, djoblik.com, Scribd, Canva | Template | **3–6 months** |
| publier une offre d'emploi gratuitement tunisie | not checked | Tag page, help page, home pages | No real page | **3–6 months** |
| عروض شغل | 800 | State agency, two French pages, four small Arabic sites | Listing page | **3–6 months** |
| offre d'emploi zaghouan, grombalia, soliman (Ahrefs positions, not Google) | 400–600 | Optioncarriere (12), Keejob, Tanitjobs | Listing page | **3–6 months** for page 1, with listings |
| calcul salaire net tunisie | not checked | Nine small Tunisian tools | Tool | 3–6 months, if the searches are there |
| offre d'emploi ariana | 600 | Tanitjobs twice, Keejob, Optioncarriere, Tunisietravail, Tayara, Emploitunisie (7) | Listing page | 6–12 months |
| offre d'emploi sousse | 2.1K | Tanitjobs twice, Keejob, Optioncarriere, Tunisietravail, Emploitunisie (7), state agency | Listing page | Page 1: 6–12 months. Top 3: 12+ |
| offre d'emploi sfax | 1.9K | Same six boards, Trabajo, Tayara | Listing page | Page 1: 6–12 months. Top 3: 12+ |
| travail en ligne tunisie | 400 | Tanitjobs hub, Indeed, Optioncarriere, Jooble, two freelance sites | Hub, listing | 6–12 months |
| remote jobs tunisia | 450 | Tanitjobs, six foreign remote boards | Listing page | 6–12 months |
| emploi informatique tunisie | not checked | The five boards, Jooble, alzotech.com, Indeed | Category page | 6–12 months |
| steg recrutement | 600 | STEG and state sites, Tanitjobs hub, Tunisietravail, Optioncarriere | Official page, hub | 6–12 months |
| contrat sivp | 300 | State agency, Tanitjobs blog, payroll sites | Article | 6–12 months |
| salaire moyen tunisie | 900 | Deel, Tanitjobs twice, the statistics institute, Reddit, Wise | Article | 6–12 months |
| rapport de stage | 2.5K | Slideshare, L'Étudiant, Canva, Scribd, Scribbr, two PDFs | Article, PDF | 6–12 months |
| freelance tunisie | 1.4K | freelances.tn, tunisiefreelance.tn, Facebook, talento.tn, freeness.tn | Marketplace | 6–12 months, and only if we list freelance work |
| cabinet de recrutement tunisie | not checked | Eight agencies, one Tanitjobs post | Agency home page | Low value |
| exemple de cv | 700 | Mon CV Parfait, cv.fr, Canva, Modèles de CV, CV Designr, Adecco | Tool, gallery | 12+ months |
| cv canadien | 6.8K | Canva, Canada's and Quebec's state sites, Zety, Mon CV Parfait | Tool, guide | 12+ months |
| lettre de motivation | 6.5K | Canva, CV Designr, Le Figaro, Europass, Wikipedia, Hellowork | Tool, guide | 12+ months |
| concours tunisie | 2.2K–6.4K | Two exam sites, the state portal three times | News site | Not a fit |

## Page plan

Addresses are given as French slugs. Today French pages sit under `/fr` and listings under `/opportunities`; see the open questions. New pages go out **at least 2 days apart, never daily**, so the first month holds about 10 new pages.

### First 30 days

| # | Page | Main keyword | French title | Slug |
|---|---|---|---|---|
| 1 | Internships hub | stage (500), stage tunisie (150) | Offres de stage en Tunisie : PFE, été et alternance | `/stages` |
| 2 | PFE | stage pfe (200 †), pfe (500), stage pfe tunisie (100) | Stage PFE en Tunisie : offres et sujets ouverts | `/stages/pfe` |
| 3 | Summer internships | stage d'été (150), stage d'été tunisie (150) | Stage d'été en Tunisie : les offres ouvertes | `/stages/ete` |
| 4 | Work-study | alternance tunisie (300), alternance (300) | Alternance en Tunisie : offres et écoles | `/alternance` |
| 5 | Template | attestation de stage (★ 1.7K) | Attestation de stage : modèle Word et PDF gratuit | `/modeles/attestation-de-stage` |
| 6 | Template | demande de stage (600) | Demande de stage : modèle et exemples à copier | `/modeles/demande-de-stage` |
| 7 | Template | attestation de travail (★ 2.7K) | Attestation de travail : modèle gratuit (Tunisie) | `/modeles/attestation-de-travail` |
| 8 | City | offre d'emploi sousse (★ 2.1K) | Offres d'emploi à Sousse | `/offres-emploi/sousse` |
| 9 | City | offre d'emploi sfax (★ 1.9K) | Offres d'emploi à Sfax | `/offres-emploi/sfax` |
| 10 | Employers | publier une offre d'emploi (not checked) | Publier une offre d'emploi gratuitement en Tunisie | `/recruteurs/publier-une-offre` |

Also in this month, as edits and not new pages: bring the existing posts up to date and link them to the new pages (`stage-pfe-tunisie`, `stage-ete-tunisie`, `contrat-sivp-tunisie`, `rapport-de-stage-soutenance-pfe`, `lettre-de-motivation-stage-pfe`, `cv-pour-stage`).

### Months 2 and 3

| Page | Main keyword | French title | Slug |
|---|---|---|---|
| City pages, one at a time, small places first | offre d'emploi monastir (800), zaghouan (600), ariana (600), grombalia (600), bizerte (500), nabeul (400), soliman (400), hammamet (350), gabes (350), jendouba (250) | Offres d'emploi à {ville} | `/offres-emploi/{ville}` |
| Internship report guide and template | rapport de stage (★ 2.5K), exemple de rapport de stage (500) | Rapport de stage : plan, exemple et modèle à télécharger | `/modeles/rapport-de-stage` |
| Cover page template | page de garde rapport de stage (600), page de garde pfe (100) | Page de garde de rapport de stage : modèles Word | `/modeles/page-de-garde-rapport-de-stage` |
| Thank-you page | remerciement pfe (350) | Remerciements PFE : exemples à adapter | `/blog/remerciement-pfe` |
| Leave request | demande de congé (700) | Demande de congé : modèle et règles en Tunisie | `/modeles/demande-de-conge` |
| Resignation | démission de travail (350) | Lettre de démission : modèle et préavis en Tunisie | `/modeles/lettre-de-demission` |
| Arabic jobs page | عروض شغل (800), عروض شغل في تونس في القطاع الخاص (450) | عروض شغل في تونس في القطاع الخاص | `/ar` |
| English jobs page | tunisia jobs (400), remote jobs tunisia (450), jobs in english (250) | Jobs in Tunisia | `/en/jobs-in-tunisia` |
| Remote work | travail en ligne tunisie (400), travail en ligne (250), télétravail tunisie (200) | Télétravail et travail en ligne en Tunisie | `/offres-emploi/teletravail` |
| Salary guide | salaire moyen tunisie (900), salaire (★ 2.4K) | Salaire moyen en Tunisie : les chiffres par métier | `/salaires` |
| Net pay calculator | calcul salaire net tunisie (not checked) | Calcul du salaire net en Tunisie | `/outils/salaire-net` |
| IT category | ingénieur informatique (900), it tunisie (900) | Offres d'emploi informatique en Tunisie | `/offres-emploi/informatique` |
| First company pages, only for companies with real roles | steg recrutement (600), transcom recrutement (350), safran tunisie recrutement (300) | {Entreprise} recrutement : offres et comment postuler | `/entreprises/{entreprise}` |

### Months 4 to 12

| Page | Main keyword | French title | Slug |
|---|---|---|---|
| Canadian CV | cv canadien (★ 6.8K) | CV canadien : modèle gratuit et règles à suivre | `/cv/cv-canadien` |
| CV examples | cv exemple (★ 1.0K), exemple de cv (700) | Exemples de CV à remplir | `/cv/exemples` |
| CV check | ats cv (★ 1.0K), ats cv test (900) | Test ATS gratuit : votre CV passe-t-il les filtres ? | `/cv/test-ats` |
| CV builder page | créer un cv (250), cv tunisie (100) | Créer un CV gratuit en ligne | `/cv` |
| English and Arabic CV | cv en anglais (600), cv en arabe (350) | CV en anglais : modèle et exemples | `/cv/anglais`, `/cv/arabe` |
| Cover letter | lettre de motivation (★ 6.5K), exemple de lettre de motivation (★ 1.2K) | Lettre de motivation : exemples et modèle gratuit | `/lettre-de-motivation` |
| Work contract | contrat de travail (★ 1.4K) | Contrat de travail en Tunisie : modèles CDI, CDD, CIVP | `/modeles/contrat-de-travail` |
| Self-employed status | autoentrepreneur (★ 1.7K †) | Auto-entrepreneur en Tunisie : statut et démarches | `/blog/auto-entrepreneur-tunisie` |
| Role pages | commercial, technicien (450 † each), comptable (350 †), chauffeur (200) | Offres d'emploi {métier} en Tunisie | `/offres-emploi/{metier}` |
| Role in a city, where there are roles | offre d'emploi comptable sousse (50 †) and the like | Offres d'emploi {métier} à {ville} | `/offres-emploi/{metier}/{ville}` |
| Head terms | offre d'emploi (★ 2.3K †), emploi tunisie (★ 1.3K †) | Offres d'emploi en Tunisie | `/offres-emploi` and home |

Rules for all of them:

- A list page with fewer than about 5 open roles stays out of Google, as thin company pages already do.
- One address per city. Don't split city and governorate.
- Keep an expired job's page and text up, marked closed, with similar roles under it. Tanitjobs throws that text away.
- Templates: real Word and PDF files, Tunisian wording, French and Arabic. That is what the foreign pages on page 1 lack.

## Links

### Where Tanitjobs' best links come from

586 linking sites pass value. The home page holds 692 linking sites; city pages hold 0 to 2. By type, with domain rating:

- **Universities:** ulaval.ca (84), pantheonsorbonne.fr (76), ummto.dz (50), univ-bejaia.dz (47)
- **Expat and move-abroad guides:** lepetitjournal.com (78), internations.org (77), francaisaletranger.fr (48)
- **Tunisian news:** businessnews.com.tn (64), leconomistemaghrebin.com (63), managers.tn (56), tekiano.com (56), cava.tn (46), ween.tn (41)
- **Aid groups that post jobs:** thenewhumanitarian.org (80), hi.org (73)
- **Trade and export guides:** camcom.it (82), mites.gob.es (80), gtai-exportguide.de (67), lemoci.com (58)
- **Reference and learning sites:** commentcamarche.net (80), grokipedia.com (79), cursus.edu (67)
- **Directories:** allyoucanread.com (49), wikibis.com (41), araboo.com (41)

Only the first 50 by domain rating could be read.

### Realistic sources for a new board

1. **Schools' internship pages.** esprit.tn, insat.rnu.tn, fsb.rnu.tn, fss.rnu.tn, essai.rnu.tn and uj.rnu.tn all show in Google for internship searches. Offer them a free PFE and internship feed or a page for their students.
2. **4C career centres** (4c.tn), which rank for internship searches themselves.
3. **Tunisian business and tech news.** The six sites above link to Tanitjobs. Send them one real data story a year from our own listings, for example which cities and fields post the most PFE offers.
4. **Employers who post.** Ask for a "see our roles on..." link on their careers page.
5. **Expat guides** that list "job sites in Tunisia": lepetitjournal.com, internations.org, francaisaletranger.fr.
6. **Student clubs** (junior enterprises, engineering school clubs): partner pages for PFE season. Not from Ahrefs, a suggestion.
7. **Training centres** that publish internship pages; itgate-group.com ranks for "stage d'été tunisie".
8. **Aid groups and associations** that hire in Tunisia: when they post with us, their notice links to the listing.
9. **Directories** that already link to Tanitjobs: allyoucanread.com, araboo.com, wikibis.com.
10. **The templates.** School and payroll pages link to a good free "attestation de stage" or "attestation de travail" file. This is the one that grows by itself.

## Open questions

1. **IT only or all jobs?** Search says all jobs: about 10,100 searches a month for the city terms against about 2,500 for IT terms. A general board with a strong IT section is the middle road.
2. **Where do the Tunisian listings come from?** The current rules stop imports from Tanitjobs, Keejob and every `.tn` site. City, internship and company pages need real roles in Tunisia. This decides how much of the plan can start.
3. **Name and domain.** Decided: the domain is lebonposte.tn (owner, 7 December 2026), with no keyword in it. A keyword in the domain helps here (emploitunisie.com, stage.tn, alternance.tn), so the brand has to be built.
4. **French as the main language?** Today English is the default and French sits under `/fr`. For Tunisia, should French be the default, with English and Arabic beside it?
5. **Arabic.** Add an Arabic page, or a full Arabic site? The search is there (عروض شغل 800) and the big boards have nothing.
6. **Public exams.** In or out? My reading: out for now.
7. **Template pages.** Attestation de travail and the like are not job listings. Are they wanted on the site? They are the largest easy searches found.
8. **The 2-day rule and city pages.** City pages share one template. Does each count as a new page (one every 2 days), or can they go out in small groups?
9. **Tunisia in the copy.** Decided: public copy is Tunisia first (owner, 7 December 2026, see AGENTS.md).
10. **Ahrefs credits.** The Starter plan ran out on 28 November and resets on 28 December 2026. The 7 December update used DataForSEO instead.

## Not checked

Stopped by the Ahrefs credit limit on 28 November. The 7 December update has since checked, with Google numbers: salaire, smig tunisie, calcul salaire net tunisie, entretien d'embauche, emploi informatique, télétravail, freelance, travail à distance, emploi à l'étranger, travailler en France, en Allemagne, au Canada, publier offre d'emploi, déposer une offre d'emploi, site de recrutement tunisie, cabinet de recrutement tunisie, cvthèque and the keyword lists of Keejob, Optioncarriere, Tunisietravail, Emploitunisie and ANETI. The list as it stood:

- Keyword lists for these seeds: salaire, salaire tunisie, smig tunisie, calcul salaire net tunisie, entretien d'embauche, emploi informatique, télétravail, freelance, travail à distance, emploi à l'étranger, travailler en France, en Allemagne, au Canada, publier offre d'emploi, déposer une offre d'emploi, site de recrutement tunisie, cabinet de recrutement tunisie, cvthèque, recruter, وظائف تونس, خدمة, مناظرات. Where numbers appear above for these topics, they come from Tanitjobs' or a rival's keyword list.
- Hard head terms from Keywords Explorer itself. The head terms above come from Tanitjobs' keyword list.
- "Related terms" and "also rank for" reports.
- The four screenshot keywords in Ahrefs. Their Google results were checked.
- Ahrefs' own results view for each keyword, so domain rating is missing for most sites outside the job boards.
- More than 25 top pages per site, more than 250 keywords for Tanitjobs, and its linking sites past the first 50.
- Keyword lists of Keejob, Optioncarriere, Tunisietravail, Emploitunisie and ANETI. Their top 25 pages were read.

Also not done: Keejob's and the other boards' own pages were not opened, only Tanitjobs'.
