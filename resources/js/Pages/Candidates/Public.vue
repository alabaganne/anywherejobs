<script setup>
import { computed, h } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowUpRight, Briefcase, FileText, GraduationCap, Mail, MapPin, Phone } from '@lucide/vue';
import AppShell from '@/Layouts/AppShell.vue';
import PublicLayout from '@/Layouts/Public.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import ProfileBanner from '@/Components/Candidate/ProfileBanner.vue';
import PinnedNotes from '@/Components/Landing/PinnedNotes.vue';
import SkillList from '@/Components/Candidate/SkillList.vue';
import { isAppPath } from '@/utils/url';
import { siteName } from '@/brand';

// /app/talent/{slug} opens the profile inside the workspace; /candidates/{slug} is the public page.
defineOptions({
	layout: (_h, page) => isAppPath(usePage().url) ? h(AppShell, { active: 'talent' }, () => page) : h(PublicLayout, () => page),
});

const props = defineProps({
	candidate: { type: Object, required: true },
	status: { type: String, default: null },
	translation: { type: String, default: null },
});
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const inApp = computed(() => isAppPath(page.url));
const text = (en, french) => fr.value ? french : en;
const experience = computed(() => {
	const years = props.candidate.experience_years;
	if (years === null || years === undefined) return null;
	return fr.value ? `${years} ${years > 1 ? 'ans' : 'an'} d’expérience` : `${years} ${years === 1 ? 'year' : 'years'} of experience`;
});
// "2024-08" reads as "Aug 2024"; anything else is shown as the candidate wrote it.
const when = (value) => {
	const match = /^(\d{4})-(0[1-9]|1[0-2])(?:-\d{2})?$/.exec(value || '');
	return match ? new Date(Date.UTC(+match[1], +match[2] - 1, 15)).toLocaleDateString(fr.value ? 'fr-FR' : 'en-GB', { month: 'short', year: 'numeric', timeZone: 'UTC' }) : value;
};
const dates = (row) => [when(row.start), row.current ? text('Now', 'Aujourd’hui') : when(row.end)].filter(Boolean).join(' – ');
// Only web links become links; the address is shown without its scheme.
const web = (url) => /^https?:\/\//i.test(url || '');
const bare = (url) => url.replace(/^https?:\/\//i, '').replace(/\/$/, '');
const history = computed(() => [
	{ key: 'experience', title: text('Experience', 'Expérience'), rows: (props.candidate.experience || []).map((row) => ({ title: row.title, sub: [row.company, row.location].filter(Boolean).join(' · '), dates: dates(row), body: row.summary })) },
	{ key: 'education', title: text('Education', 'Formation'), rows: (props.candidate.education || []).map((row) => ({ title: row.school, sub: [row.degree, row.field].filter(Boolean).join(' · '), dates: dates(row) })) },
	{ key: 'projects', title: text('Projects', 'Projets'), rows: (props.candidate.projects || []).map((row) => ({ title: row.name, body: row.summary, url: row.url })) },
].filter((list) => list.rows.length));
const side = computed(() => !!(props.candidate.contact || props.candidate.skills.length || props.candidate.languages.length));
// One column until there is room for two; the workspace sidebar takes its share, so it switches later there.
const layout = computed(() => inApp.value
	? { grid: 'min-[1280px]:grid-cols-[minmax(0,1fr)_320px]', main: 'max-[1279px]:contents', first: 'max-[1279px]:order-1', side: 'max-[1279px]:order-2 min-[640px]:max-[1279px]:grid-cols-2', last: 'max-[1279px]:order-3' }
	: { grid: 'min-[1024px]:grid-cols-[minmax(0,1fr)_320px]', main: 'max-[1023px]:contents', first: 'max-[1023px]:order-1', side: 'max-[1023px]:order-2 min-[640px]:max-[1023px]:grid-cols-2', last: 'max-[1023px]:order-3' });
const contactLink = 'group/contact focus-ring flex min-h-11 min-w-0 items-center gap-3 rounded-sheet font-medium text-brand transition-colors duration-180 hover:text-ink-deep';
const contactIcon = 'grid size-[38px] shrink-0 place-items-center rounded-sheet bg-ice text-brand transition-colors duration-180 group-hover/contact:bg-blue-100';
const newTab = computed(() => text('(opens in a new tab)', '(nouvel onglet)'));
const preview = computed(() => ({
	pending: text('Preview. This profile is waiting for review and is not public yet.', 'Aperçu. Ce profil attend une validation et n’est pas encore public.'),
	declined: text(`Preview. This profile was not approved, so only you and the ${siteName()} team can see it.`, `Aperçu. Ce profil n’a pas été validé : seuls vous et l’équipe ${siteName()} pouvez le voir.`),
	null: text('Preview. This profile is private.', 'Aperçu. Ce profil est privé.'),
}[props.status] ?? null));
</script>

<template>
	<div>
		<section :class="inApp ? 'public-container pt-12' : 'hero-dark'">
			<div :class="!inApp && 'public-container relative z-[1] pt-10 pb-14 max-[768px]:pt-8 max-[768px]:pb-10'">
				<nav class="flex flex-wrap items-center gap-2 text-[14px]" :class="inApp ? 'text-ink-deep/70' : 'hero-enter text-mist'" :aria-label="text('Breadcrumb', 'Fil d’Ariane')"><Link v-if="inApp" :href="route('talent.index')" class="link-draw focus-ring -my-3 rounded-sm py-3 hover:text-brand">Talent</Link><Link v-else :href="`${prefix}/candidates`" class="link-draw focus-ring -my-3 rounded-sm py-3 hover:text-white">{{ text('Candidate profiles', 'Profils de candidats') }}</Link><span aria-hidden="true">/</span><span aria-current="page" class="min-w-0 break-words" :class="inApp ? 'text-ink-deep' : 'text-white'">{{ candidate.name }}</span></nav>

				<p v-if="status !== 'approved'" class="mt-6 rounded-sheet bg-amber-50 px-5 py-3.5 text-[14px] font-medium text-amber-900" role="status">{{ preview }}</p>

				<div :class="!inApp && 'flex items-start justify-between gap-12'">
				<ProfileBanner :flat="!inApp" :class="inApp ? 'mt-6' : 'hero-enter mt-7 min-w-0 grow'" style="--i: 1" :name="candidate.name" :headline="candidate.headline || candidate.field || text('Candidate', 'Candidat')" :items="[{ icon: GraduationCap, label: candidate.field }, { icon: MapPin, label: candidate.location }, { icon: Briefcase, label: experience }]">
					<Button v-if="candidate.contact?.resume_url" :href="candidate.contact.resume_url" :variant="inApp ? 'primary' : 'light'" external size="sm" target="_blank" rel="noopener nofollow" class="focus-ring"><FileText :size="15" aria-hidden="true" />{{ text('Resume', 'CV') }}<span class="sr-only">{{ newTab }}</span></Button>
					<Button v-if="web(candidate.website)" :href="candidate.website" :variant="inApp ? 'secondary' : 'ghost'" external size="sm" target="_blank" rel="noopener noreferrer nofollow" class="focus-ring">{{ text('Portfolio', 'Portfolio') }}<ArrowUpRight :size="15" aria-hidden="true" /><span class="sr-only">{{ newTab }}</span></Button>
					<Button v-if="web(candidate.linkedin_profile_url)" :href="candidate.linkedin_profile_url" :variant="inApp ? 'secondary' : 'ghost'" external size="sm" target="_blank" rel="noopener noreferrer nofollow" class="focus-ring">LinkedIn<ArrowUpRight :size="15" aria-hidden="true" /><span class="sr-only">{{ newTab }}</span></Button>
				</ProfileBanner>
				<PinnedNotes v-if="!inApp" class="mt-7" />
				</div>
			</div>
		</section>

		<div :class="inApp ? 'pb-12' : 'bg-ice pt-12 pb-section max-[768px]:pt-8'">
			<!-- In one column the order is: about, then contact and skills, then the history. -->
			<div class="public-container grid items-start gap-6" :class="[inApp && 'pt-6', side && layout.grid]">
				<div class="grid min-w-0 gap-6" :class="layout.main">
					<Card v-if="candidate.about" tag="section" :class="layout.first" aria-labelledby="about-title">
						<h2 id="about-title" class="text-[22px] leading-snug font-medium text-ink-deep">{{ text('About', 'À propos') }}</h2>
						<p class="mt-4 max-w-[70ch] whitespace-pre-line text-[16px] leading-8 text-ink-deep/70" dir="auto">{{ candidate.about }}</p>
					</Card>

					<Card v-for="list in history" :key="list.key" tag="section" :class="layout.last" :aria-labelledby="`${list.key}-title`">
						<h2 :id="`${list.key}-title`" class="text-[22px] leading-snug font-medium text-ink-deep">{{ list.title }}</h2>
						<ul class="mt-2">
							<li v-for="(row, index) in list.rows" :key="index" class="border-b border-rule py-5 last:border-b-0 last:pb-0">
								<div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-0.5">
									<h3 class="min-w-0 text-[17px] font-medium break-words text-ink-deep" dir="auto">{{ row.title }}</h3>
									<span v-if="row.dates" class="text-[14px] text-ink-deep/60 tabular-nums">{{ row.dates }}</span>
								</div>
								<p v-if="row.sub" class="mt-1 text-[15px] text-ink-deep/70" dir="auto">{{ row.sub }}</p>
								<p v-if="row.body" class="mt-2 max-w-[70ch] whitespace-pre-line text-[15px] leading-7 text-ink-deep/70" dir="auto">{{ row.body }}</p>
								<a v-if="web(row.url)" :href="row.url" target="_blank" rel="noopener noreferrer nofollow" class="focus-ring mt-0.5 -mb-3 inline-flex min-h-11 max-w-full items-center gap-1 rounded-sm text-[14px] font-medium text-brand transition-colors duration-180 hover:text-ink-deep"><span class="min-w-0 wrap-anywhere">{{ bare(row.url) }}</span><ArrowUpRight :size="14" class="shrink-0" aria-hidden="true" /><span class="sr-only">{{ newTab }}</span></a>
								<p v-else-if="row.url" class="mt-2 text-[14px] text-ink-deep/70 wrap-anywhere">{{ row.url }}</p>
							</li>
						</ul>
					</Card>

					<Card v-if="!candidate.about && !history.length" tag="p" class="text-ink-deep/70" :class="layout.last">{{ text('No description, experience, education or projects on this profile yet.', 'Ce profil n’a pas encore de description, d’expérience, de formation ni de projets.') }}</Card>
				</div>

				<aside v-if="side" class="grid min-w-0 items-start gap-6 [&>:only-child]:col-span-full" :class="layout.side">
					<Card v-if="candidate.contact" tag="section" padding="sm" aria-labelledby="contact-title">
						<h2 id="contact-title" class="text-[20px] font-medium text-ink-deep">{{ text('Contact', 'Contact') }}</h2>
						<ul class="mt-3 grid gap-1 text-[15px]">
							<li><a :href="`mailto:${candidate.contact.email}`" :class="contactLink"><span :class="contactIcon"><Mail :size="16" aria-hidden="true" /></span><span class="min-w-0 wrap-anywhere">{{ candidate.contact.email }}</span></a></li>
							<li v-if="candidate.contact.phone_number"><a :href="`tel:${candidate.contact.phone_number.replace(/\s+/g, '')}`" :class="[contactLink, 'tabular-nums']"><span :class="contactIcon"><Phone :size="16" aria-hidden="true" /></span>{{ candidate.contact.phone_number }}</a></li>
						</ul>
					</Card>

					<Card v-if="candidate.skills.length || candidate.languages.length" tag="section" padding="sm" aria-labelledby="skills-title">
						<h2 id="skills-title" class="text-[20px] font-medium text-ink-deep">{{ candidate.skills.length ? text('Skills', 'Compétences') : text('Languages', 'Langues') }}</h2>
						<SkillList class="mt-4" :skills="candidate.skills" :languages="candidate.languages" :fr="fr" />
					</Card>
				</aside>
			</div>
		</div>
	</div>
</template>
