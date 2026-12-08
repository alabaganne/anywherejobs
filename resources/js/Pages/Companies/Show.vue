<script setup>
import { ArrowUpRight, CalendarDays, ChevronRight, Clock3, MapPin, Users } from '@lucide/vue';
import { computed, h } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Tag from '@/Components/Ui/Tag.vue';
import CompanyFacts from '@/Components/Company/CompanyFacts.vue';
import CompanyHiring from '@/Components/Company/CompanyHiring.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import Field from '@/Components/Ui/Field.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import ProfileBanner from '@/Components/Candidate/ProfileBanner.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { logoColor } from '@/utils/brand';
import { appPath } from '@/utils/url';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'companies' }, () => page),
});

const props = defineProps({
	company: { type: Object, required: true },
});

const icons = {
	chevron: ChevronRight,
	pin: MapPin,
	clock: Clock3,
};

const opportunities = computed(() => props.company.opportunities?.data ?? props.company.opportunities ?? []);
const pagination = computed(() => props.company.opportunities?.meta);
const totalRoles = computed(() => pagination.value?.total ?? opportunities.value.length);
const page = usePage();
const { text } = useText();
const hiring = computed(() => props.company.hiring || { open: 0, jobs: 0, internships: 0 });
const headline = computed(() => {
	const fields = (hiring.value.fields || []).slice(0, 2).map((field) => field.name);
	return fields.length ? text(`Hiring in ${fields.join(' and ')}`, `Recrute en ${fields.join(' et ')}`) : { startup: text('Startup', 'Start-up'), established: text('Established company', 'Entreprise établie') }[props.company.stage] || null;
});
const ownsCompany = computed(() => page.props.auth?.user?.id === props.company.user_id);
const canEdit = computed(() => ownsCompany.value || page.props.auth?.user?.is_admin);
const canManageRole = (role) => canEdit.value && (page.props.auth?.user?.is_admin || role.origin === 'native');
const roleHref = (role) => canManageRole(role)
	? route('opportunities.edit', role.id)
	: role.publication_status === 'published' ? appPath(role.public_url) : null;
const roleStatus = (role) => role.publication_status === 'draft' ? text('Draft', 'Brouillon')
	: role.publication_status === 'suppressed' ? text('Suppressed', 'Masquée')
	: role.is_open ? text('Open', 'Ouverte') : text('Closed', 'Fermée');
const canClaim = computed(() => page.props.auth?.user?.userable_type === 'company' && !props.company.user_id && !props.company.claimed_by_company_id);
const claimForm = useForm({ evidence: '' });
const requestClaim = () => claimForm.post(route('companies.claim', props.company.id), { preserveScroll: true, onSuccess: () => claimForm.reset() });
const roleInitials = (title) =>
	title
		.split(/\s+/)
		.map((word) => word[0])
		.filter(Boolean)
		.slice(0, 2)
		.join('')
		.toUpperCase();
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<div class="flex items-center gap-2 text-[13.5px] text-ink-deep/60 font-medium mb-[22px] [&_svg]:w-3.5 [&_svg]:h-3.5 [&_svg]:text-ink-deep/45">
			<Link class="hover:text-brand" :href="route('app.companies.index')">{{ text('Companies', 'Entreprises') }}</Link>
			<component :is="icons.chevron" aria-hidden="true" />
			<span class="font-medium text-ink-deep/70">{{ company.name }}</span>
		</div>

		<ProfileBanner class="mb-6" :name="company.name" :headline="headline" :items="[
			{ icon: icons.pin, label: company.city?.name || company.location },
			{ icon: Users, label: company.size && text(`${company.size} people`, `${company.size} personnes`) },
			{ icon: CalendarDays, label: company.founded_year && text(`Founded in ${company.founded_year}`, `Fondée en ${company.founded_year}`) },
		]">
			<template #avatar><CompanyLogo class="w-[78px] h-[78px] text-[28px]" :name="company.name" :src="company.image" /></template>
			<template #badge><VerifiedBadge v-if="company.verified" /></template>
			<Button v-if="canEdit" size="sm" :href="route('companies.edit', company.id)">{{ text('Edit company', 'Modifier l’entreprise') }}</Button>
			<Button v-else-if="hiring.open" size="sm" :href="route('app.opportunities.index', { companies: [company.id] })">{{ text(`View ${hiring.open} open ${hiring.open === 1 ? 'role' : 'roles'}`, `Voir ${hiring.open} ${hiring.open > 1 ? 'offres ouvertes' : 'offre ouverte'}`) }}</Button>
			<Button v-if="!ownsCompany && company.user_id" variant="secondary" size="sm" :href="route('messages.show', company.user_id)">{{ text('Message company', 'Écrire à l’entreprise') }}</Button>
			<Button v-if="company.website" variant="secondary" size="sm" :href="company.website" external target="_blank" rel="noopener noreferrer">{{ text('Website', 'Site web') }}<ArrowUpRight aria-hidden="true" /></Button>
		</ProfileBanner>

		<div class="grid grid-cols-[minmax(0,1fr)_320px] gap-6 items-start max-[1080px]:grid-cols-1">
			<div class="flex flex-col gap-6 min-w-0">
				<Card tag="section">
					<h2 class="mb-3 text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('About', 'À propos de') }} {{ company.name }}</h2>
					<p v-if="company.about" class="text-[15px] leading-[1.72] text-ink-deep/70 whitespace-pre-line" dir="auto">{{ company.about }}</p>
					<p v-else class="text-[15px] text-ink-deep/60">{{ text('No description yet.', 'Pas encore de description.') }}<Link v-if="canEdit" :href="route('companies.edit', company.id)" class="ml-1.5 font-semibold text-brand hover:underline">{{ text('Add one', 'En ajouter une') }}</Link></p>
				</Card>

				<Card id="opportunities" tag="section" padding="none" class="scroll-mt-24">
					<div class="flex items-center justify-between px-7 pt-6 max-[680px]:px-5">
						<h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ canEdit ? text('Manage roles', 'Gérer les offres') : text('Open roles', 'Offres ouvertes') }}</h2>
						<Tag>{{ totalRoles }} {{ text(totalRoles === 1 ? 'role' : 'roles', totalRoles > 1 ? 'offres' : 'offre') }}</Tag>
					</div>
					<div class="px-3.5 pt-2.5 pb-3.5">
						<component
							:is="roleHref(opportunity) ? Link : 'div'"
							v-for="(opportunity, index) in opportunities"
							:key="opportunity.id"
							class="flex items-center gap-4 px-3 py-[18px] rounded-sheet transition-colors no-underline"
							:class="{ 'border-t border-rule': index !== 0, 'hover:bg-ice': roleHref(opportunity) }"
							:href="roleHref(opportunity) || undefined"
						>
							<span class="w-[46px] h-[46px] rounded-sheet grid place-items-center text-white font-semibold text-base shrink-0" :style="{ background: logoColor(company.name) }">{{ roleInitials(opportunity.title) }}</span>
							<span class="flex-1 min-w-0">
								<b class="block text-base font-semibold">{{ opportunity.title }}</b>
								<span class="flex flex-wrap gap-3.5 mt-[7px] text-ink-deep/60 text-[13px] [&_span]:inline-flex [&_span]:items-center [&_span]:gap-[5px] [&_svg]:w-[13px] [&_svg]:h-[13px] [&_svg]:text-ink-deep/45">
									<span>{{ opportunity.kind === 'job' ? text('Job', 'Emploi') : text('Internship', 'Stage') }}</span>
									<span><component :is="icons.pin" aria-hidden="true" />{{ opportunity.location_label }}</span>
									<span><component :is="icons.clock" aria-hidden="true" />{{ opportunity.closing_at ? text(`Closes ${opportunity.closing_at}`, `Clôture le ${opportunity.closing_at}`) : text('No deadline listed', 'Pas de date limite indiquée') }}</span>
									<span class="font-semibold">{{ roleStatus(opportunity) }}</span>
								</span>
								<span v-if="canManageRole(opportunity)" class="block mt-2 text-[13px] text-brand font-semibold">{{ text('Edit role', 'Modifier l’offre') }}</span>
							</span>
						</component>
						<div v-if="!opportunities.length" class="px-3 py-6 text-[14px] text-ink-deep/60">{{ text('No roles posted yet.', 'Aucune offre publiée pour le moment.') }}</div>
						<Pagination v-if="pagination" :meta="pagination" />
					</div>
				</Card>
			</div>

			<div class="flex flex-col gap-6 min-w-0">
				<Card v-if="canClaim" tag="form" @submit.prevent="requestClaim">
					<h3 class="mb-2 text-[16px] font-semibold">{{ text('Represent this company?', 'Vous représentez cette entreprise ?') }}</h3>
					<p class="mb-4 text-sm text-ink-deep/70">{{ text('Request a review of your connection to this employer. Imported applications keep their original destination.', 'Demandez une vérification de votre lien avec cet employeur. Les candidatures importées gardent leur destination d’origine.') }}</p>
					<Field v-model="claimForm.evidence" as="textarea" :label="text('Proof of ownership', 'Preuve de propriété')" required maxlength="3000" :placeholder="text('Describe your company domain and how your connection can be verified.', 'Décrivez le domaine de votre entreprise et comment votre lien peut être vérifié.')" />
					<p v-if="claimForm.errors.evidence" class="mt-2 text-sm text-red-700" role="alert">{{ claimForm.errors.evidence }}</p>
					<Button type="submit" class="mt-3" :disabled="claimForm.processing">{{ text('Request company review', 'Demander la vérification de l’entreprise') }}</Button>
				</Card>
				<CompanyHiring :hiring="hiring" />
				<CompanyFacts :company="company" />
			</div>
		</div>
	</div>
</template>
