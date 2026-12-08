<script setup>
import { computed, h, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Card from '@/Components/Ui/Card.vue';
import StatusPill from '@/Components/Ui/StatusPill.vue';
import VerifiedBadge from '@/Components/Company/VerifiedBadge.vue';
import { appPath } from '@/utils/url';
import { useText } from '@/composables/useText';

defineOptions({ layout: (_h, page) => h(AppShell, { active: 'imports.companies' }, () => page) });
const props = defineProps({ companies: Array, perDay: Number });

const { text, dateLocale } = useText();
const methods = computed(() => ({
	greenhouse: text('Greenhouse board', 'Page Greenhouse'),
	lever: text('Lever board', 'Page Lever'),
	ashby: text('Ashby board', 'Page Ashby'),
	workable: text('Workable board', 'Page Workable'),
	recruitee: text('Recruitee board', 'Page Recruitee'),
	jsonld: text('Job pages on its site', 'Pages d’offres sur son site'),
	careers: text('Careers page, read by AI', 'Page carrières, lue par l’IA'),
}));
const search = ref('');
const filter = ref('followed');
const filters = computed(() => [
	{ key: 'followed', label: text('Followed', 'Suivies'), test: (company) => !!company.tracked_at },
	{ key: 'failed', label: text('Not followed', 'Non suivies'), test: (company) => !company.tracked_at },
	{ key: 'errors', label: text('With errors', 'Avec erreurs'), test: (company) => company.sources.some((source) => source.last_error) },
].map((item) => ({ ...item, count: props.companies.filter(item.test).length })));
const shown = computed(() => {
	const words = search.value.trim().toLowerCase();
	const test = filters.value.find((item) => item.key === filter.value).test;
	return props.companies.filter((company) => test(company) && (!words || `${company.name} ${company.website || ''} ${company.reason || ''}`.toLowerCase().includes(words)));
});
const date = (value) => value ? new Date(value).toLocaleDateString(dateLocale.value, { day: 'numeric', month: 'short', year: 'numeric' }) : text('Never', 'Jamais');
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Companies', 'Entreprises')" :description="text(`The companies ${appName} follows. Each day the AI adds ${perDay} more that are hiring for IT roles; each one is checked on its own website, and its jobs are read from where that site lists them.`, `Les entreprises que ${appName} suit. Chaque jour, l’IA en ajoute ${perDay} de plus qui recrutent dans l’informatique ; chacune est vérifiée sur son propre site, et ses offres sont lues là où ce site les publie.`)" />

		<div class="flex flex-wrap items-center gap-3 mb-5">
			<label class="relative w-full max-w-[320px]">
				<span class="sr-only">{{ text('Search companies', 'Rechercher des entreprises') }}</span>
				<Search class="size-4 text-ink-deep/45 absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" />
				<input v-model="search" class="fld !pl-10" type="search" :placeholder="text('Search by name, site or reason', 'Rechercher par nom, site ou motif')">
			</label>
			<nav class="flex flex-wrap gap-2" :aria-label="text('Filter companies', 'Filtrer les entreprises')">
				<button v-for="item in filters" :key="item.key" type="button" class="chip" :class="{ 'is-active': filter === item.key }" :aria-pressed="filter === item.key" @click="filter = item.key">
					{{ item.label }} <span class="opacity-70 tabular-nums">{{ item.count }}</span>
				</button>
			</nav>
		</div>

		<Card padding="none" class="overflow-x-auto">
			<table class="w-full min-w-[860px] text-left">
				<thead class="bg-ice [&_th]:px-[18px] [&_th]:py-3 [&_th]:text-[13px] [&_th]:font-semibold [&_th]:text-ink-deep/60">
					<tr><th scope="col">{{ text('Company', 'Entreprise') }}</th><th scope="col">{{ text('Where its jobs come from', 'D’où viennent ses offres') }}</th><th scope="col">{{ text('Listings', 'Offres') }}</th><th scope="col">{{ text('Followed since', 'Suivie depuis') }}</th></tr>
				</thead>
				<tbody>
					<tr v-for="company in shown" :key="company.id" class="border-b border-rule last:border-b-0 align-top hover:bg-ice [&_td]:px-[18px] [&_td]:py-4">
						<td class="max-w-[320px]">
							<div class="flex items-center gap-1.5">
								<Link class="font-semibold text-[15px] hover:text-brand" :href="appPath(company.public_url)">{{ company.name }}</Link>
								<VerifiedBadge v-if="company.verified" compact />
							</div>
							<a v-if="company.website" :href="company.website" target="_blank" rel="noopener noreferrer" class="block text-[13px] text-ink-deep/60 mt-0.5 break-all hover:text-brand">{{ company.website }}</a>
							<p v-if="company.reason" class="text-[13px] text-ink-deep/70 mt-1.5">{{ company.reason }}</p>
						</td>
						<td class="max-w-[360px] text-[13.5px]">
							<template v-if="company.tracking?.method">
								<p class="font-semibold">{{ methods[company.tracking.method] || company.tracking.method }}</p>
								<p class="text-[13px] text-ink-deep/60 mt-0.5 break-all">{{ text('Linked from', 'Lien trouvé sur') }} <a :href="company.tracking.linked_from" target="_blank" rel="noopener noreferrer" class="hover:text-brand">{{ company.tracking.linked_from }}</a></p>
							</template>
							<p v-else-if="company.tracking?.error" class="text-[13px] text-red-700">{{ company.tracking.error }}</p>
							<div v-for="source in company.sources" :key="source.id" class="mt-2 flex flex-wrap items-center gap-2">
								<StatusPill set="import" :status="source.enabled ? 'enabled' : 'paused'" />
								<Link class="text-[13px] text-brand font-semibold" :href="route('imports.sources.edit', source.id)">{{ source.name }}</Link>
								<span class="text-[13px] text-ink-deep/60">{{ text('read', 'lue le') }} {{ date(source.last_complete_at) }}</span>
								<p v-if="source.last_error" class="basis-full text-[13px] text-red-700">{{ source.last_error }}</p>
							</div>
						</td>
						<td class="text-[13.5px] tabular-nums whitespace-nowrap">
							{{ company.open_count }} {{ text('open', company.open_count > 1 ? 'ouvertes' : 'ouverte') }}
							<span class="block text-[13px] text-ink-deep/60">{{ company.sources.reduce((total, source) => total + source.items_count, 0) }} {{ text('found', 'trouvées') }}</span>
						</td>
						<td class="text-[13.5px] text-ink-deep/60 whitespace-nowrap">{{ company.tracked_at ? date(company.tracked_at) : text('Not followed', 'Non suivie') }}</td>
					</tr>
					<tr v-if="!shown.length"><td colspan="4" class="px-[18px] py-8 text-[14px] text-ink-deep/60">{{ companies.length ? text('No companies match.', 'Aucune entreprise ne correspond.') : text('No companies yet. Run php artisan companies:discover, or wait for the daily run.', 'Aucune entreprise pour le moment. Lancez php artisan companies:discover, ou attendez l’exécution quotidienne.') }}</td></tr>
				</tbody>
			</table>
		</Card>
	</div>
</template>
