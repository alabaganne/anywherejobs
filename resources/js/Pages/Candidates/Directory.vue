<script setup>
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import { computed, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { ArrowRight, FileText, Search, Users } from '@lucide/vue';
import CandidateCard from '@/Components/Candidate/CandidateCard.vue';
import PublicLayout from '@/Layouts/Public.vue';
import ClosingBanner from '@/Components/Landing/ClosingBanner.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Pagination from '@/Components/Ui/Pagination.vue';

const props = defineProps({
	candidates: { type: Object, required: true },
	fields: { type: Array, default: () => [] },
	filters: { type: Object, default: () => ({}) },
});
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const user = computed(() => page.props.auth?.user);
const list = computed(() => props.candidates.data || []);

const search = ref(props.filters.search || '');
watch(() => props.filters.search, (value) => { search.value = value || ''; });
const visit = (changes) => {
	const query = { search: search.value.trim(), field: props.filters.field, resume: props.filters.resume ? 1 : null, ...changes };
	router.get(`${prefix.value}/candidates`, Object.fromEntries(Object.entries(query).filter(([, value]) => value)), { preserveScroll: true, preserveState: true });
};
const filtered = computed(() => !!(props.filters.search || props.filters.field || props.filters.resume));
// The count line says what is being counted: the field, the resume filter and the search.
const summary = computed(() => {
	const one = props.candidates.total === 1;
	const field = props.fields.find((item) => item.id === props.filters.field)?.name;
	return [
		one ? text('profile', 'profil') : text('profiles', 'profils'),
		field && text(`in ${field}`, `en ${field}`),
		props.filters.resume && text('with a shared resume', 'avec un CV partagé'),
		props.filters.search && text(`matching “${props.filters.search}”`, `pour « ${props.filters.search} »`),
	].filter(Boolean).join(' ');
});
const chip = 'chip focus-ring shrink-0 whitespace-nowrap max-[768px]:min-h-11';
</script>

<template>
	<PublicLayout>
		<div class="landing bg-ice">
			<PageHeader variant="board" title-id="candidates-title" overlap :description="text(`Each candidate chose to share this profile, and the ${appName} team checked it before it went live. Some also share their resume and contact details, so you can reach out directly.`, `Chaque candidat a choisi de partager ce profil, et l’équipe ${appName} l’a vérifié avant sa mise en ligne. Certains partagent aussi leur CV et leurs coordonnées pour que vous puissiez les contacter directement.`)">
				<template #title>{{ text('Candidates', 'Des candidats') }} <span class="accent">{{ text('ready for their next role.', 'prêts pour leur prochain poste.') }}</span></template>
			</PageHeader>

			<div class="public-container hero-overlap pb-section">
				<Card padding="sm">
					<form class="flex gap-3 max-[480px]:flex-col" role="search" :action="`${prefix}/candidates`" method="get" @submit.prevent="visit({})">
						<label class="field flex-1 min-w-0">
							<span class="sr-only">{{ text('Search candidates', 'Rechercher des candidats') }}</span>
							<Search aria-hidden="true" />
							<input v-model="search" name="search" type="search" maxlength="100" :placeholder="text('Name, role, skill or location', 'Nom, poste, compétence ou lieu')" />
						</label>
						<Button type="submit" class="focus-ring">{{ text('Search', 'Rechercher') }}</Button>
					</form>
					<!-- Fields first, then the resume switch. On phones the row scrolls sideways and fades at the edge. -->
					<div class="-mx-4 mt-3 flex items-center gap-2 overflow-x-auto py-1.5 pr-12 pl-4 [scrollbar-width:none] [mask-image:linear-gradient(to_right,#000_calc(100%-44px),transparent)] min-[640px]:mx-0 min-[640px]:flex-wrap min-[640px]:overflow-visible min-[640px]:px-0 min-[640px]:[mask-image:none]" role="group" :aria-label="text('Filter candidates', 'Filtrer les candidats')">
						<button type="button" :class="[chip, { 'is-active': !filters.field }]" :aria-pressed="!filters.field" @click="visit({ field: null })">{{ text('All fields', 'Tous les domaines') }}</button>
						<button v-for="field in fields" :key="field.id" type="button" :class="[chip, { 'is-active': filters.field === field.id }]" :aria-pressed="filters.field === field.id" @click="visit({ field: field.id })">{{ field.name }}</button>
						<span class="mx-1.5 h-6 w-px shrink-0 bg-ink-deep/20" aria-hidden="true"></span>
						<button type="button" :class="[chip, '[&.is-active_svg]:text-white', { 'is-active': filters.resume }]" :aria-pressed="!!filters.resume" @click="visit({ resume: filters.resume ? null : 1 })"><FileText aria-hidden="true" />{{ text('Resume shared', 'CV partagé') }}</button>
					</div>
				</Card>

				<section class="mt-10 max-[768px]:mt-8" aria-labelledby="candidates-list-title">
					<h2 id="candidates-list-title" class="sr-only">{{ text('All candidate profiles', 'Tous les profils de candidats') }}</h2>
					<div class="mb-5 flex flex-wrap items-center justify-between gap-x-6 gap-y-1" :class="!list.length && 'sr-only'">
						<p class="text-[15px] text-ink-deep/70 tabular-nums" aria-live="polite"><strong class="font-medium text-ink-deep">{{ candidates.total }}</strong> {{ summary }}</p>
						<Link v-if="filtered && list.length" :href="`${prefix}/candidates`" class="landing-link link-draw focus-ring" preserve-scroll>{{ text('Clear filters', 'Effacer les filtres') }}</Link>
					</div>
					<div v-if="!list.length" class="panel flex flex-col items-center px-5 py-16 text-center max-[768px]:py-12">
						<span class="icon-tile" aria-hidden="true"><Users class="size-6" /></span>
						<h3 class="mt-5 text-[22px] font-medium text-ink-deep">{{ filtered ? text('No candidates found', 'Aucun candidat trouvé') : text('No public profiles yet', 'Aucun profil public pour le moment') }}</h3>
						<p class="mt-2 max-w-[46ch] text-ink-deep/70 text-pretty">{{ filtered ? text('Try another name, skill or field.', 'Essayez un autre nom, une autre compétence ou un autre domaine.') : text('Check back soon.', 'Revenez bientôt.') }}</p>
						<Button v-if="filtered" :href="`${prefix}/candidates`" variant="secondary" class="focus-ring mt-6">{{ text('Clear filters', 'Effacer les filtres') }}</Button>
					</div>
					<div v-else class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,320px),1fr))] gap-6 max-[480px]:gap-4">
						<CandidateCard v-for="candidate in list" :key="candidate.id" :candidate="candidate" />
					</div>
					<Pagination :meta="candidates" />
				</section>
			</div>

			<ClosingBanner :title="text('Want your profile here?', 'Vous voulez apparaître ici ?')" :body="text(`Fill in your candidate profile, then ask to show it on ${appName} from your profile page. We check every profile before it goes live.`, `Complétez votre profil de candidat, puis demandez à l’afficher sur ${appName} depuis votre page de profil. Nous vérifions chaque profil avant sa mise en ligne.`)">
				<Button v-if="user" :href="route('profile.show')" variant="light" class="focus-ring">{{ text('Open your profile', 'Ouvrir votre profil') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
				<Button v-else :href="`${prefix}/register`" variant="light" class="focus-ring">{{ text('Create a free account', 'Créer un compte gratuit') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
			</ClosingBanner>
		</div>
	</PublicLayout>
</template>
