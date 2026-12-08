<script setup>
import { Building2, Search } from '@lucide/vue';
import { h, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AppShell from '@/Layouts/AppShell.vue';
import CompanyCard from '@/Components/Company/CompanyCard.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Checkbox from '@/Components/Ui/Checkbox.vue';
import Field from '@/Components/Ui/Field.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'companies' }, () => page),
});

const props = defineProps({
	companies: Object, // plain paginator: { data, links, current_page, ... }
	filters: { type: Object, default: () => ({}) },
});

const page = usePage();
const { text } = useText();
const search = ref(props.filters.search || '');
const hiring = ref(!!props.filters.hiring);

let timer;
const reload = () => {
	clearTimeout(timer);
	const query = {};
	if (search.value.trim()) query.search = search.value.trim();
	if (hiring.value) query.hiring = 1;
	router.get(route('app.companies.index'), query, { preserveState: true, preserveScroll: true, replace: true });
};
watch(search, () => {
	clearTimeout(timer);
	timer = setTimeout(reload, 300);
});
watch(hiring, reload);

</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-wrap mx-auto">
		<PageHeader :title="text('Companies', 'Entreprises')" :description="text(`Employers with roles on ${appName}.`, `Les employeurs qui ont des offres sur ${appName}.`)">
			<template v-if="page.props.auth?.user?.is_admin" #actions>
				<Button :href="route('companies.create')">{{ text('Add company', 'Ajouter une entreprise') }}</Button>
			</template>
		</PageHeader>

		<div class="flex items-center gap-3 mb-5 flex-wrap">
			<Field v-model="search" :icon="Search" type="search" class="min-w-[240px] flex-1" :placeholder="text('Search by company or city', 'Rechercher par entreprise ou ville')" :aria-label="text('Search companies', 'Rechercher des entreprises')" />
			<label class="inline-flex min-h-12 cursor-pointer items-center gap-2.5 rounded-sheet border border-rule bg-white px-4 text-sm font-semibold select-none">
				<Checkbox v-model="hiring" />
				{{ text('Hiring now', 'Recrute maintenant') }}
			</label>
		</div>

		<p class="mb-4 text-sm text-ink-deep/60">{{ companies.total }} {{ text(companies.total === 1 ? 'company' : 'companies', companies.total > 1 ? 'entreprises' : 'entreprise') }}</p>

		<div v-if="companies.data.length" class="grid grid-cols-3 gap-4 max-[1180px]:grid-cols-2 max-[760px]:grid-cols-1">
			<CompanyCard v-for="company in companies.data" :key="company.id" :company="company" />
		</div>

		<Card v-else class="flex flex-col items-center py-16 text-center">
			<Building2 class="mb-3 size-8 text-ink-deep/45" aria-hidden="true" />
			<h2 class="text-[20px] leading-[1.3] font-bold text-ink-deep">{{ text('No companies found', 'Aucune entreprise trouvée') }}</h2>
			<p class="mt-1.5 text-sm text-ink-deep/70">{{ text('Try another name or city, or turn off "Hiring now".', 'Essayez un autre nom ou une autre ville, ou désactivez « Recrute maintenant ».') }}</p>
		</Card>

		<Pagination :meta="companies" />
	</div>
</template>
