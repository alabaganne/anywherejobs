<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Card from '@/Components/Ui/Card.vue';
import { ArrowUpRight, BadgeCheck, Briefcase, Building2, CalendarDays, Globe2, Link2, Mail, MapPin, Phone, Users } from '@lucide/vue';

// Company facts for the side column; email and phone only when the page passes them.
const props = defineProps({ company: { type: Object, required: true } });
const page = usePage();
const fr = computed(() => page.props.locale === 'fr');
const text = (en, french) => fr.value ? french : en;
const facts = computed(() => props.company.facts || {});
const place = computed(() => {
	const location = facts.value.location || props.company.location;
	const country = facts.value.country;
	return location && country && !location.includes(country) ? `${location}, ${country}` : location || country;
});
const rows = computed(() => [
	{ icon: MapPin, label: text('Head office', 'Siège'), value: place.value },
	{ icon: CalendarDays, label: text('Founded', 'Fondée en'), value: props.company.founded_year },
	{ icon: Users, label: text('Size', 'Taille'), value: props.company.size && text(`${props.company.size} people`, `${props.company.size} personnes`) },
	{ icon: Building2, label: text('Type', 'Type'), value: { startup: text('Startup', 'Start-up'), established: text('Established company', 'Entreprise établie') }[props.company.stage] },
	{ icon: Globe2, label: text('Website', 'Site web'), value: facts.value.site || props.company.website, href: props.company.website },
	{ icon: Briefcase, label: text('Careers page', 'Page carrières'), value: props.company.careers_url && text('See their careers page', 'Voir leur page carrières'), href: props.company.careers_url },
	{ icon: Link2, label: 'LinkedIn', value: props.company.linkedin_url && text('Company page', 'Page entreprise'), href: props.company.linkedin_url },
	{ icon: Mail, label: text('Email', 'E-mail'), value: props.company.email, href: props.company.email && `mailto:${props.company.email}` },
	{ icon: Phone, label: text('Phone', 'Téléphone'), value: props.company.phone_number, href: props.company.phone_number && `tel:${String(props.company.phone_number).replace(/\s+/g, '')}` },
].filter((row) => row.value).map((row) => ({ ...row, external: /^https?:/.test(row.href || '') })));
const checked = computed(() => facts.value.checked_at && new Date(`${facts.value.checked_at}T12:00:00`).toLocaleDateString(fr.value ? 'fr-FR' : 'en-GB', { day: 'numeric', month: 'long', year: 'numeric' }));
</script>

<template>
	<Card tag="section" aria-labelledby="company-facts-title">
		<h2 id="company-facts-title" class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('Company facts', 'Infos sur l’entreprise') }}</h2>
		<dl v-if="rows.length" class="mt-4 grid gap-3.5 text-[14.5px]">
			<div v-for="row in rows" :key="row.label" class="flex min-w-0 items-center gap-3">
				<span class="grid size-[38px] shrink-0 place-items-center rounded-sheet bg-ice text-brand"><component :is="row.icon" :size="16" aria-hidden="true" /></span>
				<div class="min-w-0">
					<dt class="text-[13px] text-ink-deep/60">{{ row.label }}</dt>
					<dd class="font-semibold tabular-nums">
						<a v-if="row.href" :href="row.href" :target="row.external ? '_blank' : undefined" :rel="row.external ? 'noopener noreferrer nofollow' : undefined" class="focus-ring -my-2.5 inline-flex items-center gap-1 rounded-sm py-2.5 text-brand transition-colors duration-180 hover:text-brand-dark"><span class="min-w-0 wrap-anywhere">{{ row.value }}</span><template v-if="row.external"><ArrowUpRight :size="14" class="shrink-0" aria-hidden="true" /><span class="sr-only">{{ text('(opens in a new tab)', '(nouvel onglet)') }}</span></template></a>
						<span v-else class="block text-ink-deep wrap-anywhere" dir="auto">{{ row.value }}</span>
					</dd>
				</div>
			</div>
		</dl>
		<p v-else class="mt-3 text-[14px] text-ink-deep/60">{{ text('No company facts yet.', 'Pas encore d’infos sur cette entreprise.') }}</p>
		<p v-if="checked" class="mt-5 flex items-start gap-2 rounded-sheet bg-ice px-3.5 py-3 text-[13px] leading-5 text-ink-deep">
			<BadgeCheck :size="16" class="mt-0.5 shrink-0 text-brand" aria-hidden="true" />
			<span>{{ text(`Verified: we found and checked ${facts.site || 'its website'} on ${checked}.`, `Vérifiée : nous avons trouvé et vérifié ${facts.site || 'son site'} le ${checked}.`) }}</span>
		</p>
	</Card>
</template>
