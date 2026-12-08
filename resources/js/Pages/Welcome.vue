<script setup>
import Button from '@/Components/Ui/Button.vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowRight, Check, ChevronDown } from '@lucide/vue';
import { sitePath } from '@/utils/url';
import PublicLayout from '@/Layouts/Public.vue';
import RoleSheet from '@/Components/Landing/RoleSheet.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import GuideCard from '@/Components/Blog/GuideCard.vue';
import HomeBoard from '@/Components/Landing/HomeBoard.vue';
import ListingDetails from '@/Components/Landing/ListingDetails.vue';
import ClosingBanner from '@/Components/Landing/ClosingBanner.vue';
import { siteName } from '@/brand';
const props = defineProps({
    locale: { type: String, default: 'en' },
    opportunities: { type: [Object, Array], default: () => ({ data: [] }) },
    openCount: { type: Number, default: 0 },
    showcase: { type: Object, default: null },
    posts: { type: Array, default: () => [] },
    shortcuts: { type: Array, default: () => [] },
    companies: { type: Array, default: () => [] },
    hiringCount: { type: Number, default: 0 },
    faqs: { type: Array, default: () => [] },
});
const listings = computed(() => Array.isArray(props.opportunities) ? props.opportunities : props.opportunities?.data || []);
// The board shows the first three; the list below picks up after them.
const latest = computed(() => listings.value.length > 3 ? listings.value.slice(3) : listings.value);
const sample = computed(() => props.showcase?.data || props.showcase);
const fr = computed(() => props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const roles = (count) => text(`${count} open ${count === 1 ? 'role' : 'roles'}`, `${count} ${count === 1 ? 'offre ouverte' : 'offres ouvertes'}`);
const steps = computed(() => [
    { title: text('Search', 'Cherchez'), body: text('Search by job, company or skill, then filter by type, field, country and work mode.', 'Cherchez par poste, entreprise ou compétence, puis filtrez par type, domaine, pays et mode de travail.') },
    { title: text('Save', 'Sauvegardez'), body: text('Keep the roles you like, and save a search to get new ones by email.', 'Gardez les offres qui vous plaisent, et sauvegardez une recherche pour recevoir les nouvelles par e-mail.') },
    { title: text('Apply', 'Candidatez'), body: text(`Apply on ${siteName()} or on the employer’s site, with a CV written for the role.`, `Candidatez sur ${siteName()} ou sur le site de l’employeur, avec un CV écrit pour l’offre.`) },
    { title: text('Track', 'Suivez'), body: text('See every application in one place, even the ones you sent elsewhere.', 'Retrouvez toutes vos candidatures au même endroit, même celles envoyées ailleurs.') },
]);
const aiPoints = computed(() => [
    text('Upload your resume, or make one from your profile. We can fill in your profile from it, and you check every detail.', 'Ajoutez votre CV, ou créez-en un depuis votre profil. Nous pouvons remplir votre profil à partir de celui-ci, et vous vérifiez chaque détail.'),
    text('On any role, get a CV and a cover letter written for it, in the language of the listing, in English or in French.', 'Sur chaque offre, obtenez un CV et une lettre écrits pour elle, dans la langue de l’offre, en français ou en anglais.'),
    text('Only facts from your profile. Edit everything, then download or apply.', 'Uniquement des faits tirés de votre profil. Modifiez tout, puis téléchargez ou candidatez.'),
    text('You get 20 free credits, then 5 more every month. One credit covers one AI task.', 'Vous recevez 20 crédits offerts, puis 5 de plus chaque mois. Un crédit couvre une tâche d’IA.'),
]);
const page = usePage();
const hireHref = computed(() => page.props.auth?.user?.userable_type === 'company' ? route('opportunities.create') : `${prefix.value}/register?account=company`);
const sectionHead = 'mb-10 flex flex-wrap items-end justify-between gap-x-10 gap-y-4 max-[768px]:mb-7';
</script>
<template>
    <PublicLayout>
        <div class="landing">
            <HomeBoard :roles="listings" :open-count="openCount" :hiring-count="hiringCount" :shortcuts="shortcuts" />

            <section class="band-pale section" aria-labelledby="latest-title">
                <div class="public-container">
                    <div :class="sectionHead">
                        <div>
                            <h2 id="latest-title" class="section-title">{{ text('Latest roles', 'Les dernières offres') }}</h2>
                            <p v-if="listings.length" class="section-description">{{ text('Roles in Tunisia come first, then remote roles open to people living here.', 'Les offres en Tunisie d’abord, puis les offres à distance ouvertes aux personnes qui y vivent.') }}</p>
                        </div>
                        <Link v-if="listings.length" :href="`${prefix}/opportunities`" class="landing-link focus-ring">{{ openCount > listings.length ? text(`See all ${openCount} roles`, `Voir les ${openCount} offres`) : text('See all roles', 'Voir toutes les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Link>
                    </div>
                    <div v-if="latest.length" class="pinned-row grid grid-cols-3 gap-x-6 gap-y-9 max-[1100px]:grid-cols-2 max-[768px]:grid-cols-1 max-[768px]:[&>*:nth-child(n+4)]:hidden"><RoleSheet v-for="role in latest" :key="role.id" :role="role" class="min-h-[210px] border border-rule" /></div>
                    <p v-else class="rounded-sheet bg-ice p-8 text-center text-ink-deep/70">{{ text('There are no open roles to show right now. Employer posts and approved source listings appear here when available.', 'Aucune offre ouverte à afficher pour le moment. Les offres des employeurs et des sources autorisées apparaissent ici lorsqu’elles sont disponibles.') }}</p>
                </div>
            </section>

            <section v-if="sample" class="section" aria-labelledby="facts-title">
                <div class="public-container">
                    <div class="mb-10 max-w-[720px] max-[768px]:mb-7">
                        <h2 id="facts-title" class="section-title">{{ text('What every role tells you', 'Ce que chaque offre vous dit') }}</h2>
                        <p class="section-description">{{ text('A real listing from the site, as you would see it before you apply.', 'Une vraie offre du site, telle que vous la voyez avant de postuler.') }}</p>
                    </div>
                    <ListingDetails :role="sample" />
                </div>
            </section>

            <section class="band-pale section" aria-labelledby="ai-title">
                <div class="public-container">
                    <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-center gap-16 max-[1024px]:grid-cols-1 max-[1024px]:gap-10">
                        <div>
                            <h2 id="ai-title" class="section-title">{{ text('A CV and a cover letter for each role', 'Un CV et une lettre pour chaque offre') }}</h2>
                            <ul class="mt-7 grid max-w-[560px] gap-4">
                                <li v-for="point in aiPoints" :key="point" class="flex gap-3.5 text-[16.5px] leading-[1.65] text-ink-deep/75"><span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-sheet bg-marker text-ink-deep" aria-hidden="true"><Check class="size-3.5" /></span>{{ point }}</li>
                            </ul>
                            <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-3">
                                <Button :href="`${prefix}/register`" class="focus-ring">{{ text('Create an account', 'Créer un compte') }}</Button>
                                <Link :href="`${prefix}/about#ai-tools`" class="landing-link focus-ring">{{ text('See how the AI tools work', 'Voir comment marchent les outils d’IA') }}<ArrowRight class="action-icon" aria-hidden="true" /></Link>
                            </div>
                        </div>
                        <div class="relative mb-8 flex items-center max-[480px]:mb-10 max-[480px]:flex-col max-[480px]:items-stretch">
                            <div class="h-[460px] w-[68%] shrink-0 overflow-hidden rounded-sheet max-[1024px]:h-[400px] max-[480px]:h-[260px] max-[480px]:w-full" aria-hidden="true"><img src="/site-assets/lebonposte/cafe.webp" alt="" width="1000" height="1000" loading="lazy" decoding="async" class="size-full object-cover object-[40%_50%]" /></div>
                            <div class="sheet pinned -ml-[22%] flex min-h-[360px] grow rotate-[1.5deg] flex-col gap-2.5 border border-rule p-6 pt-8 max-[480px]:mx-6 max-[480px]:-mt-20 max-[480px]:min-h-0" aria-hidden="true">
                                <span class="marker self-start text-[14px] font-semibold">{{ text('CV for this role', 'CV pour cette offre') }}</span>
                                <span class="mt-2 h-3 w-2/3 rounded-full bg-ink-deep/80"></span>
                                <span class="h-2 w-1/2 rounded-full bg-brand/60"></span>
                                <span class="mt-3 h-1.5 w-full rounded-full bg-ink-deep/25"></span>
                                <span class="h-1.5 w-11/12 rounded-full bg-ink-deep/25"></span>
                                <span class="h-1.5 w-4/5 rounded-full bg-ink-deep/25"></span>
                                <span class="mt-3 h-2 w-2/5 rounded-full bg-ink-deep/60"></span>
                                <span class="h-1.5 w-full rounded-full bg-ink-deep/25"></span>
                                <span class="h-1.5 w-3/4 rounded-full bg-ink-deep/25"></span>
                                <span class="h-1.5 w-5/6 rounded-full bg-ink-deep/25"></span>
                            </div>
                            <p class="sticky-note absolute right-[6%] -bottom-8 w-[200px] -rotate-[2deg] p-4 text-[15px] leading-snug font-semibold max-[480px]:right-4 max-[480px]:-bottom-10 max-[480px]:w-[180px]">{{ text('One credit covers the CV and the letter for a role.', 'Un crédit couvre le CV et la lettre pour une offre.') }}</p>
                        </div>
                    </div>
                    <div class="mt-16 max-[768px]:mt-12">
                        <h3 class="display text-[length:clamp(24px,2.4vw,32px)] leading-[1.1] text-ink-deep">{{ text('From search to application', 'De la recherche à la candidature') }}</h3>
                        <ol class="pinned-row mt-7 grid grid-cols-4 gap-6 max-[1024px]:grid-cols-2 max-[480px]:grid-cols-1">
                            <li v-for="(step, index) in steps" :key="step.title" class="sticky-note flex flex-col gap-2 p-6">
                                <span class="display text-[34px] leading-none text-brand tabular-nums" aria-hidden="true">{{ index + 1 }}</span>
                                <span class="mt-3 text-[19px] font-semibold">{{ step.title }}</span>
                                <span class="text-[15px] leading-[1.6] text-pretty text-ink-deep/80">{{ step.body }}</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            <section class="section" aria-labelledby="companies-title">
                <div class="public-container">
                    <div :class="sectionHead">
                        <h2 id="companies-title" class="section-title">{{ text('Companies hiring now', 'Ils recrutent en ce moment') }}</h2>
                        <Link v-if="companies.length" :href="`${prefix}/companies`" class="landing-link focus-ring">{{ hiringCount > companies.length ? text(`See all ${hiringCount} companies`, `Voir les ${hiringCount} entreprises`) : text('See all companies', 'Voir toutes les entreprises') }}<ArrowRight class="action-icon" aria-hidden="true" /></Link>
                    </div>
                    <div class="grid grid-cols-4 gap-4 max-[1024px]:grid-cols-2 max-[480px]:grid-cols-1">
                        <Link v-for="company in companies" :key="company.id" :href="sitePath(company.url)" class="lift-card group focus-ring flex min-w-0 items-center gap-3.5 p-4 max-[480px]:[&:nth-child(n+5)]:hidden">
                            <CompanyLogo class="size-11 shrink-0 rounded-sheet text-[15px]" :name="company.name" :src="company.logo" />
                            <span class="min-w-0">
                                <span class="block truncate text-[16px] font-semibold text-ink-deep"><span class="marker-draw">{{ company.name }}</span></span>
                                <span class="mt-0.5 block text-[13.5px] text-ink-deep/65 tabular-nums">{{ roles(company.open_roles_count) }}</span>
                            </span>
                        </Link>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-5 max-[1024px]:grid-cols-1">
                        <div class="min-h-[300px] overflow-hidden rounded-sheet max-[1024px]:min-h-[240px]"><img src="/site-assets/lebonposte/hr.webp" alt="" width="1200" height="900" loading="lazy" decoding="async" class="size-full object-cover object-[50%_40%]" /></div>
                        <div class="on-dark flex flex-col justify-center rounded-sheet bg-ink-deep p-10 text-white max-[768px]:p-6">
                            <h3 class="display text-[length:clamp(26px,2.6vw,36px)] leading-[1.1] text-white">{{ text('Post a role for your company', 'Publiez une offre pour votre entreprise') }}</h3>
                            <p class="mt-4 max-w-[440px] text-[16.5px] leading-[1.6] text-white/75">{{ text('Introduce your company, read applications and message candidates in one place.', 'Présentez votre entreprise, lisez les candidatures et échangez avec les candidats au même endroit.') }}</p>
                            <Button :href="hireHref" variant="marker" class="focus-ring mt-7 self-start">{{ text('Post a role', 'Publier une offre') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
                        </div>
                    </div>
                </div>
            </section>

            <section v-if="faqs.length" class="band-pale section" aria-labelledby="faq-title">
                <div class="public-container grid grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)] items-start gap-20 max-[1024px]:grid-cols-1 max-[1024px]:gap-8">
                    <div>
                        <h2 id="faq-title" class="section-title">{{ text('Questions people ask', 'Les questions fréquentes') }}</h2>
                        <p class="section-description">{{ text('Something else on your mind?', 'Une autre question ?') }} <Link :href="`${prefix}/contact`" class="focus-ring rounded-[2px] text-brand underline decoration-1 underline-offset-4 transition-colors duration-180 hover:text-ink-deep">{{ text('Write to us', 'Écrivez-nous') }}</Link></p>
                    </div>
                    <div class="faq-list sheet pinned-2 border border-rule px-8 pt-10 pb-8 max-[768px]:px-5 max-[768px]:pt-8 max-[768px]:pb-6">
                        <details v-for="item in faqs" :key="item.q" class="faq-item"><summary class="focus-ring">{{ item.q }}<span class="faq-toggle" aria-hidden="true"><ChevronDown /></span></summary><p>{{ item.a }}</p></details>
                    </div>
                </div>
            </section>

            <section v-if="posts.length" class="section pb-0" aria-labelledby="guides-title">
                <div class="public-container">
                    <div :class="sectionHead">
                        <h2 id="guides-title" class="section-title">{{ text('Career guides', 'Guides carrière') }}</h2>
                        <Link :href="`${prefix}/blog`" class="landing-link focus-ring">{{ text('See all guides', 'Voir tous les guides') }}<ArrowRight class="action-icon" aria-hidden="true" /></Link>
                    </div>
                    <div class="guide-grid pinned-row max-[768px]:[&>*:nth-child(n+3)]:hidden"><GuideCard v-for="post in posts" :key="post.slug" :post="post" /></div>
                </div>
            </section>

            <ClosingBanner :title="text('One account for your search and applications', 'Un compte pour vos recherches et candidatures')" :body="text('Save roles, get alerts for new ones, write a CV for each role and follow every application.', 'Sauvegardez des offres, recevez des alertes, écrivez un CV pour chaque offre et suivez toutes vos candidatures.')">
                <Button :href="`${prefix}/register`" variant="light" class="focus-ring">{{ text('Create an account', 'Créer un compte') }}</Button>
                <Button :href="`${prefix}/opportunities`" variant="ghost" class="focus-ring">{{ text('See all roles', 'Voir toutes les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
            </ClosingBanner>
        </div>
    </PublicLayout>
</template>
