<script setup>
import { computed, h, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'skills' }, () => page),
});

const props = defineProps({
	skills: { type: Object, required: true },
	filters: { type: Object, default: () => ({}) },
});

const { text } = useText();
const meta = computed(() => props.skills.meta ?? props.skills);
const search = ref(props.filters.search || '');
let timer;
watch(search, () => {
	clearTimeout(timer);
	timer = setTimeout(() => router.get(route('skills.index'), search.value.trim() ? { search: search.value.trim() } : {}, { preserveState: true, preserveScroll: true, replace: true }), 300);
});
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1080px] mx-auto">
		<PageHeader :title="text('Skills', 'Compétences')" :description="text('The skill tags roles and profiles can use.', 'Les étiquettes de compétences que les offres et les profils peuvent utiliser.')">
			<template #actions>
				<Button :href="route('skills.create')">{{ text('Add skill', 'Ajouter une compétence') }}</Button>
			</template>
		</PageHeader>

		<label class="relative mb-3 block max-w-[420px]">
			<Search class="pointer-events-none absolute top-1/2 left-4 size-[18px] -translate-y-1/2 text-ink-deep/45" aria-hidden="true" />
			<input v-model="search" class="fld !pl-11" type="search" :placeholder="text('Search skills', 'Rechercher des compétences')" :aria-label="text('Search skills', 'Rechercher des compétences')">
		</label>
		<p class="mb-4 text-sm text-ink-deep/60">{{ meta.total }} {{ text(meta.total === 1 ? 'skill' : 'skills', meta.total > 1 ? 'compétences' : 'compétence') }}</p>

		<Card padding="none" class="overflow-hidden">
			<div class="grid grid-cols-[1fr_160px_160px_90px] gap-4 px-[22px] py-3 bg-ice max-[760px]:hidden [&_span]:text-[13px] [&_span]:font-semibold [&_span]:text-ink-deep/60 [&_span:last-child]:text-right">
				<span>{{ text('Skill', 'Compétence') }}</span><span>{{ text('Roles', 'Offres') }}</span><span>{{ text('Candidates', 'Candidats') }}</span><span></span>
			</div>
			<div
				v-for="(skill, index) in skills.data"
				:key="skill.id"
				class="grid grid-cols-[1fr_160px_160px_90px] gap-4 items-center px-[22px] py-4 hover:bg-ice max-[760px]:grid-cols-[minmax(0,1fr)_auto]"
				:class="{ 'border-b border-rule': index !== skills.data.length - 1 }"
			>
				<b class="text-[15px] font-semibold">{{ skill.name }}</b>
				<span class="text-[13.5px] text-ink-deep/60 max-[760px]:hidden">{{ skill.opportunities_count }}</span>
				<span class="text-[13.5px] text-ink-deep/60 max-[760px]:hidden">{{ skill.candidates_count }}</span>
				<Button variant="secondary" size="sm" class="justify-self-end" :href="route('skills.edit', skill.id)">{{ text('Edit', 'Modifier') }}</Button>
			</div>
			<div v-if="!skills.data.length" class="px-[22px] py-8 text-[14px] text-ink-deep/60">{{ search.trim() ? text('No skill matches that search.', 'Aucune compétence ne correspond à cette recherche.') : text('No skills yet.', 'Aucune compétence pour le moment.') }}</div>
		</Card>

		<Pagination :meta="meta" />
	</div>
</template>
