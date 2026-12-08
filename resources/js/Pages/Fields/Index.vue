<script setup>
import { computed, h } from 'vue';
import AppShell from '@/Layouts/AppShell.vue';
import PageHeader from '@/Components/Ui/PageHeader.vue';
import Button from '@/Components/Ui/Button.vue';
import Card from '@/Components/Ui/Card.vue';
import Pagination from '@/Components/Ui/Pagination.vue';
import { useText } from '@/composables/useText';

defineOptions({
	layout: (_h, page) => h(AppShell, { active: 'fields' }, () => page),
});

const props = defineProps({
	fields: { type: Object, required: true },
});

const { text } = useText();
const meta = computed(() => props.fields.meta ?? props.fields);
</script>

<template>
	<div class="px-8 max-[680px]:px-5 pt-8 pb-14 w-full max-w-[1080px] mx-auto">
		<PageHeader :title="text('Fields of study', 'Domaines d’études')" :description="text('The areas that roles and candidates are grouped by.', 'Les domaines qui regroupent les offres et les candidats.')">
			<template #actions>
				<Button :href="route('fields.create')">{{ text('Add field', 'Ajouter un domaine') }}</Button>
			</template>
		</PageHeader>

		<Card padding="none" class="overflow-hidden">
			<div class="grid grid-cols-[1fr_160px_160px_90px] gap-4 px-[22px] py-3 bg-ice max-[760px]:hidden [&_span]:text-[13px] [&_span]:font-semibold [&_span]:text-ink-deep/60 [&_span:last-child]:text-right">
				<span>{{ text('Field', 'Domaine') }}</span><span>{{ text('Roles', 'Offres') }}</span><span>{{ text('Candidates', 'Candidats') }}</span><span></span>
			</div>
			<div
				v-for="(field, index) in fields.data"
				:key="field.id"
				class="grid grid-cols-[1fr_160px_160px_90px] gap-4 items-center px-[22px] py-4 hover:bg-ice max-[760px]:grid-cols-[minmax(0,1fr)_auto]"
				:class="{ 'border-b border-rule': index !== fields.data.length - 1 }"
			>
				<b class="text-[15px] font-semibold">{{ field.name }}</b>
				<span class="text-[13.5px] text-ink-deep/60 max-[760px]:hidden">{{ field.opportunities_count }}</span>
				<span class="text-[13.5px] text-ink-deep/60 max-[760px]:hidden">{{ field.candidates_count }}</span>
				<Button variant="secondary" size="sm" class="justify-self-end" :href="route('fields.edit', field.id)">{{ text('Edit', 'Modifier') }}</Button>
			</div>
			<div v-if="!fields.data.length" class="px-[22px] py-8 text-[14px] text-ink-deep/60">{{ text('No fields yet.', 'Aucun domaine pour le moment.') }}</div>
		</Card>

		<Pagination :meta="meta" />
	</div>
</template>
