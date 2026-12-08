<script>
import opportunityLayout from '@/Layouts/opportunityLayout';
export default { layout: opportunityLayout };
</script>
<script setup>
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { ArrowUpRight, CalendarDays, MapPin, Users } from '@lucide/vue';
import CompanyFacts from '@/Components/Company/CompanyFacts.vue';
import CompanyHiring from '@/Components/Company/CompanyHiring.vue';
import CompanyLogo from '@/Components/Ui/CompanyLogo.vue';
import ProfileBanner from '@/Components/Candidate/ProfileBanner.vue';
import PinnedNotes from '@/Components/Landing/PinnedNotes.vue';
import RoleCard from '@/Components/Opportunity/RoleCard.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
const props = defineProps({ company: { type: Object, required: true }, opportunities: { type: [Object, Array], default: () => ({ data: [] }) }, translation: { type: String, default: null } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const prefix = computed(() => fr.value ? '/fr' : '');
const text = (en, french) => fr.value ? french : en;
const roles = computed(() => Array.isArray(props.opportunities) ? props.opportunities : props.opportunities?.data || []);
const open = computed(() => props.company.hiring?.open ?? roles.value.length);
const fields = computed(() => (props.company.hiring?.fields || []).slice(0, 2).map((field) => field.name));
const headline = computed(() => fields.value.length
	? text(`Hiring in ${fields.value.join(' and ')}`, `Recrute en ${fields.value.join(' et ')}`)
	: { startup: text('Startup', 'Start-up'), established: text('Established company', 'Entreprise établie') }[props.company.stage] || null);
const newTab = computed(() => text('(opens in a new tab)', '(nouvel onglet)'));
</script>

<template>
	<section class="hero-dark">
		<div class="public-container relative z-[1] pt-10 pb-14 max-[768px]:pt-8 max-[768px]:pb-10">
			<nav class="hero-enter mb-7 flex flex-wrap items-center gap-2 text-[14px] text-mist" :aria-label="text('Breadcrumb', 'Fil d’Ariane')"><Link :href="`${prefix}/companies`" class="link-draw focus-ring -my-3 rounded-sm py-3 hover:text-white">{{ text('Companies', 'Entreprises') }}</Link><span aria-hidden="true">/</span><span aria-current="page" class="min-w-0 break-words text-white">{{ company.name }}</span></nav>
			<div class="flex items-start justify-between gap-12">
			<ProfileBanner flat class="hero-enter min-w-0 grow" style="--i: 1" :name="company.name" :headline="headline" :items="[
				{ icon: MapPin, label: company.location },
				{ icon: Users, label: company.size && text(`${company.size} people`, `${company.size} personnes`) },
				{ icon: CalendarDays, label: company.founded_year && text(`Founded in ${company.founded_year}`, `Fondée en ${company.founded_year}`) },
			]">
				<template #avatar><CompanyLogo class="size-[78px] text-[28px] max-[560px]:size-14 max-[560px]:text-[20px]" :name="company.name" :src="company.logo" /></template>
				<template #badge><VerifiedBadge v-if="company.verified" dark class="text-xs!" /></template>
				<Button v-if="open" href="#roles-title" external variant="light" size="sm" class="focus-ring tabular-nums">{{ text(`See ${open} open ${open === 1 ? 'role' : 'roles'}`, `Voir ${open} ${open === 1 ? 'offre' : 'offres'}`) }}</Button>
				<Button v-if="company.website" :href="company.website" external variant="ghost" size="sm" target="_blank" rel="noopener noreferrer" class="focus-ring">{{ text('Website', 'Site web') }}<ArrowUpRight :size="15" aria-hidden="true" /><span class="sr-only">{{ newTab }}</span></Button>
				<Button v-if="company.linkedin_url" :href="company.linkedin_url" external variant="ghost" size="sm" target="_blank" rel="noopener noreferrer nofollow" class="focus-ring">LinkedIn<ArrowUpRight :size="15" aria-hidden="true" /><span class="sr-only">{{ newTab }}</span></Button>
			</ProfileBanner>
			<PinnedNotes />
			</div>
		</div>
	</section>

	<div class="bg-ice pt-12 pb-section max-[768px]:pt-8">
		<!-- Below 1024px everything is one column: about, then the numbers and facts, then the roles. -->
		<div class="public-container grid items-start gap-x-6 gap-y-10 max-[768px]:gap-y-8 min-[1024px]:grid-cols-[minmax(0,1fr)_340px]">
			<div class="grid min-w-0 gap-10 max-[1023px]:contents">
				<Card tag="section" class="max-[1023px]:order-1" aria-labelledby="about-title">
					<h2 id="about-title" class="text-[22px] leading-snug font-medium text-ink-deep">{{ text(`About ${company.name}`, `À propos de ${company.name}`) }}</h2>
					<p v-if="company.about" class="mt-4 max-w-[70ch] whitespace-pre-line text-[16px] leading-8 text-ink-deep/70" dir="auto">{{ company.about }}</p>
					<p v-else class="mt-3 text-ink-deep/60">{{ text('No description yet.', 'Pas encore de description.') }}</p>
					<p v-if="!company.managed" class="mt-6 border-t border-rule pt-5 text-[13px] leading-6 text-ink-deep/60"><span class="block max-w-[78ch]">{{ text(`This employer does not have a managed account on ${appName}. Roles come from approved public sources and link to the original listing.`, `Cet employeur n’a pas de compte géré sur ${appName}. Les offres viennent de sources publiques approuvées et renvoient vers l’annonce d’origine.`) }}</span></p>
				</Card>

				<!-- The roles sit on the page itself, like the roles list: no card inside a card. -->
				<section class="min-w-0 max-[1023px]:order-3" aria-labelledby="roles-title">
					<div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
						<h2 id="roles-title" class="scroll-mt-28 text-[22px] leading-snug font-medium text-ink-deep">{{ text('Open internships and jobs', 'Stages et emplois ouverts') }}</h2>
						<p v-if="open" class="text-[15px] text-ink-deep/70 tabular-nums"><strong class="font-medium text-ink-deep">{{ open }}</strong> {{ open === 1 ? text('role', 'offre') : text('roles', 'offres') }}</p>
					</div>
					<div v-if="roles.length" class="mt-5 grid grid-cols-[repeat(auto-fill,minmax(min(100%,340px),1fr))] gap-5"><RoleCard v-for="opportunity in roles" :key="opportunity.id" :opportunity="opportunity" /></div>
					<Card v-else class="mt-5 flex flex-wrap items-center justify-between gap-x-8 gap-y-5">
						<p class="max-w-[52ch] text-ink-deep/70">{{ text(`There are no open roles at ${company.name} right now.`, `Aucune offre ouverte chez ${company.name} pour le moment.`) }}</p>
						<Button :href="`${prefix}/opportunities`" variant="secondary" class="focus-ring shrink-0 max-[480px]:w-full">{{ text('Browse all roles', 'Voir toutes les offres') }}</Button>
					</Card>
				</section>
			</div>

			<aside class="grid min-w-0 items-start gap-6 max-[1023px]:order-2 min-[640px]:max-[1023px]:grid-cols-2 [&>:only-child]:col-span-full">
				<CompanyHiring v-if="company.hiring?.open" :hiring="company.hiring" />
				<CompanyFacts :company="company" />
			</aside>
		</div>
	</div>
</template>
