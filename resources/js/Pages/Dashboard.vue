<script setup>
import { ArrowRight, BookOpen, Building2, ChevronRight, Database, GraduationCap, Target } from '@lucide/vue';
import { computed, h, onMounted, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { appPath } from '@/utils/url';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Tag from '@/Components/Ui/Tag.vue';
import StatusPill from '@/Components/Ui/StatusPill.vue';
import { useText } from '@/composables/useText';

const { fr, text } = useText();
const count = (n, one, many) => (fr.value ? (n > 1 ? many : one) : n === 1 ? one : many);

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'dashboard' }, () => page),
});

const props = defineProps({
	opportunities_count: Number,
	candidates_count: Number,
	companies_count: Number,
	applications_count: Number,
	interviews_count: { type: Number, default: 0 },
	saved_count: { type: Number, default: 0 },
	roles_count: { type: Number, default: 0 },
	applications: { type: Array, default: () => [] },
	recommended: { type: Array, default: () => [] },
	shared_roles: { type: Array, default: () => [] },
	recommendation_reasons: { type: Array, default: () => [] },
	is_new_user: { type: Boolean, default: false },
});

const page = usePage();
// Added after mount so it comes after the app-wide PageHead and its title wins.
const mounted = ref(false);
onMounted(() => { mounted.value = true; });
const user = computed(() => page.props.auth?.user);
const firstName = computed(() => (user.value?.name || '').split(' ')[0]);
const isAdmin = computed(() => !!user.value?.is_admin);
const isCompany = computed(() => user.value?.userable_type === 'company');
const managedRolesHref = computed(() => `${route('companies.show', user.value?.userable_id)}#opportunities`);
const partyName = (application) => (isCompany.value ? application.candidate?.name : application.company?.name) || '';

const description = computed(() => {
	if (isAdmin.value) return text('Keep roles, companies, and candidates up to date.', 'Gardez les offres, les entreprises et les candidats à jour.');
	if (isCompany.value) return text('Review your roles and keep applications moving.', 'Passez en revue vos offres et faites avancer les candidatures.');
	return text('Here is where your search stands today.', 'Voici où en est votre recherche aujourd’hui.');
});

const adminLinks = computed(() => [
	{ label: text('Review queue', 'File de relecture'), route: 'imports.review', icon: Database },
	{ label: text('Job leads', 'Pistes d’emploi'), route: 'leads.index', icon: Target },
	{ label: text('Companies', 'Entreprises'), route: 'app.companies.index', icon: Building2 },
	{ label: text('Candidates', 'Candidats'), route: 'candidates.index', icon: GraduationCap },
	{ label: text('Fields', 'Domaines'), route: 'fields.index', icon: BookOpen },
]);

const cards = computed(() => {
	if (isAdmin.value) {
		return [
			{ label: text('Open roles', 'Offres ouvertes'), value: props.opportunities_count, href: route('app.opportunities.index') },
			{ label: text('Companies', 'Entreprises'), value: props.companies_count, href: route('app.companies.index') },
			{ label: text('Candidates', 'Candidats'), value: props.candidates_count, href: route('candidates.index') },
		];
	}
	if (isCompany.value) {
		return [
			{ label: text(count(props.roles_count, 'Open role', 'Open roles'), count(props.roles_count, 'Offre ouverte', 'Offres ouvertes')), value: props.roles_count, href: managedRolesHref.value },
			{ label: text(count(props.applications_count, 'Active application', 'Active applications'), count(props.applications_count, 'Candidature active', 'Candidatures actives')), value: props.applications_count, href: route('applications.index') },
			{ label: text(count(props.interviews_count, 'Interview', 'Interviews'), count(props.interviews_count, 'Entretien', 'Entretiens')), value: props.interviews_count, href: route('applications.index', { status: 'interview' }) },
		];
	}
	return [
		{ label: text(count(props.applications_count, 'Active application', 'Active applications'), count(props.applications_count, 'Candidature active', 'Candidatures actives')), value: props.applications_count, href: route('applications.index') },
		{ label: text(count(props.interviews_count, 'Interview', 'Interviews'), count(props.interviews_count, 'Entretien', 'Entretiens')), value: props.interviews_count, href: route('applications.index', { status: 'interview' }) },
		{ label: text(count(props.saved_count, 'Saved role', 'Saved roles'), count(props.saved_count, 'Offre sauvegardée', 'Offres sauvegardées')), value: props.saved_count, href: route('likes.index') },
	];
});
</script>

<template>
	<Head v-if="mounted" :title="`${text('Dashboard', 'Tableau de bord')} | ${appName}`" />
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<section class="board mb-8 flex items-center justify-between gap-8 !border-8 px-9 pt-11 pb-9 max-[900px]:flex-col max-[900px]:items-stretch max-[680px]:px-4 max-[680px]:pt-9 max-[680px]:pb-5" aria-labelledby="dashboard-title">
			<div class="sheet pinned-2 pin-up min-w-0 max-w-[620px] px-8 pt-10 pb-8 max-[680px]:px-5 max-[680px]:pt-8 max-[680px]:pb-6">
				<h1 id="dashboard-title" class="display text-[length:clamp(30px,3vw,44px)] leading-[1.04] text-balance">
					{{ is_new_user ? text('Welcome', 'Bienvenue') : text('Welcome back', 'Bon retour') }}, <span class="marker">{{ firstName }}</span>
				</h1>
				<p class="mt-3 text-[16px] leading-[1.6] text-ink-deep/70">{{ description }}</p>
				<div class="mt-6 flex flex-wrap gap-3">
					<template v-if="isAdmin">
						<Button :href="route('imports.review')">{{ text('Review queue', 'File de relecture') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
						<Button variant="secondary" :href="route('leads.index')">{{ text('Job leads', 'Pistes d’emploi') }}</Button>
					</template>
					<template v-else-if="isCompany">
						<Button :href="route('opportunities.create')">{{ text('Post a role', 'Publier une offre') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
						<Button variant="secondary" :href="managedRolesHref">{{ text('Manage your roles', 'Gérer vos offres') }}</Button>
					</template>
					<template v-else>
						<Button :href="route('app.opportunities.index')">{{ text('Browse roles', 'Parcourir les offres') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
						<Button variant="secondary" :href="route('settings', { tab: 'preferences' })">{{ text('Job preferences', 'Préférences d’emploi') }}</Button>
					</template>
				</div>
			</div>
			<ul class="pinned-row flex shrink-0 gap-4 max-[900px]:grid max-[900px]:grid-cols-3 max-[900px]:gap-3" :aria-label="text('Your numbers', 'Vos chiffres')">
				<li v-for="(card, index) in cards" :key="card.label" class="pin-up" :style="{ '--i': index + 1 }">
					<Link :href="card.href" class="sticky-note group flex size-[132px] flex-col justify-between p-4 transition-transform duration-200 ease-out-expo hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white max-[900px]:size-auto max-[900px]:min-h-[112px] max-[680px]:p-3">
						<span class="display text-[40px] leading-none tabular-nums max-[680px]:text-[30px]">{{ card.value ?? 0 }}</span>
						<span class="text-[13.5px] leading-[1.3] font-semibold max-[680px]:text-[12.5px]">{{ card.label }}</span>
					</Link>
				</li>
			</ul>
		</section>

		<div class="grid gap-6 items-start max-[1080px]:grid-cols-1" :class="recommended.length ? 'grid-cols-[minmax(0,1.65fr)_minmax(0,1fr)]' : 'grid-cols-1'">
			<Card tag="section" padding="none" class="overflow-hidden">
				<div class="flex items-center justify-between gap-4 px-7 pt-6 pb-4 max-[560px]:px-5">
					<h2 class="text-[20px] leading-[1.3] font-bold">{{ isAdmin ? text('Manage the catalog', 'Gérer le catalogue') : text('Recent applications', 'Candidatures récentes') }}</h2>
					<Button v-if="!isAdmin && applications.length" variant="quiet" size="sm" class="shrink-0" :href="route('applications.index')">{{ text('View all', 'Tout voir') }}<ArrowRight class="action-icon" aria-hidden="true" /></Button>
				</div>

				<Link
					v-for="application in applications"
					:key="application.id"
					class="flex items-center gap-4 border-t border-rule px-7 py-4 transition-colors hover:bg-ice max-[560px]:px-5"
					:href="route('applications.show', application.id)"
				>
					<CompanyLogo class="size-11 rounded-sheet text-[14px]" :name="partyName(application)" :src="isCompany ? null : application.company?.image" />
					<div class="flex-1 min-w-0">
						<b class="block truncate text-[16px] font-semibold max-[560px]:whitespace-normal max-[560px]:line-clamp-2 max-[560px]:text-[15px]">{{ application.opportunity.title }}</b>
						<span class="mt-0.5 block truncate text-[14px] text-ink-deep/65">{{ [partyName(application), application.opportunity.city?.name].filter(Boolean).join(', ') }}</span>
					</div>
					<StatusPill :status="application.status" />
					<span class="text-[13.5px] text-ink-deep/55 whitespace-nowrap max-[760px]:hidden">{{ application.created_at }}</span>
					<ChevronRight class="size-4 text-ink-deep/45 shrink-0 max-[760px]:hidden" aria-hidden="true" />
				</Link>

				<div v-if="!applications.length" class="px-7 pb-7 text-[15px] leading-[1.7] text-ink-deep/70 max-[560px]:px-5">
					<div v-if="isAdmin" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
						<Link v-for="item in adminLinks" :key="item.route" class="group flex items-center gap-3 rounded-sheet bg-ice px-4 py-3.5 font-medium text-ink-deep transition-colors hover:bg-brand hover:text-white" :href="route(item.route)">
							<component :is="item.icon" class="size-5 text-brand transition-colors group-hover:text-white" aria-hidden="true" />{{ item.label }}
						</Link>
					</div>
					<p v-else-if="isCompany">{{ text('No applications yet. Keep your', 'Aucune candidature pour le moment. Gardez les') }} <Link class="font-semibold text-brand underline decoration-brand/30 underline-offset-4 hover:text-ink-deep" :href="managedRolesHref">{{ text('role details', 'détails de vos offres') }}</Link> {{ text('up to date to attract candidates.', 'à jour pour attirer des candidats.') }}</p>
					<p v-else>{{ text('You have not applied anywhere yet.', 'Vous n’avez encore postulé nulle part.') }} <Link class="font-semibold text-brand underline decoration-brand/30 underline-offset-4 hover:text-ink-deep" :href="route('app.opportunities.index')">{{ text('Find a role', 'Trouvez une offre') }}</Link> {{ text('to get started.', 'pour commencer.') }}</p>
				</div>
			</Card>

			<Card v-if="recommended.length" tag="section" padding="none" class="overflow-hidden">
				<div class="flex items-center justify-between gap-4 px-7 pt-6 max-[560px]:px-5">
					<h2 class="text-[20px] leading-[1.3] font-bold">{{ text('Picked for you', 'Choisies pour vous') }}</h2>
					<Button variant="quiet" size="sm" :href="route('settings', { tab: 'preferences' })">{{ text('Preferences', 'Préférences') }}</Button>
				</div>
				<p class="px-7 pt-2 pb-3 text-[14px] leading-[1.6] text-ink-deep/65 max-[560px]:px-5">{{ recommendation_reasons.join('. ') }}</p>
				<Link
					v-for="item in recommended"
					:key="item.id"
					class="flex items-center gap-3.5 border-t border-rule px-7 py-3.5 transition-colors hover:bg-ice max-[560px]:px-5"
					:href="appPath(item.public_url) || route('app.opportunities.show', item.id)"
				>
					<CompanyLogo class="size-10 rounded-sheet text-[13px]" :name="item.company?.name || ''" :src="item.company?.image" />
					<div class="min-w-0">
						<b class="block truncate text-[15px] font-semibold">{{ item.title }}</b>
						<span class="mt-0.5 block truncate text-[13.5px] text-ink-deep/65">{{ [item.company?.name, item.location_label || item.city?.name].filter(Boolean).join(', ') }}</span>
					</div>
				</Link>
			</Card>
		</div>

		<Card v-if="!isCompany" tag="section" padding="none" class="mt-6 overflow-hidden">
			<div class="flex items-center justify-between gap-4 px-7 pt-6 pb-4 max-[560px]:px-5 max-[560px]:flex-wrap">
				<h2 class="text-[20px] leading-[1.3] font-bold">{{ text('Roles you shared', 'Offres que vous avez partagées') }}</h2>
				<Button variant="secondary" size="sm" class="shrink-0" :href="route('opportunities.create')">{{ text('Share a role', 'Partager une offre') }}</Button>
			</div>
			<Link
				v-for="item in shared_roles"
				:key="item.id"
				class="flex items-center gap-3.5 border-t border-rule px-7 py-3.5 transition-colors hover:bg-ice max-[560px]:px-5"
				:href="item.publication_status === 'published' ? appPath(item.public_url) || route('app.opportunities.show', item.id) : route('opportunities.edit', item.id)"
			>
				<CompanyLogo class="size-10 rounded-sheet text-[13px]" :name="item.company?.name || ''" :src="item.company?.image" />
				<div class="min-w-0 flex-1">
					<b class="block truncate text-[15px] font-semibold">{{ item.title }}</b>
					<span class="mt-0.5 block truncate text-[13.5px] text-ink-deep/65">{{ [item.company?.name, item.location_label || item.city?.name].filter(Boolean).join(', ') }}</span>
				</div>
				<Tag v-if="item.publication_status === 'draft'">{{ text('Draft', 'Brouillon') }}</Tag>
				<Tag v-else-if="!item.is_open">{{ text('Closed', 'Fermée') }}</Tag>
			</Link>
			<p v-if="!shared_roles.length" class="px-7 pb-7 text-[15px] leading-[1.7] text-ink-deep/70 max-[560px]:px-5">{{ text('Know a job or an internship in Tunisia, or a remote role open to people living here? Share it and it goes online right away.', 'Vous connaissez un emploi ou un stage en Tunisie, ou une offre à distance ouverte aux personnes qui y vivent ? Partagez-la, elle est en ligne tout de suite.') }}</p>
		</Card>
	</div>
</template>
